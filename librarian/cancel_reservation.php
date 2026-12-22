<?php

include('dbcon.php');
include('session.php');
include('feature_bootstrap.php');

$reservation_id = intval($_GET['id'] ?? 0);

if ($reservation_id > 0) {

    library_reservation_process_expired($conn);

    $bq = mysqli_query($conn, "
        SELECT book_id, member_id FROM library_reservations
        WHERE reservation_id='$reservation_id' AND status IN ('waiting','ready')
        LIMIT 1
    ");

    if ($bq && ($row = mysqli_fetch_assoc($bq))) {

        $book_id = intval($row['book_id']);

        mysqli_query($conn, "
            UPDATE library_reservations
            SET status='cancelled'
            WHERE reservation_id='$reservation_id'
        ");

        library_notify_student(
            $conn,
            intval($row['member_id']),
            'Reservation Cancelled',
            'Your library reservation was cancelled by the librarian.',
            'my_reservations.php'
        );

        library_reservation_promote_next($conn, $book_id);
    }
}

header('Location: reservations.php?cancelled=1');
exit();

?>
