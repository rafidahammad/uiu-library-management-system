<?php
include('session.php');
include('../librarian/dbcon.php');
include('feature_bootstrap.php');

/* ---------- Student ---------- */
$member_id = intval($_SESSION['student_member_id'] ?? 0);

/* ---------- Return success message ---------- */
$returned = isset($_GET['returned']);

/* ---------- Borrowing records ---------- */
$q = mysqli_query(
    $conn,
    "SELECT
        bd.borrow_details_id,
        bd.borrow_status,
        bd.date_return,

        b.date_borrow,
        b.due_date,

        book.book_id,
        book.book_title,
        book.author,

        COALESCE(f.total_fine, 0)      AS total_fine,
        COALESCE(f.payment_status, '') AS fine_status

     FROM borrow b
     INNER JOIN borrowdetails bd ON bd.borrow_id = b.borrow_id
     INNER JOIN book             ON book.book_id = bd.book_id
     LEFT JOIN fines f           ON f.borrow_details_id = bd.borrow_details_id

     WHERE b.member_id = '$member_id'

     ORDER BY b.borrow_id DESC, bd.borrow_details_id DESC"
);

if (!$q) {
    die('Borrow Records Query Error: ' . mysqli_error($conn));
}

/* ---------- Helpers ---------- */
$active_statuses = ['pending', 'borrowed', 'return_requested'];

$status_labels = [
    'pending'          => 'Pending',
    'borrowed'         => 'Borrowed',
    'return_requested' => 'Return requested',
    'returned'         => 'Returned',
];

function fmt_date($value)
{
    $ts = strtotime((string)$value);
    return $ts ? date('j M Y', $ts) : htmlspecialchars((string)$value);
}

/* ---------- Load rows and count groups ---------- */
$records = [];
$count_active = 0;
$count_returned = 0;

while ($r = mysqli_fetch_assoc($q)) {

    $s = strtolower(trim($r['borrow_status']));
    $r['_status'] = $s;

    if (in_array($s, $active_statuses, true)) {
        $r['_group'] = 'active';
        $count_active++;
    } elseif ($s === 'returned') {
        $r['_group'] = 'returned';
        $count_returned++;
    } else {
        $r['_group'] = 'other';
    }

    $due_ts = strtotime((string)$r['due_date']);
    $r['_overdue'] = ($r['_group'] === 'active' && $s !== 'pending' && $due_ts && $due_ts < strtotime('today'));

    $records[] = $r;
}

$total_records = count($records);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>My Borrowed Books | UIU Library</title>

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
.borrowed-books-page {
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    padding: 28px 36px 50px;
}

/* ---------- Header ---------- */
.borrowed-page-header {
    position: relative;
    overflow: hidden;
    display: flex; align-items: center; justify-content: space-between; gap: 20px;
    margin-bottom: 18px;
    padding: 26px 30px;
    background: linear-gradient(135deg, #101828 0%, #172033 65%, #1e293b 100%);
    border-radius: 16px;
    border-left: 6px solid var(--accent);
    box-shadow: 0 10px 30px rgba(15,23,42,.10);
}
.borrowed-page-header::after {
    content: "";
    position: absolute;
    width: 240px; height: 240px;
    right: -80px; top: -110px;
    border-radius: 50%;
    background: rgba(249,115,22,.11);
    pointer-events: none;
}
.borrowed-header-content { position: relative; z-index: 2; }
.borrowed-page-title {
    margin: 0 0 8px !important;
    color: var(--accent) !important;
    font-size: 30px !important;
    font-weight: 750 !important;
    line-height: 1.25 !important;
    letter-spacing: -.4px;
}
.borrowed-page-title i { margin-right: 10px; }
.borrowed-page-subtitle {
    margin: 0 !important;
    max-width: 680px;
    color: #d1d9e5 !important;
    font-size: 15px !important;
    line-height: 1.55 !important;
}
.borrowed-record-count {
    position: relative; z-index: 2;
    flex: 0 0 auto;
    min-width: 100px;
    padding: 10px 18px;
    text-align: center;
    background: rgba(249,115,22,.14);
    border: 1px solid rgba(249,115,22,.30);
    border-radius: 12px;
}
.borrowed-record-count strong { display: block; color: #fff; font-size: 24px; line-height: 1.15; }
.borrowed-record-count span   { display: block; margin-top: 2px; color: #fdba74; font-size: 13px; font-weight: 600; }

/* ---------- Success ---------- */
.borrowed-success {
    display: flex; align-items: flex-start; gap: 12px;
    margin-bottom: 18px;
    padding: 15px 18px;
    color: #14532d;
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-left: 5px solid #16a34a;
    border-radius: 11px;
    font-size: 15px; line-height: 1.55;
}
.borrowed-success i { margin-top: 3px; color: #16a34a; }

/* ---------- Filter chips ---------- */
.borrowed-filters { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 16px; }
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

/* ---------- Card ---------- */
.borrowed-table-card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 14px;
    box-shadow: 0 7px 22px rgba(15,23,42,.05);
    overflow: hidden;
}
.borrowed-table-heading {
    display: flex; align-items: center; gap: 10px;
    padding: 16px 22px;
    color: var(--ink);
    background: #f8fafc;
    border-bottom: 1px solid var(--line);
    font-size: 16px; font-weight: 700;
}
.borrowed-table-heading i { color: var(--accent); }

/* ---------- Table ---------- */
.borrowed-table {
    width: 100%;
    margin: 0 !important;
    border: none !important;
    border-collapse: collapse !important;
    table-layout: auto;
}
.borrowed-table thead th {
    padding: 14px 20px !important;
    color: var(--muted) !important;
    background: #fff !important;
    border: none !important;
    border-bottom: 1px solid var(--line) !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    text-align: left;
}
.borrowed-table tbody td {
    padding: 20px !important;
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
.borrowed-table tbody tr:first-child td { border-top: none !important; }
.borrowed-table tbody tr:hover td { background: #fffaf5; }

/* Only the Book column stretches; the rest size to their content, so pills
   and buttons are never cut off or wrapped. */
.borrowed-table th:not(:first-child),
.borrowed-table td:not(:first-child) { width: 1%; white-space: nowrap; overflow-wrap: normal; }

.borrowed-book-title {
    display: block;
    margin-bottom: 3px;
    color: var(--ink) !important;
    font-size: 17px; font-weight: 750; line-height: 1.35;
    text-decoration: none !important;
}
.borrowed-book-title:hover { color: var(--accent-dark) !important; text-decoration: underline !important; }
.borrowed-book-author { color: var(--muted); font-size: 14px; }

.borrowed-date { font-weight: 600; }

/* Pills */
.borrowed-status,
.overdue-flag,
.borrowed-fine-status,
.borrowed-completed {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 14px; font-weight: 700; line-height: 1.2;
    white-space: nowrap;
}
.status-pending          { color: #7c2d12; background: #ffedd5; border: 1px solid #fed7aa; }
.status-borrowed         { color: #1e3a8a; background: #dbeafe; border: 1px solid #bfdbfe; }
.status-return_requested { color: #581c87; background: #f3e8ff; border: 1px solid #e9d5ff; }
.status-returned         { color: #14532d; background: #dcfce7; border: 1px solid #bbf7d0; }
.status-other            { color: #334155; background: #f1f5f9; border: 1px solid #e2e8f0; }

.overdue-flag { display: inline-flex; margin-top: 6px; color: #7f1d1d; background: #fee2e2; border: 1px solid #fecaca; font-size: 13px; }
.flag-line { display: block; }

.borrowed-return-date { display: block; margin-top: 6px; color: var(--muted); font-size: 13px; }

/* Fine */
.borrowed-fine { display: block; color: #991b1b; font-size: 16px; font-weight: 750; }
.fine-paid   { color: #14532d; background: #dcfce7; border: 1px solid #bbf7d0; }
.fine-unpaid { color: #7f1d1d; background: #fee2e2; border: 1px solid #fecaca; }
.borrowed-fine-status { margin-top: 6px; padding: 4px 10px; font-size: 13px; }
.borrowed-no-fine { color: var(--muted); font-size: 14px; }

/* Action */
.borrowed-return-button,
.browse-books-button,
.back-dashboard-button {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    min-height: 44px; padding: 0 18px;
    border-radius: 9px !important;
    font-size: 14px; font-weight: 700;
    text-decoration: none !important;
    text-shadow: none !important;
    box-shadow: none !important;
    white-space: nowrap;
}
.borrowed-return-button,
.browse-books-button { color: #fff !important; background: var(--accent) !important; border: none !important; }
.borrowed-return-button:hover,
.browse-books-button:hover { background: var(--accent-dark) !important; }
.back-dashboard-button { color: #fff !important; background: #475569 !important; border: none !important; }
.back-dashboard-button:hover { background: #334155 !important; }
.borrowed-return-button:focus-visible,
.browse-books-button:focus-visible,
.back-dashboard-button:focus-visible { outline: 3px solid rgba(249,115,22,.45); outline-offset: 2px; }

.borrowed-completed { color: var(--muted); background: #f1f5f9; border: 1px solid var(--line); }
.borrowed-none      { color: var(--muted); }

/* ---------- Empty ---------- */
.borrowed-empty { padding: 65px 20px; text-align: center; }
.borrowed-empty-icon {
    width: 64px; height: 64px;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 16px;
    color: var(--accent); background: #fff4e8;
    border-radius: 14px; font-size: 26px;
}
.borrowed-empty h3 { margin: 0 0 8px; color: var(--ink); font-size: 20px; font-weight: 700; }
.borrowed-empty p  { max-width: 520px; margin: 0 auto 20px; color: var(--muted); font-size: 15px; line-height: 1.6; }
#filterEmpty { display: none; }
#filterEmpty p { margin-bottom: 0; }

.borrowed-footer { margin-top: 18px; }

/* ---------- Narrow windows: rows become stacked cards ---------- */
@media (max-width: 1200px) {
    .borrowed-table, .borrowed-table tbody { display: block; width: 100%; }
    .borrowed-table thead { display: none; }
    .borrowed-table tbody tr { display: block; padding: 16px 18px; border-top: 1px solid #edf0f4; }
    .borrowed-table tbody tr:first-child { border-top: none; }
    .borrowed-table tbody td {
        display: block;
        width: 100% !important;
        padding: 6px 0 !important;
        border: none !important;
        background: transparent !important;
        white-space: normal !important;
    }
    .borrowed-table tbody td[data-label]::before {
        content: attr(data-label);
        display: block;
        margin-bottom: 2px;
        color: var(--muted);
        font-size: 12px; font-weight: 700;
    }
    .borrowed-return-button { width: 100%; margin-top: 6px; }
}
@media (max-width: 900px) {
    .borrowed-page-header { flex-direction: column; align-items: flex-start; }
    .borrowed-page-title { font-size: 25px !important; }
}
@media (max-width: 767px) {
    body { padding-top: 60px !important; }
    .borrowed-books-page { padding: 17px 14px 40px; }
    .borrowed-page-header { padding: 22px 20px; }
    .back-dashboard-button { width: 100%; }
}

@media print {
    .borrowed-footer, .borrowed-return-button, .borrowed-filters { display: none !important; }
    body { background: #fff !important; padding: 0 !important; }
    .borrowed-books-page { width: 100% !important; max-width: none !important; margin: 0 !important; padding: 0 !important; }
    .borrowed-page-header, .borrowed-table-card { box-shadow: none !important; border: 1px solid #ddd !important; }
}
</style>
</head>

<body>

<?php include('navbar.php'); ?>

<div class="borrowed-books-page">

    <!-- Header -->
    <section class="borrowed-page-header">
        <div class="borrowed-header-content">
            <h1 class="borrowed-page-title">
                <i class="fa-solid fa-book-open"></i>My Borrowed Books
            </h1>
            <p class="borrowed-page-subtitle">
                Your borrowing history, due dates, return status and any fines.
            </p>
        </div>

        <div class="borrowed-record-count">
            <strong><?= $total_records ?></strong>
            <span>Records</span>
        </div>
    </section>

    <!-- Return success -->
    <?php if ($returned): ?>
        <div class="borrowed-success" role="status">
            <i class="fa-solid fa-circle-check"></i>
            <div>
                <strong>Book returned successfully.</strong>
                Your rating and review have been saved.
            </div>
        </div>
    <?php endif; ?>

    <?php if ($total_records > 0): ?>

    <!-- Filters -->
    <div class="borrowed-filters" role="group" aria-label="Filter records">
        <button type="button" class="filter-chip is-active" data-filter="all">
            All <span class="chip-count"><?= $total_records ?></span>
        </button>
        <button type="button" class="filter-chip" data-filter="active">
            Active <span class="chip-count"><?= $count_active ?></span>
        </button>
        <button type="button" class="filter-chip" data-filter="returned">
            Returned <span class="chip-count"><?= $count_returned ?></span>
        </button>
    </div>

    <section class="borrowed-table-card">

        <div class="borrowed-table-heading">
            <i class="fa-solid fa-clock-rotate-left"></i> Borrowing history
        </div>

        <table class="borrowed-table">
            <thead>
                <tr>
                    <th>Book</th>
                    <th>Borrowed</th>
                    <th>Due date</th>
                    <th>Status</th>
                    <th>Fine</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>

            <?php foreach ($records as $r):
                $s     = $r['_status'];
                $fine  = floatval($r['total_fine']);
                $fstat = strtolower(trim($r['fine_status']));
                $label = $status_labels[$s] ?? ucfirst(str_replace('_', ' ', $s));
                $cls   = isset($status_labels[$s]) ? 'status-' . $s : 'status-other';
            ?>
                <tr data-group="<?= $r['_group'] ?>">

                    <!-- Book -->
                    <td>
                        <a href="book_details.php?id=<?= intval($r['book_id']) ?>" class="borrowed-book-title">
                            <?= htmlspecialchars($r['book_title']) ?>
                        </a>
                        <span class="borrowed-book-author">By <?= htmlspecialchars($r['author']) ?></span>
                    </td>

                    <!-- Borrowed -->
                    <td data-label="Borrowed" class="borrowed-date">
                        <?= fmt_date($r['date_borrow']) ?>
                    </td>

                    <!-- Due date -->
                    <td data-label="Due date" class="borrowed-date">
                        <?= fmt_date($r['due_date']) ?>
                        <?php if ($r['_overdue']): ?>
                            <span class="flag-line">
                                <span class="overdue-flag">
                                    <i class="fa-solid fa-triangle-exclamation"></i> Overdue
                                </span>
                            </span>
                        <?php endif; ?>
                    </td>

                    <!-- Status -->
                    <td data-label="Status">
                        <span class="borrowed-status <?= htmlspecialchars($cls) ?>">
                            <?php if ($s === 'returned'): ?>
                                <i class="fa-solid fa-check"></i>
                            <?php else: ?>
                                <i class="fa-regular fa-clock"></i>
                            <?php endif; ?>
                            <?= htmlspecialchars($label) ?>
                        </span>
                        <?php if ($s === 'returned' && !empty($r['date_return'])): ?>
                            <span class="borrowed-return-date">
                                Returned on <?= fmt_date($r['date_return']) ?>
                            </span>
                        <?php endif; ?>
                    </td>

                    <!-- Fine -->
                    <td data-label="Fine">
                        <?php if ($fine > 0): ?>
                            <span class="borrowed-fine">&#2547;<?= number_format($fine, 2) ?></span>
                            <?php if ($fstat !== ''): ?>
                                <span class="borrowed-fine-status <?= $fstat === 'paid' ? 'fine-paid' : 'fine-unpaid' ?>">
                                    <?= htmlspecialchars(ucfirst($fstat)) ?>
                                </span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="borrowed-no-fine">No fine</span>
                        <?php endif; ?>
                    </td>

                    <!-- Action -->
                    <td data-label="Action">
                        <?php if ($r['_group'] === 'active'): ?>
                            <a href="return_book.php?id=<?= intval($r['borrow_details_id']) ?>"
                               class="borrowed-return-button">
                                <i class="fa-solid fa-rotate-left"></i> Return and review
                            </a>
                        <?php elseif ($r['_group'] === 'returned'): ?>
                            <span class="borrowed-completed">
                                <i class="fa-solid fa-check"></i> Completed
                            </span>
                        <?php else: ?>
                            <span class="borrowed-none">None</span>
                        <?php endif; ?>
                    </td>

                </tr>
            <?php endforeach; ?>

            </tbody>
        </table>

        <!-- Shown when a filter has no matches -->
        <div class="borrowed-empty" id="filterEmpty">
            <div class="borrowed-empty-icon"><i class="fa-solid fa-filter"></i></div>
            <h3>No records to show</h3>
            <p>Choose another filter above to see your other records.</p>
        </div>

    </section>

    <?php else: ?>

    <section class="borrowed-table-card">
        <div class="borrowed-table-heading">
            <i class="fa-solid fa-clock-rotate-left"></i> Borrowing history
        </div>
        <div class="borrowed-empty">
            <div class="borrowed-empty-icon"><i class="fa-solid fa-book"></i></div>
            <h3>No borrowing records yet</h3>
            <p>Once a book request is approved, your borrowing activity will appear here.</p>
            <a href="books.php" class="browse-books-button">
                <i class="fa-solid fa-magnifying-glass"></i> Browse library books
            </a>
        </div>
    </section>

    <?php endif; ?>

    <div class="borrowed-footer">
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

    var rows  = document.querySelectorAll('.borrowed-table tbody tr');
    var table = document.querySelector('.borrowed-table');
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