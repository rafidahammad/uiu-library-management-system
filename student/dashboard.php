<?php
session_start();

include('../librarian/dbcon.php');

/* ---------- Student login protection ---------- */
if (!isset($_SESSION['student_id']) || empty($_SESSION['student_id'])) {
    header("Location: ../login1.php");
    exit();
}

$student_id = intval($_SESSION['student_id']);
$member_id  = intval($_SESSION['student_member_id'] ?? 0);

/* Small helper: run a query and return the first row (or an empty array) */
function first_row($conn, $sql)
{
    $res = mysqli_query($conn, $sql);
    if (!$res) {
        error_log('Dashboard query error: ' . mysqli_error($conn));
        return [];
    }
    return mysqli_fetch_assoc($res) ?: [];
}

/* ---------- Student account ---------- */
$student = first_row(
    $conn,
    "SELECT * FROM student_accounts
     WHERE student_account_id = '$student_id'
     LIMIT 1"
);

$student_name = !empty($student['username']) ? $student['username'] : 'Student';

/* ---------- Available books ---------- */
$row = first_row($conn, "SELECT COUNT(*) AS total FROM book WHERE status != 'Archive'");
$total_books = intval($row['total'] ?? 0);

/* ---------- Pending + approved requests (one query instead of two) ---------- */
$row = first_row(
    $conn,
    "SELECT
        COALESCE(SUM(status = 'Pending'), 0)  AS pending_total,
        COALESCE(SUM(status = 'Approved'), 0) AS approved_total
     FROM book_requisition
     WHERE member_id = '$member_id'"
);
$pending_requests  = intval($row['pending_total'] ?? 0);
$approved_requests = intval($row['approved_total'] ?? 0);

/* ---------- Unpaid fines ---------- */
$row = first_row(
    $conn,
    "SELECT
        COUNT(*) AS fine_count,
        COALESCE(SUM(total_fine), 0) AS fine_total
     FROM fines
     WHERE member_id = '$member_id'
       AND payment_status = 'Unpaid'"
);
$fine_count = intval($row['fine_count'] ?? 0);
$fine_total = floatval($row['fine_total'] ?? 0);

/* ---------- Active borrowings ---------- */
$row = first_row(
    $conn,
    "SELECT COUNT(*) AS total
     FROM borrowdetails bd
     INNER JOIN borrow b ON b.borrow_id = bd.borrow_id
     WHERE b.member_id = '$member_id'
       AND bd.borrow_status IN ('pending', 'borrowed', 'return_requested')"
);
$borrowed_books = intval($row['total'] ?? 0);

/* ---------- Unread notifications ---------- */
$row = first_row(
    $conn,
    "SELECT COUNT(*) AS total
     FROM library_notifications
     WHERE recipient_type = 'student'
       AND recipient_id = '$member_id'
       AND is_read = 0"
);
$unread_notifications = intval($row['total'] ?? 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Dashboard | UIU Central Library</title>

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
.student-dashboard {
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    padding: 28px 36px 50px;
}

/* ---------- Welcome ---------- */
.student-welcome {
    position: relative;
    overflow: hidden;
    margin-bottom: 20px;
    padding: 34px 38px;
    background: linear-gradient(135deg, #101828 0%, #172033 62%, #1e293b 100%);
    border-radius: 17px;
    border-left: 7px solid var(--accent);
    box-shadow: 0 12px 32px rgba(15,23,42,.11);
}
.student-welcome::after {
    content: "";
    position: absolute;
    width: 330px; height: 330px;
    right: -130px; top: -145px;
    border-radius: 50%;
    background: rgba(249,115,22,.11);
    pointer-events: none;
}
.student-welcome-content { position: relative; z-index: 2; }

.student-welcome h1 {
    margin: 0 0 10px !important;
    color: #fff !important;
    font-size: 36px !important;
    font-weight: 750 !important;
    line-height: 1.25 !important;
    letter-spacing: -.6px;
}
.student-welcome h1 span { color: #fb923c; }
.student-welcome p {
    max-width: 680px;
    margin: 0 !important;
    color: #d3dbea;
    font-size: 16px;
    line-height: 1.65;
}

/* Summary chips (links) */
.student-summary { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 22px; }
.student-summary-chip {
    min-height: 42px;
    display: inline-flex; align-items: center; gap: 9px;
    padding: 0 16px;
    color: #e8eef7 !important;
    background: rgba(255,255,255,.07);
    border: 1px solid rgba(255,255,255,.14);
    border-radius: 999px;
    font-size: 14px; font-weight: 600;
    text-decoration: none !important;
    white-space: nowrap;
}
.student-summary-chip i { color: #fb923c; }
.student-summary-chip:hover { background: rgba(255,255,255,.13); }
.student-summary-chip:focus-visible { outline: 3px solid rgba(251,146,60,.6); outline-offset: 2px; }
.student-summary-chip.warning { color: #fecaca !important; background: rgba(220,38,38,.14); border-color: rgba(248,113,113,.30); }
.student-summary-chip.warning i { color: #f87171; }

/* ---------- Stat cards ---------- */
.student-stat-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 18px;
    margin-bottom: 20px;
}
.student-stat-card {
    display: flex; flex-direction: column;
    min-width: 0;
    padding: 22px 24px;
    background: #fff;
    border: 1px solid var(--line);
    border-top: 4px solid var(--accent);
    border-radius: 14px;
    box-shadow: 0 7px 23px rgba(15,23,42,.055);
}
.student-stat-icon {
    width: 48px; height: 48px;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 16px;
    color: var(--accent); background: #fff4e8;
    border-radius: 12px;
    font-size: 20px;
}
.student-stat-number {
    color: var(--ink);
    font-size: 34px; font-weight: 750; line-height: 1.15;
    letter-spacing: -.5px;
    overflow-wrap: anywhere;
}
.student-stat-label { margin-top: 6px; color: var(--muted); font-size: 16px; font-weight: 600; line-height: 1.4; }
.student-stat-link {
    display: inline-block;
    margin-top: auto;
    padding-top: 16px;
    color: var(--accent-dark) !important;
    font-size: 15px; font-weight: 700;
    text-decoration: none !important;
}
.student-stat-link:hover { text-decoration: underline !important; }
.student-stat-link:focus-visible { outline: 3px solid rgba(249,115,22,.45); outline-offset: 2px; }

.student-stat-card.blue  { border-top-color: #2563eb; }
.student-stat-card.blue  .student-stat-icon { color: #2563eb; background: #eff6ff; }
.student-stat-card.blue  .student-stat-link { color: #1d4ed8 !important; }
.student-stat-card.green { border-top-color: #059669; }
.student-stat-card.green .student-stat-icon { color: #059669; background: #ecfdf5; }
.student-stat-card.green .student-stat-link { color: #047857 !important; }
.student-stat-card.red   { border-top-color: #dc2626; }
.student-stat-card.red   .student-stat-icon { color: #dc2626; background: #fef2f2; }
.student-stat-card.red   .student-stat-number { color: #b91c1c; }
.student-stat-card.red   .student-stat-link { color: #b91c1c !important; }

/* ---------- Account card ---------- */
.student-account-card {
    margin-bottom: 20px;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 14px;
    box-shadow: 0 7px 23px rgba(15,23,42,.05);
    overflow: hidden;
}
.student-account-header {
    display: flex; align-items: center; justify-content: space-between; gap: 15px;
    padding: 16px 22px;
    background: #f8fafc;
    border-bottom: 1px solid var(--line);
}
.student-account-heading { display: flex; align-items: center; gap: 10px; color: var(--ink); font-size: 17px; font-weight: 700; }
.student-account-heading i { color: var(--accent); }
.student-account-status {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 6px 13px;
    color: #14532d; background: #dcfce7;
    border: 1px solid #bbf7d0; border-radius: 999px;
    font-size: 14px; font-weight: 700;
}
.student-account-content { padding: 22px; }
.student-account-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; }

.student-account-item {
    min-width: 0;
    padding: 16px 18px;
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    border-radius: 11px;
}
.student-account-item-label { margin-bottom: 4px; color: var(--muted); font-size: 14px; font-weight: 600; }
.student-account-item-value { color: var(--ink); font-size: 20px; font-weight: 750; line-height: 1.35; overflow-wrap: anywhere; }
.student-account-item-value.blue  { color: #1d4ed8; }
.student-account-item-value.green { color: #047857; }
.student-account-item-value.red   { color: #b91c1c; }
.student-account-item a { display: inline-block; margin-top: 6px; color: var(--accent-dark) !important; font-size: 14px; font-weight: 700; text-decoration: none !important; }
.student-account-item a:hover { text-decoration: underline !important; }

/* ---------- Find a book ---------- */
.student-book-cta {
    position: relative;
    overflow: hidden;
    display: flex; align-items: center; justify-content: space-between; gap: 25px;
    padding: 28px 32px;
    background: linear-gradient(110deg, #fff7ed 0%, #fffaf5 68%, #fff 100%);
    border: 1px solid #fed7aa;
    border-left: 5px solid var(--accent);
    border-radius: 14px;
}
.student-book-cta-content h2 { margin: 0 0 6px !important; color: var(--ink); font-size: 24px !important; font-weight: 750 !important; line-height: 1.35 !important; }
.student-book-cta-content p  { max-width: 680px; margin: 0 !important; color: var(--muted); font-size: 15px; line-height: 1.6; }
.student-book-button {
    flex: 0 0 auto;
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    min-height: 48px; padding: 0 22px;
    color: #fff !important;
    background: var(--accent) !important;
    border-radius: 9px;
    font-size: 15px; font-weight: 700;
    text-decoration: none !important;
    white-space: nowrap;
}
.student-book-button:hover { background: var(--accent-dark) !important; }
.student-book-button:focus-visible { outline: 3px solid rgba(249,115,22,.45); outline-offset: 2px; }

.student-dashboard-footer { margin-top: 20px; color: var(--muted); font-size: 13px; text-align: center; }

/* ---------- Responsive ---------- */
@media (max-width: 900px) {
    .student-welcome h1 { font-size: 30px !important; }
    .student-book-cta { flex-direction: column; align-items: flex-start; }
    .student-book-button { width: 100%; }
}
@media (max-width: 767px) {
    body { padding-top: 60px !important; }
    .student-dashboard { padding: 17px 14px 40px; }
    .student-welcome { padding: 26px 22px; border-radius: 13px; }
    .student-welcome h1 { font-size: 26px !important; }
    .student-welcome p { font-size: 15px; }
    .student-summary-chip { white-space: normal; }
    .student-account-header { align-items: flex-start; flex-direction: column; }
}

@media print {
    .student-book-button, .student-summary { display: none !important; }
    body { background: #fff !important; padding: 0 !important; }
    .student-dashboard { width: 100% !important; max-width: none !important; margin: 0 !important; padding: 0 !important; }
    .student-welcome, .student-stat-card, .student-account-card, .student-book-cta { box-shadow: none !important; }
}
</style>
</head>

<body>

<?php include('navbar.php'); ?>

<div class="student-dashboard">

    <!-- Welcome -->
    <section class="student-welcome">
        <div class="student-welcome-content">

            <h1>Welcome back, <span><?= htmlspecialchars($student_name) ?></span></h1>

            <p>
                Search the library, follow your requests, and keep track of your borrowed
                books and fines from one place.
            </p>

            <div class="student-summary">
                <a href="books.php" class="student-summary-chip">
                    <i class="fa-solid fa-book"></i>
                    <?= $total_books ?> available books
                </a>

                <a href="my_books.php" class="student-summary-chip">
                    <i class="fa-solid fa-bookmark"></i>
                    <?= $borrowed_books ?> active borrowing<?= $borrowed_books === 1 ? '' : 's' ?>
                </a>

                <a href="notifications.php" class="student-summary-chip">
                    <i class="fa-solid fa-bell"></i>
                    <?= $unread_notifications ?> unread notification<?= $unread_notifications === 1 ? '' : 's' ?>
                </a>

                <?php if ($fine_count > 0): ?>
                    <a href="my_fines.php" class="student-summary-chip warning">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <?= $fine_count ?> unpaid fine<?= $fine_count === 1 ? '' : 's' ?>
                    </a>
                <?php endif; ?>
            </div>

        </div>
    </section>

    <!-- Stats -->
    <section class="student-stat-grid">

        <article class="student-stat-card">
            <div class="student-stat-icon"><i class="fa-solid fa-book"></i></div>
            <div class="student-stat-number"><?= $total_books ?></div>
            <div class="student-stat-label">Available books</div>
            <a href="books.php" class="student-stat-link">Browse the collection</a>
        </article>

        <article class="student-stat-card blue">
            <div class="student-stat-icon"><i class="fa-regular fa-clock"></i></div>
            <div class="student-stat-number"><?= $pending_requests ?></div>
            <div class="student-stat-label">Pending requests</div>
            <a href="my_requests.php" class="student-stat-link">View my requests</a>
        </article>

        <article class="student-stat-card green">
            <div class="student-stat-icon"><i class="fa-solid fa-circle-check"></i></div>
            <div class="student-stat-number"><?= $approved_requests ?></div>
            <div class="student-stat-label">Approved requests</div>
            <a href="my_requests.php" class="student-stat-link">View approved requests</a>
        </article>

        <article class="student-stat-card red">
            <div class="student-stat-icon"><i class="fa-solid fa-coins"></i></div>
            <div class="student-stat-number">&#2547;<?= number_format($fine_total, 2) ?></div>
            <div class="student-stat-label">Unpaid fine</div>
            <a href="my_fines.php" class="student-stat-link">View my fines</a>
        </article>

    </section>

    <!-- Account -->
    <section class="student-account-card">

        <div class="student-account-header">
            <div class="student-account-heading">
                <i class="fa-solid fa-user"></i> Your account
            </div>
            <div class="student-account-status">
                <i class="fa-solid fa-circle-check"></i> Active account
            </div>
        </div>

        <div class="student-account-content">
            <div class="student-account-grid">

                <div class="student-account-item">
                    <div class="student-account-item-label">Username</div>
                    <div class="student-account-item-value"><?= htmlspecialchars($student_name) ?></div>
                </div>

                <div class="student-account-item">
                    <div class="student-account-item-label">Active borrowings</div>
                    <div class="student-account-item-value blue"><?= $borrowed_books ?></div>
                    <a href="my_books.php">View borrowed books</a>
                </div>

                <div class="student-account-item">
                    <div class="student-account-item-label">Unread notifications</div>
                    <div class="student-account-item-value blue"><?= $unread_notifications ?></div>
                    <a href="notifications.php">Read notifications</a>
                </div>

                <div class="student-account-item">
                    <div class="student-account-item-label">Outstanding fine</div>
                    <div class="student-account-item-value <?= $fine_total > 0 ? 'red' : 'green' ?>">
                        &#2547;<?= number_format($fine_total, 2) ?>
                    </div>
                    <a href="my_fines.php">View fines</a>
                </div>

            </div>
        </div>

    </section>

    <!-- Find a book -->
    <section class="student-book-cta">
        <div class="student-book-cta-content">
            <h2>Find your next book</h2>
            <p>
                Search the UIU Central Library collection, check availability, read
                reviews and request a book.
            </p>
        </div>

        <a href="books.php" class="student-book-button">
            <i class="fa-solid fa-magnifying-glass"></i> Browse library books
        </a>
    </section>

    <div class="student-dashboard-footer">UIU Central Library Student Portal</div>

</div>

<script src="../js/jquery-1.7.2.min.js"></script>
<script src="../js/bootstrap.js"></script>

</body>
</html>