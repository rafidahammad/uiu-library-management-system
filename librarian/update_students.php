<?php 
include('dbcon.php');
if (isset($_POST['submit'])){
$id=$_POST['id'];
$firstname=$_POST['firstname'];
$lastname=$_POST['lastname'];
$gender=$_POST['gender'];
$address=$_POST['address'];
$contact=$_POST['contact'];
$type = trim($_POST['type']);
$type_safe = mysqli_real_escape_string($conn, $type);
$type_query = mysqli_query($conn, "SELECT id FROM type WHERE borrowertype='$type_safe' LIMIT 1");
if (!$type_query || mysqli_num_rows($type_query) !== 1) { die('Invalid member type selected.'); }
$type_id = intval(mysqli_fetch_assoc($type_query)['id']);
$year_level=$_POST['year_level'];



mysqli_query($conn, "update member set firstname='$firstname',lastname='$lastname',gender='$gender',address = '$address',contact = '$contact',type = '$type',year_level = '$year_level' where member_id='$id'")or die(mysqli_error($conn));
								
								
header('location:students.php');
}
?>	