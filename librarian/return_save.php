<?php 
include('dbcon.php');
include('feature_bootstrap.php');

$id=$_GET['id'];
$book_id = $_GET['book_id'];

mysqli_query($conn, "update borrow LEFT JOIN borrowdetails on borrow.borrow_id = borrowdetails.borrow_id   set borrow_status='returned',date_return= NOW() where borrow.borrow_id='$id' and borrowdetails.book_id = '$book_id'")or die(mysqli_error($conn));						

/* A copy just came back — offer it to whoever is at the head of this
   book's waitlist, if anyone is waiting. */
if (function_exists('library_reservation_handle_return')) {
    library_reservation_handle_return($conn, $book_id);
}

 header('location:view_borrow.php');

?>	