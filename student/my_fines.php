<?php
include('session.php');
include('../librarian/dbcon.php');

/* ---------- Student ---------- */
$member_id = intval($_SESSION['student_member_id'] ?? 0);

/* ---------- This student's fines ---------- */
$fines_query = mysqli_query(
    $conn,
    "SELECT
        fines.*,
        book.book_title,
        borrow.due_date,
        borrowdetails.date_return

     FROM fines
     LEFT JOIN borrowdetails ON fines.borrow_details_id = borrowdetails.borrow_details_id
     LEFT JOIN borrow        ON borrowdetails.borrow_id = borrow.borrow_id
     LEFT JOIN book          ON borrowdetails.book_id   = book.book_id

     WHERE fines.member_id = '$member_id'
     ORDER BY fines.fine_id DESC"
);

if (!$fines_query) {
    die("Database Error: " . mysqli_error($conn));
}

/* ---------- Helpers ---------- */
function fmt_date($value)
{
    $ts = strtotime((string)$value);
    return $ts ? date('j M Y', $ts) : '';
}

function money($amount)
{
    return '&#2547;' . number_format((float)$amount, 2);
}

/* ---------- Load rows and work out totals in PHP ----------
   FIX: the old page ran three extra SUM/COUNT queries. Everything is now
   calculated from the one result set. Statuses other than Paid/Unpaid are
   also handled instead of being shown as "Unpaid". */
$fines = [];
$unpaid_total = 0.0;
$paid_total   = 0.0;
$unpaid_count = 0;
$paid_count   = 0;

while ($row = mysqli_fetch_assoc($fines_query)) {

    $s = strtolower(trim($row['payment_status'] ?? ''));

    if ($s === 'paid') {
        $row['_group'] = 'paid';
        $paid_total += (float)$row['total_fine'];
        $paid_count++;
    } elseif ($s === 'unpaid') {
        $row['_group'] = 'unpaid';
        $unpaid_total += (float)$row['total_fine'];
        $unpaid_count++;
    } else {
        $row['_group'] = 'other';
    }

    $fines[] = $row;
}

$total_rows = count($fines);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Fines | UIU Central Library</title>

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

/* Sidebar offset comes from navbar.php; wrapper centres in the space left. */
.student-fines-page {
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    padding: 28px 36px 50px;
}

/* ---------- Header ---------- */
.fines-page-header {
    position: relative;
    overflow: hidden;
    margin-bottom: 18px;
    padding: 26px 30px;
    background: linear-gradient(135deg, #101828 0%, #172033 65%, #1e293b 100%);
    border-radius: 16px;
    border-left: 6px solid var(--accent);
    box-shadow: 0 10px 30px rgba(15,23,42,.10);
}
.fines-page-header::after {
    content: "";
    position: absolute;
    width: 240px; height: 240px;
    right: -80px; top: -110px;
    border-radius: 50%;
    background: rgba(249,115,22,.11);
    pointer-events: none;
}
.fines-header-content { position: relative; z-index: 2; }
.fines-page-title {
    margin: 0 0 8px !important;
    color: var(--accent) !important;
    font-size: 30px !important;
    font-weight: 750 !important;
    line-height: 1.25 !important;
    letter-spacing: -.4px;
}
.fines-page-title i { margin-right: 10px; }
.fines-page-subtitle {
    margin: 0 !important;
    max-width: 680px;
    color: #d1d9e5 !important;
    font-size: 15px !important;
    line-height: 1.55 !important;
}

/* ---------- Summary ---------- */
.fines-summary-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 18px;
}
.fines-summary-card {
    display: flex; align-items: center; gap: 16px;
    padding: 20px 22px;
    background: #fff;
    border: 1px solid var(--line);
    border-top: 4px solid var(--accent);
    border-radius: 13px;
    box-shadow: 0 6px 20px rgba(15,23,42,.05);
}
.fines-summary-card.unpaid { border-top-color: #dc2626; }
.fines-summary-card.paid   { border-top-color: #059669; }

.fines-summary-icon {
    flex: 0 0 46px;
    width: 46px; height: 46px;
    display: flex; align-items: center; justify-content: center;
    color: var(--accent); background: #fff4e8;
    border-radius: 11px;
    font-size: 18px;
}
.fines-summary-card.unpaid .fines-summary-icon { color: #dc2626; background: #fef2f2; }
.fines-summary-card.paid   .fines-summary-icon { color: #059669; background: #ecfdf5; }

.fines-summary-value { margin: 0 0 2px; color: var(--ink); font-size: 28px; font-weight: 750; line-height: 1.2; }
.fines-summary-card.unpaid .fines-summary-value { color: #b91c1c; }
.fines-summary-card.paid   .fines-summary-value { color: #047857; }
.fines-summary-label { color: var(--muted); font-size: 14px; line-height: 1.4; }

/* ---------- Alerts ---------- */
.fines-alert,
.no-fines-alert {
    display: flex; align-items: flex-start; gap: 12px;
    margin-bottom: 18px;
    padding: 16px 20px;
    border-radius: 12px;
    font-size: 15px; line-height: 1.6;
}
.fines-alert i, .no-fines-alert i { margin-top: 4px; }
.fines-alert    { color: #7f1d1d; background: #fef2f2; border: 1px solid #fecaca; border-left: 5px solid #dc2626; }
.no-fines-alert { color: #14532d; background: #f0fdf4; border: 1px solid #bbf7d0; border-left: 5px solid #16a34a; }
.fines-alert-title { display: block; margin-bottom: 2px; font-size: 16px; font-weight: 700; }

/* ---------- Filter chips ---------- */
.fines-filters { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 16px; }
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
    color: var(--muted); background: #eef2f7;
    border-radius: 999px;
    font-size: 12px; font-weight: 700; text-align: center;
}
.filter-chip.is-active { color: #fff; background: var(--navy); border-color: var(--navy); }
.filter-chip.is-active .chip-count { color: var(--navy); background: #fff; }

/* ---------- Table card ---------- */
.fines-table-card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 14px;
    box-shadow: 0 7px 22px rgba(15,23,42,.05);
    overflow: hidden;
}
.fines-table-heading {
    display: flex; align-items: center; gap: 10px;
    padding: 16px 22px;
    color: var(--ink);
    background: #f8fafc;
    border-bottom: 1px solid var(--line);
    font-size: 16px; font-weight: 700;
}
.fines-table-heading i { color: var(--accent); }

.fines-table {
    width: 100%;
    margin: 0 !important;
    border: none !important;
    border-collapse: collapse !important;
    table-layout: auto;
}
.fines-table thead th {
    padding: 14px 16px !important;
    color: var(--muted) !important;
    background: #fff !important;
    border: none !important;
    border-bottom: 1px solid var(--line) !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    text-align: left;
}
.fines-table tbody td {
    padding: 20px 16px !important;
    color: var(--ink);
    background: #fff;
    border: none !important;
    border-top: 1px solid #edf0f4 !important;
    font-size: 15px !important;
    line-height: 1.5;
    text-align: left;
    vertical-align: middle;
    overflow-wrap: anywhere;
}
.fines-table th:first-child, .fines-table td:first-child { padding-left: 22px !important; }
.fines-table th:last-child,  .fines-table td:last-child  { padding-right: 22px !important; }
.fines-table tbody tr:first-child td { border-top: none !important; }
.fines-table tbody tr:hover td { background: #fffaf5; }

/* Only the Book column stretches; the rest fit their content. */
.fines-table th:not(:first-child),
.fines-table td:not(:first-child) { width: 1%; white-space: nowrap; overflow-wrap: normal; }

.fine-book-title { color: var(--ink); font-size: 17px; font-weight: 750; line-height: 1.35; }
.fine-date       { font-weight: 600; }
.fine-not-returned { color: var(--muted); font-size: 14px; font-weight: 500; }

/* Overdue + rate */
.fine-overdue-days { display: block; font-weight: 700; }
.fine-rate         { display: block; margin-top: 2px; color: var(--muted); font-size: 13px; }

/* Money */
.fine-money-total { font-size: 17px; font-weight: 750; }

/* Status pills */
.fine-status {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 14px; font-weight: 700; line-height: 1.2;
    white-space: nowrap;
}
.fine-status-paid   { color: #14532d; background: #dcfce7; border: 1px solid #bbf7d0; }
.fine-status-unpaid { color: #7f1d1d; background: #fee2e2; border: 1px solid #fecaca; }
.fine-status-other  { color: #334155; background: #f1f5f9; border: 1px solid var(--line); }

/* ---------- Empty ---------- */
.fines-empty-state { padding: 60px 20px; text-align: center; }
.fines-empty-icon {
    width: 64px; height: 64px;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 16px;
    color: #059669; background: #ecfdf5;
    border-radius: 14px; font-size: 26px;
}
.fines-empty-state h3 { margin: 0 0 8px; color: var(--ink); font-size: 20px; font-weight: 700; }
.fines-empty-state p  { margin: 0; color: var(--muted); font-size: 15px; line-height: 1.6; }
#filterEmpty { display: none; }

/* ---------- Back button ---------- */
.fines-footer-action { margin-top: 18px; }
.back-dashboard-button {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    min-height: 44px; padding: 0 18px;
    color: #fff !important;
    background: #475569 !important;
    border: none !important;
    border-radius: 9px !important;
    font-size: 14px; font-weight: 700;
    text-decoration: none !important;
    text-shadow: none !important;
}
.back-dashboard-button:hover { background: #334155 !important; }
.back-dashboard-button:focus-visible { outline: 3px solid rgba(249,115,22,.45); outline-offset: 2px; }

/* ---------- Narrow windows: rows become stacked cards ---------- */
@media (max-width: 1300px) {
    .fines-table, .fines-table tbody { display: block; width: 100%; }
    .fines-table thead { display: none; }
    .fines-table tbody tr { display: block; padding: 16px 18px; border-top: 1px solid #edf0f4; }
    .fines-table tbody tr:first-child { border-top: none; }
    .fines-table tbody td,
    .fines-table td:first-child,
    .fines-table td:last-child {
        display: block;
        width: 100% !important;
        padding: 6px 0 !important;
        border: none !important;
        background: transparent !important;
        white-space: normal !important;
    }
    .fines-table tbody td[data-label]::before {
        content: attr(data-label);
        display: block;
        margin-bottom: 2px;
        color: var(--muted);
        font-size: 12px; font-weight: 700;
    }
}
@media (max-width: 950px) {
    .fines-summary-grid { grid-template-columns: 1fr; gap: 12px; }
    .fines-page-title { font-size: 25px !important; }
}
@media (max-width: 767px) {
    body { padding-top: 60px !important; }
    .student-fines-page { padding: 17px 14px 40px; }
    .fines-page-header { padding: 22px 20px; }
    .back-dashboard-button { width: 100%; }
}

@media print {
    .fines-footer-action, .fines-filters { display: none !important; }
    body { background: #fff !important; padding: 0 !important; }
    .student-fines-page { width: 100% !important; max-width: none !important; margin: 0 !important; padding: 0 !important; }
    .fines-page-header, .fines-summary-card, .fines-table-card { box-shadow: none !important; border: 1px solid #ddd !important; }
}
</style>
</head>

<body>

<?php include('navbar.php'); ?>

<div class="student-fines-page">

    <!-- Header -->
    <section class="fines-page-header">
        <div class="fines-header-content">
            <h1 class="fines-page-title">
                <i class="fa-solid fa-coins"></i>My Fines
            </h1>
            <p class="fines-page-subtitle">
                Your fine history, what you still owe, and what you have already paid.
            </p>
        </div>
    </section>

    <!-- Summary -->
    <div class="fines-summary-grid">

        <div class="fines-summary-card">
            <div class="fines-summary-icon"><i class="fa-solid fa-list"></i></div>
            <div>
                <div class="fines-summary-value"><?= $total_rows ?></div>
                <div class="fines-summary-label">Fine records</div>
            </div>
        </div>

        <div class="fines-summary-card unpaid">
            <div class="fines-summary-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
            <div>
                <div class="fines-summary-value"><?= money($unpaid_total) ?></div>
                <div class="fines-summary-label">
                    Unpaid balance, <?= $unpaid_count ?> record<?= $unpaid_count === 1 ? '' : 's' ?>
                </div>
            </div>
        </div>

        <div class="fines-summary-card paid">
            <div class="fines-summary-icon"><i class="fa-solid fa-check"></i></div>
            <div>
                <div class="fines-summary-value"><?= money($paid_total) ?></div>
                <div class="fines-summary-label">Total paid</div>
            </div>
        </div>

    </div>

    <!-- Alert -->
    <?php if ($unpaid_total > 0): ?>
        <div class="fines-alert" role="alert">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <div>
                <span class="fines-alert-title">You have an outstanding fine</span>
                Your unpaid balance is <strong><?= money($unpaid_total) ?></strong>.
                Please pay it at the library counter.
            </div>
        </div>
    <?php else: ?>
        <div class="no-fines-alert" role="status">
            <i class="fa-solid fa-circle-check"></i>
            <div>
                <span class="fines-alert-title">You have no unpaid fines</span>
                Your balance is clear. Thank you for returning books on time.
            </div>
        </div>
    <?php endif; ?>

    <?php if ($total_rows > 0): ?>

    <!-- Filters -->
    <div class="fines-filters" role="group" aria-label="Filter fines by status">
        <button type="button" class="filter-chip is-active" data-filter="all">
            All <span class="chip-count"><?= $total_rows ?></span>
        </button>
        <button type="button" class="filter-chip" data-filter="unpaid">
            Unpaid <span class="chip-count"><?= $unpaid_count ?></span>
        </button>
        <button type="button" class="filter-chip" data-filter="paid">
            Paid <span class="chip-count"><?= $paid_count ?></span>
        </button>
    </div>

    <!-- Table -->
    <section class="fines-table-card">

        <div class="fines-table-heading">
            <i class="fa-solid fa-clock-rotate-left"></i> Fine history
        </div>

        <table class="fines-table">
            <thead>
                <tr>
                    <th>Book</th>
                    <th>Due date</th>
                    <th>Returned on</th>
                    <th>Overdue</th>
                    <th>Total fine</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>

            <?php foreach ($fines as $row):
                $days   = intval($row['overdue_days']);
                $due    = fmt_date($row['due_date'] ?? '');
                $ret    = !empty($row['date_return']) ? fmt_date($row['date_return']) : '';
                $group  = $row['_group'];
            ?>
                <tr data-group="<?= $group ?>">

                    <td>
                        <span class="fine-book-title">
                            <?= htmlspecialchars($row['book_title'] ?? 'Unknown book') ?>
                        </span>
                    </td>

                    <td data-label="Due date" class="fine-date">
                        <?= $due !== '' ? $due : '-' ?>
                    </td>

                    <td data-label="Returned on">
                        <?php if ($ret !== ''): ?>
                            <span class="fine-date"><?= $ret ?></span>
                        <?php else: ?>
                            <span class="fine-not-returned">Not returned yet</span>
                        <?php endif; ?>
                    </td>

                    <td data-label="Overdue">
                        <span class="fine-overdue-days"><?= $days ?> day<?= $days === 1 ? '' : 's' ?></span>
                        <span class="fine-rate"><?= money($row['fine_per_day']) ?> per day</span>
                    </td>

                    <td data-label="Total fine" class="fine-money-total">
                        <?= money($row['total_fine']) ?>
                    </td>

                    <td data-label="Status">
                        <?php if ($group === 'paid'): ?>
                            <span class="fine-status fine-status-paid">
                                <i class="fa-solid fa-check"></i> Paid
                            </span>
                        <?php elseif ($group === 'unpaid'): ?>
                            <span class="fine-status fine-status-unpaid">
                                <i class="fa-solid fa-triangle-exclamation"></i> Unpaid
                            </span>
                        <?php else: ?>
                            <span class="fine-status fine-status-other">
                                <?= htmlspecialchars(ucfirst(trim($row['payment_status'] ?? '')) ?: 'Unknown') ?>
                            </span>
                        <?php endif; ?>
                    </td>

                </tr>
            <?php endforeach; ?>

            </tbody>
        </table>

        <!-- Shown when a filter has no matches -->
        <div class="fines-empty-state" id="filterEmpty">
            <div class="fines-empty-icon"><i class="fa-solid fa-filter"></i></div>
            <h3>No fines with this status</h3>
            <p>Choose another filter above to see your other fines.</p>
        </div>

    </section>

    <?php else: ?>

    <section class="fines-table-card">
        <div class="fines-table-heading">
            <i class="fa-solid fa-clock-rotate-left"></i> Fine history
        </div>
        <div class="fines-empty-state">
            <div class="fines-empty-icon"><i class="fa-solid fa-circle-check"></i></div>
            <h3>You have no fines</h3>
            <p>Fines appear here if a book is returned after its due date.</p>
        </div>
    </section>

    <?php endif; ?>

    <div class="fines-footer-action">
        <a href="dashboard.php" class="back-dashboard-button">
            <i class="fa-solid fa-arrow-left"></i> Back to dashboard
        </a>
    </div>

</div>

<script src="../js/jquery-1.7.2.min.js"></script>
<script src="../js/bootstrap.js"></script>

<script>
(function () {
    var chips = document.querySelectorAll('.filter-chip');
    if (!chips.length) return;

    var rows  = document.querySelectorAll('.fines-table tbody tr');
    var table = document.querySelector('.fines-table');
    var empty = document.getElementById('filterEmpty');

    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            var filter  = chip.getAttribute('data-filter');
            var visible = 0;

            chips.forEach(function (c) { c.classList.toggle('is-active', c === chip); });

            rows.forEach(function (row) {
                var show = filter === 'all' || row.getAttribute('data-group') === filter;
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