<?php

session_start();

include('../librarian/dbcon.php');

$message = '';
$error = '';


/* =========================================================
   STUDENT REGISTRATION
========================================================= */

if (isset($_POST['register'])) {

    $firstname =
        trim($_POST['firstname']);

    $lastname =
        trim($_POST['lastname']);

    $gender =
        trim($_POST['gender']);

    $address =
        trim($_POST['address']);

    $contact =
        trim($_POST['contact']);

    $year_level =
        trim($_POST['year_level']);

    $username =
        trim($_POST['username']);

    $password =
        $_POST['password'];

    $confirm_password =
        $_POST['confirm_password'];


    /* =====================================================
       VALIDATION
    ====================================================== */

    if (
        $firstname == '' ||
        $lastname == '' ||
        $gender == '' ||
        $address == '' ||
        $contact == '' ||
        $year_level == '' ||
        $username == '' ||
        $password == '' ||
        $confirm_password == ''
    ) {

        $error =
            "All fields are required.";

    }

    elseif (
        $password !== $confirm_password
    ) {

        $error =
            "Passwords do not match.";

    }

    elseif (
        strlen($password) < 4
    ) {

        $error =
            "Password must contain at least 4 characters.";

    }

    else {

        $firstname_safe =
            mysqli_real_escape_string(
                $conn,
                $firstname
            );

        $lastname_safe =
            mysqli_real_escape_string(
                $conn,
                $lastname
            );

        $gender_safe =
            mysqli_real_escape_string(
                $conn,
                $gender
            );

        $address_safe =
            mysqli_real_escape_string(
                $conn,
                $address
            );

        $contact_safe =
            mysqli_real_escape_string(
                $conn,
                $contact
            );

        $year_level_safe =
            mysqli_real_escape_string(
                $conn,
                $year_level
            );

        $username_safe =
            mysqli_real_escape_string(
                $conn,
                $username
            );


        /* =================================================
           CHECK USERNAME
        ================================================== */

        $username_check =
            mysqli_query(
                $conn,
                "SELECT user_id
                 FROM users
                 WHERE username = '$username_safe'
                 LIMIT 1"
            );


        if (!$username_check) {

            $error =
                "Username check failed: " .
                mysqli_error($conn);

        }

        elseif (
            mysqli_num_rows(
                $username_check
            ) > 0
        ) {

            $error =
                "This username already exists. Please choose another.";

        }

        else {

            $student_username_check =
                mysqli_query(
                    $conn,
                    "SELECT student_account_id
                     FROM student_accounts
                     WHERE username = '$username_safe'
                     LIMIT 1"
                );


            if (
                $student_username_check &&
                mysqli_num_rows(
                    $student_username_check
                ) > 0
            ) {

                $error =
                    "This username already exists. Please choose another.";

            }

            else {

                /* =================================================
                   TRANSACTION
                ================================================== */

                mysqli_begin_transaction($conn);


                try {

                    /* =================================================
                       CREATE MEMBER
                    ================================================== */

                    $member_insert =
                        mysqli_query(
                            $conn,
                            "INSERT INTO member
                            (
                                firstname,
                                lastname,
                                gender,
                                address,
                                contact,
                                type_id,
                                year_level,
                                status
                            )
                            VALUES
                            (
                                '$firstname_safe',
                                '$lastname_safe',
                                '$gender_safe',
                                '$address_safe',
                                '$contact_safe',
                                22,
                                '$year_level_safe',
                                'active'
                            )"
                        );


                    if (!$member_insert) {

                        throw new Exception(
                            "Member creation failed: " .
                            mysqli_error($conn)
                        );

                    }


                    $new_member_id =
                        mysqli_insert_id($conn);


                    if (!$new_member_id) {

                        throw new Exception(
                            "Could not create Member ID."
                        );

                    }


                    /* =================================================
                       PASSWORD
                    ================================================== */

                    $hashed_password =
                        password_hash(
                            $password,
                            PASSWORD_DEFAULT
                        );


                    /* =================================================
                       CREATE STUDENT ACCOUNT
                    ================================================== */

                    $account_insert =
                        mysqli_query(
                            $conn,
                            "INSERT INTO student_accounts
                            (
                                member_id,
                                username,
                                password
                            )
                            VALUES
                            (
                                '$new_member_id',
                                '$username_safe',
                                '$hashed_password'
                            )"
                        );


                    if (!$account_insert) {

                        throw new Exception(
                            "Student account creation failed: " .
                            mysqli_error($conn)
                        );

                    }


                    mysqli_commit($conn);


                    $message =
                        "Registration successful! Your Library Member ID is " .
                        $new_member_id .
                        ". You can now login.";


                    $_POST = array();

                }

                catch (Exception $e) {

                    mysqli_rollback($conn);

                    $error =
                        $e->getMessage();

                }

            }

        }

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
        Student Registration | UIU Central Library
    </title>


    <link
        href="../css/bootstrap.css"
        rel="stylesheet"
    >

    <link
        href="../css/bootstrap-responsive.css"
        rel="stylesheet"
    >

    <link
        href="../css/style.css"
        rel="stylesheet"
    >


<style>

/* =========================================================
   UIU STUDENT REGISTRATION
   CLEAN MODERN PROFESSIONAL DESIGN
========================================================= */

html,
body {

    margin: 0 !important;

    padding: 0 !important;

    width: 100% !important;

    min-height: 100%;

}


*,
*::before,
*::after {

    box-sizing: border-box;

}


body {

    min-height: 100vh;

    padding: 30px 18px !important;

    background:
        linear-gradient(
            135deg,
            #f1f5f9 0%,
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

    overflow-x: hidden;

}


/* =========================================================
   PAGE
========================================================= */

.registration-page {

    width: 100%;

    min-height: calc(100vh - 60px);

    display: flex;

    align-items: flex-start;

    justify-content: center;

}


/* =========================================================
   MAIN CARD
========================================================= */

.registration-card {

    width: 100%;

    max-width: 880px;

    margin: 10px auto 30px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 16px;

    box-shadow:
        0 14px 40px
        rgba(15,23,42,.08);

    overflow: hidden;

}


/* =========================================================
   HEADER
========================================================= */

.registration-header {

    position: relative;

    overflow: hidden;

    padding: 25px 32px;

    background:
        linear-gradient(
            135deg,
            #101828 0%,
            #172033 70%,
            #1e293b 100%
        );

}


.registration-header::before {

    content: "";

    position: absolute;

    left: 0;

    top: 0;

    bottom: 0;

    width: 6px;

    background: #f97316;

}


.registration-header::after {

    content: "";

    position: absolute;

    width: 180px;

    height: 180px;

    right: -75px;

    top: -85px;

    border-radius: 50%;

    background:
        rgba(249,115,22,.10);

}


.registration-header-content {

    position: relative;

    z-index: 2;

    display: flex;

    align-items: center;

    gap: 16px;

}


/* =========================================================
   LOGO
========================================================= */

.registration-logo {

    width: 96px;

    height: 66px;

    flex: 0 0 96px;

    display: flex;

    align-items: center;

    justify-content: center;

    padding: 7px 10px;

    background: #ffffff;

    border-radius: 9px;

    box-shadow:
        0 5px 15px
        rgba(0,0,0,.14);

}


.registration-logo img {

    display: block !important;

    width: 78px !important;

    max-width: 78px !important;

    height: auto !important;

    max-height: 52px !important;

    object-fit: contain !important;

    margin: 0 auto !important;

}


/* =========================================================
   HEADER TEXT
========================================================= */

.registration-header-text {

    min-width: 0;

}


.registration-header-text h1 {

    margin: 0 0 4px;

    color: #ffffff;

    font-size: 25px;

    font-weight: 750;

    line-height: 1.3;

}


.registration-header-text p {

    margin: 0;

    color: #cbd5e1;

    font-size: 12px;

    line-height: 1.6;

}


/* =========================================================
   FORM AREA
========================================================= */

.registration-body {

    padding: 29px 32px 31px;

}


/* =========================================================
   ALERT
========================================================= */

.registration-alert {

    margin-bottom: 20px;

    padding: 13px 15px;

    border-radius: 8px;

    font-size: 12px;

    line-height: 1.55;

}


.registration-error {

    color: #991b1b;

    background: #fef2f2;

    border: 1px solid #fecaca;

}


.registration-success {

    color: #166534;

    background: #f0fdf4;

    border: 1px solid #bbf7d0;

}


.registration-success-title {

    margin-bottom: 7px;

    font-weight: 700;

}


.registration-member-id {

    margin: 8px 0 13px;

    color: #166534;

    font-size: 13px;

    font-weight: 700;

}


/* =========================================================
   SECTION
========================================================= */

.registration-section {

    margin-bottom: 24px;

}


.registration-section:last-of-type {

    margin-bottom: 0;

}


.registration-section-heading {

    display: flex;

    align-items: center;

    gap: 8px;

    margin-bottom: 15px;

    padding-bottom: 9px;

    border-bottom: 1px solid #e5e7eb;

    color: #182230;

    font-size: 16px;

    font-weight: 700;

}


.registration-section-heading i {

    color: #f97316;

    font-size: 16px;

}


/* =========================================================
   FORM GRID
========================================================= */

.registration-grid {

    display: grid;

    grid-template-columns:
        repeat(2, minmax(0,1fr));

    gap: 16px;

}


.registration-field {

    min-width: 0;

}


.registration-field.full {

    grid-column: 1 / -1;

}


/* =========================================================
   LABEL
========================================================= */

.registration-field label {

    display: block;

    margin: 0 0 6px;

    color: #344054;

    font-size: 11px;

    font-weight: 700;

}


/* =========================================================
   INPUT / SELECT / TEXTAREA
========================================================= */

.registration-field input,
.registration-field select,
.registration-field textarea {

    width: 100% !important;

    min-height: 44px;

    margin: 0 !important;

    padding: 9px 12px !important;

    color: #182230 !important;

    background: #ffffff !important;

    border: 1px solid #cbd5e1 !important;

    border-radius: 8px !important;

    font-family: inherit !important;

    font-size: 12px !important;

    line-height: 1.45 !important;

    box-shadow: none !important;

    outline: none !important;

    transition:
        border-color .18s ease,
        box-shadow .18s ease,
        background .18s ease;

}


.registration-field textarea {

    min-height: 88px;

    resize: vertical;

}


.registration-field input:hover,
.registration-field select:hover,
.registration-field textarea:hover {

    border-color: #94a3b8 !important;

}


.registration-field input:focus,
.registration-field select:focus,
.registration-field textarea:focus {

    background: #ffffff !important;

    border-color: #f97316 !important;

    box-shadow:
        0 0 0 3px
        rgba(249,115,22,.10) !important;

}


/* =========================================================
   LOGIN AREA
========================================================= */

.registration-login-area {

    padding: 19px;

    background: #f8fafc;

    border: 1px solid #e2e8f0;

    border-radius: 10px;

}


/* =========================================================
   ACTIONS
========================================================= */

.registration-actions {

    display: flex;

    align-items: center;

    gap: 9px;

    margin-top: 25px;

    padding-top: 20px;

    border-top: 1px solid #e5e7eb;

}


/* =========================================================
   PRIMARY
========================================================= */

.registration-primary {

    min-height: 43px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    padding: 0 17px;

    color: #ffffff !important;

    background: #f97316 !important;

    border: none !important;

    border-radius: 8px !important;

    font-size: 11px;

    font-weight: 700;

    line-height: 43px;

    text-decoration: none !important;

    text-shadow: none !important;

    box-shadow:
        0 4px 12px
        rgba(249,115,22,.18);

    cursor: pointer;

}


.registration-primary:hover {

    color: #ffffff !important;

    background: #ea580c !important;

}


/* =========================================================
   SECONDARY
========================================================= */

.registration-secondary {

    min-height: 43px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    padding: 0 16px;

    color: #475569 !important;

    background: #ffffff !important;

    border: 1px solid #cbd5e1 !important;

    border-radius: 8px !important;

    font-size: 11px;

    font-weight: 600;

    line-height: 41px;

    text-decoration: none !important;

}


.registration-secondary:hover {

    color: #182230 !important;

    background: #f8fafc !important;

    border-color: #94a3b8 !important;

}


/* =========================================================
   BLUE LOGIN
========================================================= */

.registration-login-button {

    min-height: 43px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    padding: 0 16px;

    color: #2563eb !important;

    background: #eff6ff !important;

    border: 1px solid #dbeafe !important;

    border-radius: 8px !important;

    font-size: 11px;

    font-weight: 700;

    line-height: 41px;

    text-decoration: none !important;

}


.registration-login-button:hover {

    color: #1d4ed8 !important;

    background: #dbeafe !important;

}


/* =========================================================
   NOTE
========================================================= */

.registration-note {

    margin-top: 16px;

    color: #98a2b3;

    font-size: 9px;

    line-height: 1.5;

    text-align: center;

}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 800px) {

    .registration-card {

        max-width: 700px;

    }


    .registration-header {

        padding: 23px 26px;

    }


    .registration-body {

        padding: 26px;

    }

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 600px) {

    body {

        padding: 15px 10px !important;

    }


    .registration-page {

        min-height: auto;

    }


    .registration-card {

        margin-top: 0;

        border-radius: 13px;

    }


    .registration-header {

        padding: 21px 18px;

    }


    .registration-header-content {

        gap: 12px;

    }


    .registration-logo {

        width: 82px;

        height: 57px;

        flex-basis: 82px;

    }


    .registration-logo img {

        width: 67px !important;

        max-width: 67px !important;

        max-height: 45px !important;

    }


    .registration-header-text h1 {

        font-size: 20px;

    }


    .registration-header-text p {

        font-size: 10px;

    }


    .registration-body {

        padding: 22px 18px 24px;

    }


    .registration-grid {

        grid-template-columns: 1fr;

        gap: 13px;

    }


    .registration-field.full {

        grid-column: auto;

    }


    .registration-actions {

        flex-direction: column;

        align-items: stretch;

    }


    .registration-primary,
    .registration-secondary,
    .registration-login-button {

        width: 100%;

    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 380px) {

    .registration-header-content {

        align-items: flex-start;

    }


    .registration-logo {

        width: 72px;

        height: 51px;

        flex-basis: 72px;

    }


    .registration-logo img {

        width: 59px !important;

        max-width: 59px !important;

        max-height: 39px !important;

    }


    .registration-header-text h1 {

        font-size: 18px;

    }


    .registration-body {

        padding: 20px 15px 22px;

    }

}


/* =========================================================
   PRINT
========================================================= */

@media print {

    body {

        padding: 0 !important;

        background: #ffffff !important;

    }


    .registration-card {

        width: 100% !important;

        max-width: none !important;

        margin: 0 !important;

        border: 1px solid #dddddd !important;

        box-shadow: none !important;

    }

}

</style>


</head>


<body>


<div class="registration-page">


    <section class="registration-card">


        <!-- =================================================
             HEADER
        ================================================== -->

        <header class="registration-header">


            <div class="registration-header-content">


                <div class="registration-logo">


                    <img
                        src="../LMS/uiu_logo.png"
                        alt="UIU Central Library"
                    >


                </div>


                <div class="registration-header-text">


                    <h1>

                        Student Registration

                    </h1>


                    <p>

                        Create your account for the
                        UIU Central Library Student Portal.

                    </p>


                </div>


            </div>


        </header>



        <!-- =================================================
             BODY
        ================================================== -->

        <div class="registration-body">


            <!-- =================================================
                 SUCCESS MESSAGE
            ================================================== -->

            <?php

            if ($message != '') {

            ?>


                <div
                    class="
                        registration-alert
                        registration-success
                    "
                >


                    <div
                        class="
                            registration-success-title
                        "
                    >

                        <i class="icon-ok-sign"></i>

                        Registration Successful

                    </div>


                    <div
                        class="
                            registration-member-id
                        "
                    >

                        <?php

                        echo htmlspecialchars(
                            $message
                        );

                        ?>

                    </div>


                    <a
                        href="../login1.php"
                        class="
                            registration-login-button
                        "
                    >

                        <i class="icon-signin"></i>

                        Login Now

                    </a>


                </div>


            <?php

            }

            ?>



            <!-- =================================================
                 ERROR MESSAGE
            ================================================== -->

            <?php

            if ($error != '') {

            ?>


                <div
                    class="
                        registration-alert
                        registration-error
                    "
                >

                    <strong>

                        <i class="icon-warning-sign"></i>

                        Registration Error

                    </strong>


                    <br>


                    <?php

                    echo htmlspecialchars(
                        $error
                    );

                    ?>

                </div>


            <?php

            }

            ?>



            <?php

            if ($message == '') {

            ?>


            <form
                method="POST"
                action=""
                autocomplete="off"
            >


                <!-- =================================================
                     PERSONAL INFORMATION
                ================================================== -->

                <section
                    class="
                        registration-section
                    "
                >


                    <div
                        class="
                            registration-section-heading
                        "
                    >

                        <i class="icon-user"></i>

                        Personal Information

                    </div>


                    <div
                        class="
                            registration-grid
                        "
                    >


                        <!-- FIRST NAME -->

                        <div
                            class="
                                registration-field
                            "
                        >

                            <label>

                                First Name

                            </label>


                            <input
                                type="text"
                                name="firstname"
                                placeholder="Enter first name"
                                required
                                value="<?php

                                echo isset(
                                    $_POST['firstname']
                                )
                                    ? htmlspecialchars(
                                        $_POST['firstname']
                                    )
                                    : '';

                                ?>"
                            >

                        </div>



                        <!-- LAST NAME -->

                        <div
                            class="
                                registration-field
                            "
                        >

                            <label>

                                Last Name

                            </label>


                            <input
                                type="text"
                                name="lastname"
                                placeholder="Enter last name"
                                required
                                value="<?php

                                echo isset(
                                    $_POST['lastname']
                                )
                                    ? htmlspecialchars(
                                        $_POST['lastname']
                                    )
                                    : '';

                                ?>"
                            >

                        </div>



                        <!-- GENDER -->

                        <div
                            class="
                                registration-field
                            "
                        >

                            <label>

                                Gender

                            </label>


                            <select
                                name="gender"
                                required
                            >

                                <option value="">

                                    Select Gender

                                </option>


                                <option value="Male">

                                    Male

                                </option>


                                <option value="Female">

                                    Female

                                </option>


                                <option value="Other">

                                    Other

                                </option>


                            </select>

                        </div>



                        <!-- YEAR LEVEL -->

                        <div
                            class="
                                registration-field
                            "
                        >

                            <label>

                                Year Level

                            </label>


                            <select
                                name="year_level"
                                required
                            >

                                <option value="">

                                    Select Year Level

                                </option>


                                <option value="1st Year">

                                    1st Year

                                </option>


                                <option value="2nd Year">

                                    2nd Year

                                </option>


                                <option value="3rd Year">

                                    3rd Year

                                </option>


                                <option value="4th Year">

                                    4th Year

                                </option>


                                <option value="5th Year">

                                    5th Year

                                </option>


                            </select>

                        </div>



                        <!-- ADDRESS -->

                        <div
                            class="
                                registration-field
                                full
                            "
                        >

                            <label>

                                Address

                            </label>


                            <textarea
                                name="address"
                                placeholder="Enter your address"
                                required
                            ><?php

                            echo isset(
                                $_POST['address']
                            )
                                ? htmlspecialchars(
                                    $_POST['address']
                                )
                                : '';

                            ?></textarea>

                        </div>



                        <!-- CONTACT -->

                        <div
                            class="
                                registration-field
                            "
                        >

                            <label>

                                Contact Number

                            </label>


                            <input
                                type="text"
                                name="contact"
                                placeholder="Enter contact number"
                                required
                                value="<?php

                                echo isset(
                                    $_POST['contact']
                                )
                                    ? htmlspecialchars(
                                        $_POST['contact']
                                    )
                                    : '';

                                ?>"
                            >

                        </div>


                    </div>


                </section>



                <!-- =================================================
                     ACCOUNT INFORMATION
                ================================================== -->

                <section
                    class="
                        registration-section
                        registration-login-area
                    "
                >


                    <div
                        class="
                            registration-section-heading
                        "
                    >

                        <i class="icon-lock"></i>

                        Login Information

                    </div>


                    <div
                        class="
                            registration-grid
                        "
                    >


                        <!-- USERNAME -->

                        <div
                            class="
                                registration-field
                                full
                            "
                        >

                            <label>

                                Username

                            </label>


                            <input
                                type="text"
                                name="username"
                                placeholder="Create a username"
                                required
                                autocomplete="username"
                                value="<?php

                                echo isset(
                                    $_POST['username']
                                )
                                    ? htmlspecialchars(
                                        $_POST['username']
                                    )
                                    : '';

                                ?>"
                            >

                        </div>



                        <!-- PASSWORD -->

                        <div
                            class="
                                registration-field
                            "
                        >

                            <label>

                                Password

                            </label>


                            <input
                                type="password"
                                name="password"
                                placeholder="Create a password"
                                required
                                autocomplete="new-password"
                            >

                        </div>



                        <!-- CONFIRM -->

                        <div
                            class="
                                registration-field
                            "
                        >

                            <label>

                                Confirm Password

                            </label>


                            <input
                                type="password"
                                name="confirm_password"
                                placeholder="Confirm your password"
                                required
                                autocomplete="new-password"
                            >

                        </div>


                    </div>


                </section>



                <!-- =================================================
                     ACTIONS
                ================================================== -->

                <div
                    class="
                        registration-actions
                    "
                >


                    <button
                        type="submit"
                        name="register"
                        class="
                            registration-primary
                        "
                    >

                        <i class="icon-user"></i>

                        Create Student Account

                    </button>


                    <a
                        href="../login1.php"
                        class="
                            registration-login-button
                        "
                    >

                        <i class="icon-signin"></i>

                        Login

                    </a>


                    <a
                        href="../index.php"
                        class="
                            registration-secondary
                        "
                    >

                        <i class="icon-home"></i>

                        Home

                    </a>


                </div>


                <!-- =================================================
                     NOTE
                ================================================== -->

                <div
                    class="
                        registration-note
                    "
                >

                    <i class="icon-lock"></i>

                    Your password will be securely stored
                    and used to access your library account.

                </div>


            </form>


            <?php

            }

            ?>


        </div>


    </section>


</div>


</body>

</html>