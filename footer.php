<!-- =========================================================
     UIU LIBRARY FOOTER
     THEME: peach canvas, white panels, orange accent
========================================================= -->

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet"
>

<footer class="uiu-footer">

    <div class="uiu-footer-container">

        <div class="uiu-footer-content">

            <span class="uiu-footer-mark">

                <i class="icon-book"></i>

                UIU Central Library

            </span>

            <p>

                &copy;
                <?php echo date('Y'); ?>

                United International University (UIU)
                Central Library. All Rights Reserved.

                <br>

                Website:

                <a
                    href="https://www.uiu.ac.bd"
                    target="_blank"
                    rel="noopener"
                >
                    www.uiu.ac.bd
                </a>

            </p>

        </div>

    </div>

</footer>


<style>

/* =========================================================
   UIU LIBRARY FOOTER
   SIDEBAR COMPATIBLE
========================================================= */

.uiu-footer {

    --orange: #f0632f;
    --orange-light: #ff8a4c;
    --orange-deep: #e24a1b;

    width: calc(100% - 40px);

    max-width: 1480px;

    margin: 34px auto 0;

    padding: 0;

    overflow: hidden;

    color: #ffffff;

    background:
        linear-gradient(
            145deg,
            var(--orange-light) 0%,
            var(--orange) 55%,
            var(--orange-deep) 100%
        );

    border: 0;

    border-radius: 22px 22px 0 0;

    box-shadow: 0 -14px 34px rgba(240,99,47,.16);

    font-family:
        "Plus Jakarta Sans",
        -apple-system,
        BlinkMacSystemFont,
        "Segoe UI",
        Roboto,
        Arial,
        sans-serif;

    box-sizing: border-box;
}


/* =========================================================
   FOOTER CONTAINER
========================================================= */

.uiu-footer-container {

    width: 100%;

    max-width: 1380px;

    margin: 0 auto;

    padding: 0;
}


/* =========================================================
   FOOTER CONTENT
========================================================= */

.uiu-footer-content {

    width: 100%;

    min-height: 105px;

    display: flex;

    flex-direction: column;

    align-items: center;

    justify-content: center;

    gap: 10px;

    padding: 24px 20px;

    text-align: center;

    box-sizing: border-box;
}


.uiu-footer-content p {

    margin: 0;

    padding: 0;

    color: rgba(255,255,255,.88);

    font-size: 13px;

    font-weight: 500;

    line-height: 1.8;

    text-align: center;
}


/* =========================================================
   BRAND CHIP
========================================================= */

.uiu-footer-mark {

    display: inline-flex;

    align-items: center;

    gap: 8px;

    padding: 5px 14px;

    color: #ffffff;

    background: rgba(255,255,255,.20);

    border-radius: 999px;

    font-size: 12px;

    font-weight: 700;

    letter-spacing: .2px;

    white-space: nowrap;
}


.uiu-footer-mark i {

    color: #ffffff;

    font-size: 13px;
}


/* =========================================================
   WEBSITE LINK
========================================================= */

.uiu-footer-content a {

    color: #ffffff !important;

    font-weight: 700;

    text-decoration: none !important;

    border-bottom: 1px solid rgba(255,255,255,.45);

    transition:
        border-color .2s ease,
        opacity .2s ease;
}


.uiu-footer-content a:hover,
.uiu-footer-content a:focus-visible {

    color: #ffffff !important;

    opacity: .88;

    border-bottom-color: #ffffff;

    text-decoration: none !important;
}


.uiu-footer-content a:focus-visible {

    outline: 2px solid rgba(255,255,255,.85);

    outline-offset: 3px;
}


/* =========================================================
   DESKTOP
========================================================= */

@media (min-width: 768px) {

    /*
     * The body already carries the sidebar offset,
     * so the footer starts beside the sidebar and
     * its content stays centred within that area.
     */

    .uiu-footer-container {

        padding-left: 10px;

        padding-right: 10px;
    }

}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 1100px) {

    .uiu-footer {

        width: calc(100% - 32px);
    }


    .uiu-footer-content {

        padding-left: 18px;

        padding-right: 18px;
    }

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 767px) {

    .uiu-footer {

        width: 92%;

        margin-top: 26px;

        border-radius: 18px 18px 0 0;
    }


    .uiu-footer-container {

        width: 100%;

        padding: 0;
    }


    .uiu-footer-content {

        min-height: 95px;

        gap: 8px;

        padding: 18px 14px;
    }


    .uiu-footer-content p {

        font-size: 11px;

        line-height: 1.7;
    }


    .uiu-footer-mark {

        font-size: 11px;

        padding: 4px 12px;
    }

}


@media (max-width: 480px) {

    .uiu-footer {

        width: 94%;
    }

}


@media (prefers-reduced-motion: reduce) {

    .uiu-footer-content a {

        transition: none;
    }

}


/* =========================================================
   PRINT
========================================================= */

@media print {

    .uiu-footer {

        width: 100% !important;

        max-width: none !important;

        margin: 0 !important;

        color: #1f2430 !important;

        background: #ffffff !important;

        border-top: 1px solid #e2e8f0 !important;

        border-radius: 0 !important;

        box-shadow: none !important;
    }


    .uiu-footer-content p,
    .uiu-footer-content a {

        color: #1f2430 !important;
    }


    .uiu-footer-mark {

        color: #c2410c !important;

        background: #fff0e6 !important;
    }

}

</style>


<!-- =========================================================
     LOGOUT MODAL
========================================================= -->

<div
    id="logout"
    class="modal hide fade"
    tabindex="-1"
    role="dialog"
    aria-labelledby="myModalLabel"
    aria-hidden="true"
>


    <div class="modal-body">


        <div class="alert alert-danger">

            Are you sure you want to log out?

        </div>


    </div>


    <div class="modal-footer">


        <button
            class="btn"
            data-dismiss="modal"
        >

            Cancel

        </button>


        <a
            href="logout.php"
            class="btn btn-danger"
        >

            Logout

        </a>


    </div>


</div>


<!-- =========================================================
     FOOTER SCRIPTS
========================================================= -->

<script type="text/javascript">

$(function () {

    $('#da-thumbs > li').hoverdir();

});

</script>


<script src="scripts/jquery.easing.1.3.js"></script>

<script src="scripts/jquery.hoverIntent.minified.js"></script>

<script src="scripts/diapo.js"></script>


</body>

</html>