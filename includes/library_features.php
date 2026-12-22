<?php
/*
 * UIU LibraryHub feature helpers.
 * Database tables are created by db/jnv .sql, not at page runtime.
 */
if (!isset($conn) || !$conn) { return; }

function library_notify_student($conn, $member_id, $title, $message, $link = null) {
    $member_id = intval($member_id);
    $stmt = mysqli_prepare($conn, "INSERT INTO library_notifications (recipient_type, recipient_id, title, message, link) VALUES ('student', ?, ?, ?, ?)");
    if (!$stmt) return false;
    mysqli_stmt_bind_param($stmt, 'isss', $member_id, $title, $message, $link);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function library_notify_librarians($conn, $title, $message, $link = null) {
    $users = mysqli_query($conn, "SELECT user_id FROM users");
    if (!$users) return false;
    $stmt = mysqli_prepare($conn, "INSERT INTO library_notifications (recipient_type, recipient_id, title, message, link) VALUES ('librarian', ?, ?, ?, ?)");
    if (!$stmt) return false;
    $ok = true;
    while ($u = mysqli_fetch_assoc($users)) {
        $uid = intval($u['user_id']);
        mysqli_stmt_bind_param($stmt, 'isss', $uid, $title, $message, $link);
        if (!mysqli_stmt_execute($stmt)) $ok = false;
    }
    mysqli_stmt_close($stmt);
    return $ok;
}

/*
 * =====================================================================
 * RESERVATION / WAITLIST QUEUE
 * Table:  library_reservations   (see db/library_reservations.sql)
 * View:   vw_reservation_queue   (FIFO position per book, via ROW_NUMBER)
 *
 * Lifecycle of one reservation row:
 *   waiting   -> student is queued, no copy held for them yet
 *   ready     -> a copy just became free and is being held for them
 *   fulfilled -> they borrowed the held copy (librarian approved it)
 *   cancelled -> they left the queue themselves
 *   expired   -> their pickup window ran out without borrowing
 * =====================================================================
 */

if (!defined('RESERVATION_HOLD_HOURS')) {
    // How long a freed copy is held for the next student before it is
    // offered to whoever is after them in line.
    define('RESERVATION_HOLD_HOURS', 48);
}

/**
 * Copies of a book that are free right now for anyone to request,
 * i.e. total copies minus active loans minus copies already being
 * held for a notified student.
 */
function library_reservation_available_copies($conn, $book_id) {
    $book_id = intval($book_id);

    $bookq = mysqli_query($conn, "SELECT book_copies FROM book WHERE book_id='$book_id' LIMIT 1");
    if (!$bookq || !mysqli_num_rows($bookq)) return 0;
    $copies = intval(mysqli_fetch_assoc($bookq)['book_copies']);

    $activeq = mysqli_query($conn, "
        SELECT COUNT(*) AS c
        FROM borrowdetails
        WHERE book_id='$book_id'
        AND LOWER(TRIM(borrow_status)) IN ('pending','borrowed','return_requested')
    ");
    $active = $activeq ? intval(mysqli_fetch_assoc($activeq)['c']) : 0;

    $holdq = mysqli_query($conn, "
        SELECT COUNT(*) AS c
        FROM library_reservations
        WHERE book_id='$book_id'
        AND status='ready'
        AND (expires_at IS NULL OR expires_at > NOW())
    ");
    $holds = $holdq ? intval(mysqli_fetch_assoc($holdq)['c']) : 0;

    return max(0, $copies - $active - $holds);
}

/**
 * This member's own active reservation for a book (waiting or ready),
 * including its live FIFO queue_position, or null if they have none.
 */
function library_reservation_get_active($conn, $book_id, $member_id) {
    $book_id   = intval($book_id);
    $member_id = intval($member_id);

    $q = mysqli_query($conn, "
        SELECT * FROM vw_reservation_queue
        WHERE book_id='$book_id' AND member_id='$member_id'
        LIMIT 1
    ");
    if ($q && ($row = mysqli_fetch_assoc($q))) {
        return $row;
    }
    return null;
}

/**
 * Add a member to a book's waitlist. Refuses when a copy is actually
 * free for them (they should use Request to Borrow instead), when they
 * are already queued, or when they already have the book on loan.
 * Returns ['ok' => bool, 'message' => string].
 */
function library_reservation_join($conn, $book_id, $member_id) {
    $book_id   = intval($book_id);
    $member_id = intval($member_id);

    if ($book_id <= 0 || $member_id <= 0) {
        return ['ok' => false, 'message' => 'Invalid book or member.'];
    }

    if (library_reservation_available_copies($conn, $book_id) > 0) {
        return ['ok' => false, 'message' => 'A copy of this book is available right now — use Request to Borrow instead.'];
    }

    $dupq = mysqli_query($conn, "
        SELECT reservation_id FROM library_reservations
        WHERE book_id='$book_id' AND member_id='$member_id'
        AND status IN ('waiting','ready') LIMIT 1
    ");
    if ($dupq && mysqli_num_rows($dupq) > 0) {
        return ['ok' => false, 'message' => 'You are already on the waitlist for this book.'];
    }

    $activeBorrowq = mysqli_query($conn, "
        SELECT bd.borrow_details_id
        FROM borrowdetails bd
        INNER JOIN borrow bo ON bo.borrow_id = bd.borrow_id
        WHERE bo.member_id='$member_id' AND bd.book_id='$book_id'
        AND LOWER(TRIM(bd.borrow_status)) IN ('pending','borrowed','return_requested')
        LIMIT 1
    ");
    if ($activeBorrowq && mysqli_num_rows($activeBorrowq) > 0) {
        return ['ok' => false, 'message' => 'You already have this book borrowed.'];
    }

    $ins = mysqli_query($conn, "
        INSERT INTO library_reservations (book_id, member_id, status, requested_at)
        VALUES ('$book_id', '$member_id', 'waiting', NOW())
    ");
    if (!$ins) {
        return ['ok' => false, 'message' => 'Could not join the waitlist: ' . mysqli_error($conn)];
    }

    $titleq = mysqli_query($conn, "SELECT book_title FROM book WHERE book_id='$book_id' LIMIT 1");
    $title  = ($titleq && ($t = mysqli_fetch_assoc($titleq))) ? $t['book_title'] : 'this book';

    library_notify_librarians(
        $conn,
        'Student Joined Waitlist',
        'A student joined the waitlist for "' . $title . '".',
        'reservations.php'
    );

    return ['ok' => true, 'message' => 'You have joined the waitlist for "' . $title . '".'];
}

/**
 * A member gives up their own waiting/ready reservation. If it was a
 * 'ready' hold, the freed copy is immediately offered to the next
 * student in line.
 */
function library_reservation_leave($conn, $reservation_id, $member_id) {
    $reservation_id = intval($reservation_id);
    $member_id      = intval($member_id);

    $bq = mysqli_query($conn, "
        SELECT book_id FROM library_reservations
        WHERE reservation_id='$reservation_id' AND member_id='$member_id'
        AND status IN ('waiting','ready') LIMIT 1
    ");
    if (!$bq || !mysqli_num_rows($bq)) {
        return false;
    }
    $book_id = intval(mysqli_fetch_assoc($bq)['book_id']);

    $upd = mysqli_query($conn, "
        UPDATE library_reservations
        SET status='cancelled'
        WHERE reservation_id='$reservation_id' AND member_id='$member_id'
        AND status IN ('waiting','ready')
    ");

    if ($upd && mysqli_affected_rows($conn) > 0) {
        library_reservation_promote_next($conn, $book_id);
        return true;
    }
    return false;
}

/**
 * Called right after a copy becomes free (a return, or someone leaving
 * a held reservation). Moves the head of the waiting queue to 'ready',
 * opens their pickup window and notifies them.
 */
function library_reservation_promote_next($conn, $book_id) {
    $book_id = intval($book_id);

    if (library_reservation_available_copies($conn, $book_id) <= 0) {
        return false;
    }

    $nextq = mysqli_query($conn, "
        SELECT reservation_id, member_id FROM library_reservations
        WHERE book_id='$book_id' AND status='waiting'
        ORDER BY requested_at ASC, reservation_id ASC
        LIMIT 1
    ");
    if (!$nextq || !mysqli_num_rows($nextq)) {
        return false;
    }
    $next           = mysqli_fetch_assoc($nextq);
    $reservation_id = intval($next['reservation_id']);
    $member_id      = intval($next['member_id']);

    $expires = date('Y-m-d H:i:s', strtotime('+' . RESERVATION_HOLD_HOURS . ' hours'));

    $upd = mysqli_query($conn, "
        UPDATE library_reservations
        SET status='ready', notified_at=NOW(), expires_at='$expires'
        WHERE reservation_id='$reservation_id'
    ");
    if (!$upd) return false;

    $titleq = mysqli_query($conn, "SELECT book_title FROM book WHERE book_id='$book_id' LIMIT 1");
    $title  = ($titleq && ($t = mysqli_fetch_assoc($titleq))) ? $t['book_title'] : 'A reserved book';

    library_notify_student(
        $conn,
        $member_id,
        'Reserved Book Is Ready',
        'A copy of "' . $title . '" is now being held for you. Request it within '
            . RESERVATION_HOLD_HOURS . ' hours, or it will be offered to the next student in line.',
        'my_reservations.php'
    );

    return true;
}

/**
 * Lazy cleanup: expires any 'ready' hold whose pickup window has passed
 * and cascades the offer to the next student. Safe to call on every
 * page load; it only does work when a hold has actually timed out.
 */
function library_reservation_process_expired($conn) {
    $bookq = mysqli_query($conn, "
        SELECT DISTINCT book_id FROM library_reservations
        WHERE status='ready' AND expires_at IS NOT NULL AND expires_at <= NOW()
    ");
    if (!$bookq) return;

    $book_ids = [];
    while ($row = mysqli_fetch_assoc($bookq)) {
        $book_ids[] = intval($row['book_id']);
    }

    foreach ($book_ids as $book_id) {
        mysqli_query($conn, "
            UPDATE library_reservations
            SET status='expired'
            WHERE book_id='$book_id' AND status='ready'
            AND expires_at IS NOT NULL AND expires_at <= NOW()
        ");
        library_reservation_promote_next($conn, $book_id);
    }
}

/**
 * One call for the two "a copy just came back" endpoints: sweeps any
 * unrelated expired holds, then offers this book's freed copy onward.
 */
function library_reservation_handle_return($conn, $book_id) {
    library_reservation_process_expired($conn);
    library_reservation_promote_next($conn, intval($book_id));
}

/**
 * Called after a librarian approves a borrow request. If the approved
 * member was holding a 'ready' reservation for this exact book, close
 * it out so it stops occupying a queue slot.
 */
function library_reservation_mark_fulfilled($conn, $book_id, $member_id) {
    $book_id   = intval($book_id);
    $member_id = intval($member_id);

    mysqli_query($conn, "
        UPDATE library_reservations
        SET status='fulfilled', fulfilled_at=NOW()
        WHERE book_id='$book_id' AND member_id='$member_id' AND status='ready'
    ");
}
?>
