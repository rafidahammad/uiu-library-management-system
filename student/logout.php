<?php

session_start();

/* Remove student session */
unset($_SESSION['student_id']);
unset($_SESSION['student_member_id']);
unset($_SESSION['student_username']);

/* Destroy student session */
session_destroy();

/*
 * Return to the MAIN PUBLIC DASHBOARD
 * before login.
 *
 * login1.php is the combined login page,
 * so DO NOT redirect there.
 */

header("Location: ../index.php");
exit();

?>