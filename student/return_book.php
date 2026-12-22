<?php
include('session.php');
include('../librarian/dbcon.php');
include('feature_bootstrap.php');

/* ---------- Student ---------- */
$member_id = intval($_SESSION['student_member_id'] ?? 0);

/* ---------- Selected borrow record ---------- */
$id = intval($_GET['id'] ?? 0);

$message = '';
$message_type = '';

/* =========================================================
   RETURN + REVIEW SUBMISSION (logic unchanged)
========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['borrow_details_id'])) {

    $id     = intval($_POST['borrow_details_id']);
    $rating = intval($_POST['rating'] ?? 0);
    $review = trim($_POST['review'] ?? '');

    if ($rating < 1 || $rating > 5 || $review === '') {

        $message = 'Please choose a rating from 1 to 5 and write a review before returning the book.';
        $message_type = 'error';

    } else {

        /* Verify the record belongs to this student and is still active */
        $check = mysqli_query(
            $conn,
            "SELECT
                bd.*,
                b.member_id,
                b.date_borrow,
                b.due_date,
                bk.book_id,
                bk.book_title
             FROM borrowdetails bd
             INNER JOIN borrow b  ON b.borrow_id = bd.borrow_id
             INNER JOIN book bk   ON bk.book_id  = bd.book_id
             WHERE bd.borrow_details_id = '$id'
               AND b.member_id = '$member_id'
               AND bd.borrow_status IN ('pending', 'borrowed', 'return_requested')
             LIMIT 1"
        );

        if ($check && mysqli_num_rows($check) > 0) {

            $row = mysqli_fetch_assoc($check);

            mysqli_begin_transaction($conn);

            try {

                $update_return = mysqli_query(
                    $conn,
                    "UPDATE borrowdetails
                     SET borrow_status = 'returned',
                         date_return = NOW()
                     WHERE borrow_details_id = '$id'"
                );

                if (!$update_return) {
                    throw new Exception(mysqli_error($conn));
                }

                $safe_review = mysqli_real_escape_string($conn, $review);

                $insert_review = mysqli_query(
                    $conn,
                    "INSERT INTO library_reviews
                        (member_id, book_id, borrow_details_id, rating, review)
                     VALUES
                        ('$member_id', '{$row['book_id']}', '$id', '$rating', '$safe_review')"
                );

                if (!$insert_review) {
                    throw new Exception(mysqli_error($conn));
                }

                mysqli_commit($conn);

                if (function_exists('library_notify_librarians')) {
                    library_notify_librarians(
                        $conn,
                        'Book Returned by Student',
                        'A student returned "' . $row['book_title'] . '" and submitted a rating/review.',
                        'view_return.php'
                    );
                }

                /* A copy just came back — offer it to whoever is at the
                   head of this book's waitlist, if anyone is waiting. */
                if (function_exists('library_reservation_handle_return')) {
                    library_reservation_handle_return($conn, $row['book_id']);
                }

                header('Location: my_books.php?returned=1');
                exit();

            } catch (Exception $e) {

                mysqli_rollback($conn);

                /* FIX: log the technical error instead of showing database
                   details to the student. */
                error_log('Return book failed: ' . $e->getMessage());

                $message = 'The return could not be completed. Please try again, or contact the library if it keeps happening.';
                $message_type = 'error';
            }

        } else {

            $message = 'This book is no longer available for return.';
            $message_type = 'error';
        }
    }
}

/* =========================================================
   ACTIVE BOOKS
========================================================= */
$q = mysqli_query(
    $conn,
    "SELECT
        bd.borrow_details_id,
        bk.book_title,
        bk.author,
        b.date_borrow,
        b.due_date,
        bd.borrow_status
     FROM borrow b
     INNER JOIN borrowdetails bd ON bd.borrow_id = b.borrow_id
     INNER JOIN book bk          ON bk.book_id   = bd.book_id
     WHERE b.member_id = '$member_id'
       AND bd.borrow_status IN ('pending', 'borrowed', 'return_requested')
     ORDER BY b.borrow_id DESC"
);

if (!$q) {
    die('Borrow Query Error: ' . mysqli_error($conn));
}

$active_books = [];
while ($r = mysqli_fetch_assoc($q)) {
    $active_books[] = $r;
}
$total_active_books = count($active_books);

/* Find the selected book (if any) */
$target = null;
if ($id > 0) {
    foreach ($active_books as $x) {
        if (intval($x['borrow_details_id']) === $id) {
            $target = $x;
            break;
        }
    }
    if (!$target) {
        $id = 0;   // not found / not active: fall back to the list
    }
}

/* ---------- Helpers ---------- */
$status_labels = [
    'pending'          => 'Pending',
    'borrowed'         => 'Borrowed',
    'return_requested' => 'Return requested',
];

function fmt_date($value)
{
    $ts = strtotime((string)$value);
    return $ts ? date('j M Y', $ts) : htmlspecialchars((string)$value);
}

function is_overdue($due, $status)
{
    $ts = strtotime((string)$due);
    return $ts && $status !== 'pending' && $ts < strtotime('today');
}

$rating_hints = [1 => 'Poor', 2 => 'Fair', 3 => 'Good', 4 => 'Very good', 5 => 'Excellent'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Return Book | UIU Central Library</title>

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
.return-book-page {
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    padding: 28px 36px 50px;
}

/* ---------- Header ---------- */
.return-page-header {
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
.return-page-header::after {
    content: "";
    position: absolute;
    width: 240px; height: 240px;
    right: -80px; top: -110px;
    border-radius: 50%;
    background: rgba(249,115,22,.11);
    pointer-events: none;
}
.return-header-content { position: relative; z-index: 2; }
.return-page-title {
    margin: 0 0 8px !important;
    color: var(--accent) !important;
    font-size: 30px !important;
    font-weight: 750 !important;
    line-height: 1.25 !important;
    letter-spacing: -.4px;
}
.return-page-title i { margin-right: 10px; }
.return-page-subtitle {
    margin: 0 !important;
    max-width: 680px;
    color: #d1d9e5 !important;
    font-size: 15px !important;
    line-height: 1.55 !important;
}
.return-book-count {
    position: relative; z-index: 2;
    flex: 0 0 auto;
    min-width: 100px;
    padding: 10px 18px;
    text-align: center;
    background: rgba(249,115,22,.14);
    border: 1px solid rgba(249,115,22,.30);
    border-radius: 12px;
}
.return-book-count strong { display: block; color: #fff; font-size: 24px; line-height: 1.15; }
.return-book-count span   { display: block; margin-top: 2px; color: #fdba74; font-size: 13px; font-weight: 600; }

/* ---------- Message ---------- */
.return-message {
    display: flex; align-items: flex-start; gap: 10px;
    margin-bottom: 18px;
    padding: 15px 18px;
    border-radius: 11px;
    font-size: 15px; line-height: 1.55;
}
.return-message i { margin-top: 3px; }
.return-error   { color: #7f1d1d; background: #fef2f2; border: 1px solid #fecaca; border-left: 5px solid #dc2626; }
.return-success { color: #14532d; background: #f0fdf4; border: 1px solid #bbf7d0; border-left: 5px solid #16a34a; }

/* ---------- Card ---------- */
.return-content-card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 14px;
    box-shadow: 0 7px 22px rgba(15,23,42,.05);
    overflow: hidden;
}
.return-card-heading {
    display: flex; align-items: center; gap: 10px;
    padding: 16px 22px;
    color: var(--ink);
    background: #f8fafc;
    border-bottom: 1px solid var(--line);
    font-size: 16px; font-weight: 700;
}
.return-card-heading i { color: var(--accent); }

/* ---------- List table ---------- */
.return-table {
    width: 100%;
    margin: 0 !important;
    border-collapse: collapse !important;
    table-layout: auto;
}
.return-table thead th {
    padding: 14px 20px !important;
    color: var(--muted) !important;
    background: #fff !important;
    border: none !important;
    border-bottom: 1px solid var(--line) !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    text-align: left;
}
.return-table tbody td {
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
.return-table tbody tr:first-child td { border-top: none !important; }
.return-table tbody tr:hover td { background: #fffaf5; }

/* Only the Book column stretches; the other columns size to their content,
   so "Return and review" and the status pill can never be cut off. */
.return-table th:not(:first-child),
.return-table td:not(:first-child) { width: 1%; white-space: nowrap; }
.return-table td[data-label="Status"],
.return-table td[data-label="Action"] { overflow-wrap: normal; }

.return-book-name   { display: block; color: var(--ink); font-size: 17px; font-weight: 750; line-height: 1.35; }
.return-author      { display: block; margin-top: 3px; color: var(--muted); font-size: 14px; }
.return-date        { font-weight: 600; }

/* Pills */
.return-status,
.overdue-flag {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 14px; font-weight: 700; line-height: 1.2;
    white-space: nowrap;
}
.return-status { color: #7c2d12; background: #ffedd5; border: 1px solid #fed7aa; }
.status-borrowed         { color: #1e3a8a; background: #dbeafe; border-color: #bfdbfe; }
.status-return_requested { color: #581c87; background: #f3e8ff; border-color: #e9d5ff; }
.overdue-flag { margin-top: 6px; color: #7f1d1d; background: #fee2e2; border: 1px solid #fecaca; font-size: 13px; }
.due-cell-flag { display: block; }

/* Buttons */
.choose-return-button,
.return-submit-button,
.return-cancel-button,
.back-dashboard-button,
.return-empty-link {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    min-height: 44px; padding: 0 18px;
    border-radius: 9px !important;
    font-size: 14px; font-weight: 700;
    text-decoration: none !important;
    text-shadow: none !important;
    box-shadow: none !important;
    white-space: nowrap;
    cursor: pointer;
}
.choose-return-button,
.return-submit-button { color: #fff !important; background: var(--accent) !important; border: none !important; }
.choose-return-button:hover,
.return-submit-button:hover { background: var(--accent-dark) !important; }
.return-cancel-button { color: #475569 !important; background: #fff !important; border: 1px solid #d5dde8 !important; }
.return-cancel-button:hover { color: var(--ink) !important; background: #f8fafc !important; }
.back-dashboard-button { color: #fff !important; background: #475569 !important; border: none !important; }
.back-dashboard-button:hover { background: #334155 !important; }
.choose-return-button:focus-visible,
.return-submit-button:focus-visible,
.return-cancel-button:focus-visible,
.back-dashboard-button:focus-visible { outline: 3px solid rgba(249,115,22,.45); outline-offset: 2px; }

/* ---------- Review panel ---------- */
.review-panel {
    margin: 24px;
    padding: 28px;
    background: #fffaf5;
    border: 1px solid #fed7aa;
    border-left: 5px solid var(--accent);
    border-radius: 12px;
}
.review-book-title  { margin: 0 0 4px !important; color: var(--ink); font-size: 24px !important; font-weight: 750 !important; line-height: 1.35 !important; }
.review-book-author { margin: 0 0 24px !important; color: var(--muted); font-size: 15px !important; }
.review-book-author strong { color: var(--ink); }

.review-label {
    display: block;
    margin: 0 0 8px !important;
    color: var(--ink);
    font-size: 15px; font-weight: 700;
}
.review-label .req { color: #dc2626; }
.review-help { margin: -2px 0 10px; color: var(--muted); font-size: 13px; }

/* Rating buttons */
.rating-options { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 26px; }
.rating-option  { position: relative; }
.rating-option input { position: absolute; opacity: 0; pointer-events: none; }
.rating-option label {
    min-width: 96px;
    display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 2px;
    margin: 0 !important;
    padding: 10px 14px;
    color: var(--ink);
    background: #fff;
    border: 1px solid #fdba74;
    border-radius: 10px;
    cursor: pointer;
    line-height: 1.2;
    transition: background .15s ease, border-color .15s ease;
}
.rating-option label .rate-num  { color: var(--accent-dark); font-size: 17px; font-weight: 750; }
.rating-option label .rate-hint { color: var(--muted); font-size: 12px; font-weight: 600; }
.rating-option label:hover { background: #fff7ed; border-color: var(--accent); }
.rating-option input:checked + label { background: var(--accent); border-color: var(--accent); }
.rating-option input:checked + label .rate-num,
.rating-option input:checked + label .rate-hint { color: #fff; }
.rating-option input:focus-visible + label { outline: 3px solid rgba(249,115,22,.45); outline-offset: 2px; }

/* Textarea */
.review-textarea {
    width: 100% !important;
    min-height: 150px !important;
    margin: 0 !important;
    padding: 14px 16px !important;
    color: var(--ink) !important;
    background: #fff !important;
    border: 1px solid #d5dde8 !important;
    border-radius: 10px !important;
    font-size: 15px !important;
    line-height: 1.6 !important;
    resize: vertical;
    box-shadow: none !important;
    outline: none !important;
}
.review-textarea:focus {
    border-color: var(--accent) !important;
    box-shadow: 0 0 0 3px rgba(249,115,22,.15) !important;
}

.review-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 12px; margin-top: 20px; }

/* ---------- Empty ---------- */
.return-empty-state { padding: 65px 20px; text-align: center; }
.return-empty-icon {
    width: 64px; height: 64px;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 16px;
    color: #059669; background: #ecfdf5;
    border-radius: 14px; font-size: 26px;
}
.return-empty-state h3 { margin: 0 0 8px; color: var(--ink); font-size: 20px; font-weight: 700; }
.return-empty-state p  { margin: 0; color: var(--muted); font-size: 15px; line-height: 1.6; }

.return-footer { margin-top: 18px; }

/* ---------- Narrow windows: rows become stacked cards ---------- */
@media (max-width: 1200px) {

    .return-table, .return-table tbody { display: block; width: 100%; }
    .return-table thead { display: none; }
    .return-table tbody tr { display: block; padding: 16px 18px; border-top: 1px solid #edf0f4; }
    .return-table tbody tr:first-child { border-top: none; }
    .return-table tbody td {
        display: block;
        width: 100% !important;
        padding: 6px 0 !important;
        border: none !important;
        background: transparent !important;
    }
    .return-table tbody td[data-label]::before {
        content: attr(data-label);
        display: block;
        margin-bottom: 2px;
        color: var(--muted);
        font-size: 12px; font-weight: 700;
    }
    .return-table tbody td { white-space: normal !important; }
    .choose-return-button { width: 100%; margin-top: 6px; }
}
@media (max-width: 900px) {
    .return-page-header { flex-direction: column; align-items: flex-start; }
    .return-page-title { font-size: 25px !important; }
}
@media (max-width: 767px) {
    body { padding-top: 60px !important; }
    .return-book-page { padding: 17px 14px 40px; }
    .return-page-header { padding: 22px 20px; }
    .review-panel { margin: 14px; padding: 20px; }
    .review-book-title { font-size: 20px !important; }
    .rating-options { display: grid; grid-template-columns: repeat(auto-fit, minmax(96px, 1fr)); }
    .review-actions { flex-direction: column; align-items: stretch; }
    .return-submit-button, .return-cancel-button, .back-dashboard-button { width: 100%; }
}

@media print {
    .return-footer, .choose-return-button, .return-card-heading { display: none !important; }
    body { background: #fff !important; padding: 0 !important; }
    .return-book-page { width: 100% !important; max-width: none !important; margin: 0 !important; padding: 0 !important; }
    .return-page-header, .return-content-card, .review-panel { box-shadow: none !important; }
}
</style>
</head>

<body>

<?php include('navbar.php'); ?>

<div class="return-book-page">

    <!-- Header -->
    <section class="return-page-header">
        <div class="return-header-content">
            <h1 class="return-page-title">
                <i class="fa-solid fa-rotate-left"></i>Return Book
            </h1>
            <p class="return-page-subtitle">
                Choose one of your active books to return it. A rating and a short
                review are required to complete the return.
            </p>
        </div>

        <div class="return-book-count">
            <strong><?= $total_active_books ?></strong>
            <span>Active books</span>
        </div>
    </section>

    <!-- Message -->
    <?php if ($message !== ''): ?>
        <div class="return-message <?= $message_type === 'success' ? 'return-success' : 'return-error' ?>" role="alert">
            <i class="fa-solid <?= $message_type === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation' ?>"></i>
            <span><?= htmlspecialchars($message) ?></span>
        </div>
    <?php endif; ?>

    <section class="return-content-card">

        <?php if ($id > 0 && $target): ?>

            <div class="return-card-heading">
                <i class="fa-solid fa-pen-to-square"></i> Rate and return this book
            </div>

            <!-- Review form -->
            <div class="review-panel">

                <h2 class="review-book-title"><?= htmlspecialchars($target['book_title']) ?></h2>
                <p class="review-book-author">
                    By <strong><?= htmlspecialchars($target['author']) ?></strong>
                </p>

                <form method="post">

                    <input type="hidden" name="borrow_details_id" value="<?= $id ?>">

                    <!-- Rating -->
                    <span class="review-label">Your rating <span class="req">*</span></span>
                    <div class="rating-options">
                        <?php for ($star = 1; $star <= 5; $star++): ?>
                            <div class="rating-option">
                                <input
                                    type="radio"
                                    name="rating"
                                    id="rating_<?= $star ?>"
                                    value="<?= $star ?>"
                                    <?= (isset($_POST['rating']) && intval($_POST['rating']) === $star) ? 'checked' : '' ?>
                                    required
                                >
                                <label for="rating_<?= $star ?>">
                                    <span class="rate-num"><?= $star ?> ★</span>
                                    <span class="rate-hint"><?= $rating_hints[$star] ?></span>
                                </label>
                            </div>
                        <?php endfor; ?>
                    </div>

                    <!-- Review -->
                    <label class="review-label" for="review">Your review <span class="req">*</span></label>
                    <p class="review-help">Tell other students what you thought of this book.</p>
                    <textarea
                        id="review"
                        name="review"
                        class="review-textarea"
                        required
                        placeholder="Share your experience with this book..."
                    ><?= isset($_POST['review']) ? htmlspecialchars($_POST['review']) : '' ?></textarea>

                    <!-- Actions -->
                    <div class="review-actions">
                        <button
                            type="submit"
                            class="return-submit-button"
                            onclick="return confirm('Return this book and submit your review?');"
                        >
                            <i class="fa-solid fa-check"></i> Return book and submit review
                        </button>

                        <a href="return_book.php" class="return-cancel-button">
                            <i class="fa-solid fa-xmark"></i> Cancel
                        </a>
                    </div>

                </form>
            </div>

        <?php else: ?>

            <div class="return-card-heading">
                <i class="fa-solid fa-book"></i> Choose a book to return
            </div>

            <?php if ($total_active_books > 0): ?>

                <table class="return-table" cellpadding="0" cellspacing="0" border="0">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Borrowed</th>
                            <th>Due date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php foreach ($active_books as $r):
                        $st      = $r['borrow_status'];
                        $overdue = is_overdue($r['due_date'], $st);
                    ?>
                        <tr>
                            <td>
                                <span class="return-book-name"><?= htmlspecialchars($r['book_title']) ?></span>
                                <span class="return-author"><?= htmlspecialchars($r['author']) ?></span>
                            </td>

                            <td data-label="Borrowed" class="return-date">
                                <?= fmt_date($r['date_borrow']) ?>
                            </td>

                            <td data-label="Due date" class="return-date">
                                <?= fmt_date($r['due_date']) ?>
                                <?php if ($overdue): ?>
                                    <span class="due-cell-flag">
                                        <span class="overdue-flag">
                                            <i class="fa-solid fa-triangle-exclamation"></i> Overdue
                                        </span>
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td data-label="Status">
                                <span class="return-status status-<?= htmlspecialchars($st) ?>">
                                    <?= htmlspecialchars($status_labels[$st] ?? ucfirst($st)) ?>
                                </span>
                            </td>

                            <td data-label="Action">
                                <a href="return_book.php?id=<?= intval($r['borrow_details_id']) ?>"
                                   class="choose-return-button">
                                    <i class="fa-solid fa-rotate-left"></i> Return and review
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    </tbody>
                </table>

            <?php else: ?>

                <div class="return-empty-state">
                    <div class="return-empty-icon"><i class="fa-solid fa-circle-check"></i></div>
                    <h3>You have no books to return</h3>
                    <p>Books you borrow will appear here until you return them.</p>
                </div>

            <?php endif; ?>

        <?php endif; ?>

    </section>

    <div class="return-footer">
        <a href="dashboard.php" class="back-dashboard-button">
            <i class="fa-solid fa-arrow-left"></i> Back to dashboard
        </a>
    </div>

</div>

<script src="../js/jquery-1.7.2.min.js"></script>
<script src="../js/bootstrap.js"></script>

</body>
</html>