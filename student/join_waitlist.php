<?php

include('session.php');
include('../librarian/dbcon.php');
include('feature_bootstrap.php');

/* =========================================================
   INPUT
========================================================= */

$member_id = intval($_SESSION['student_member_id'] ?? 0);
$book_id   = intval($_GET['id'] ?? 0);
$return_to = isset($_GET['return']) ? $_GET['return'] : 'books.php';

/* Only allow redirecting back to a plain, relative page inside this
   portal — never to an external URL. */
if (!preg_match('/^[a-zA-Z0-9_\-]+\.php(\?[a-zA-Z0-9_=&]*)?$/', $return_to)) {
    $return_to = 'books.php';
}

/* =========================================================
   JOIN THE WAITLIST
========================================================= */

if ($book_id > 0 && $member_id > 0) {

    library_reservation_process_expired($conn);

    $result = library_reservation_join($conn, $book_id, $member_id);

    $flag = $result['ok']
        ? 'joined=1'
        : 'joinerror=' . urlencode($result['message']);

} else {

    $flag = 'joinerror=' . urlencode('Invalid request.');

}

$sep = (strpos($return_to, '?') !== false) ? '&' : '?';

header('Location: ' . $return_to . $sep . $flag);

exit();

?>
