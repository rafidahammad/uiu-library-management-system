<?php

include('dbcon.php');

if (isset($_POST['submit'])) {

    $id = intval($_POST['id']);

    $firstname = mysqli_real_escape_string(
        $conn,
        trim($_POST['firstname'])
    );

    $lastname = mysqli_real_escape_string(
        $conn,
        trim($_POST['lastname'])
    );

    $gender = mysqli_real_escape_string(
        $conn,
        trim($_POST['gender'])
    );

    $address = mysqli_real_escape_string(
        $conn,
        trim($_POST['address'])
    );

    $contact = mysqli_real_escape_string(
        $conn,
        trim($_POST['contact'])
    );

    $type = mysqli_real_escape_string(
        $conn,
        trim($_POST['type'])
    );

    $year_level = mysqli_real_escape_string(
        $conn,
        trim($_POST['year_level'])
    );

    $status = mysqli_real_escape_string(
        $conn,
        trim($_POST['status'])
    );


    /* ============================================
       FIND TYPE ID
       ============================================ */

    $type_query = mysqli_query(
        $conn,
        "SELECT id
         FROM type
         WHERE borrowertype = '$type'
         LIMIT 1"
    );

    if (!$type_query) {
        die("Type query failed: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($type_query) != 1) {
        die("Invalid member type selected.");
    }

    $type_row = mysqli_fetch_assoc($type_query);

    $type_id = intval($type_row['id']);


    /* ============================================
       UPDATE MEMBER
       ============================================ */

    $update_query = mysqli_query(
        $conn,
        "UPDATE member SET
            firstname = '$firstname',
            lastname = '$lastname',
            gender = '$gender',
            address = '$address',
            contact = '$contact',
            type_id = '$type_id',
            year_level = '$year_level',
            status = '$status'
         WHERE member_id = '$id'"
    );


    /* ============================================
       CHECK UPDATE
       ============================================ */

    if (!$update_query) {
        die(
            "Member update failed: "
            . mysqli_error($conn)
        );
    }


    /* ============================================
       REDIRECT
       ============================================ */

    header("Location: member.php");
    exit;

}

?>