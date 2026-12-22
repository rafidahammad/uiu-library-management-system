<?php

/*
|--------------------------------------------------------------------------
| UIU LIBRARY - COMMON LIBRARIAN SIDEBAR
|--------------------------------------------------------------------------
| Vertical navigation panel positioned on the far left.
|--------------------------------------------------------------------------
*/

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$current_page = basename(
    $_SERVER['PHP_SELF']
);


include_once('dbcon.php');
include_once('feature_bootstrap.php');


/* =========================================================
   LIBRARIAN NOTIFICATION COUNT
========================================================= */

$librarian_user_for_nav = intval(
    $_SESSION['id'] ?? 0
);

$librarian_unread = 0;


if ($librarian_user_for_nav > 0) {

    $nq = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS c
         FROM library_notifications
         WHERE recipient_type='librarian'
         AND recipient_id='$librarian_user_for_nav'
         AND is_read=0"
    );

    if (
        $nq &&
        ($nr = mysqli_fetch_assoc($nq))
    ) {

        $librarian_unread = intval(
            $nr['c']
        );

    }
}

?>

<style>

/* =========================================================
   UIU LIBRARY ADMIN
   LEFT VERTICAL SIDEBAR
   ========================================================= */

* {
    box-sizing: border-box;
}


/* =========================================================
   SIDEBAR
========================================================= */

.uiu-sidebar {

    position: fixed;

    top: 0;
    left: 0;
    bottom: 0;

    width: 240px;

    z-index: 99999;

    display: flex;

    flex-direction: column;

    background: #101828;

    border-right: 1px solid #202b3d;

    box-shadow:
        4px 0 20px
        rgba(15, 23, 42, 0.16);

    overflow-y: auto;

    overflow-x: hidden;
}


/* =========================================================
   BRAND
========================================================= */

.uiu-sidebar-brand {

    min-height: 82px;

    display: flex;

    align-items: center;

    padding: 0 22px;

    color: #ffffff !important;

    background: #101828;

    font-size: 19px;

    font-weight: 700;

    line-height: 1.25;

    letter-spacing: -0.3px;

    text-decoration: none !important;

    border-bottom: 1px solid #202b3d;

    flex-shrink: 0;
}


.uiu-sidebar-brand:hover,
.uiu-sidebar-brand:focus {

    color: #ffffff !important;

    background: #101828 !important;

    text-decoration: none !important;
}


.uiu-sidebar-brand::before {

    content: "";

    width: 4px;

    height: 34px;

    flex-shrink: 0;

    margin-right: 12px;

    background: #f97316;

    border-radius: 4px;
}


.uiu-brand-text {

    display: block;

    white-space: normal;
}


/* =========================================================
   SIDEBAR SECTION
========================================================= */

.uiu-sidebar-section {

    padding: 18px 14px 8px;

    color: #667085;

    font-size: 10px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: 1px;
}


/* =========================================================
   MAIN MENU
========================================================= */

.uiu-sidebar-menu {

    margin: 0;

    padding: 0 10px 12px;

    list-style: none;
}


.uiu-sidebar-menu li {

    margin: 3px 0;

    padding: 0;
}


/* =========================================================
   MENU LINK
========================================================= */

.uiu-sidebar-menu li a {

    position: relative;

    width: 100%;

    min-height: 44px;

    display: flex;

    align-items: center;

    gap: 12px;

    padding: 0 13px;

    color: #cbd5e1 !important;

    background: transparent !important;

    border-radius: 9px;

    font-size: 13px;

    font-weight: 600;

    line-height: 1.2;

    text-decoration: none !important;

    text-shadow: none !important;

    transition:
        color .18s ease,
        background .18s ease,
        transform .18s ease;
}


.uiu-sidebar-menu li a i {

    width: 20px;

    flex: 0 0 20px;

    color: #94a3b8 !important;

    font-size: 15px;

    text-align: center;

    transition: color .18s ease;
}


/* =========================================================
   HOVER
========================================================= */

.uiu-sidebar-menu li a:hover,
.uiu-sidebar-menu li a:focus {

    color: #ffffff !important;

    background: #1d2939 !important;

    text-decoration: none !important;

    transform: translateX(2px);
}


.uiu-sidebar-menu li a:hover i,
.uiu-sidebar-menu li a:focus i {

    color: #f97316 !important;
}


/* =========================================================
   ACTIVE
========================================================= */

.uiu-sidebar-menu li.active a,
.uiu-sidebar-menu li.active a:hover,
.uiu-sidebar-menu li.active a:focus {

    color: #ffffff !important;

    background: #f97316 !important;

    box-shadow:
        0 5px 14px
        rgba(249, 115, 22, 0.22);
}


.uiu-sidebar-menu li.active a i {

    color: #ffffff !important;
}


/* =========================================================
   NOTIFICATION BADGE
========================================================= */

.uiu-sidebar-menu .badge {

    margin-left: auto;

    min-width: 20px;

    height: 20px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    padding: 0 5px;

    color: #ffffff !important;

    background: #ef4444 !important;

    border: 2px solid #101828;

    border-radius: 20px;

    font-size: 9px;

    font-weight: 700;

    line-height: 16px;

    text-shadow: none;
}


/* =========================================================
   SIDEBAR BOTTOM
========================================================= */

.uiu-sidebar-bottom {

    margin-top: auto;

    padding: 12px 10px 16px;

    border-top: 1px solid #202b3d;
}


/* =========================================================
   SEARCH
========================================================= */

.uiu-sidebar-search {

    width: 100%;

    min-height: 44px;

    display: flex;

    align-items: center;

    gap: 12px;

    padding: 0 13px;

    color: #cbd5e1 !important;

    background: #172235;

    border-radius: 9px;

    font-size: 13px;

    font-weight: 600;

    text-decoration: none !important;

    transition:
        color .18s ease,
        background .18s ease;
}


.uiu-sidebar-search i {

    width: 20px;

    color: #f97316;

    font-size: 15px;

    text-align: center;
}


.uiu-sidebar-search:hover {

    color: #ffffff !important;

    background: #243044;

    text-decoration: none !important;
}


/* =========================================================
   LOGOUT
========================================================= */

.uiu-sidebar-logout {

    width: 100%;

    min-height: 44px;

    display: flex;

    align-items: center;

    gap: 12px;

    margin-top: 6px;

    padding: 0 13px;

    color: #cbd5e1 !important;

    background: transparent;

    border-radius: 9px;

    font-size: 13px;

    font-weight: 600;

    text-decoration: none !important;

    transition:
        color .18s ease,
        background .18s ease;
}


.uiu-sidebar-logout i {

    width: 20px;

    color: #f97316;

    font-size: 15px;

    text-align: center;
}


.uiu-sidebar-logout:hover {

    color: #ffffff !important;

    background: #7f1d1d;

    text-decoration: none !important;
}


.uiu-sidebar-logout:hover i {

    color: #ffffff;
}


/* =========================================================
   USER INFORMATION
========================================================= */

.uiu-sidebar-user {

    margin: 0 0 10px;

    padding: 12px;

    background: #172235;

    border: 1px solid #243044;

    border-radius: 10px;
}


.uiu-sidebar-user-label {

    margin-bottom: 4px;

    color: #7f8da3;

    font-size: 9px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: .8px;
}


.uiu-sidebar-user-name {

    overflow: hidden;

    color: #ffffff;

    font-size: 13px;

    font-weight: 600;

    text-overflow: ellipsis;

    white-space: nowrap;
}


/* =========================================================
   CONTENT OFFSET
========================================================= */

body {

    margin-left: 240px !important;

    padding-top: 0 !important;

    background: #f4f7fb;
}


/* =========================================================
   MOBILE SIDEBAR BUTTON
========================================================= */

.uiu-sidebar-toggle {

    display: none;

    position: fixed;

    top: 12px;

    left: 12px;

    width: 40px;

    height: 40px;

    z-index: 100001;

    align-items: center;

    justify-content: center;

    flex-direction: column;

    gap: 4px;

    margin: 0;

    padding: 0;

    background: #101828;

    border: 1px solid #2d3b50;

    border-radius: 8px;

    cursor: pointer;
}


.uiu-sidebar-toggle span {

    width: 19px;

    height: 2px;

    background: #ffffff;

    border-radius: 2px;
}


/* =========================================================
   MOBILE OVERLAY
========================================================= */

.uiu-sidebar-overlay {

    display: none;

    position: fixed;

    inset: 0;

    z-index: 99998;

    background: rgba(15, 23, 42, 0.45);
}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 1100px) {

    .uiu-sidebar {

        width: 220px;
    }


    body {

        margin-left: 220px !important;
    }


    .uiu-sidebar-brand {

        padding-left: 17px;

        padding-right: 17px;

        font-size: 17px;
    }


    .uiu-sidebar-menu {

        padding-left: 7px;

        padding-right: 7px;
    }


    .uiu-sidebar-menu li a {

        padding-left: 10px;

        padding-right: 10px;

        font-size: 12px;
    }
}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 767px) {

    body {

        margin-left: 0 !important;

        padding-top: 60px !important;
    }


    .uiu-sidebar {

        width: 245px;

        transform: translateX(-100%);

        transition: transform .25s ease;

        box-shadow:
            8px 0 25px
            rgba(15, 23, 42, 0.24);
    }


    .uiu-sidebar.open {

        transform: translateX(0);
    }


    .uiu-sidebar-toggle {

        display: flex;
    }


    .uiu-sidebar-overlay.show {

        display: block;
    }


    .uiu-sidebar-brand {

        min-height: 70px;

        padding-left: 20px;

        padding-right: 15px;

        font-size: 17px;
    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 400px) {

    .uiu-sidebar {

        width: 230px;
    }

}

</style>


<!-- =========================================================
     MOBILE TOGGLE
========================================================= -->

<button
    type="button"
    class="uiu-sidebar-toggle"
    id="uiuSidebarToggle"
    aria-label="Open navigation"
>

    <span></span>
    <span></span>
    <span></span>

</button>


<!-- =========================================================
     OVERLAY
========================================================= -->

<div
    class="uiu-sidebar-overlay"
    id="uiuSidebarOverlay"
></div>


<!-- =========================================================
     LEFT SIDEBAR
========================================================= -->

<aside
    class="uiu-sidebar"
    id="uiuSidebar"
>


    <!-- =====================================================
         BRAND
    ===================================================== -->

    <a
        href="dashboard.php"
        class="uiu-sidebar-brand"
    >

        <span class="uiu-brand-text">

            UIU Library Admin

        </span>

    </a>


    <!-- =====================================================
         MENU LABEL
    ===================================================== -->

    <div class="uiu-sidebar-section">

        Main Menu

    </div>


    <!-- =====================================================
         MAIN MENU
    ===================================================== -->

    <ul class="uiu-sidebar-menu">


        <!-- DASHBOARD -->

        <li class="<?php

            echo (
                $current_page == 'dashboard.php'
            )
                ? 'active'
                : '';

        ?>">

            <a href="dashboard.php">

                <i class="icon-home"></i>

                <span>
                    Dashboard
                </span>

            </a>

        </li>


        <!-- USERS -->

        <li class="<?php

            echo (
                $current_page == 'users.php'
            )
                ? 'active'
                : '';

        ?>">

            <a href="users.php">

                <i class="icon-user"></i>

                <span>
                    Users
                </span>

            </a>

        </li>


        <!-- BOOKS -->

        <li class="<?php

            echo (
                $current_page == 'books.php'
            )
                ? 'active'
                : '';

        ?>">

            <a href="books.php">

                <i class="icon-book"></i>

                <span>
                    Books
                </span>

            </a>

        </li>


        <!-- MEMBERS -->

        <li class="<?php

            echo (
                $current_page == 'member.php' ||
                $current_page == 'add_member.php' ||
                $current_page == 'edit_member.php'
            )
                ? 'active'
                : '';

        ?>">

            <a href="member.php">

                <i class="icon-group"></i>

                <span>
                    Members
                </span>

            </a>

        </li>


        <!-- BOOK REQUESTS -->

        <li class="<?php

            echo (
                $current_page == 'book_requests.php'
            )
                ? 'active'
                : '';

        ?>">

            <a href="book_requests.php">

                <i class="icon-list-alt"></i>

                <span>
                    Book Requests
                </span>

            </a>

        </li>


        <!-- RESERVATIONS -->

        <li class="<?php

            echo (
                $current_page == 'reservations.php'
            )
                ? 'active'
                : '';

        ?>">

            <a href="reservations.php">

                <i class="icon-time"></i>

                <span>
                    Reservations
                </span>

            </a>

        </li>


        <!-- REPORTS -->

        <li class="<?php

            echo (
                $current_page == 'reports.php'
            )
                ? 'active'
                : '';

        ?>">

            <a href="reports.php">

                <i class="icon-signal"></i>

                <span>
                    Reports
                </span>

            </a>

        </li>


        <!-- NOTIFICATIONS -->

        <li class="<?php

            echo (
                $current_page == 'notifications.php'
            )
                ? 'active'
                : '';

        ?>">

            <a href="notifications.php">

                <i class="icon-bell"></i>

                <span>
                    Notifications
                </span>


                <?php

                if ($librarian_unread > 0) {

                ?>

                    <span class="badge">

                        <?php

                        echo $librarian_unread;

                        ?>

                    </span>

                <?php

                }

                ?>

            </a>

        </li>


        <!-- FINES -->

        <li class="<?php

            echo (
                $current_page == 'fines.php' ||
                $current_page == 'calculate_fines.php'
            )
                ? 'active'
                : '';

        ?>">

            <a href="fines.php">

                <i class="icon-money"></i>

                <span>
                    Fines
                </span>

            </a>

        </li>


    </ul>


    <!-- =====================================================
         BOTTOM AREA
    ===================================================== -->

    <div class="uiu-sidebar-bottom">


        <!-- USER -->

        <div class="uiu-sidebar-user">

            <div class="uiu-sidebar-user-label">

                Logged in as

            </div>


            <div class="uiu-sidebar-user-name">

                <?php

                echo htmlspecialchars(
                    $_SESSION['username']
                    ?? 'Administrator'
                );

                ?>

            </div>

        </div>


        <!-- SEARCH -->

        <a
            href="#myModal"
            data-toggle="modal"
            class="uiu-sidebar-search"
        >

            <i class="icon-search"></i>

            <span>
                Search
            </span>

        </a>


        <!-- LOGOUT -->

        <a
            href="#logout"
            data-toggle="modal"
            class="uiu-sidebar-logout"
        >

            <i class="icon-off"></i>

            <span>
                Logout
            </span>

        </a>


    </div>


</aside>


<!-- =========================================================
     SEARCH FORM
========================================================= -->

<?php

include('search_form.php');

?>


<!-- =========================================================
     SIDEBAR SCRIPT
========================================================= -->

<script>

(function () {

    var toggle =
        document.getElementById(
            'uiuSidebarToggle'
        );

    var sidebar =
        document.getElementById(
            'uiuSidebar'
        );

    var overlay =
        document.getElementById(
            'uiuSidebarOverlay'
        );


    function openSidebar() {

        if (!sidebar) {
            return;
        }

        sidebar.classList.add('open');

        if (overlay) {
            overlay.classList.add('show');
        }
    }


    function closeSidebar() {

        if (!sidebar) {
            return;
        }

        sidebar.classList.remove('open');

        if (overlay) {
            overlay.classList.remove('show');
        }
    }


    if (toggle) {

        toggle.addEventListener(
            'click',
            function () {

                if (
                    sidebar.classList.contains(
                        'open'
                    )
                ) {

                    closeSidebar();

                } else {

                    openSidebar();

                }

            }
        );

    }


    if (overlay) {

        overlay.addEventListener(
            'click',
            closeSidebar
        );

    }


    if (sidebar) {

        var links =
            sidebar.querySelectorAll(
                'a'
            );


        for (
            var i = 0;
            i < links.length;
            i++
        ) {

            links[i].addEventListener(
                'click',
                function () {

                    if (
                        window.innerWidth <= 767
                    ) {

                        closeSidebar();

                    }

                }
            );

        }

    }

})();

</script>