<?php

include('header.php');
include('session.php');
include('dbcon.php');
include('navbar.php');
include('feature_bootstrap.php');

/* ---------- Sweep expired holds before reading anything ---------- */
library_reservation_process_expired($conn);

/* ---------- Active queue (waiting + ready), grouped by book ---------- */
$active_q = mysqli_query($conn, "
    SELECT * FROM vw_reservation_queue
    ORDER BY book_title ASC, queue_position ASC
");
if (!$active_q) {
    die('Database Error: ' . mysqli_error($conn));
}
$active = [];
$waiting_count = 0;
$ready_count = 0;
$books_with_queue = [];
while ($row = mysqli_fetch_assoc($active_q)) {
    $active[] = $row;
    if ($row['status'] === 'waiting') $waiting_count++;
    if ($row['status'] === 'ready') $ready_count++;
    $books_with_queue[$row['book_id']] = true;
}
$total_active = count($active);
$total_books_queued = count($books_with_queue);

/* ---------- Recent history ---------- */
$history_q = mysqli_query($conn, "
    SELECT
        r.reservation_id,
        r.status,
        r.requested_at,
        r.fulfilled_at,
        b.book_title,
        CONCAT(m.firstname, ' ', m.lastname) AS member_name
    FROM library_reservations r
    JOIN book   b ON b.book_id   = r.book_id
    JOIN member m ON m.member_id = r.member_id
    WHERE r.status IN ('fulfilled', 'cancelled', 'expired')
    ORDER BY r.requested_at DESC
    LIMIT 25
");
if (!$history_q) {
    die('Database Error: ' . mysqli_error($conn));
}
$history = [];
while ($row = mysqli_fetch_assoc($history_q)) {
    $history[] = $row;
}
$total_history = count($history);

$history_meta = [
    'fulfilled' => ['label' => 'Borrowed',  'icon' => 'icon-check-sign',  'class' => 'res-status-completed'],
    'cancelled' => ['label' => 'Cancelled', 'icon' => 'icon-remove-sign', 'class' => 'res-status-rejected'],
    'expired'   => ['label' => 'Expired',   'icon' => 'icon-time',        'class' => 'res-status-pending'],
];

?>

<style>

/* =========================================================
   UIU LIBRARY - RESERVATION QUEUE
   LEFT SIDEBAR COMPATIBLE (matches reports.php / book_requests.php)
   ========================================================= */

html, body {
    margin: 0 !important;
    padding: 0 !important;
    width: 100%;
    max-width: 100%;
}

body {
    margin-left: 240px !important;
    width: calc(100% - 240px) !important;
    max-width: calc(100% - 240px) !important;
    background: #f4f7fb !important;
    color: #172033;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif !important;
    overflow-x: hidden !important;
}

.reservations-admin-page {
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    padding: 28px 36px 50px;
}

/* ---------- Hero ---------- */
.res-admin-hero {
    position: relative;
    overflow: hidden;
    margin-bottom: 22px;
    padding: 28px 32px;
    background: linear-gradient(135deg, #101828 0%, #172033 65%, #1e293b 100%);
    border-radius: 16px;
    border-left: 6px solid #f97316;
    box-shadow: 0 10px 30px rgba(15,23,42,.10);
}
.res-admin-hero::after {
    content: "";
    position: absolute;
    width: 260px; height: 260px;
    right: -90px; top: -120px;
    border-radius: 50%;
    background: rgba(249,115,22,.11);
    pointer-events: none;
}
.res-admin-hero h1 {
    position: relative; z-index: 2;
    margin: 0 0 8px !important;
    color: #f97316 !important;
    font-size: 28px !important;
    font-weight: 750 !important;
}
.res-admin-hero h1 i { margin-right: 10px; }
.res-admin-hero p {
    position: relative; z-index: 2;
    margin: 0 !important;
    max-width: 680px;
    color: #d1d9e5 !important;
    font-size: 14.5px !important;
    line-height: 1.6 !important;
}

/* ---------- Stat cards ---------- */
.res-stat-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 26px;
}
.res-stat-card {
    display: flex; align-items: center; gap: 14px;
    padding: 18px 20px;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 13px;
    box-shadow: 0 6px 18px rgba(15,23,42,.04);
}
.res-stat-icon {
    width: 44px; height: 44px; flex: 0 0 auto;
    display: flex; align-items: center; justify-content: center;
    border-radius: 11px;
    font-size: 18px;
    color: #fff;
}
.res-stat-icon.orange { background: #f97316; }
.res-stat-icon.green  { background: #059669; }
.res-stat-icon.navy   { background: #172033; }
.res-stat-value { font-size: 24px; font-weight: 800; color: #101828; line-height: 1.1; }
.res-stat-label { font-size: 12.5px; color: #5b6678; font-weight: 600; }

/* ---------- Section heading ---------- */
.res-section-title {
    display: flex; align-items: center; gap: 10px;
    margin: 8px 0 12px;
    color: #172033;
    font-size: 17px; font-weight: 750;
}
.res-section-title i { color: #f97316; }
.res-section-count {
    min-width: 24px; padding: 3px 8px;
    color: #5b6678;
    background: #eef2f7;
    border-radius: 999px;
    font-size: 12px; font-weight: 700; text-align: center;
}

/* ---------- Table card ---------- */
.res-table-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    box-shadow: 0 7px 22px rgba(15,23,42,.05);
    overflow: hidden;
    margin-bottom: 28px;
}
.res-admin-table { width: 100%; border-collapse: collapse; table-layout: fixed; }
.res-admin-table thead th {
    padding: 13px 18px;
    color: #5b6678;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    font-size: 12.5px; font-weight: 700;
    text-align: left;
}
.res-admin-table tbody td {
    padding: 16px 18px;
    color: #172033;
    border-top: 1px solid #edf0f4;
    font-size: 14px; line-height: 1.5;
    vertical-align: top;
    overflow-wrap: anywhere;
}
.res-admin-table tbody tr:first-child td { border-top: none; }
.res-admin-table tbody tr:hover td { background: #fffaf5; }

.res-book-title { display: block; font-weight: 700; color: #101828; }
.res-student-name { font-weight: 600; }

.res-status-pill {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 5px 11px;
    border-radius: 999px;
    font-size: 12px; font-weight: 700;
    white-space: nowrap;
}
.res-status-ready     { color: #14532d; background: #dcfce7; border: 1px solid #bbf7d0; }
.res-status-waiting   { color: #7c2d12; background: #ffedd5; border: 1px solid #fed7aa; }
.res-status-completed { color: #1e3a8a; background: #dbeafe; border: 1px solid #bfdbfe; }
.res-status-rejected  { color: #7f1d1d; background: #fee2e2; border: 1px solid #fecaca; }
.res-status-pending   { color: #78350f; background: #fef3c7; border: 1px solid #fde68a; }

.res-cancel-link {
    display: inline-flex; align-items: center; gap: 6px;
    color: #7f1d1d !important;
    background: #fef2f2;
    border: 1px solid #fecaca;
    border-radius: 8px;
    padding: 7px 12px;
    font-size: 12.5px; font-weight: 700;
    text-decoration: none !important;
    white-space: nowrap;
}
.res-cancel-link:hover { background: #fee2e2; }

.res-empty-box { padding: 46px 25px; text-align: center; }
.res-empty-icon {
    width: 52px; height: 52px;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 12px;
    color: #f97316; background: #fff4e8;
    border-radius: 13px; font-size: 20px;
}
.res-empty-box h3 { margin: 0 0 6px; color: #172033; font-size: 16.5px; font-weight: 700; }
.res-empty-box p  { margin: 0; color: #5b6678; font-size: 13.5px; line-height: 1.6; }

.res-inline-banner {
    margin-bottom: 18px;
    padding: 13px 17px;
    border-radius: 10px;
    color: #14532d;
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    font-size: 13.5px; font-weight: 600;
}

@media (max-width: 1100px) {
    body { margin-left: 0 !important; width: 100% !important; max-width: 100% !important; }
    .res-stat-row { grid-template-columns: 1fr; }
}

</style>


<div class="reservations-admin-page">

    <section class="res-admin-hero">
        <h1><i class="icon-time"></i>Reservation Queue</h1>
        <p>
            Every active waitlist entry across the catalogue, ranked FIFO per book.
            When a book is returned, the student at the head of its queue is notified
            automatically and given a hold before the offer moves to the next student.
        </p>
    </section>

    <?php if (isset($_GET['cancelled'])): ?>
        <div class="res-inline-banner">
            <i class="icon-ok-sign"></i> Reservation cancelled and the student notified.
        </div>
    <?php endif; ?>

    <div class="res-stat-row">
        <div class="res-stat-card">
            <div class="res-stat-icon orange"><i class="icon-time"></i></div>
            <div>
                <div class="res-stat-value"><?= $waiting_count ?></div>
                <div class="res-stat-label">Students Waiting</div>
            </div>
        </div>
        <div class="res-stat-card">
            <div class="res-stat-icon green"><i class="icon-bell"></i></div>
            <div>
                <div class="res-stat-value"><?= $ready_count ?></div>
                <div class="res-stat-label">Ready for Pickup</div>
            </div>
        </div>
        <div class="res-stat-card">
            <div class="res-stat-icon navy"><i class="icon-book"></i></div>
            <div>
                <div class="res-stat-value"><?= $total_books_queued ?></div>
                <div class="res-stat-label">Books with a Queue</div>
            </div>
        </div>
    </div>

    <div class="res-section-title">
        <i class="icon-list-ol"></i> Active Queue
        <span class="res-section-count"><?= $total_active ?></span>
    </div>

    <div class="res-table-card">

        <?php if ($total_active > 0): ?>

            <table class="res-admin-table">
                <thead>
                    <tr>
                        <th style="width:26%;">Book</th>
                        <th style="width:20%;">Student</th>
                        <th style="width:16%;">Status</th>
                        <th style="width:22%;">Since / Hold Expires</th>
                        <th style="width:16%;">Action</th>
                    </tr>
                </thead>
                <tbody>

                <?php foreach ($active as $row):
                    $is_ready = ($row['status'] === 'ready');
                    $req_ts   = strtotime($row['requested_at']);
                    $exp_ts   = $row['expires_at'] ? strtotime($row['expires_at']) : null;
                ?>
                    <tr>
                        <td><span class="res-book-title"><?= htmlspecialchars($row['book_title']) ?></span></td>
                        <td><span class="res-student-name"><?= htmlspecialchars($row['member_name']) ?></span></td>
                        <td>
                            <?php if ($is_ready): ?>
                                <span class="res-status-pill res-status-ready"><i class="icon-bell"></i> Ready</span>
                            <?php else: ?>
                                <span class="res-status-pill res-status-waiting"><i class="icon-time"></i> #<?= intval($row['queue_position']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($is_ready && $exp_ts): ?>
                                Until <?= date('j M, g:i A', $exp_ts) ?>
                            <?php elseif ($req_ts): ?>
                                Since <?= date('j M Y', $req_ts) ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="cancel_reservation.php?id=<?= intval($row['reservation_id']) ?>"
                               class="res-cancel-link"
                               onclick="return confirm('Cancel this reservation and notify the student?');">
                                <i class="icon-remove"></i> Cancel
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>

                </tbody>
            </table>

        <?php else: ?>

            <div class="res-empty-box">
                <div class="res-empty-icon"><i class="icon-ok-sign"></i></div>
                <h3>No one is waiting on a book right now</h3>
                <p>Waitlist entries appear here as soon as a student joins the queue for a fully-borrowed title.</p>
            </div>

        <?php endif; ?>

    </div>

    <div class="res-section-title">
        <i class="icon-repeat"></i> Recent History
        <span class="res-section-count"><?= $total_history ?></span>
    </div>

    <div class="res-table-card">

        <?php if ($total_history > 0): ?>

            <table class="res-admin-table">
                <thead>
                    <tr>
                        <th style="width:28%;">Book</th>
                        <th style="width:22%;">Student</th>
                        <th style="width:18%;">Outcome</th>
                        <th style="width:16%;">Requested</th>
                        <th style="width:16%;">Resolved</th>
                    </tr>
                </thead>
                <tbody>

                <?php foreach ($history as $row):
                    $meta   = $history_meta[$row['status']] ?? ['label' => ucfirst($row['status']), 'icon' => 'icon-circle', 'class' => 'res-status-pending'];
                    $req_ts = strtotime($row['requested_at']);
                    $res_ts = $row['fulfilled_at'] ? strtotime($row['fulfilled_at']) : null;
                ?>
                    <tr>
                        <td><span class="res-book-title"><?= htmlspecialchars($row['book_title']) ?></span></td>
                        <td><span class="res-student-name"><?= htmlspecialchars($row['member_name']) ?></span></td>
                        <td>
                            <span class="res-status-pill <?= $meta['class'] ?>">
                                <i class="<?= $meta['icon'] ?>"></i> <?= $meta['label'] ?>
                            </span>
                        </td>
                        <td><?= $req_ts ? date('j M Y', $req_ts) : htmlspecialchars($row['requested_at']) ?></td>
                        <td><?= $res_ts ? date('j M Y', $res_ts) : '—' ?></td>
                    </tr>
                <?php endforeach; ?>

                </tbody>
            </table>

        <?php else: ?>

            <div class="res-empty-box">
                <div class="res-empty-icon"><i class="icon-inbox"></i></div>
                <h3>No reservation history yet</h3>
                <p>Fulfilled, cancelled, and expired reservations will be listed here.</p>
            </div>

        <?php endif; ?>

    </div>

</div>

</body>

</html>
