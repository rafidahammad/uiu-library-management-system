<?php

session_start();

include('../librarian/dbcon.php');


/*
|--------------------------------------------------------------------------
| IF STUDENT IS ALREADY LOGGED IN
|--------------------------------------------------------------------------
*/

if (
    isset($_SESSION['student_id']) &&
    !empty($_SESSION['student_id'])
) {

    header("Location: dashboard.php");
    exit();

}


$error = '';


/*
|--------------------------------------------------------------------------
| STUDENT LOGIN
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    $username = isset($_POST['username'])
        ? trim($_POST['username'])
        : '';


    $password = isset($_POST['password'])
        ? trim($_POST['password'])
        : '';


    if ($username === '' || $password === '') {

        $error = "Please enter username and password.";

    } else {


        /*
        |--------------------------------------------------------------------------
        | FIND STUDENT ACCOUNT
        |--------------------------------------------------------------------------
        */

        $username_safe = mysqli_real_escape_string(
            $conn,
            $username
        );


        $query = mysqli_query(
            $conn,
            "SELECT *
             FROM student_accounts
             WHERE username = '$username_safe'
             LIMIT 1"
        );


        if (!$query) {

            die(
                "Database Query Error: " .
                mysqli_error($conn)
            );

        }


        if (mysqli_num_rows($query) === 1) {


            $row = mysqli_fetch_assoc($query);


            $login_success = false;


            /*
            |--------------------------------------------------------------------------
            | VERIFY PASSWORD
            |--------------------------------------------------------------------------
            |
            | Supports:
            | 1. password_hash()
            | 2. Plain text password
            | 3. MD5 password
            |
            */


            if (
                password_verify(
                    $password,
                    $row['password']
                )
            ) {

                $login_success = true;

            }


            elseif (
                $password === $row['password']
            ) {

                $login_success = true;

            }


            elseif (
                md5($password) === $row['password']
            ) {

                $login_success = true;

            }


            /*
            |--------------------------------------------------------------------------
            | LOGIN SUCCESS
            |--------------------------------------------------------------------------
            */

            if ($login_success === true) {


                session_regenerate_id(true);


                /*
                |--------------------------------------------------------------------------
                | REMOVE LIBRARIAN SESSION
                |--------------------------------------------------------------------------
                |
                | This prevents the student from using
                | the librarian management session.
                |
                */


                unset($_SESSION['id']);
                unset($_SESSION['user_id']);
                unset($_SESSION['username']);


                /*
                |--------------------------------------------------------------------------
                | CREATE STUDENT SESSION
                |--------------------------------------------------------------------------
                */


                $_SESSION['student_id'] =
                    $row['student_account_id'];


                $_SESSION['student_member_id'] =
                    $row['member_id'];


                $_SESSION['student_username'] =
                    $row['username'];


                /*
                |--------------------------------------------------------------------------
                | REDIRECT ONLY TO STUDENT DASHBOARD
                |--------------------------------------------------------------------------
                */


                header("Location: dashboard.php");
                exit();


            }


        }


        $error = "Invalid username or password.";


    }

}

?>


<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >


    <title>
        Student Login | UIU Central Library
    </title>


    <!-- Bootstrap -->

    <link
        href="../css/bootstrap.css"
        rel="stylesheet"
    >


    <link
        href="../css/bootstrap-responsive.css"
        rel="stylesheet"
    >


    <!-- Project CSS -->

    <link
        href="../css/style.css"
        rel="stylesheet"
    >


    <style>

        body {

            padding-top: 80px;

            background: #f5f5f5;

        }


        .login-box {

            max-width: 420px;

            margin: 0 auto;

            padding: 30px;

            background: #ffffff;

            border: 1px solid #dddddd;

            border-radius: 6px;

            box-shadow:
                0 2px 10px
                rgba(0,0,0,0.10);

        }


        .login-logo {

            text-align: center;

            margin-bottom: 20px;

        }


        .login-logo img {

            max-width: 200px;

            height: auto;

        }


        .login-title {

            text-align: center;

            color: #F58220;

            margin-bottom: 20px;

        }


        .login-box input {

            width: 95%;

            min-height: 30px;

        }


        .login-actions {

            margin-top: 20px;

        }


        .login-actions .btn {

            margin-bottom: 10px;

        }


        .register-link {

            margin-top: 15px;

            text-align: center;

        }

    </style>


</head>


<body>


<div class="container">


    <div class="login-box">


        <!-- UIU LOGO -->

        <div class="login-logo">

            <img
                src="../LMS/uiu_logo.png"
                alt="UIU Central Library"
            >

        </div>


        <!-- TITLE -->

        <h3 class="login-title">

            Student Login

        </h3>


        <p style="text-align:center;color:#777;">

            Login to browse books and manage
            your book requests.

        </p>


        <hr>


        <!-- ERROR MESSAGE -->

        <?php if ($error !== '') { ?>

            <div class="alert alert-error">

                <strong>Error!</strong>

                <?php
                echo htmlspecialchars($error);
                ?>

            </div>

        <?php } ?>


        <!-- LOGIN FORM -->

        <form
            method="POST"
            action="login.php"
        >


            <!-- USERNAME -->

            <label>

                <strong>Username</strong>

            </label>


            <input
                type="text"
                name="username"
                placeholder="Enter your username"
                required
                autocomplete="username"
            >



            <!-- PASSWORD -->

            <label style="margin-top:15px;">

                <strong>Password</strong>

            </label>


            <input
                type="password"
                name="password"
                placeholder="Enter your password"
                required
                autocomplete="current-password"
            >



            <!-- BUTTONS -->

            <div class="login-actions">


                <button
                    type="submit"
                    name="login"
                    class="btn btn-warning btn-large"
                >

                    <i class="icon-signin"></i>

                    Login

                </button>



                <a
                    href="register.php"
                    class="btn btn-info btn-large"
                >

                    <i class="icon-user"></i>

                    Create Account

                </a>



                <a
                    href="../index.php"
                    class="btn btn-large"
                >

                    <i class="icon-home"></i>

                    Back to Home

                </a>


            </div>


        </form>


        <div class="register-link">

            <p>

                Don't have a student account?

            </p>


            <a
                href="register.php"
            >

                Create your Student Account

            </a>


        </div>


    </div>


</div>


<script src="../js/jquery-1.7.2.min.js"></script>

<script src="../js/bootstrap.js"></script>


</body>

</html>