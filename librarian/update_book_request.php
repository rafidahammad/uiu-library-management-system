<?php
include('dbcon.php');
include('session.php');
include('feature_bootstrap.php');
if (!isset($_GET['id'], $_GET['status'])) { header('Location: book_requests.php'); exit(); }
$id=intval($_GET['id']); $new=trim($_GET['status']);
if (!in_array($new,['Approved','Rejected'],true)) { header('Location: book_requests.php'); exit(); }
$q=mysqli_query($conn,"SELECT * FROM book_requisition WHERE requisition_id='$id' LIMIT 1");
if(!$q||!mysqli_num_rows($q)) die('Book request not found.');
$r=mysqli_fetch_assoc($q); $member_id=intval($r['member_id']);
if(strcasecmp($r['status'],'Pending')!==0){header('Location: book_requests.php');exit();}
if($new==='Rejected'){
  $note=mysqli_real_escape_string($conn,'Request rejected by librarian.');
  mysqli_query($conn,"UPDATE book_requisition SET status='Rejected', librarian_note='$note' WHERE requisition_id='$id'");
  library_notify_student($conn,$member_id,'Borrow Request Rejected','Your request for "'.($r['book_title']).'" was rejected.','my_requests.php');
  header('Location: book_requests.php?status=Rejected');exit();
}
$isbn=mysqli_real_escape_string($conn,trim($r['isbn']??'')); $title=mysqli_real_escape_string($conn,$r['book_title']); $author=mysqli_real_escape_string($conn,$r['author']);
$bookq=false;
if($isbn!=='') $bookq=mysqli_query($conn,"SELECT book_id,book_copies FROM book WHERE isbn='$isbn' AND status<>'Archive' LIMIT 1");
if(!$bookq||!mysqli_num_rows($bookq)) $bookq=mysqli_query($conn,"SELECT book_id,book_copies FROM book WHERE book_title='$title' AND author='$author' AND status<>'Archive' LIMIT 1");
if(!$bookq||!mysqli_num_rows($bookq)) die('Approved request failed: book not found in catalogue.');
$b=mysqli_fetch_assoc($bookq); $book_id=intval($b['book_id']); $copies=intval($b['book_copies']);
$dup=mysqli_query($conn,"SELECT bd.borrow_details_id FROM borrowdetails bd INNER JOIN borrow bo ON bo.borrow_id=bd.borrow_id WHERE bo.member_id='$member_id' AND bd.book_id='$book_id' AND bd.borrow_status IN ('pending','borrowed','return_requested') LIMIT 1");
if($dup&&mysqli_num_rows($dup)) die('This student already has an active borrowing record for this book.');
$aq=mysqli_query($conn,"SELECT COUNT(*) c FROM borrowdetails WHERE book_id='$book_id' AND borrow_status IN ('pending','borrowed','return_requested')"); $active=intval(mysqli_fetch_assoc($aq)['c']);
/* A copy held for THIS member's own ready reservation is fine to approve
   even though it already counts as a "hold" for everyone else. */
$member_holds_ready=false;
$hq=mysqli_query($conn,"SELECT reservation_id FROM library_reservations WHERE book_id='$book_id' AND member_id='$member_id' AND status='ready' AND (expires_at IS NULL OR expires_at > NOW()) LIMIT 1");
if($hq&&mysqli_num_rows($hq)>0){$member_holds_ready=true;}
if(!$member_holds_ready){
  $available=function_exists('library_reservation_available_copies')?library_reservation_available_copies($conn,$book_id):max(0,$copies-$active);
  if($available<=0) die('All copies of this book are currently borrowed or held for another student&#039;s reservation. The student can join the waitlist instead.');
}
mysqli_begin_transaction($conn);
try{
  $due=date('Y-m-d',strtotime('+14 days')); $borrow_date=date('Y-m-d H:i:s');
  if(!mysqli_query($conn,"INSERT INTO borrow(member_id,date_borrow,due_date) VALUES('$member_id','$borrow_date','$due')")) throw new Exception(mysqli_error($conn));
  $borrow_id=mysqli_insert_id($conn);
  if(!mysqli_query($conn,"INSERT INTO borrowdetails(book_id,borrow_id,borrow_status,date_return) VALUES('$book_id','$borrow_id','borrowed',NULL)")) throw new Exception(mysqli_error($conn));
  $note=mysqli_real_escape_string($conn,'Approved. Book is now borrowed. Due date: '.$due);
  if(!mysqli_query($conn,"UPDATE book_requisition SET status='Approved', librarian_note='$note' WHERE requisition_id='$id'")) throw new Exception(mysqli_error($conn));
  mysqli_commit($conn);
  if(function_exists('library_reservation_mark_fulfilled')){library_reservation_mark_fulfilled($conn,$book_id,$member_id);}
  library_notify_student($conn,$member_id,'Book Request Approved','Your request for "'.$r['book_title'].'" has been approved and the book is now in My Borrowed Books. Due date: '.$due.'.','my_books.php');
  header('Location: book_requests.php?status=Approved');exit();
}catch(Exception $e){mysqli_rollback($conn);die('Approval failed: '.htmlspecialchars($e->getMessage()));}
?>