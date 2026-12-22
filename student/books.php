<?php
include('session.php');
include('../librarian/dbcon.php');
include('feature_bootstrap.php');

/* ---------- Student + search ---------- */
$member_id = intval($_SESSION['student_member_id'] ?? 0);
$search    = trim($_GET['search'] ?? '');
$safe      = mysqli_real_escape_string($conn, $search);

/* Sweep any waitlist holds that timed out before computing availability
   below, so a lapsed hold doesn't keep showing a book as unavailable. */
if (function_exists('library_reservation_process_expired')) {
    library_reservation_process_expired($conn);
}

/* ---------- Book query ----------
   FIX: active-borrow count and favourite flag are now computed inside this
   single query. The old page ran one extra query per book (104+ queries)
   and the favourites JOIN could duplicate a book row.
   Reservation columns: hold_count is copies currently held for someone
   else's ready reservation (subtracted from availability below); the
   three my_* columns are this student's own queue entry for the book,
   if any, taken from vw_reservation_queue (see db/library_reservations.sql). */
$sql = "
SELECT
    book.*,
    category.classname,
    COALESCE(r.avg_rating, 0)     AS avg_rating,
    COALESCE(r.total_reviews, 0)  AS total_reviews,
    COALESCE(b.active_count, 0)   AS active_count,
    COALESCE(h.hold_count, 0)     AS hold_count,
    EXISTS (
        SELECT 1 FROM library_favorites f
        WHERE f.book_id = book.book_id
          AND f.member_id = '$member_id'
    ) AS is_favorite,
    (
        SELECT vq.status FROM vw_reservation_queue vq
        WHERE vq.book_id = book.book_id AND vq.member_id = '$member_id'
        LIMIT 1
    ) AS my_reservation_status,
    (
        SELECT vq.reservation_id FROM vw_reservation_queue vq
        WHERE vq.book_id = book.book_id AND vq.member_id = '$member_id'
        LIMIT 1
    ) AS my_reservation_id,
    (
        SELECT vq.queue_position FROM vw_reservation_queue vq
        WHERE vq.book_id = book.book_id AND vq.member_id = '$member_id'
        LIMIT 1
    ) AS my_queue_position
FROM book
LEFT JOIN category
    ON category.category_id = book.category_id
LEFT JOIN (
    SELECT book_id, AVG(rating) AS avg_rating, COUNT(*) AS total_reviews
    FROM library_reviews
    GROUP BY book_id
) r ON r.book_id = book.book_id
LEFT JOIN (
    SELECT book_id, COUNT(*) AS active_count
    FROM borrowdetails
    WHERE borrow_status IN ('pending', 'borrowed', 'return_requested')
    GROUP BY book_id
) b ON b.book_id = book.book_id
LEFT JOIN (
    SELECT book_id, COUNT(*) AS hold_count
    FROM library_reservations
    WHERE status = 'ready' AND (expires_at IS NULL OR expires_at > NOW())
    GROUP BY book_id
) h ON h.book_id = book.book_id
WHERE book.status <> 'Archive'
";

if ($search !== '') {
    $sql .= "
    AND (
        book.book_title     LIKE '%$safe%'
        OR book.author      LIKE '%$safe%'
        OR book.isbn        LIKE '%$safe%'
        OR book.publisher_name LIKE '%$safe%'
    )";
}

$sql .= " ORDER BY book.book_title ASC";

$books = mysqli_query($conn, $sql)
    or die('Book Query Error: ' . mysqli_error($conn));

$book_count = mysqli_num_rows($books);

$return_url = 'books.php' . ($search !== '' ? '?search=' . urlencode($search) : '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Available Books | UIU Library</title>

<link href="../css/bootstrap.css" rel="stylesheet">
<link href="../css/bootstrap-responsive.css" rel="stylesheet">
<link href="../css/style.css" rel="stylesheet">

<!-- FIX: Bootstrap 2 "icon-*" classes need its glyphicons sprite image, which
     is not loading (that is why icons are blank in your screenshot).
     Font Awesome replaces them. -->
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
/* =========================================================
   LAYOUT FIX
   ---------------------------------------------------------
   The sidebar offset is applied by navbar.php. The old page added a second,
   hard-coded margin-left on the content wrapper, which created the gap.
   Now the wrapper adds no offset and simply centres inside whatever space
   navbar.php leaves, so it works at any sidebar width or browser zoom
   (same approach as my_requests.php).
========================================================= */
:root {
    --ink: #172033;
    --muted: #64748b;
    --line: #e2e8f0;
    --accent: #f97316;
    --accent-dark: #ea580c;
}

*, *::before, *::after { box-sizing: border-box; }

html, body {
    margin: 0 !important;
    max-width: 100% !important;
    min-width: 0 !important;
    background: #f4f7fb !important;
    color: var(--ink) !important;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif !important;
    overflow-x: hidden !important;
}

.student-books-page {
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    padding: 28px 36px 50px;
}

/* ---------- Header ---------- */
.books-page-header {
    position: relative;
    overflow: hidden;
    margin: 0 0 20px;
    padding: 28px 32px;
    background: linear-gradient(135deg, #101828 0%, #172033 65%, #1e293b 100%);
    border-radius: 16px;
    border-left: 6px solid var(--accent);
    box-shadow: 0 10px 30px rgba(15,23,42,.10);
}
.books-page-header::after {
    content: "";
    position: absolute;
    width: 240px; height: 240px;
    right: -80px; top: -110px;
    border-radius: 50%;
    background: rgba(249,115,22,.11);
}
.books-page-header-content { position: relative; z-index: 2; }
.books-page-title {
    margin: 0 0 8px !important;
    color: var(--accent) !important;
    font-size: 30px !important;
    font-weight: 750 !important;
    line-height: 1.25 !important;
    letter-spacing: -.5px;
}
.books-page-title i { margin-right: 10px; }
.books-page-subtitle {
    margin: 0 !important;
    max-width: 900px;
    color: #d1d9e5 !important;
    font-size: 14px !important;
    line-height: 1.6 !important;
}

/* ---------- Search ---------- */
.books-search-panel {
    margin-bottom: 18px;
    padding: 15px;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 13px;
    box-shadow: 0 6px 20px rgba(15,23,42,.05);
}
.books-search-form { display: flex; align-items: center; gap: 10px; margin: 0 !important; }
.books-search-input-wrap { position: relative; flex: 1 1 auto; min-width: 0; }
.books-search-input-wrap i {
    position: absolute; left: 15px; top: 50%;
    transform: translateY(-50%);
    color: #94a3b8; font-size: 14px; pointer-events: none;
}
.books-search-input {
    width: 100% !important;
    height: 46px !important;
    margin: 0 !important;
    padding: 0 15px 0 42px !important;
    color: #182230 !important;
    background: #f8fafc !important;
    border: 1px solid #d5dde8 !important;
    border-radius: 9px !important;
    font-size: 14px !important;
    line-height: 46px !important;
    box-shadow: none !important;
}
.books-search-input:focus {
    background: #fff !important;
    border-color: var(--accent) !important;
    outline: none !important;
    box-shadow: 0 0 0 3px rgba(249,115,22,.12) !important;
}
.books-search-button,
.books-show-all-button {
    height: 46px;
    display: inline-flex; align-items: center; justify-content: center; gap: 7px;
    padding: 0 22px;
    border-radius: 9px !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    text-decoration: none !important;
    cursor: pointer;
    white-space: nowrap;
}
.books-search-button { color: #fff !important; background: var(--accent) !important; border: none !important; }
.books-search-button:hover { background: var(--accent-dark) !important; }
.books-show-all-button { color: #475569 !important; background: #fff !important; border: 1px solid #d5dde8 !important; }
.books-show-all-button:hover { color: #182230 !important; background: #f8fafc !important; }

/* ---------- Result bar ---------- */
.books-result-bar {
    display: flex; align-items: center;
    margin-bottom: 18px;
    padding: 12px 16px;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 11px;
    box-shadow: 0 4px 14px rgba(15,23,42,.035);
}
.books-result-text { color: #667085; font-size: 13px; }
.books-result-text strong { color: #182230; }
.books-result-count {
    display: inline-flex; align-items: center; justify-content: center;
    min-width: 30px; height: 26px; margin: 0 4px;
    padding: 0 9px;
    color: #fff; background: var(--accent);
    border-radius: 14px;
    font-size: 11px; font-weight: 700;
}
.books-search-active {
    display: inline-flex; align-items: center;
    margin-left: 8px; padding: 4px 10px;
    color: #9a3412; background: #fff7ed;
    border: 1px solid #fed7aa; border-radius: 13px;
    font-size: 11px; font-weight: 700;
}

/* ---------- Grid ----------
   FIX: columns now adapt to the space left, instead of forcing 3 columns
   into a narrow area (which crushed Author / ISBN / Rating). */
.books-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 20px;
}

/* ---------- Card ---------- */
.book-card {
    min-width: 0;
    display: flex; flex-direction: column;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(15,23,42,.055);
    transition: transform .15s ease, box-shadow .15s ease;
}
.book-card:hover { transform: translateY(-2px); box-shadow: 0 12px 28px rgba(15,23,42,.09); }

.book-card-top {
    position: relative;
    padding: 20px 20px 16px;
    border-bottom: 1px solid #edf0f4;
}
.book-card-title {
    display: block;
    margin: 0 52px 10px 0;
    color: var(--accent-dark) !important;
    font-size: 18px !important;
    font-weight: 750 !important;
    line-height: 1.35 !important;
    text-decoration: none !important;
    overflow-wrap: anywhere;
}
.book-card-title:hover { color: #c2410c !important; }
.book-category {
    display: inline-flex;
    margin-bottom: 8px; padding: 4px 10px;
    color: #1d4ed8; background: #eff6ff;
    border: 1px solid #dbeafe; border-radius: 13px;
    font-size: 11px; font-weight: 700;
}
.book-publisher { color: #7b8799; font-size: 12px; line-height: 1.45; }
.book-favourite {
    position: absolute; top: 18px; right: 18px;
    width: 40px; height: 40px;
    display: inline-flex; align-items: center; justify-content: center;
    color: var(--accent) !important;
    background: #fffaf5;
    border: 1px solid #fed7aa; border-radius: 10px;
    font-size: 20px; line-height: 1;
    text-decoration: none !important;
}
.book-favourite:hover { color: var(--accent-dark) !important; background: #ffedd5; }

/* ---------- Info ----------
   FIX: Author + ISBN sit side by side, Rating gets its own full-width row.
   Before, three tiny boxes were squeezed into one row, so names broke as
   "Schneid / er" and the ISBN wrapped in the middle of a number. */
.book-card-info {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    padding: 16px 20px 12px;
}
.book-info-box {
    min-width: 0;
    padding: 11px 12px;
    background: #f8fafc;
    border: 1px solid #e8edf3;
    border-radius: 10px;
}
.book-info-box.rating-box {
    grid-column: 1 / -1;
    display: flex; align-items: center; justify-content: space-between; gap: 10px;
}
.book-info-label {
    display: block;
    margin-bottom: 4px;
    color: #94a3b8;
    font-size: 10px; font-weight: 800;
    letter-spacing: .5px; text-transform: uppercase;
}
.rating-box .book-info-label { margin: 0; }
.book-info-value { color: var(--ink); font-size: 13px; font-weight: 600; line-height: 1.4; overflow-wrap: break-word; }
.book-isbn { color: var(--muted); font-size: 12px; line-height: 1.4; word-break: break-all; }
.book-rating { color: var(--accent); font-size: 14px; font-weight: 700; }
.book-rating-empty { color: #94a3b8; font-size: 12px; font-weight: 600; }
.book-review-count { margin-left: 6px; color: #94a3b8; font-size: 11px; font-weight: 500; }

/* ---------- Availability ---------- */
.book-availability {
    margin: 0 20px 14px;
    padding: 12px 14px;
    background: #f8fafc;
    border: 1px solid var(--line);
    border-radius: 10px;
}
.book-availability-main { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.book-copies-total { color: var(--ink); font-size: 13px; font-weight: 700; }
.book-availability-sub { margin-top: 2px; color: #94a3b8; font-size: 11px; }
.book-available,
.book-unavailable {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 6px 12px;
    border-radius: 15px;
    font-size: 11px; font-weight: 700;
    white-space: nowrap;
}
.book-available   { color: #166534; background: #dcfce7; border: 1px solid #bbf7d0; }
.book-unavailable { color: #991b1b; background: #fee2e2; border: 1px solid #fecaca; }

/* ---------- Actions ---------- */
.book-card-actions {
    display: grid; grid-template-columns: 1fr 1fr; gap: 10px;
    margin-top: auto;
    padding: 0 20px 20px;
}
.book-request-button,
.book-details-button,
.book-disabled-button,
.book-waitlist-button {
    min-height: 42px;
    display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    padding: 0 10px;
    border-radius: 8px !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    text-decoration: none !important;
    text-align: center;
    cursor: pointer;
}
.book-request-button { color: #fff !important; background: #059669 !important; border: none !important; }
.book-request-button:hover { background: #047857 !important; }
.book-details-button { color: #fff !important; background: #475569 !important; border: none !important; }
.book-details-button:hover { background: #334155 !important; }
.book-disabled-button { color: var(--muted) !important; background: #f1f5f9 !important; border: 1px solid var(--line) !important; }
.book-waitlist-button { color: #fff !important; background: var(--accent, #f97316) !important; border: none !important; }
.book-waitlist-button:hover { background: #ea580c !important; }

/* ---------- Empty state ---------- */
.books-empty-state {
    grid-column: 1 / -1;
    padding: 70px 20px;
    text-align: center;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 15px;
}
.books-empty-icon {
    width: 64px; height: 64px;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 15px;
    color: var(--accent); background: #fff4e8;
    border-radius: 14px; font-size: 25px;
}
.books-empty-state h3 { margin: 0 0 7px; color: #182230; font-size: 20px; }
.books-empty-state p  { margin: 0 0 20px; color: #667085; font-size: 13px; }
.books-empty-reset {
    display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    min-height: 40px; padding: 0 16px;
    color: #fff !important; background: var(--accent) !important;
    border-radius: 8px;
    font-size: 12px; font-weight: 700;
    text-decoration: none !important;
}

/* ---------- Responsive ---------- */
@media (max-width: 900px) {
    .student-books-page { padding: 20px 20px 40px; }
}
@media (max-width: 650px) {
    .student-books-page { padding: 15px 14px 35px; }
    .books-page-header { padding: 22px 20px; }
    .books-page-title { font-size: 23px !important; }
    .books-page-subtitle { font-size: 12px !important; }
    .books-search-form { flex-wrap: wrap; }
    .books-search-input-wrap { flex: 1 1 100%; }
    .books-search-button, .books-show-all-button { flex: 1; }
    .books-grid { grid-template-columns: 1fr; }
}
@media (max-width: 400px) {
    .book-card-info { grid-template-columns: 1fr; }
    .book-card-actions { grid-template-columns: 1fr; }
}
@media print {
    html, body { background: #fff !important; }
    .student-books-page { max-width: none; padding: 0; }
    .books-search-panel, .books-result-bar { display: none !important; }
}
</style>
</head>

<body>

<?php include('navbar.php'); ?>

<div class="student-books-page">

    <!-- Header -->
    <section class="books-page-header">
        <div class="books-page-header-content">
            <h1 class="books-page-title">
                <i class="fa-solid fa-book"></i>Available Library Books
            </h1>
            <p class="books-page-subtitle">
                Search the UIU Central Library collection, check availability,
                explore ratings and request books directly.
            </p>
        </div>
    </section>

    <!-- Search -->
    <section class="books-search-panel">
        <form class="books-search-form" method="get" action="books.php">
            <div class="books-search-input-wrap">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input
                    type="text"
                    name="search"
                    value="<?= htmlspecialchars($search) ?>"
                    placeholder="Search by title, author, ISBN or publisher"
                    autocomplete="off"
                    class="books-search-input"
                >
            </div>
            <button type="submit" class="books-search-button">
                <i class="fa-solid fa-magnifying-glass"></i> Search
            </button>
            <a href="books.php" class="books-show-all-button">Show All</a>
        </form>
    </section>

    <!-- Result bar -->
    <section class="books-result-bar">
        <div class="books-result-text">
            <strong>Library Collection</strong>
            <span class="books-result-count"><?= $book_count ?></span>
            result(s)
            <?php if ($search !== ''): ?>
                <span class="books-search-active">
                    <i class="fa-solid fa-magnifying-glass"></i>&nbsp;Search:&nbsp;<?= htmlspecialchars($search) ?>
                </span>
            <?php endif; ?>
        </div>
    </section>

    <!-- Grid -->
    <div class="books-grid">

    <?php if ($book_count > 0): ?>
        <?php while ($b = mysqli_fetch_assoc($books)):

            $bid       = intval($b['book_id']);
            $copies    = intval($b['book_copies']);
            $available = max(0, $copies - intval($b['active_count']) - intval($b['hold_count']));
            $rating    = floatval($b['avg_rating']);
            $reviews   = intval($b['total_reviews']);
            $is_fav    = intval($b['is_favorite']) === 1;

            $my_res_status = $b['my_reservation_status'];
            $my_res_id     = intval($b['my_reservation_id'] ?? 0);
            $my_queue_pos  = intval($b['my_queue_position'] ?? 0);
        ?>

        <article class="book-card">

            <div class="book-card-top">
                <a href="book_details.php?id=<?= $bid ?>" class="book-card-title">
                    <?= htmlspecialchars($b['book_title']) ?>
                </a>

                <a class="book-favourite"
                   title="<?= $is_fav ? 'Remove from favourites' : 'Add to favourites' ?>"
                   href="favorite.php?id=<?= $bid ?>&return=<?= urlencode($return_url) ?>">
                    <?= $is_fav ? '★' : '☆' ?>
                </a>

                <?php if (!empty($b['classname'])): ?>
                    <span class="book-category"><?= htmlspecialchars($b['classname']) ?></span>
                <?php endif; ?>

                <div class="book-publisher"><?= htmlspecialchars($b['publisher_name']) ?></div>
            </div>

            <div class="book-card-info">
                <div class="book-info-box">
                    <span class="book-info-label">Author</span>
                    <div class="book-info-value"><?= htmlspecialchars($b['author']) ?></div>
                </div>

                <div class="book-info-box">
                    <span class="book-info-label">ISBN</span>
                    <div class="book-isbn"><?= htmlspecialchars($b['isbn']) ?></div>
                </div>

                <div class="book-info-box rating-box">
                    <span class="book-info-label">Rating</span>
                    <div>
                        <?php if ($rating > 0): ?>
                            <span class="book-rating"><?= number_format($rating, 1) ?> ★</span>
                        <?php else: ?>
                            <span class="book-rating-empty">No rating</span>
                        <?php endif; ?>
                        <span class="book-review-count"><?= $reviews ?> review(s)</span>
                    </div>
                </div>
            </div>

            <div class="book-availability">
                <div class="book-availability-main">
                    <div>
                        <div class="book-copies-total"><?= $copies ?> total copies</div>
                        <div class="book-availability-sub">Current library availability</div>
                    </div>

                    <?php if ($available > 0): ?>
                        <span class="book-available">
                            <i class="fa-solid fa-check"></i> <?= $available ?> Available
                        </span>
                    <?php else: ?>
                        <span class="book-unavailable">
                            <i class="fa-solid fa-xmark"></i> Not Available
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="book-card-actions">
                <?php if ($available > 0): ?>
                    <a href="request_book.php?id=<?= $bid ?>" class="book-request-button">
                        <i class="fa-solid fa-plus"></i> Request Book
                    </a>
                <?php elseif ($my_res_status === 'ready'): ?>
                    <a href="request_book.php?id=<?= $bid ?>" class="book-request-button">
                        <i class="fa-solid fa-plus"></i> Request (Held for You)
                    </a>
                <?php elseif ($my_res_status === 'waiting'): ?>
                    <a href="leave_waitlist.php?id=<?= $my_res_id ?>&return=<?= urlencode($return_url) ?>"
                       class="book-waitlist-button"
                       onclick="return confirm('Leave the waitlist for this book?');">
                        <i class="fa-solid fa-clock"></i> #<?= $my_queue_pos ?> in queue
                    </a>
                <?php else: ?>
                    <a href="join_waitlist.php?id=<?= $bid ?>&return=<?= urlencode($return_url) ?>"
                       class="book-waitlist-button"
                       onclick="return confirm('Join the waitlist for this book? You will be notified when a copy is free.');">
                        <i class="fa-solid fa-clock"></i> Join Waitlist
                    </a>
                <?php endif; ?>

                <a href="book_details.php?id=<?= $bid ?>" class="book-details-button">
                    <i class="fa-solid fa-circle-info"></i> Details &amp; Reviews
                </a>
            </div>

        </article>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="books-empty-state">
            <div class="books-empty-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
            <h3>No books found</h3>
            <p>No books match your search. Try a different title, author, or ISBN.</p>
            <a href="books.php" class="books-empty-reset">
                <i class="fa-solid fa-rotate-right"></i> Show all books
            </a>
        </div>

    <?php endif; ?>

    </div>
</div>

</body>
</html>