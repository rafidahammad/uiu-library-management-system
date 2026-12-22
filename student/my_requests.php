<?php
include('session.php');
include('../librarian/dbcon.php');

/* ---------- Student ---------- */
$member_id = intval($_SESSION['student_member_id'] ?? 0);

/* ---------- Requests ---------- */
$result = mysqli_query(
    $conn,
    "SELECT *
     FROM book_requisition
     WHERE member_id = '$member_id'
     ORDER BY request_date DESC"
);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}

/* ---------- Status setup ---------- */
$status_meta = [
    'pending'   => ['label' => 'Pending',   'icon' => 'fa-clock'],
    'approved'  => ['label' => 'Approved',  'icon' => 'fa-circle-check'],
    'rejected'  => ['label' => 'Rejected',  'icon' => 'fa-circle-xmark'],
    'completed' => ['label' => 'Completed', 'icon' => 'fa-check-double'],
];

$counts = ['pending' => 0, 'approved' => 0, 'rejected' => 0, 'completed' => 0];
$requests = [];

while ($row = mysqli_fetch_assoc($result)) {
    $s = strtolower(trim($row['status'] ?? ''));
    if (!isset($status_meta[$s])) {
        $s = 'pending';          // unknown values are treated as pending
    }
    $row['_status'] = $s;
    $counts[$s]++;
    $requests[] = $row;
}

$total = count($requests);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Book Requests | UIU Central Library</title>

<link href="../css/bootstrap.css" rel="stylesheet">
<link href="../css/bootstrap-responsive.css" rel="stylesheet">
<link href="../css/style.css" rel="stylesheet">
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
:root {
    --navy: #101828;
    --ink: #172033;
    --muted: #5b6678;      /* passes contrast on white at 13px+ */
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

/* The sidebar offset comes from navbar.php; this wrapper just centres
   inside the remaining space (same as before, which worked). */
.book-requests-page {
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    padding: 28px 36px 50px;
}

/* ---------- Header ---------- */
.requests-page-header {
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
.requests-page-header::after {
    content: "";
    position: absolute;
    width: 240px; height: 240px;
    right: -80px; top: -110px;
    border-radius: 50%;
    background: rgba(249,115,22,.11);
    pointer-events: none;
}
.requests-header-content { position: relative; z-index: 2; }
.requests-page-title {
    margin: 0 0 8px !important;
    color: var(--accent) !important;
    font-size: 30px !important;
    font-weight: 750 !important;
    line-height: 1.25 !important;
    letter-spacing: -.4px;
}
.requests-page-title i { margin-right: 10px; }
.requests-page-subtitle {
    margin: 0 !important;
    color: #d1d9e5 !important;
    font-size: 15px !important;
    line-height: 1.55 !important;
}
.requests-browse-button {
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
.requests-browse-button:hover { background: var(--accent-dark) !important; }

/* ---------- Filter chips (also act as the summary) ---------- */
.requests-filters {
    display: flex; flex-wrap: wrap; gap: 10px;
    margin-bottom: 16px;
}
.filter-chip {
    display: inline-flex; align-items: center; gap: 8px;
    min-height: 42px; padding: 0 16px;
    color: var(--ink);
    background: #fff;
    border: 1px solid #d5dde8;
    border-radius: 999px;
    font: 600 14px/1 inherit;
    font-family: inherit;
    cursor: pointer;
}
.filter-chip:hover { border-color: #b8c4d4; }
.filter-chip:focus-visible { outline: 3px solid rgba(249,115,22,.45); outline-offset: 2px; }
.filter-chip .chip-count {
    min-width: 24px; padding: 3px 7px;
    color: var(--muted);
    background: #eef2f7;
    border-radius: 999px;
    font-size: 12px; font-weight: 700; text-align: center;
}
.filter-chip.is-active {
    color: #fff;
    background: var(--navy);
    border-color: var(--navy);
}
.filter-chip.is-active .chip-count { color: var(--navy); background: #fff; }

/* ---------- List card ---------- */
.requests-card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 14px;
    box-shadow: 0 7px 22px rgba(15,23,42,.05);
    overflow: hidden;
}

.requests-table {
    width: 100%;
    margin: 0 !important;
    border-collapse: collapse !important;
    table-layout: fixed;
    background: #fff;
}
.requests-table thead th {
    padding: 14px 20px !important;
    color: var(--muted) !important;
    background: #f8fafc !important;
    border: none !important;
    border-bottom: 1px solid var(--line) !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    text-align: left;
}
.requests-table tbody td {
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
.requests-table tbody tr:first-child td { border-top: none !important; }
.requests-table tbody tr:hover td { background: #fffaf5; }

.requests-table th:nth-child(1), .requests-table td:nth-child(1) { width: 34%; }
.requests-table th:nth-child(2), .requests-table td:nth-child(2) { width: 15%; }
.requests-table th:nth-child(3), .requests-table td:nth-child(3) { width: 19%; }
.requests-table th:nth-child(4), .requests-table td:nth-child(4) { width: 32%; }

/* Book cell */
.request-book-title {
    display: block;
    margin-bottom: 4px;
    color: var(--ink);
    font-size: 17px;
    font-weight: 750;
    line-height: 1.35;
}
.request-book-author { display: block; color: var(--ink); font-size: 14px; }
.request-book-isbn   { display: block; margin-top: 2px; color: var(--muted); font-size: 13px; }

/* Date cell */
.request-date-day  { display: block; font-weight: 600; }
.request-date-time { display: block; margin-top: 2px; color: var(--muted); font-size: 13px; }

/* Status pill */
.request-status {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 7px 13px;
    border-radius: 999px;
    font-size: 14px; font-weight: 700; line-height: 1.2;
    white-space: nowrap;          /* keep "Approved" on one line */
}
.requests-table td[data-label="Status"] { overflow-wrap: normal; }
.status-pending   { color: #7c2d12; background: #ffedd5; border: 1px solid #fed7aa; }
.status-approved  { color: #14532d; background: #dcfce7; border: 1px solid #bbf7d0; }
.status-rejected  { color: #7f1d1d; background: #fee2e2; border: 1px solid #fecaca; }
.status-completed { color: #1e3a8a; background: #dbeafe; border: 1px solid #bfdbfe; }

/* Note cell */
.request-note { color: var(--ink); font-size: 14px; line-height: 1.55; }
.request-note-empty { color: var(--muted); font-size: 14px; }

/* Empty states */
.empty-request-box { padding: 60px 25px; text-align: center; }
.empty-request-icon {
    width: 60px; height: 60px;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 16px;
    color: var(--accent); background: #fff4e8;
    border-radius: 14px; font-size: 24px;
}
.empty-request-box h3 { margin: 0 0 8px; color: var(--ink); font-size: 20px; font-weight: 700; }
.empty-request-box p  { margin: 0 0 20px; color: var(--muted); font-size: 15px; line-height: 1.6; }
.empty-browse-button {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    min-height: 44px; padding: 0 18px;
    color: #fff !important; background: var(--accent) !important;
    border-radius: 9px !important;
    font-size: 14px; font-weight: 700;
    text-decoration: none !important;
}
.empty-browse-button:hover { background: var(--accent-dark) !important; }
#filterEmpty { display: none; }

/* ---------- Tablet / mobile: each row becomes a stacked card ---------- */
@media (max-width: 900px) {
    .requests-page-header { flex-direction: column; align-items: flex-start; }
    .requests-page-title { font-size: 25px !important; }

    .requests-table, .requests-table tbody { display: block; width: 100%; }
    .requests-table thead { display: none; }
    .requests-table tbody tr {
        display: block;
        padding: 16px 18px;
        border-top: 1px solid #edf0f4;
    }
    .requests-table tbody tr:first-child { border-top: none; }
    .requests-table tbody td {
        display: block;
        width: 100% !important;
        padding: 6px 0 !important;
        border: none !important;
        background: transparent !important;
    }
    .requests-table tbody td[data-label]::before {
        content: attr(data-label);
        display: block;
        margin-bottom: 2px;
        color: var(--muted);
        font-size: 12px; font-weight: 700;
    }
    .requests-table tbody td:first-child::before { display: none; }
}
@media (max-width: 767px) {
    body { padding-top: 60px !important; }
    .book-requests-page { padding: 17px 14px 40px; }
    .requests-page-header { padding: 22px 20px; }
    .requests-browse-button { width: 100%; }
}

@media print {
    .requests-filters, .requests-browse-button { display: none !important; }
    body { background: #fff !important; padding: 0 !important; }
    .book-requests-page { width: 100% !important; max-width: none !important; margin: 0 !important; }
    .requests-page-header, .requests-card { box-shadow: none !important; border: 1px solid #ddd !important; }
}
</style>
</head>

<body>

<?php include('navbar.php'); ?>

<div class="book-requests-page">

    <!-- Header -->
    <section class="requests-page-header">
        <div class="requests-header-content">
            <h1 class="requests-page-title">
                <i class="fa-solid fa-list-check"></i>My Book Requests
            </h1>
            <p class="requests-page-subtitle">
                Check the status of every book you have requested.
            </p>
        </div>

        <a href="books.php" class="requests-browse-button">
            <i class="fa-solid fa-book"></i> Browse available books
        </a>
    </section>

    <?php if ($total > 0): ?>

    <!-- Filters -->
    <div class="requests-filters" role="group" aria-label="Filter requests by status">
        <button type="button" class="filter-chip is-active" data-filter="all">
            All <span class="chip-count"><?= $total ?></span>
        </button>
        <?php foreach ($status_meta as $key => $meta): ?>
            <button type="button" class="filter-chip" data-filter="<?= $key ?>">
                <?= $meta['label'] ?> <span class="chip-count"><?= $counts[$key] ?></span>
            </button>
        <?php endforeach; ?>
    </div>

    <!-- List -->
    <section class="requests-card">

        <table class="requests-table" cellpadding="0" cellspacing="0" border="0">
            <thead>
                <tr>
                    <th>Book</th>
                    <th>Requested on</th>
                    <th>Status</th>
                    <th>Librarian note</th>
                </tr>
            </thead>
            <tbody>

            <?php foreach ($requests as $row):
                $s    = $row['_status'];
                $meta = $status_meta[$s];
                $ts   = strtotime($row['request_date']);
                $note = trim($row['librarian_note'] ?? '');
            ?>
                <tr data-status="<?= $s ?>">

                    <td>
                        <span class="request-book-title"><?= htmlspecialchars($row['book_title']) ?></span>
                        <span class="request-book-author"><?= htmlspecialchars($row['author']) ?></span>
                        <span class="request-book-isbn">ISBN <?= htmlspecialchars($row['isbn']) ?></span>
                    </td>

                    <td data-label="Requested on">
                        <?php if ($ts): ?>
                            <span class="request-date-day"><?= date('j M Y', $ts) ?></span>
                            <span class="request-date-time"><?= date('g:i A', $ts) ?></span>
                        <?php else: ?>
                            <span class="request-date-day"><?= htmlspecialchars($row['request_date']) ?></span>
                        <?php endif; ?>
                    </td>

                    <td data-label="Status">
                        <span class="request-status status-<?= $s ?>">
                            <i class="fa-solid <?= $meta['icon'] ?>"></i> <?= $meta['label'] ?>
                        </span>
                    </td>

                    <td data-label="Librarian note">
                        <?php if ($note !== ''): ?>
                            <div class="request-note"><?= htmlspecialchars($note) ?></div>
                        <?php else: ?>
                            <span class="request-note-empty">No note yet</span>
                        <?php endif; ?>
                    </td>

                </tr>
            <?php endforeach; ?>

            </tbody>
        </table>

        <!-- Shown when a filter has no matches -->
        <div class="empty-request-box" id="filterEmpty">
            <div class="empty-request-icon"><i class="fa-solid fa-filter"></i></div>
            <h3>No requests with this status</h3>
            <p>Choose another status above to see your other requests.</p>
        </div>

    </section>

    <?php else: ?>

    <section class="requests-card">
        <div class="empty-request-box">
            <div class="empty-request-icon"><i class="fa-solid fa-inbox"></i></div>
            <h3>You haven't requested any books yet</h3>
            <p>Find a book in the library collection and select Request Book.</p>
            <a href="books.php" class="empty-browse-button">
                <i class="fa-solid fa-book"></i> Browse available books
            </a>
        </div>
    </section>

    <?php endif; ?>

</div>

<script src="../js/jquery-1.7.2.min.js"></script>
<script src="../js/bootstrap.js"></script>

<script>
(function () {
    var chips = document.querySelectorAll('.filter-chip');
    if (!chips.length) return;

    var rows  = document.querySelectorAll('.requests-table tbody tr');
    var table = document.querySelector('.requests-table');
    var empty = document.getElementById('filterEmpty');

    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            var filter  = chip.getAttribute('data-filter');
            var visible = 0;

            chips.forEach(function (c) { c.classList.toggle('is-active', c === chip); });

            rows.forEach(function (row) {
                var show = filter === 'all' || row.getAttribute('data-status') === filter;
                row.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            table.style.display = visible ? '' : 'none';
            empty.style.display = visible ? 'none' : 'block';
        });
    });
})();
</script>

</body>
</html>