<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* Student Login Protection */

if (!isset($_SESSION['student_id']) || empty($_SESSION['student_id'])) {

    header("Location: ../login1.php");
    exit();
}

?>