<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>UIU Central Library | Librarian Panel</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="../LMS/uiu_logo.png">

    <!-- Bootstrap CSS -->
    <link href="../css/bootstrap.css" rel="stylesheet">
    <link href="../css/bootstrap-responsive.css" rel="stylesheet">

    <!-- Project CSS -->
    <link href="../css/docs.css" rel="stylesheet">
    <link href="../css/diapo.css" rel="stylesheet">
    <link href="../css/font-awesome.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
    <link href="../css/DT_bootstrap.css" rel="stylesheet">
   <link href="../css/datepicker.css" rel="stylesheet">

<!-- GLOBAL LAYOUT FIX - MUST BE LAST -->
<link href="../css/global-fix.css?v=1" rel="stylesheet">

<link href="../css/print.css" rel="stylesheet" media="print">

    <!-- jQuery -->
    <script src="../js/jquery-1.7.2.min.js"></script>

    <!-- Bootstrap -->
    <script src="../js/bootstrap.js"></script>

    <!-- DataTables -->
    <script src="../js/jquery.dataTables.js"></script>
    <script src="../js/DT_bootstrap.js"></script>

    <!-- Slider -->
    <script src="../scripts/jquery.easing.1.3.js"></script>
    <script src="../scripts/jquery.hoverIntent.minified.js"></script>
    <script src="../scripts/diapo.js"></script>

    <!-- Hover -->
    <script src="../js/jquery.hoverdir.js"></script>

    <!-- Datepicker -->
    <script src="../js/datepicker.js"></script>

    <!-- Slider Initialize -->
    <script>
    $(document).ready(function () {
        $('.pix_diapo').diapo();
    });
    </script>

    <!-- No JavaScript -->
    <noscript>
        <style>
            .da-thumbs li a div{
                top:0;
                left:-100%;
                transition:all .3s ease;
            }

            .da-thumbs li a:hover div{
                left:0;
            }
        </style>
    </noscript>

</head>

<?php include('dbcon.php'); ?>

<body>