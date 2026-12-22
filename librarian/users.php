<?php

include('header.php');
include('session.php');
include('navbar_user.php');

?>

<style>

/* =========================================================
   UIU LIBRARY - USER MANAGEMENT
   LEFT SIDEBAR COMPATIBLE
   ========================================================= */

html,
body {

    margin: 0 !important;

    padding: 0 !important;

    width: 100%;

    max-width: 100%;

}


body {

    margin-left: 240px !important;

    width: calc(100% - 240px) !important;

    max-width: calc(100% - 240px) !important;

    background: #f4f7fb !important;

    color: #172033;

    font-family:
        -apple-system,
        BlinkMacSystemFont,
        "Segoe UI",
        Roboto,
        Arial,
        sans-serif;

    overflow-x: hidden !important;

}


/* =========================================================
   MAIN PAGE
========================================================= */

.user-management-page {

    width: calc(100% - 40px);

    max-width: 1250px;

    margin: 25px auto 50px;

    padding: 0;

}


/* =========================================================
   PAGE HEADER
========================================================= */

.user-page-header {

    position: relative;

    overflow: hidden;

    width: 100%;

    margin-bottom: 17px;

    padding: 23px 28px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 16px;

    box-shadow:
        0 7px 24px
        rgba(15, 23, 42, 0.055);

}


.user-page-header::before {

    content: "";

    position: absolute;

    top: 0;

    left: 0;

    bottom: 0;

    width: 6px;

    background: #2563eb;

}


.user-page-header::after {

    content: "";

    position: absolute;

    width: 170px;

    height: 170px;

    top: -80px;

    right: -65px;

    border-radius: 50%;

    background: #eff6ff;

    pointer-events: none;

}


/* =========================================================
   HEADER CONTENT
========================================================= */

.user-header-content {

    position: relative;

    z-index: 2;

}


.user-page-title {

    margin: 0 0 6px;

    color: #182230;

    font-size: 27px;

    font-weight: 750;

    line-height: 1.25;

    letter-spacing: -0.5px;

}


.user-page-title i {

    color: #2563eb;

    margin-right: 8px;

}


.user-page-subtitle {

    margin: 0;

    color: #667085;

    font-size: 13px;

    line-height: 1.6;

}


/* =========================================================
   ACTION BAR
========================================================= */

.user-action-bar {

    width: 100%;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;

    margin-bottom: 16px;

    padding: 14px 17px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 11px;

    box-shadow:
        0 5px 18px
        rgba(15, 23, 42, 0.045);

}


.user-action-description {

    min-width: 0;

    color: #667085;

    font-size: 12px;

    line-height: 1.5;

}


.user-action-description strong {

    color: #182230;

}


/* =========================================================
   ADD USER BUTTON
========================================================= */

.add-user-button {

    flex: 0 0 auto;

    min-height: 37px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    padding: 0 14px;

    color: #ffffff !important;

    background: #2563eb !important;

    border: none !important;

    border-radius: 8px !important;

    font-size: 11px;

    font-weight: 700;

    line-height: 37px;

    text-decoration: none !important;

    text-shadow: none !important;

    box-shadow: none !important;

    transition:
        background .18s ease,
        transform .18s ease;

}


.add-user-button:hover {

    color: #ffffff !important;

    background: #1d4ed8 !important;

    transform: translateY(-1px);

    text-decoration: none !important;

}


/* =========================================================
   TABLE CARD
========================================================= */

.users-table-card {

    width: 100%;

    max-width: 100%;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 14px;

    box-shadow:
        0 7px 22px
        rgba(15, 23, 42, 0.05);

    overflow: hidden;

}


/* =========================================================
   TABLE HEADING
========================================================= */

.users-table-heading {

    display: flex;

    align-items: center;

    gap: 9px;

    padding: 13px 16px;

    color: #182230;

    background: #f8fafc;

    border-bottom: 1px solid #e2e8f0;

    font-size: 13px;

    font-weight: 700;

}


.users-table-heading i {

    color: #2563eb;

    font-size: 15px;

}


/* =========================================================
   TABLE WRAPPER
========================================================= */

.users-table-wrapper {

    width: 100%;

    max-width: 100%;

    overflow-x: auto !important;

    overflow-y: hidden;

}


/* =========================================================
   USERS TABLE
========================================================= */

.users-table {

    width: 100% !important;

    max-width: 100% !important;

    min-width: 0 !important;

    margin: 0 !important;

    table-layout: fixed !important;

    border-collapse: collapse !important;

    background: #ffffff;

}


/* =========================================================
   TABLE HEADER
========================================================= */

.users-table thead th {

    height: 46px;

    padding: 0 9px !important;

    color: #ffffff !important;

    background: #101828 !important;

    border: none !important;

    border-right: 1px solid #263449 !important;

    font-size: 10px !important;

    font-weight: 700 !important;

    line-height: 1.2;

    text-align: center;

    vertical-align: middle;

    white-space: normal !important;

    word-break: break-word;

}


.users-table thead th:last-child {

    border-right: none !important;

}


/* =========================================================
   TABLE BODY
========================================================= */

.users-table tbody td {

    min-height: 58px;

    padding: 11px 9px !important;

    color: #334155;

    background: #ffffff;

    border-top: 1px solid #e5e7eb !important;

    border-right: 1px solid #e5e7eb !important;

    font-size: 11px !important;

    line-height: 1.45;

    text-align: center;

    vertical-align: middle;

    white-space: normal !important;

    word-break: break-word;

    overflow-wrap: anywhere;

}


.users-table tbody td:last-child {

    border-right: none !important;

}


.users-table tbody tr:hover td {

    background: #f8fbff !important;

}


/* =========================================================
   USERNAME
========================================================= */

.username-cell {

    color: #2563eb !important;

    font-size: 11px;

    font-weight: 700;

}


/* =========================================================
   MASKED PASSWORD
========================================================= */

.password-cell {

    color: #64748b;

    font-size: 11px;

    font-weight: 600;

}


/*
   Password is intentionally hidden instead of displaying
   the actual stored value.
*/

.password-hidden {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-width: 82px;

    height: 28px;

    padding: 0 10px;

    color: #64748b;

    background: #f1f5f9;

    border: 1px solid #e2e8f0;

    border-radius: 7px;

    font-size: 13px;

    font-weight: 700;

    letter-spacing: 2px;

    line-height: 1;

}


/* =========================================================
   NAME
========================================================= */

.name-cell {

    color: #475569;

    font-size: 11px;

}


/* =========================================================
   ACTION COLUMN
========================================================= */

.user-actions-cell {

    width: 100%;

    text-align: center !important;

    white-space: normal !important;

}


/* =========================================================
   ACTION BUTTONS
========================================================= */

.user-action-button {

    width: 30px !important;

    height: 30px !important;

    display: inline-flex !important;

    align-items: center !important;

    justify-content: center !important;

    margin: 2px !important;

    padding: 0 !important;

    border: none !important;

    border-radius: 7px !important;

    font-size: 11px !important;

    line-height: 30px !important;

    text-decoration: none !important;

    text-shadow: none !important;

    box-shadow: none !important;

    transition:
        background .18s ease,
        transform .18s ease;

}


.user-action-button:hover {

    transform: translateY(-1px);

}


/* Edit */

.user-edit-button {

    color: #ffffff !important;

    background: #f97316 !important;

}


.user-edit-button:hover {

    color: #ffffff !important;

    background: #ea580c !important;

}


/* Delete */

.user-delete-button {

    color: #ffffff !important;

    background: #dc2626 !important;

}


.user-delete-button:hover {

    color: #ffffff !important;

    background: #b91c1c !important;

}


/* =========================================================
   COLUMN WIDTHS
   TOTAL = 100%
========================================================= */

.users-table th:nth-child(1),
.users-table td:nth-child(1) {

    width: 20%;

}


.users-table th:nth-child(2),
.users-table td:nth-child(2) {

    width: 18%;

}


.users-table th:nth-child(3),
.users-table td:nth-child(3) {

    width: 22%;

}


.users-table th:nth-child(4),
.users-table td:nth-child(4) {

    width: 22%;

}


.users-table th:nth-child(5),
.users-table td:nth-child(5) {

    width: 18%;

}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 1100px) {

    body {

        margin-left: 220px !important;

        width: calc(100% - 220px) !important;

        max-width: calc(100% - 220px) !important;

    }


    .user-management-page {

        width: calc(100% - 28px);

    }


    .user-page-title {

        font-size: 23px;

    }


    .users-table thead th {

        font-size: 9px !important;

    }


    .users-table tbody td {

        font-size: 10px !important;

        padding-left: 7px !important;

        padding-right: 7px !important;

    }


    .password-hidden {

        min-width: 68px;

        height: 26px;

        font-size: 11px;

    }

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 767px) {

    body {

        margin-left: 0 !important;

        width: 100% !important;

        max-width: 100% !important;

        padding-top: 60px !important;

    }


    .user-management-page {

        width: 92%;

        margin: 18px auto 45px;

    }


    .user-page-header {

        padding: 21px 18px;

    }


    .user-page-title {

        font-size: 21px;

    }


    .user-page-subtitle {

        font-size: 12px;

    }


    .user-action-bar {

        display: block;

        padding: 13px;

    }


    .user-action-description {

        margin-bottom: 11px;

    }


    .add-user-button {

        width: 100%;

    }


    .users-table {

        min-width: 680px !important;

    }


    .users-table-wrapper {

        overflow-x: auto !important;

    }


    .password-hidden {

        min-width: 72px;

        height: 27px;

    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 480px) {

    .user-management-page {

        width: 94%;

    }


    .user-page-title {

        font-size: 20px;

    }

}


/* =========================================================
   PRINT
========================================================= */

@media print {

    .uiu-sidebar,
    .uiu-sidebar-toggle,
    .uiu-sidebar-overlay,
    .user-action-bar {

        display: none !important;

    }


    body {

        margin-left: 0 !important;

        width: 100% !important;

        max-width: 100% !important;

        padding: 0 !important;

        background: #ffffff !important;

    }


    .user-management-page {

        width: 100% !important;

        max-width: none !important;

        margin: 0 !important;

    }


    .users-table-card {

        border: none !important;

        box-shadow: none !important;

    }


    .users-table {

        min-width: 0 !important;

    }

}

</style>


<!-- =========================================================
     USER MANAGEMENT
========================================================= -->

<div class="user-management-page">


    <!-- =====================================================
         PAGE HEADER
    ====================================================== -->

    <section class="user-page-header">


        <div class="user-header-content">


            <h1 class="user-page-title">

                <i class="icon-user"></i>

                User Management

            </h1>


            <p class="user-page-subtitle">

                Manage librarian and system user
                accounts for the UIU Central Library.

            </p>


        </div>


    </section>



    <!-- =====================================================
         ACTION BAR
    ====================================================== -->

    <section class="user-action-bar">


        <div class="user-action-description">

            <strong>
                System Users
            </strong>

            &nbsp;•&nbsp;

            Add, edit and manage user accounts.

        </div>


        <a
            href="#add_user"
            data-toggle="modal"
            class="add-user-button"
        >

            <i class="icon-plus"></i>

            Add User

        </a>


    </section>



    <!-- =====================================================
         ADD USER MODAL
    ====================================================== -->

    <?php

    include('modal_add_user.php');

    ?>


    <!-- =====================================================
         USERS TABLE
    ====================================================== -->

    <section class="users-table-card">


        <div class="users-table-heading">

            <i class="icon-user"></i>

            Users Table

        </div>


        <div class="users-table-wrapper">


            <table
                cellpadding="0"
                cellspacing="0"
                border="0"
                class="users-table"
                id="example"
            >


                <thead>


                    <tr>


                        <th>
                            Username
                        </th>


                        <th>
                            Password
                        </th>


                        <th>
                            Firstname
                        </th>


                        <th>
                            Lastname
                        </th>


                        <th>
                            Action
                        </th>


                    </tr>


                </thead>


                <tbody>


                <?php


                $user_query = mysqli_query(
                    $conn,
                    "select * from users"
                )
                or die(
                    mysqli_error($conn)
                );


                while (
                    $row =
                    mysqli_fetch_array(
                        $user_query
                    )
                ) {


                    $id =
                        $row['user_id'];

                ?>


                    <tr
                        class="del<?php
                            echo $id;
                        ?>"
                    >


                        <!-- USERNAME -->

                        <td class="username-cell">

                            <?php

                            echo htmlspecialchars(
                                $row['username']
                            );

                            ?>

                        </td>


                        <!-- PASSWORD -->

                        <td class="password-cell">

                            <span
                                class="password-hidden"
                                title="Password hidden"
                                aria-label="Password hidden"
                            >

                                ••••••••

                            </span>

                        </td>


                        <!-- FIRSTNAME -->

                        <td class="name-cell">

                            <?php

                            echo htmlspecialchars(
                                $row['firstname']
                            );

                            ?>

                        </td>


                        <!-- LASTNAME -->

                        <td class="name-cell">

                            <?php

                            echo htmlspecialchars(
                                $row['lastname']
                            );

                            ?>

                        </td>


                        <!-- ACTION -->

                        <td class="user-actions-cell">


                            <!-- DELETE -->

                            <a
                                rel="tooltip"
                                title="Delete"
                                id="<?php
                                    echo $id;
                                ?>"
                                href="#delete_user<?php
                                    echo $id;
                                ?>"
                                data-toggle="modal"
                                class="
                                    user-action-button
                                    user-delete-button
                                "
                            >

                                <i class="icon-trash"></i>

                            </a>


                            <?php

                            include(
                                'delete_user_modal.php'
                            );

                            ?>


                            <!-- EDIT -->

                            <a
                                rel="tooltip"
                                title="Edit"
                                id="e<?php
                                    echo $id;
                                ?>"
                                href="#edit<?php
                                    echo $id;
                                ?>"
                                data-toggle="modal"
                                class="
                                    user-action-button
                                    user-edit-button
                                "
                            >

                                <i class="icon-pencil"></i>

                            </a>


                            <?php

                            include(
                                'modal_edit_user.php'
                            );

                            ?>


                        </td>


                        <?php

                        include(
                            'toolttip_edit_delete.php'
                        );

                        ?>


                    </tr>


                <?php

                }


                ?>

                </tbody>


            </table>


        </div>


    </section>


</div>



<!-- =========================================================
     OLD DELETE AJAX SCRIPT
========================================================= -->

<script type="text/javascript">

/*
$(document).ready(function() {

    $('.btn-danger').click(function() {

        var id = $(this).attr("id");

        if (
            confirm(
                "Are you sure you want to delete this Data?"
            )
        ) {

            $.ajax({

                type: "POST",

                url: "delete_user.php",

                data: {
                    id: id
                },

                cache: false,

                success: function(html) {

                    $(".del" + id).fadeOut('slow');

                }

            });

        } else {

            return false;

        }

    });

});
*/

</script>


<?php

include('footer.php');

?> 