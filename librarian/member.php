<?php

include('header.php');
include('session.php');
include('navbar_member.php');

?>

<style>

/* =========================================================
   UIU LIBRARY - MEMBER MANAGEMENT
   LEFT SIDEBAR + RESPONSIVE + DATATABLE PAGINATION
========================================================= */


/* =========================================================
   GLOBAL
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
   PAGE WRAPPER
========================================================= */

.member-management-page {

    width: calc(100% - 40px);

    max-width: 1450px;

    margin: 25px auto 50px;

}


/* =========================================================
   PAGE HEADER
========================================================= */

.member-page-header {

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


.member-page-header::before {

    content: "";

    position: absolute;

    top: 0;

    left: 0;

    bottom: 0;

    width: 6px;

    background: #0f766e;

}


.member-page-header::after {

    content: "";

    position: absolute;

    width: 175px;

    height: 175px;

    top: -82px;

    right: -65px;

    border-radius: 50%;

    background: #f0fdfa;

    pointer-events: none;

}


.member-header-content {

    position: relative;

    z-index: 2;

}


.member-page-title {

    margin: 0 0 6px;

    color: #182230;

    font-size: 27px;

    font-weight: 750;

    line-height: 1.25;

    letter-spacing: -0.5px;

}


.member-page-title i {

    color: #0f766e;

    margin-right: 8px;

}


.member-page-subtitle {

    margin: 0;

    color: #667085;

    font-size: 13px;

    line-height: 1.6;

}


/* =========================================================
   ACTION BAR
========================================================= */

.member-action-bar {

    width: 100%;

    min-height: 62px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;

    margin-bottom: 16px;

    padding: 12px 16px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 11px;

    box-shadow:
        0 5px 18px
        rgba(15, 23, 42, 0.045);

}


.member-action-text {

    min-width: 0;

    color: #667085;

    font-size: 12px;

    line-height: 1.5;

}


.member-action-text strong {

    color: #182230;

}


/* =========================================================
   ADD MEMBER BUTTON
========================================================= */

.add-member-button {

    flex: 0 0 auto;

    min-height: 37px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    padding: 0 14px;

    color: #ffffff !important;

    background: #0f766e !important;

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


.add-member-button:hover {

    color: #ffffff !important;

    background: #0d5f59 !important;

    transform: translateY(-1px);

    text-decoration: none !important;

}


/* =========================================================
   TABLE CARD
========================================================= */

.member-table-card {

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

.member-table-heading {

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


.member-table-heading i {

    color: #0f766e;

    font-size: 15px;

}


/* =========================================================
   TABLE WRAPPER
========================================================= */

.member-table-wrapper {

    width: 100%;

    max-width: 100%;

    overflow-x: auto !important;

    overflow-y: hidden;

}


/* =========================================================
   TABLE
========================================================= */

.member-table {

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

.member-table thead th {

    height: 46px;

    padding: 0 7px !important;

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


.member-table thead th:last-child {

    border-right: none !important;

}


/* =========================================================
   TABLE BODY
========================================================= */

.member-table tbody td {

    min-height: 55px;

    padding: 10px 7px !important;

    color: #334155;

    background: #ffffff;

    border-top: 1px solid #e5e7eb !important;

    border-right: 1px solid #e5e7eb !important;

    font-size: 10px !important;

    line-height: 1.4;

    text-align: center;

    vertical-align: middle;

    white-space: normal !important;

    word-break: break-word;

    overflow-wrap: anywhere;

}


.member-table tbody td:last-child {

    border-right: none !important;

}


.member-table tbody tr:hover td {

    background: #f7fffe !important;

}


/* =========================================================
   MEMBER NAME
========================================================= */

.member-name {

    color: #0f766e;

    font-size: 11px;

    font-weight: 700;

    line-height: 1.35;

}


/* =========================================================
   NORMAL DATA
========================================================= */

.member-data {

    color: #475569;

    font-size: 10px;

}


/* =========================================================
   MEMBER TYPE
========================================================= */

.member-type {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    max-width: 100%;

    padding: 5px 7px;

    color: #1d4ed8;

    background: #eff6ff;

    border: 1px solid #dbeafe;

    border-radius: 18px;

    font-size: 9px;

    font-weight: 700;

    line-height: 1.15;

    text-align: center;

}


/* =========================================================
   YEAR LEVEL
========================================================= */

.member-year {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-width: 25px;

    min-height: 24px;

    padding: 0 6px;

    color: #475569;

    background: #f1f5f9;

    border: 1px solid #e2e8f0;

    border-radius: 20px;

    font-size: 9px;

    font-weight: 700;

}


/* =========================================================
   STATUS
========================================================= */

.member-status {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-height: 24px;

    max-width: 100%;

    padding: 4px 8px;

    border-radius: 18px;

    font-size: 9px;

    font-weight: 700;

    line-height: 1.15;

    text-align: center;

}


.status-active {

    color: #166534;

    background: #dcfce7;

    border: 1px solid #bbf7d0;

}


.status-inactive {

    color: #991b1b;

    background: #fee2e2;

    border: 1px solid #fecaca;

}


.status-other {

    color: #475569;

    background: #f1f5f9;

    border: 1px solid #e2e8f0;

}


/* =========================================================
   ACTION CELL
========================================================= */

.member-actions-cell {

    width: 100% !important;

    text-align: center !important;

    white-space: normal !important;

}


/* =========================================================
   ACTION BUTTONS
========================================================= */

.member-action-button {

    width: 29px !important;

    height: 29px !important;

    display: inline-flex !important;

    align-items: center !important;

    justify-content: center !important;

    margin: 2px !important;

    padding: 0 !important;

    border: none !important;

    border-radius: 7px !important;

    font-size: 11px !important;

    line-height: 29px !important;

    text-decoration: none !important;

    text-shadow: none !important;

    box-shadow: none !important;

    transition:
        background .18s ease,
        transform .18s ease;

}


.member-action-button:hover {

    transform: translateY(-1px);

}


/* EDIT */

.member-edit-button {

    color: #ffffff !important;

    background: #f97316 !important;

}


.member-edit-button:hover {

    color: #ffffff !important;

    background: #ea580c !important;

}


/* DELETE */

.member-delete-button {

    color: #ffffff !important;

    background: #dc2626 !important;

}


.member-delete-button:hover {

    color: #ffffff !important;

    background: #b91c1c !important;

}


/* =========================================================
   DATATABLES WRAPPER
========================================================= */

.member-table-card .dataTables_wrapper {

    width: 100% !important;

    max-width: 100% !important;

    margin: 0 !important;

    padding: 0 !important;

}


/* =========================================================
   DATATABLES INFO
========================================================= */

.member-table-card .dataTables_info {

    float: left !important;

    margin: 14px 0 14px 16px !important;

    padding: 0 !important;

    color: #64748b !important;

    font-size: 11px !important;

    line-height: 34px !important;

}


/* =========================================================
   PAGINATION
========================================================= */

.member-table-card .dataTables_paginate {

    float: right !important;

    margin: 11px 15px 11px 0 !important;

    padding: 0 !important;

}


/* =========================================================
   PAGINATION BUTTON
========================================================= */

.member-table-card
.dataTables_paginate
.paginate_button {

    min-width: 34px !important;

    height: 34px !important;

    display: inline-flex !important;

    align-items: center !important;

    justify-content: center !important;

    margin: 0 2px !important;

    padding: 0 9px !important;

    color: #475569 !important;

    background: #ffffff !important;

    border: 1px solid #dbe2ea !important;

    border-radius: 7px !important;

    font-size: 11px !important;

    font-weight: 600 !important;

    line-height: 32px !important;

    text-decoration: none !important;

    text-shadow: none !important;

    box-shadow: none !important;

    cursor: pointer !important;

    transition:
        color .18s ease,
        background .18s ease,
        border-color .18s ease;

}


/* =========================================================
   PAGINATION HOVER
========================================================= */

.member-table-card
.dataTables_paginate
.paginate_button:hover {

    color: #ffffff !important;

    background: #0f766e !important;

    border-color: #0f766e !important;

    box-shadow: none !important;

    text-decoration: none !important;

}


/* =========================================================
   CURRENT PAGE
========================================================= */

.member-table-card
.dataTables_paginate
.paginate_button.current,
.member-table-card
.dataTables_paginate
.paginate_button.current:hover {

    color: #ffffff !important;

    background: #0f766e !important;

    border-color: #0f766e !important;

    font-weight: 700 !important;

}


/* =========================================================
   DISABLED BUTTONS
========================================================= */

.member-table-card
.dataTables_paginate
.paginate_button.disabled,
.member-table-card
.dataTables_paginate
.paginate_button.disabled:hover {

    color: #a8b3c2 !important;

    background: #f8fafc !important;

    border-color: #e5e7eb !important;

    cursor: default !important;

    opacity: 1 !important;

}


/* =========================================================
   PREVIOUS / NEXT
========================================================= */

.member-table-card
.dataTables_paginate
.paginate_button.previous,
.member-table-card
.dataTables_paginate
.paginate_button.next {

    min-width: 72px !important;

}


/* =========================================================
   PAGINATION CLEAR
========================================================= */

.member-table-card
.dataTables_wrapper::after {

    content: "";

    display: table;

    clear: both;

}


/* =========================================================
   COLUMN WIDTHS
========================================================= */

.member-table th:nth-child(1),
.member-table td:nth-child(1) {

    width: 19%;

}


.member-table th:nth-child(2),
.member-table td:nth-child(2) {

    width: 9%;

}


.member-table th:nth-child(3),
.member-table td:nth-child(3) {

    width: 22%;

}


.member-table th:nth-child(4),
.member-table td:nth-child(4) {

    width: 13%;

}


.member-table th:nth-child(5),
.member-table td:nth-child(5) {

    width: 12%;

}


.member-table th:nth-child(6),
.member-table td:nth-child(6) {

    width: 10%;

}


.member-table th:nth-child(7),
.member-table td:nth-child(7) {

    width: 7%;

}


.member-table th:nth-child(8),
.member-table td:nth-child(8) {

    width: 8%;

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


    .member-management-page {

        width: calc(100% - 28px);

    }


    .member-page-title {

        font-size: 23px;

    }


    .member-table thead th {

        font-size: 8px !important;

    }


    .member-table tbody td {

        font-size: 9px !important;

    }


    .member-table-card
    .dataTables_info {

        font-size: 10px !important;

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


    .member-management-page {

        width: 92%;

        margin: 18px auto 45px;

    }


    .member-page-header {

        padding: 21px 18px;

    }


    .member-page-title {

        font-size: 21px;

    }


    .member-page-subtitle {

        font-size: 12px;

    }


    .member-action-bar {

        display: block;

        padding: 13px;

    }


    .member-action-text {

        margin-bottom: 11px;

    }


    .add-member-button {

        width: 100%;

    }


    .member-table {

        min-width: 900px !important;

    }


    .member-table-wrapper {

        overflow-x: auto !important;

    }


    /* PAGINATION */

    .member-table-card
    .dataTables_info {

        float: none !important;

        margin: 12px 13px 0 !important;

        text-align: center !important;

        line-height: 28px !important;

    }


    .member-table-card
    .dataTables_paginate {

        float: none !important;

        margin: 10px 13px 13px !important;

        text-align: center !important;

    }


    .member-table-card
    .dataTables_paginate
    .paginate_button {

        min-width: 32px !important;

        height: 32px !important;

        padding: 0 8px !important;

        font-size: 10px !important;

        line-height: 30px !important;

    }


    .member-table-card
    .dataTables_paginate
    .paginate_button.previous,
    .member-table-card
    .dataTables_paginate
    .paginate_button.next {

        min-width: 66px !important;

    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 480px) {

    .member-management-page {

        width: 94%;

    }


    .member-page-title {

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
    .member-action-bar,
    .member-table-card .dataTables_paginate,
    .member-table-card .dataTables_info {

        display: none !important;

    }


    body {

        margin-left: 0 !important;

        width: 100% !important;

        max-width: 100% !important;

        padding: 0 !important;

        background: #ffffff !important;

    }


    .member-management-page {

        width: 100% !important;

        max-width: none !important;

        margin: 0 !important;

    }


    .member-table-card {

        border: none !important;

        box-shadow: none !important;

    }


    .member-table {

        min-width: 0 !important;

    }

}

</style>


<!-- =========================================================
     MEMBER MANAGEMENT PAGE
========================================================= -->

<div class="member-management-page">


    <!-- PAGE HEADER -->

    <section class="member-page-header">


        <div class="member-header-content">


            <h1 class="member-page-title">

                <i class="icon-group"></i>

                Member Management

            </h1>


            <p class="member-page-subtitle">

                Manage students, faculty and other
                members registered with the UIU Central Library.

            </p>


        </div>


    </section>



    <!-- ACTION BAR -->

    <section class="member-action-bar">


        <div class="member-action-text">

            <strong>
                Library Members
            </strong>

            &nbsp;•&nbsp;

            Add, edit and manage registered members.

        </div>


        <a
            href="add_member.php"
            class="add-member-button"
        >

            <i class="icon-plus"></i>

            Add Member

        </a>


    </section>



    <!-- MEMBER TABLE -->

    <section class="member-table-card">


        <div class="member-table-heading">

            <i class="icon-group"></i>

            Member Table

        </div>


        <div class="member-table-wrapper">


            <table
                cellpadding="0"
                cellspacing="0"
                border="0"
                class="member-table"
                id="example"
            >


                <thead>


                    <tr>


                        <th>
                            Name
                        </th>


                        <th>
                            Gender
                        </th>


                        <th>
                            Address
                        </th>


                        <th>
                            Contact
                        </th>


                        <th>
                            Type
                        </th>


                        <th>
                            Year Level
                        </th>


                        <th>
                            Status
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
                    "select member.*,
                            type.borrowertype AS type_name
                     from member
                     left join type
                     on member.type_id=type.id"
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
                        $row['member_id'];

                ?>


                    <tr
                        class="del<?php
                            echo $id;
                        ?>"
                    >


                        <!-- NAME -->

                        <td class="member-name">

                            <?php

                            echo htmlspecialchars(
                                $row['firstname']
                            );

                            ?>

                            &nbsp;

                            <?php

                            echo htmlspecialchars(
                                $row['lastname']
                            );

                            ?>

                        </td>


                        <!-- GENDER -->

                        <td class="member-data">

                            <?php

                            echo htmlspecialchars(
                                $row['gender']
                            );

                            ?>

                        </td>


                        <!-- ADDRESS -->

                        <td class="member-data">

                            <?php

                            echo htmlspecialchars(
                                $row['address']
                            );

                            ?>

                        </td>


                        <!-- CONTACT -->

                        <td class="member-data">

                            <?php

                            echo htmlspecialchars(
                                $row['contact']
                            );

                            ?>

                        </td>


                        <!-- TYPE -->

                        <td>


                            <span class="member-type">

                                <?php

                                echo htmlspecialchars(
                                    $row['type_name']
                                    ?? ''
                                );

                                ?>

                            </span>


                        </td>


                        <!-- YEAR LEVEL -->

                        <td>


                            <span class="member-year">

                                <?php

                                echo htmlspecialchars(
                                    $row['year_level']
                                );

                                ?>

                            </span>


                        </td>


                        <!-- STATUS -->

                        <td>


                            <?php


                            if (
                                strtolower(
                                    $row['status']
                                ) == 'active'
                            ) {

                            ?>


                                <span
                                    class="
                                        member-status
                                        status-active
                                    "
                                >

                                    Active

                                </span>


                            <?php


                            }
                            elseif (
                                strtolower(
                                    $row['status']
                                ) == 'inactive'
                            ) {

                            ?>


                                <span
                                    class="
                                        member-status
                                        status-inactive
                                    "
                                >

                                    Inactive

                                </span>


                            <?php


                            }
                            else {

                            ?>


                                <span
                                    class="
                                        member-status
                                        status-other
                                    "
                                >

                                    <?php

                                    echo htmlspecialchars(
                                        $row['status']
                                    );

                                    ?>

                                </span>


                            <?php


                            }


                            ?>


                        </td>


                        <!-- TOOLTIP -->

                        <?php

                        include(
                            'toolttip_edit_delete.php'
                        );

                        ?>


                        <!-- ACTION -->

                        <td class="member-actions-cell">


                            <!-- DELETE -->

                            <a
                                rel="tooltip"
                                title="Delete"
                                id="<?php
                                    echo $id;
                                ?>"
                                href="#delete_student<?php
                                    echo $id;
                                ?>"
                                data-toggle="modal"
                                class="
                                    member-action-button
                                    member-delete-button
                                "
                            >

                                <i class="icon-trash"></i>

                            </a>


                            <?php

                            include(
                                'delete_student_modal.php'
                            );

                            ?>


                            <!-- EDIT -->

                            <a
                                rel="tooltip"
                                title="Edit"
                                id="e<?php
                                    echo $id;
                                ?>"
                                href="edit_member.php<?php
                                    echo '?id=' . $id;
                                ?>"
                                class="
                                    member-action-button
                                    member-edit-button
                                "
                            >

                                <i class="icon-pencil"></i>

                            </a>


                        </td>


                    </tr>


                <?php

                }


                ?>


                </tbody>


            </table>


        </div>


    </section>


</div>


<?php

include('footer.php');

?>