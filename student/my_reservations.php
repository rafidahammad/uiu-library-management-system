<?php
include('session.php');
include('../librarian/dbcon.php');
include('feature_bootstrap.php');

/* ---------- Student ---------- */
$member_id = intval($_SESSION['student_member_id'] ?? 0);

/* ---------- Sweep expired holds before reading anything ---------- */
if (function_exists('library_reservation_process_expired')) {
    library_reservation_process_expired($conn);
}

/* ---------- Flash message (join_waitlist.php / leave_waitlist.php) ---------- */
$flash_message = '';
$flash_type    = '';

if (isset($_GET['joined'])) {
    $flash_message = 'You have joined the waitlist. We will notify you when a copy is free.';
    $flash_type    = 'success';
} elseif (isset($_GET['joinerror'])) {
    $flash_message = $_GET['joinerror'];
    $flash_type    = 'error';
} elseif (isset($_GET['left'])) {
    $flash_message = 'You have left the waitlist.';
    $flash_type    = 'success';
} elseif (isset($_GET['leaveerror'])) {
    $flash_message = 'Could not update your waitlist entry. Please try again.';
    $flash_type    = 'error';
}

/* ---------- Active reservations (waiting or ready) ---------- */
$active_result = mysqli_query(
    $conn,
    "SELECT *
     FROM vw_reservation_queue
     WHERE member_id = '$member_id'
     ORDER BY (status = 'ready') DESC, requested_at ASC"
);

if (!$active_result) {
    die('Database Error: ' . mysqli_error($conn));
}

$active_reservations = [];
while ($row = mysqli_fetch_assoc($active_result)) {
    $active_reservations[] = $row;
}
$total_active = count($active_reservations);

/* ---------- Past reservations (history) ---------- */
$history_result = mysqli_query(
    $conn,
    "SELECT
        r.reservation_id,
        r.status,
        r.requested_at,
        r.fulfilled_at,
        b.book_title,
        b.author
     FROM library_reservations r
     JOIN book b ON b.book_id = r.book_id
     WHERE r.member_id = '$member_id'
     AND r.status IN ('fulfilled', 'cancelled', 'expired')
     ORDER BY r.requested_at DESC
     LIMIT 25"
);

if (!$history_result) {
    die('Database Error: ' . mysqli_error($conn));
}

$history = [];
while ($row = mysqli_fetch_assoc($history_result)) {
    $history[] = $row;
}
$total_history = count($history);

$history_meta = [
    'fulfilled' => ['label' => 'Borrowed',  'icon' => 'fa-check-double', 'class' => 'status-completed'],
    'cancelled' => ['label' => 'Cancelled', 'icon' => 'fa-circle-xmark', 'class' => 'status-rejected'],
    'expired'   => ['label' => 'Expired',   'icon' => 'fa-hourglass-end', 'class' => 'status-pending'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Reservations | UIU Central Library</title>

<link href="../css/bootstrap.css" rel="stylesheet">
<link href="../css/bootstrap-responsive.css" rel="stylesheet">
<link href="../css/style.css" rel="stylesheet">
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
:root {
    --navy: #101828;
    --ink: #172033;
    --muted: #5b6678;
    --line: #e2e8f0;
    --accent: #f97316;
    --accent-dark: #ea580c;
}

*, *::before, *::after { box-sizing: border-box; }

html, body {
    margin: 0 !important;
    max-width: 100% !important;
}
body {
    background: #f4f7fb !important;
    color: var(--ink) !important;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif !important;
    overflow-x: hidden !important;
}

.reservations-page {
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    padding: 28px 36px 50px;
}

/* ---------- Header ---------- */
.reservations-page-header {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 18px;
    padding: 26px 30px;
    background: linear-gradient(135deg, #101828 0%, #172033 65%, #1e293b 100%);
    border-radius: 16px;
    border-left: 6px solid var(--accent);
    box-shadow: 0 10px 30px rgba(15,23,42,.10);
}
.reservations-page-header::after {
    content: "";
    position: absolute;
    width: 240px; height: 240px;
    right: -80px; top: -110px;
    border-radius: 50%;
    background: rgba(249,115,22,.11);
    pointer-events: none;
}
.reservations-header-content { position: relative; z-index: 2; }
.reservations-page-title {
    margin: 0 0 8px !important;
    color: var(--accent) !important;
    font-size: 30px !important;
    font-weight: 750 !important;
    line-height: 1.25 !important;
    letter-spacing: -.4px;
}
.reservations-page-title i { margin-right: 10px; }
.reservations-page-subtitle {
    margin: 0 !important;
    max-width: 640px;
    color: #d1d9e5 !important;
    font-size: 15px !important;
    line-height: 1.55 !important;
}
.reservations-browse-button {
    position: relative; z-index: 2;
    flex: 0 0 auto;
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    min-height: 46px; padding: 0 20px;
    color: #fff !important;
    background: var(--accent) !important;
    border: none !important;
    border-radius: 9px !important;
    font-size: 14px; font-weight: 700;
    text-decoration: none !important;
    text-shadow: none !important;
    box-shadow: none !important;
}
.reservations-browse-button:hover { background: var(--accent-dark) !important; }

/* ---------- Flash message ---------- */
.reservations-message {
    display: flex; align-items: flex-start; gap: 10px;
    margin-bottom: 18px;
    padding: 15px 18px;
    border-radius: 11px;
    font-size: 15px; line-height: 1.55;
}
.reservations-message i { margin-top: 3px; }
.reservations-error   { color: #7f1d1d; background: #fef2f2; border: 1px solid #fecaca; border-left: 5px solid #dc2626; }
.reservations-success { color: #14532d; background: #f0fdf4; border: 1px solid #bbf7d0; border-left: 5px solid #16a34a; }

/* ---------- Section heading ---------- */
.reservations-section-title {
    display: flex; align-items: center; gap: 10px;
    margin: 26px 0 12px;
    color: var(--ink);
    font-size: 18px; font-weight: 750;
}
.reservations-section-title:first-of-type { margin-top: 0; }
.reservations-section-title i { color: var(--accent); }
.reservations-section-count {
    min-width: 24px; padding: 3px 8px;
    color: var(--muted);
    background: #eef2f7;
    border-radius: 999px;
    font-size: 12px; font-weight: 700; text-align: center;
}

/* ---------- List card ---------- */
.reservations-card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 14px;
    box-shadow: 0 7px 22px rgba(15,23,42,.05);
    overflow: hidden;
    margin-bottom: 8px;
}

.reservations-table {
    width: 100%;
    margin: 0 !important;
    border-collapse: collapse !important;
    table-layout: fixed;
    background: #fff;
}
.reservations-table thead th {
    padding: 14px 20px !important;
    color: var(--muted) !important;
    background: #f8fafc !important;
    border: none !important;
    border-bottom: 1px solid var(--line) !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    text-align: left;
}
.reservations-table tbody td {
    padding: 20px !important;
    color: var(--ink);
    background: #fff;
    border: none !important;
    border-top: 1px solid #edf0f4 !important;
    font-size: 15px !important;
    line-height: 1.5;
    text-align: left;
    vertical-align: top;
    overflow-wrap: anywhere;
}
.reservations-table tbody tr:first-child td { border-top: none !important; }
.reservations-table tbody tr:hover td { background: #fffaf5; }

.reservations-table th:nth-child(1), .reservations-table td:nth-child(1) { width: 30%; }
.reservations-table th:nth-child(2), .reservations-table td:nth-child(2) { width: 18%; }
.reservations-table th:nth-child(3), .reservations-table td:nth-child(3) { width: 24%; }
.reservations-table th:nth-child(4), .reservations-table td:nth-child(4) { width: 28%; }

.res-book-title  { display: block; margin-bottom: 4px; color: var(--ink); font-size: 17px; font-weight: 750; line-height: 1.35; }
.res-book-author { display: block; color: var(--muted); font-size: 14px; }

.res-status {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 13px; font-weight: 700; line-height: 1.2;
    white-space: nowrap;
}
.status-ready      { color: #14532d; background: #dcfce7; border: 1px solid #bbf7d0; }
.status-waiting    { color: #7c2d12; background: #ffedd5; border: 1px solid #fed7aa; }
.status-completed  { color: #1e3a8a; background: #dbeafe; border: 1px solid #bfdbfe; }
.status-rejected   { color: #7f1d1d; background: #fee2e2; border: 1px solid #fecaca; }
.status-pending    { color: #78350f; background: #fef3c7; border: 1px solid #fde68a; }

.res-action-button {
    display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    min-height: 40px; padding: 0 16px;
    border-radius: 9px !important;
    font-size: 13px; font-weight: 700;
    text-decoration: none !important;
    text-shadow: none !important;
    box-shadow: none !important;
    white-space: nowrap;
    margin-right: 8px;
    margin-bottom: 6px;
}
.res-action-request { color: #fff !important; background: #059669 !important; border: none !important; }
.res-action-request:hover { background: #047857 !important; }
.res-action-leave { color: #7f1d1d !important; background: #fef2f2 !important; border: 1px solid #fecaca !important; }
.res-action-leave:hover { background: #fee2e2 !important; }

/* ---------- Empty states ---------- */
.empty-res-box { padding: 50px 25px; text-align: center; }
.empty-res-icon {
    width: 56px; height: 56px;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 14px;
    color: var(--accent); background: #fff4e8;
    border-radius: 14px; font-size: 22px;
}
.empty-res-box h3 { margin: 0 0 6px; color: var(--ink); font-size: 18px; font-weight: 700; }
.empty-res-box p  { margin: 0; color: var(--muted); font-size: 14px; line-height: 1.6; }

/* ---------- Tablet / mobile ---------- */
@media (max-width: 900px) {
    .reservations-page-header { flex-direction: column; align-items: flex-start; }
    .reservations-page-title { font-size: 25px !important; }

    .reservations-table, .reservations-table tbody { display: block; width: 100%; }
    .reservations-table thead { display: none; }
    .reservations-table tbody tr {
        display: block;
        padding: 16px 18px;
        border-top: 1px solid #edf0f4;
    }
    .reservations-table tbody tr:first-child { border-top: none; }
    .reservations-table tbody td {
        display: block;
        width: 100% !important;
        padding: 6px 0 !important;
        border: none !important;
        background: transparent !important;
    }
    .reservations-table tbody td[data-label]::before {
        content: attr(data-label);
        display: block;
        margin-bottom: 2px;
        color: var(--muted);
        font-size: 12px; font-weight: 700;
    }
    .reservations-table tbody td:first-child::before { display: none; }
}
@media (max-width: 767px) {
    body { padding-top: 60px !important; }
    .reservations-page { padding: 17px 14px 40px; }
    .reservations-page-header { padding: 22px 20px; }
    .reservations-browse-button { width: 100%; }
}
</style>
</head>

<body>

<?php include('navbar.php'); ?>

<div class="reservations-page">

    <!-- Header -->
    <section class="reservations-page-header">
        <div class="reservations-header-content">
            <h1 class="reservations-page-title">
                <i class="fa-solid fa-hourglass-half"></i>My Reservations
            </h1>
            <p class="reservations-page-subtitle">
                Books you are waiting for, and books currently held for you.
                Waitlist position updates live as other students join or leave.
            </p>
        </div>

        <a href="books.php" class="reservations-browse-button">
            <i class="fa-solid fa-book"></i> Browse available books
        </a>
    </section>

    <!-- Message -->
    <?php if ($flash_message !== ''): ?>
        <div class="reservations-message <?= $flash_type === 'success' ? 'reservations-success' : 'reservations-error' ?>" role="alert">
            <i class="fa-solid <?= $flash_type === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation' ?>"></i>
            <span><?= htmlspecialchars($flash_message) ?></span>
        </div>
    <?php endif; ?>

    <!-- ================= ACTIVE ================= -->
    <div class="reservations-section-title">
        <i class="fa-solid fa-list-ol"></i>
        Active Waitlist
        <span class="reservations-section-count"><?= $total_active ?></span>
    </div>

    <section class="reservations-card">

        <?php if ($total_active > 0): ?>

            <table class="reservations-table" cellpadding="0" cellspacing="0" border="0">
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Status</th>
                        <th>Since / Hold expires</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                <?php foreach ($active_reservations as $row):
                    $is_ready = ($row['status'] === 'ready');
                    $req_ts   = strtotime($row['requested_at']);
                    $exp_ts   = $row['expires_at'] ? strtotime($row['expires_at']) : null;
                ?>
                    <tr>
                        <td>
                            <span class="res-book-title"><?= htmlspecialchars($row['book_title']) ?></span>
                        </td>

                        <td data-label="Status">
                            <?php if ($is_ready): ?>
                                <span class="res-status status-ready">
                                    <i class="fa-solid fa-bell"></i> Ready for pickup
                                </span>
                            <?php else: ?>
                                <span class="res-status status-waiting">
                                    <i class="fa-solid fa-clock"></i> #<?= intval($row['queue_position']) ?> in line
                                </span>
                            <?php endif; ?>
                        </td>

                        <td data-label="Since / Hold expires">
                            <?php if ($is_ready && $exp_ts): ?>
                                Held until <?= date('j M Y, g:i A', $exp_ts) ?>
                            <?php elseif ($req_ts): ?>
                                Joined <?= date('j M Y', $req_ts) ?>
                            <?php endif; ?>
                        </td>

                        <td data-label="Action">
                            <?php if ($is_ready): ?>
                                <a href="request_book.php?id=<?= intval($row['book_id']) ?>" class="res-action-button res-action-request">
                                    <i class="fa-solid fa-plus"></i> Request to Borrow
                                </a>
                            <?php endif; ?>
                            <a href="leave_waitlist.php?id=<?= intval($row['reservation_id']) ?>&return=<?= urlencode('my_reservations.php') ?>"
                               class="res-action-button res-action-leave"
                               onclick="return confirm('<?= $is_ready ? 'Give up your held copy of this book?' : 'Leave the waitlist for this book?' ?>');">
                                <i class="fa-solid fa-xmark"></i> <?= $is_ready ? 'Give Up Hold' : 'Leave Waitlist' ?>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>

                </tbody>
            </table>

        <?php else: ?>

            <div class="empty-res-box">
                <div class="empty-res-icon"><i class="fa-solid fa-circle-check"></i></div>
                <h3>You're not waiting on any books</h3>
                <p>When every copy of a book is out, you can join its waitlist from the book's details page.</p>
            </div>

        <?php endif; ?>

    </section>

    <!-- ================= HISTORY ================= -->
    <div class="reservations-section-title">
        <i class="fa-solid fa-clock-rotate-left"></i>
        Reservation History
        <span class="reservations-section-count"><?= $total_history ?></span>
    </div>

    <section class="reservations-card">

        <?php if ($total_history > 0): ?>

            <table class="reservations-table" cellpadding="0" cellspacing="0" border="0">
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Outcome</th>
                        <th>Requested on</th>
                        <th>Resolved</th>
                    </tr>
                </thead>
                <tbody>

                <?php foreach ($history as $row):
                    $s      = $row['status'];
                    $meta   = $history_meta[$s] ?? ['label' => ucfirst($s), 'icon' => 'fa-circle', 'class' => 'status-pending'];
                    $req_ts = strtotime($row['requested_at']);
                    $res_ts = $row['fulfilled_at'] ? strtotime($row['fulfilled_at']) : null;
                ?>
                    <tr>
                        <td>
                            <span class="res-book-title"><?= htmlspecialchars($row['book_title']) ?></span>
                            <span class="res-book-author">By <?= htmlspecialchars($row['author']) ?></span>
                        </td>

                        <td data-label="Outcome">
                            <span class="res-status <?= $meta['class'] ?>">
                                <i class="fa-solid <?= $meta['icon'] ?>"></i> <?= $meta['label'] ?>
                            </span>
                        </td>

                        <td data-label="Requested on">
                            <?= $req_ts ? date('j M Y', $req_ts) : htmlspecialchars($row['requested_at']) ?>
                        </td>

                        <td data-label="Resolved">
                            <?= $res_ts ? date('j M Y', $res_ts) : '—' ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

                </tbody>
            </table>

        <?php else: ?>

            <div class="empty-res-box">
                <div class="empty-res-icon"><i class="fa-solid fa-inbox"></i></div>
                <h3>No past reservations yet</h3>
                <p>Waitlist entries you leave, that expire, or that turn into a borrow will show up here.</p>
            </div>

        <?php endif; ?>

    </section>

</div>

<script src="../js/jquery-1.7.2.min.js"></script>
<script src="../js/bootstrap.js"></script>

</body>
</html>
