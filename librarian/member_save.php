<?php 
include('dbcon.php');
if (isset($_POST['submit'])){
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



								
mysqli_query($conn, "insert into member(firstname,lastname,gender,address,contact,type_id,year_level) values('$firstname','$lastname','$gender','$address','$contact','$type_id','$year_level')")or die(mysqli_error($conn));
 
 
header('location:member.php');
}
?>	