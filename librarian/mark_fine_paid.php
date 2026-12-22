<?php

include('dbcon.php');
include('session.php');


if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    mysqli_query(
        $conn,
        "UPDATE fines
         SET payment_status = 'Paid'
         WHERE fine_id = '$id'"
    ) or die(mysqli_error($conn));

}


header("Location: fines.php");

exit();

?>
