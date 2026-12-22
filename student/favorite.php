<?php
include('session.php');
include('../librarian/dbcon.php');
include('feature_bootstrap.php');
$member_id=intval($_SESSION['student_member_id']??0); $book_id=intval($_POST['book_id']??$_GET['id']??0); $return=trim($_POST['return']??$_GET['return']??'books.php');
if($book_id>0 && $member_id>0){$check=mysqli_query($conn,"SELECT favorite_id FROM library_favorites WHERE member_id='$member_id' AND book_id='$book_id' LIMIT 1"); if($check&&mysqli_num_rows($check)){mysqli_query($conn,"DELETE FROM library_favorites WHERE member_id='$member_id' AND book_id='$book_id'");}else{mysqli_query($conn,"INSERT IGNORE INTO library_favorites(member_id,book_id) VALUES('$member_id','$book_id')");}}
if(strpos($return,'://')!==false || strpos($return,'..')===0) $return='books.php'; header('Location: '.$return); exit();
?>
