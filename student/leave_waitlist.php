<?php

include('session.php');
include('../librarian/dbcon.php');
include('feature_bootstrap.php');

/* =========================================================
   INPUT
========================================================= */

$member_id      = intval($_SESSION['student_member_id'] ?? 0);
$reservation_id = intval($_GET['id'] ?? 0);
$return_to      = isset($_GET['return']) ? $_GET['return'] : 'my_reservations.php';

/* Only allow redirecting back to a plain, relative page inside this
   portal — never to an external URL. */
if (!preg_match('/^[a-zA-Z0-9_\-]+\.php(\?[a-zA-Z0-9_=&]*)?$/', $return_to)) {
    $return_to = 'my_reservations.php';
}

/* =========================================================
   LEAVE THE WAITLIST
========================================================= */

if ($reservation_id > 0 && $member_id > 0) {

    library_reservation_process_expired($conn);

    $ok = library_reservation_leave($conn, $reservation_id, $member_id);

    $flag = $ok ? 'left=1' : 'leaveerror=1';

} else {

    $flag = 'leaveerror=1';

}

$sep = (strpos($return_to, '?') !== false) ? '&' : '?';

header('Location: ' . $return_to . $sep . $flag);

exit();

?>
