<?php

session_start();

include('librarian/dbcon.php');


/* =========================================================
   ALREADY LOGGED IN
========================================================= */


/* Already logged in as Student */

if (
    isset($_SESSION['student_id'])
) {

    header(
        "Location: student/dashboard.php"
    );

    exit();

}


/* Already logged in as Librarian */

if (
    isset($_SESSION['librarian_id'])
) {

    header(
        "Location: librarian/dashboard.php"
    );

    exit();

}


/* =========================================================
   LOGIN
========================================================= */

$error = '';


if (
    isset($_POST['login'])
) {


    $login_type =
        isset($_POST['login_type'])
            ? $_POST['login_type']
            : '';


    $username =
        mysqli_real_escape_string(
            $conn,
            trim($_POST['username'])
        );


    $password =
        trim($_POST['password']);


    /* =====================================================
       STUDENT LOGIN
    ====================================================== */

    if (
        $login_type === 'student'
    ) {


        $query =
            mysqli_query(
                $conn,
                "SELECT *
                 FROM student_accounts
                 WHERE username = '$username'
                 LIMIT 1"
            );


        if (
            $query &&
            mysqli_num_rows($query) == 1
        ) {


            $row =
                mysqli_fetch_assoc(
                    $query
                );


            $login_success = false;


            /* Hashed password */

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
                $password ===
                $row['password']
            ) {

                $login_success = true;

            }


            /* MD5 password */

            elseif (
                md5($password) ===
                $row['password']
            ) {

                $login_success = true;

            }


            if (
                $login_success
            ) {


                session_regenerate_id(
                    true
                );


                /* Student session */

                $_SESSION['student_id'] =
                    $row['student_account_id'];


                $_SESSION['student_member_id'] =
                    $row['member_id'];


                $_SESSION['student_username'] =
                    $row['username'];


                /* Remove librarian session */

                unset(
                    $_SESSION['librarian_id']
                );


                header(
                    "Location: student/dashboard.php"
                );

                exit();

            }

        }


        $error =
            "Invalid student username or password.";

    }



    /* =====================================================
       LIBRARIAN LOGIN
    ====================================================== */

    elseif (
        $login_type === 'librarian'
    ) {


        $query =
            mysqli_query(
                $conn,
                "SELECT *
                 FROM users
                 WHERE username = '$username'
                 LIMIT 1"
            );


        if (
            $query &&
            mysqli_num_rows($query) == 1
        ) {


            $row =
                mysqli_fetch_assoc(
                    $query
                );


            $login_success = false;


            /* Existing plain-text password */

            if (
                $password ===
                $row['password']
            ) {

                $login_success = true;

            }


            /* MD5 support */

            elseif (
                md5($password) ===
                $row['password']
            ) {

                $login_success = true;

            }


            /* password_hash support */

            elseif (
                password_verify(
                    $password,
                    $row['password']
                )
            ) {

                $login_success = true;

            }


            if (
                $login_success
            ) {


                session_regenerate_id(
                    true
                );


                /* Librarian session */

                $_SESSION['librarian_id'] =
                    $row['user_id'];


                $_SESSION['librarian_username'] =
                    $row['username'];


                /* Compatibility */

                $_SESSION['id'] =
                    $row['user_id'];


                /* Remove student session */

                unset(
                    $_SESSION['student_id']
                );

                unset(
                    $_SESSION['student_member_id']
                );

                unset(
                    $_SESSION['student_username']
                );


                header(
                    "Location: librarian/dashboard.php"
                );

                exit();

            }

        }


        $error =
            "Invalid librarian username or password.";

    }


    else {


        $error =
            "Please select Student or Librarian.";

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
        Login | UIU Central Library
    </title>


    <link
        href="css/bootstrap.css"
        rel="stylesheet"
    >


    <link
        href="css/bootstrap-responsive.css"
        rel="stylesheet"
    >


    <link
        href="css/style.css"
        rel="stylesheet"
    >


<style>

/* =========================================================
   UIU LIBRARY LOGIN
   PROFESSIONAL NAVY + ORANGE
========================================================= */


/* =========================================================
   GLOBAL
========================================================= */

html,
body {

    margin: 0 !important;

    padding: 0 !important;

    width: 100% !important;

    min-height: 100%;

}


body {

    min-height: 100vh;

    background:
        linear-gradient(
            135deg,
            #eef2f7 0%,
            #f8fafc 50%,
            #eef2f7 100%
        ) !important;

    color: #172033;

    font-family:
        -apple-system,
        BlinkMacSystemFont,
        "Segoe UI",
        Roboto,
        Arial,
        sans-serif !important;

    overflow-x: hidden !important;

}


/* =========================================================
   PAGE
========================================================= */

.login-page {

    position: relative;

    width: 100%;

    min-height: 100vh;

    display: flex;

    align-items: center;

    justify-content: center;

    padding: 28px 20px;

    box-sizing: border-box;

    overflow: hidden;

}


.login-page::before {

    content: "";

    position: absolute;

    width: 420px;

    height: 420px;

    left: -220px;

    top: -190px;

    border-radius: 50%;

    background:
        rgba(37,99,235,.05);

    pointer-events: none;

}


.login-page::after {

    content: "";

    position: absolute;

    width: 400px;

    height: 400px;

    right: -190px;

    bottom: -180px;

    border-radius: 50%;

    background:
        rgba(249,115,22,.065);

    pointer-events: none;

}


/* =========================================================
   LOGIN LAYOUT
========================================================= */

.login-layout {

    position: relative;

    z-index: 2;

    width: 100%;

    max-width: 900px;

    display: grid;

    grid-template-columns:
        minmax(0,1fr)
        minmax(370px,420px);

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 18px;

    overflow: hidden;

    box-shadow:
        0 18px 50px
        rgba(15,23,42,.12);

}


/* =========================================================
   LEFT BRAND PANEL
========================================================= */

.login-brand-panel {

    position: relative;

    overflow: hidden;

    display: flex;

    align-items: center;

    min-height: 545px;

    padding: 42px;

    background:
        linear-gradient(
            145deg,
            #101828 0%,
            #172033 64%,
            #1e293b 100%
        );

}


.login-brand-panel::before {

    content: "";

    position: absolute;

    left: 0;

    top: 0;

    bottom: 0;

    width: 6px;

    background: #f97316;

}


.login-brand-panel::after {

    content: "";

    position: absolute;

    width: 300px;

    height: 300px;

    right: -135px;

    top: -120px;

    border-radius: 50%;

    background:
        rgba(249,115,22,.11);

    pointer-events: none;

}


.brand-content {

    position: relative;

    z-index: 2;

    width: 100%;

}


/* =========================================================
   LOGO
========================================================= */

.login-logo {

    width: 135px;

    height: 86px;

    display: flex;

    align-items: center;

    justify-content: center;

    margin-bottom: 20px;

    padding: 9px 13px;

    background: #ffffff;

    border-radius: 11px;

    box-shadow:
        0 8px 22px
        rgba(0,0,0,.14);

    box-sizing: border-box;

}


.login-logo img {

    display: block !important;

    width: 115px !important;

    max-width: 115px !important;

    height: auto !important;

    max-height: 68px !important;

    object-fit: contain !important;

    margin: 0 auto !important;

}


/* =========================================================
   BRAND LABEL
========================================================= */

.login-brand-label {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    margin-bottom: 11px;

    padding: 6px 10px;

    color: #fdba74;

    background:
        rgba(249,115,22,.12);

    border: 1px solid
        rgba(249,115,22,.25);

    border-radius: 20px;

    font-size: 9px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: .8px;

}


.login-brand-label i {

    color: #f97316;

}


/* =========================================================
   BRAND TITLE
========================================================= */

.login-brand-title {

    margin: 0 0 11px;

    color: #ffffff;

    font-size: 29px;

    font-weight: 750;

    line-height: 1.2;

    letter-spacing: -.5px;

}


.login-brand-title span {

    color: #fb923c;

}


.login-brand-description {

    max-width: 430px;

    margin: 0;

    color: #cbd5e1;

    font-size: 12px;

    line-height: 1.8;

}


/* =========================================================
   FEATURES
========================================================= */

.login-features {

    display: grid;

    grid-template-columns: 1fr;

    gap: 9px;

    margin: 22px 0 0;

    padding: 0;

    list-style: none;

}


.login-feature {

    position: relative;

    display: flex;

    align-items: center;

    gap: 11px;

    min-height: 48px;

    margin: 0;

    padding: 8px 11px;

    color: #dbe4ee;

    background:
        rgba(255,255,255,0.045);

    border: 1px solid
        rgba(255,255,255,0.08);

    border-radius: 9px;

    font-size: 10px;

    font-weight: 600;

    line-height: 1.4;

    box-sizing: border-box;

    transition:
        background .18s ease,
        border-color .18s ease,
        transform .18s ease;

}


.login-feature:hover {

    background:
        rgba(249,115,22,0.08);

    border-color:
        rgba(249,115,22,0.28);

    transform: translateX(2px);

}


.login-feature-icon {

    width: 31px;

    height: 31px;

    min-width: 31px;

    flex: 0 0 31px;

    display: flex;

    align-items: center;

    justify-content: center;

    color: #fb923c;

    background:
        rgba(249,115,22,0.12);

    border: 1px solid
        rgba(249,115,22,0.16);

    border-radius: 8px;

    font-size: 11px;

}


.login-feature-content {

    min-width: 0;

}


.login-feature-title {

    display: block;

    margin-bottom: 2px;

    color: #f97316;

    font-size: 10px;

    font-weight: 700;

    line-height: 1.35;

}


.login-feature-description {

    display: block;

    color: #94a3b8;

    font-size: 9px;

    font-weight: 400;

    line-height: 1.4;

}


/* =========================================================
   RIGHT FORM
========================================================= */

.login-form-panel {

    padding: 38px 36px;

    background: #ffffff;

}


.login-form-header {

    margin-bottom: 22px;

}


.login-form-header h2 {

    margin: 0 0 5px;

    color: #182230;

    font-size: 23px;

    font-weight: 750;

    line-height: 1.3;

}


.login-form-header p {

    margin: 0;

    color: #667085;

    font-size: 11px;

    line-height: 1.6;

}


/* =========================================================
   ERROR
========================================================= */

.login-error {

    margin-bottom: 16px;

    padding: 10px 12px;

    color: #991b1b;

    background: #fef2f2;

    border: 1px solid #fecaca;

    border-radius: 8px;

    font-size: 10px;

    line-height: 1.5;

}


.login-error strong {

    color: #991b1b;

}


/* =========================================================
   FIELD
========================================================= */

.login-field {

    margin-bottom: 16px;

}


.login-field label {

    display: block;

    margin: 0 0 6px;

    color: #344054;

    font-size: 9px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: .45px;

}


/* =========================================================
   INPUT
========================================================= */

.login-box-input {

    width: 100% !important;

    height: 42px !important;

    box-sizing: border-box !important;

    margin: 0 !important;

    padding: 0 12px !important;

    color: #182230 !important;

    background: #f8fafc !important;

    border: 1px solid #dbe2ea !important;

    border-radius: 8px !important;

    font-size: 11px !important;

    line-height: 42px !important;

    box-shadow: none !important;

    outline: none !important;

    transition:
        border-color .18s ease,
        background .18s ease,
        box-shadow .18s ease;

}


.login-box-input:focus {

    background: #ffffff !important;

    border-color: #f97316 !important;

    box-shadow:
        0 0 0 3px
        rgba(249,115,22,.09) !important;

}


.login-box-input::placeholder {

    color: #98a2b3;

}


/* =========================================================
   LOGIN TYPE
========================================================= */

.login-type {

    margin: 19px 0 17px;

    padding: 12px;

    background: #f8fafc;

    border: 1px solid #e2e8f0;

    border-radius: 9px;

}


.login-type-title {

    margin-bottom: 10px;

    color: #344054;

    font-size: 9px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: .45px;

}


.login-options {

    display: grid;

    grid-template-columns:
        repeat(2,minmax(0,1fr));

    gap: 8px;

}


.login-option {

    position: relative;

}


.login-option input {

    position: absolute;

    opacity: 0;

    pointer-events: none;

}


.login-option label {

    width: 100%;

    min-height: 38px;

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    margin: 0 !important;

    padding: 0 8px;

    color: #475569;

    background: #ffffff;

    border: 1px solid #dbe2ea;

    border-radius: 7px;

    font-size: 10px;

    font-weight: 650;

    line-height: 38px;

    text-transform: none;

    letter-spacing: 0;

    cursor: pointer;

    box-sizing: border-box;

    transition:
        color .18s ease,
        background .18s ease,
        border-color .18s ease;

}


.login-option label i {

    color: #94a3b8;

}


.login-option input:checked + label {

    color: #ffffff;

    background: #f97316;

    border-color: #f97316;

}


.login-option input:checked + label i {

    color: #ffffff;

}


.login-option label:hover {

    color: #ea580c;

    background: #fff7ed;

    border-color: #fdba74;

}


/* =========================================================
   LOGIN BUTTON
========================================================= */

.login-submit {

    width: 100%;

    height: 42px;

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    margin: 0 0 8px;

    padding: 0 15px;

    color: #ffffff !important;

    background: #f97316 !important;

    background-image: none !important;

    border: none !important;

    border-radius: 8px !important;

    font-size: 11px;

    font-weight: 700;

    line-height: 42px;

    text-shadow: none !important;

    box-shadow: none !important;

    cursor: pointer;

}


.login-submit:hover {

    color: #ffffff !important;

    background: #ea580c !important;

}


/* =========================================================
   REGISTER
========================================================= */

.student-register {

    width: 100%;

    height: 38px;

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    margin: 0 !important;

    padding: 0 12px;

    color: #2563eb !important;

    background: #eff6ff !important;

    border: 1px solid #dbeafe !important;

    border-radius: 8px !important;

    font-size: 10px;

    font-weight: 700;

    line-height: 36px;

    text-decoration: none !important;

    box-sizing: border-box;

}


.student-register:hover {

    color: #1d4ed8 !important;

    background: #dbeafe !important;

}


/* =========================================================
   SECURITY NOTE
========================================================= */

.login-security-note {

    margin-top: 17px;

    padding-top: 13px;

    border-top: 1px solid #e5e7eb;

    color: #98a2b3;

    font-size: 9px;

    line-height: 1.5;

    text-align: center;

}


.login-security-note i {

    margin-right: 4px;

    color: #64748b;

}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 850px) {

    .login-page {

        align-items: flex-start;

        padding-top: 25px;

        padding-bottom: 25px;

    }


    .login-layout {

        max-width: 465px;

        grid-template-columns: 1fr;

    }


    .login-brand-panel {

        min-height: auto;

        padding: 30px 34px;

    }


    .login-form-panel {

        padding: 32px;

    }

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 520px) {

    .login-page {

        padding: 15px 10px;

    }


    .login-layout {

        border-radius: 14px;

    }


    .login-brand-panel {

        padding: 25px 20px;

    }


    .login-logo {

        width: 115px;

        height: 72px;

        margin-bottom: 17px;

    }


    .login-logo img {

        width: 98px !important;

        max-width: 98px !important;

        max-height: 57px !important;

    }


    .login-brand-title {

        font-size: 22px;

    }


    .login-brand-description {

        font-size: 10px;

    }


    .login-features {

        margin-top: 18px;

        gap: 8px;

    }


    .login-feature {

        min-height: 45px;

        padding: 7px 9px;

    }


    .login-feature-icon {

        width: 29px;

        height: 29px;

        min-width: 29px;

        flex-basis: 29px;

    }


    .login-feature-title {

        font-size: 9px;

    }


    .login-feature-description {

        font-size: 8px;

    }


    .login-form-panel {

        padding: 25px 20px;

    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 380px) {

    .login-options {

        grid-template-columns: 1fr;

    }


    .login-form-panel {

        padding: 22px 17px;

    }


    .login-brand-panel {

        padding: 23px 17px;

    }

}

</style>


</head>


<body>


<div class="login-page">


    <!-- =====================================================
         LOGIN LAYOUT
    ====================================================== -->

    <div class="login-layout">


        <!-- =================================================
             LEFT BRAND PANEL
        ================================================== -->

        <section class="login-brand-panel">


            <div class="brand-content">


                <!-- LOGO -->

                <div class="login-logo">


                    <img
                        src="LMS/uiu_logo.png"
                        alt="UIU Central Library"
                    >


                </div>



                <!-- LABEL -->

                <div class="login-brand-label">

                    <i class="icon-book"></i>

                    UIU Central Library

                </div>



                <!-- TITLE -->

                <h1 class="login-brand-title">

                    Welcome to the

                    <span>
                        Library System
                    </span>

                </h1>



                <!-- DESCRIPTION -->

                <p class="login-brand-description">

                    Access the United International University
                    Central Library system to manage your library
                    account, books, requests and resources.

                </p>



                <!-- =================================================
                     FEATURE CARDS
                ================================================== -->

                <ul class="login-features">


                    <!-- FEATURE 1 -->

                    <li class="login-feature">


                        <span class="login-feature-icon">

                            <i class="icon-search"></i>

                        </span>


                        <div class="login-feature-content">


                            <span class="login-feature-title">

                                Explore Library Resources

                            </span>


                            <span class="login-feature-description">

                                Search books, journals and other
                                library materials.

                            </span>


                        </div>


                    </li>



                    <!-- FEATURE 2 -->

                    <li class="login-feature">


                        <span class="login-feature-icon">

                            <i class="icon-book"></i>

                        </span>


                        <div class="login-feature-content">


                            <span class="login-feature-title">

                                Manage Your Borrowing

                            </span>


                            <span class="login-feature-description">

                                Track borrowed books and manage
                                your requests.

                            </span>


                        </div>


                    </li>



                    <!-- FEATURE 3 -->

                    <li class="login-feature">


                        <span class="login-feature-icon">

                            <i class="icon-user"></i>

                        </span>


                        <div class="login-feature-content">


                            <span class="login-feature-title">

                                Manage Your Account

                            </span>


                            <span class="login-feature-description">

                                Keep track of your library account
                                and activities.

                            </span>


                        </div>


                    </li>


                </ul>


            </div>


        </section>



        <!-- =================================================
             RIGHT LOGIN FORM
        ================================================== -->

        <section class="login-form-panel">


            <div class="login-form-header">


                <h2>

                    Sign In

                </h2>


                <p>

                    Enter your credentials to continue.

                </p>


            </div>



            <!-- ERROR -->

            <?php if ($error != '') { ?>


                <div class="login-error">


                    <strong>

                        Login failed

                    </strong>


                    <br>


                    <?php

                    echo htmlspecialchars(
                        $error
                    );

                    ?>


                </div>


            <?php } ?>



            <!-- FORM -->

            <form
                method="POST"
                autocomplete="off"
            >


                <!-- USERNAME -->

                <div class="login-field">


                    <label>

                        Username

                    </label>


                    <input
                        type="text"
                        name="username"
                        required
                        autocomplete="username"
                        placeholder="Enter your username"
                        class="login-box-input"
                    >


                </div>



                <!-- PASSWORD -->

                <div class="login-field">


                    <label>

                        Password

                    </label>


                    <input
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Enter your password"
                        class="login-box-input"
                    >


                </div>



                <!-- LOGIN TYPE -->

                <div class="login-type">


                    <div class="login-type-title">

                        Login As

                    </div>


                    <div class="login-options">


                        <!-- STUDENT -->

                        <div class="login-option">


                            <input
                                type="radio"
                                name="login_type"
                                value="student"
                                id="login_student"
                                required
                            >


                            <label
                                for="login_student"
                            >

                                <i class="icon-user"></i>

                                Student

                            </label>


                        </div>



                        <!-- LIBRARIAN -->

                        <div class="login-option">


                            <input
                                type="radio"
                                name="login_type"
                                value="librarian"
                                id="login_librarian"
                            >


                            <label
                                for="login_librarian"
                            >

                                <i class="icon-briefcase"></i>

                                Librarian

                            </label>


                        </div>


                    </div>


                </div>



                <!-- LOGIN BUTTON -->

                <button
                    type="submit"
                    name="login"
                    class="login-submit"
                >

                    <i class="icon-signin"></i>

                    Sign In

                </button>



                <!-- REGISTER -->

                <a
                    href="student/register.php"
                    class="student-register"
                >

                    <i class="icon-user"></i>

                    Create Student Account

                </a>


            </form>



            <!-- SECURITY -->

            <div class="login-security-note">

                <i class="icon-lock"></i>

                Secure access to the UIU Central Library system.

            </div>


        </section>


    </div>


</div>


</body>

</html>