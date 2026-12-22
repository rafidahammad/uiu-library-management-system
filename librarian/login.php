<?php

if (isset($_POST['submit'])) {

    session_start();

    $username = mysqli_real_escape_string(
        $conn,
        trim($_POST['username'])
    );

    $password = trim($_POST['password']);

    $login_type = isset($_POST['login_type'])
        ? $_POST['login_type']
        : '';


    /* =====================================
       STUDENT LOGIN
       ===================================== */

    if ($login_type == 'student') {

        $query = mysqli_query(
            $conn,
            "SELECT *
             FROM student_accounts
             WHERE username = '$username'
             LIMIT 1"
        ) or die(mysqli_error($conn));


        if (mysqli_num_rows($query) > 0) {

            $row = mysqli_fetch_array($query);

            $login_success = false;


            /* password_hash password */

            if (
                password_verify(
                    $password,
                    $row['password']
                )
            ) {

                $login_success = true;

            }


            /* Plain text password */

            elseif (
                $password == $row['password']
            ) {

                $login_success = true;

            }


            /* MD5 password */

            elseif (
                md5($password) == $row['password']
            ) {

                $login_success = true;

            }


            if ($login_success) {

                session_regenerate_id(true);


                /* Student Session */

                $_SESSION['student_id'] =
                    $row['student_account_id'];

                $_SESSION['student_member_id'] =
                    $row['member_id'];

                $_SESSION['student_username'] =
                    $row['username'];


                /* Remove librarian session */

                unset($_SESSION['librarian_id']);


                /* Student Portal */

                header(
                    'Location: student/dashboard.php'
                );

                exit();

            }

        }


        $error =
            "Invalid student username or password.";

    }



    /* =====================================
       LIBRARIAN LOGIN
       ===================================== */

    elseif ($login_type == 'librarian') {

        $query = mysqli_query(
            $conn,
            "SELECT *
             FROM users
             WHERE username = '$username'
             LIMIT 1"
        ) or die(mysqli_error($conn));


        if (mysqli_num_rows($query) > 0) {

            $row = mysqli_fetch_array($query);

            $login_success = false;


            /* Existing plain-text password */

            if (
                $password == $row['password']
            ) {

                $login_success = true;

            }


            /* MD5 password */

            elseif (
                md5($password) == $row['password']
            ) {

                $login_success = true;

            }


            /* password_hash */

            elseif (
                password_verify(
                    $password,
                    $row['password']
                )
            ) {

                $login_success = true;

            }


            if ($login_success) {

                session_regenerate_id(true);


                /*
                 Existing Librarian Session
                 Required for old management pages
                */

                $_SESSION['id'] =
                    $row['user_id'];


                /*
                 New Librarian Session
                */

                $_SESSION['librarian_id'] =
                    $row['user_id'];

                $_SESSION['librarian_username'] =
                    $row['username'];


                /* Remove student session */

                unset($_SESSION['student_id']);
                unset($_SESSION['student_member_id']);
                unset($_SESSION['student_username']);


                /*
                 IMPORTANT:

                 If this code is inside login1.php
                 in the main libraryhub folder,
                 this path is correct.
                */

                header(
                    'Location: librarian/dashboard.php'
                );

                exit();

            }

        }


        $error =
            "Invalid librarian username or password.";

    }



    /* =====================================
       NO LOGIN TYPE SELECTED
       ===================================== */

    else {

        $error =
            "Please select Student or Librarian.";

    }

}

?>