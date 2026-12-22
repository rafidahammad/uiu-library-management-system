<?php
include('session.php');
include('../librarian/dbcon.php');
include('feature_bootstrap.php');

/* ---------- Student ---------- */
$member_id = intval($_SESSION['student_member_id'] ?? 0);

/* ---------- Get notifications FIRST ----------
   FIX: the old page marked everything as read before loading the list, so
   there was no way to tell which notices were new. We now load them first,
   remember which were unread, and only then mark them as read. */
$q = mysqli_query(
    $conn,
    "SELECT *
     FROM library_notifications
     WHERE recipient_type = 'student'
       AND recipient_id = '$member_id'
     ORDER BY created_at DESC"
);

if (!$q) {
    die("Notification Query Error: " . mysqli_error($conn));
}

$notifications = [];
$new_count = 0;

while ($n = mysqli_fetch_assoc($q)) {
    $n['_is_new'] = empty($n['is_read']);
    if ($n['_is_new']) {
        $new_count++;
    }
    $notifications[] = $n;
}

$notification_count = count($notifications);

/* ---------- Now mark as read ---------- */
mysqli_query(
    $conn,
    "UPDATE library_notifications
     SET is_read = 1
     WHERE recipient_type = 'student'
       AND recipient_id = '$member_id'"
);

/* Only allow normal links (blocks javascript: and similar) */
function safe_link($url)
{
    $url = trim($url);
    if ($url === '' || preg_match('/^\s*(javascript|data|vbscript):/i', $url)) {
        return '';
    }
    return $url;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Notifications | UIU Library</title>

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
.notifications-page {
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    padding: 28px 36px 50px;
}

/* ---------- Header ---------- */
.notifications-header {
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
.notifications-header::after {
    content: "";
    position: absolute;
    width: 240px; height: 240px;
    right: -80px; top: -110px;
    border-radius: 50%;
    background: rgba(249,115,22,.11);
    pointer-events: none;
}
.notifications-header-content { position: relative; z-index: 2; }
.notifications-title {
    margin: 0 0 8px !important;
    color: var(--accent) !important;
    font-size: 30px !important;
    font-weight: 750 !important;
    line-height: 1.25 !important;
    letter-spacing: -.4px;
}
.notifications-title i { margin-right: 10px; }
.notifications-subtitle {
    margin: 0 !important;
    max-width: 640px;
    color: #d1d9e5 !important;
    font-size: 15px !important;
    line-height: 1.55 !important;
}

/* Counts in the header */
.notifications-stats {
    position: relative; z-index: 2;
    flex: 0 0 auto;
    display: flex; gap: 12px;
}
.stat-box {
    min-width: 92px;
    padding: 10px 16px;
    text-align: center;
    background: rgba(249,115,22,.14);
    border: 1px solid rgba(249,115,22,.30);
    border-radius: 12px;
}
.stat-box strong { display: block; color: #fff; font-size: 24px; line-height: 1.15; }
.stat-box span   { display: block; margin-top: 2px; color: #fdba74; font-size: 13px; font-weight: 600; }

/* ---------- List card ---------- */
.notifications-card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 14px;
    box-shadow: 0 7px 22px rgba(15,23,42,.05);
    overflow: hidden;
}
.notifications-card-heading {
    display: flex; align-items: center; gap: 10px;
    padding: 16px 22px;
    color: var(--ink);
    background: #f8fafc;
    border-bottom: 1px solid var(--line);
    font-size: 16px; font-weight: 700;
}
.notifications-card-heading i { color: var(--accent); }

/* ---------- Item ---------- */
.notification-item {
    position: relative;
    display: flex; align-items: flex-start; gap: 16px;
    padding: 22px 24px;
    background: #fff;
    border-bottom: 1px solid #edf0f4;
}
.notification-item:last-child { border-bottom: none; }
.notification-item:hover { background: #fffaf5; }

/* New (unread) items: orange edge + soft tint */
.notification-item.is-new { background: #fff8f1; }
.notification-item.is-new::before {
    content: "";
    position: absolute; left: 0; top: 0; bottom: 0;
    width: 4px;
    background: var(--accent);
}

.notification-icon {
    flex: 0 0 44px;
    width: 44px; height: 44px;
    display: flex; align-items: center; justify-content: center;
    color: var(--accent);
    background: #fff4e8;
    border: 1px solid #fed7aa;
    border-radius: 11px;
    font-size: 17px;
}

.notification-content { flex: 1; min-width: 0; }

.notification-title {
    display: flex; align-items: center; flex-wrap: wrap; gap: 10px;
    margin: 0 0 6px !important;
    color: var(--ink);
    font-size: 17px !important;
    font-weight: 750 !important;
    line-height: 1.4 !important;
}
.notification-new-badge {
    padding: 3px 10px;
    color: #7c2d12;
    background: #ffedd5;
    border: 1px solid #fed7aa;
    border-radius: 999px;
    font-size: 12px; font-weight: 700; line-height: 1.3;
}

.notification-message {
    max-width: 75ch;                 /* comfortable line length */
    margin: 0 0 12px !important;
    color: #334155;
    font-size: 15px !important;
    line-height: 1.65 !important;
    white-space: pre-line;
    overflow-wrap: anywhere;
}

.notification-meta {
    display: flex; align-items: center; flex-wrap: wrap; gap: 14px;
    color: var(--muted);
    font-size: 13px; line-height: 1.4;
}
.notification-time { display: inline-flex; align-items: center; gap: 6px; }
.notification-time i { color: var(--accent); }

.notification-view {
    display: inline-flex; align-items: center; justify-content: center; gap: 7px;
    min-height: 38px; padding: 0 14px;
    color: #fff !important;
    background: var(--accent) !important;
    border-radius: 8px;
    font-size: 13px; font-weight: 700;
    text-decoration: none !important;
}
.notification-view:hover { background: var(--accent-dark) !important; }
.notification-view:focus-visible { outline: 3px solid rgba(249,115,22,.45); outline-offset: 2px; }

/* ---------- Empty ---------- */
.notifications-empty { padding: 65px 20px; text-align: center; }
.notifications-empty-icon {
    width: 64px; height: 64px;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 16px;
    color: var(--accent); background: #fff4e8;
    border-radius: 14px; font-size: 26px;
}
.notifications-empty h3 { margin: 0 0 8px; color: var(--ink); font-size: 20px; font-weight: 700; }
.notifications-empty p  { margin: 0; color: var(--muted); font-size: 15px; line-height: 1.6; }

/* ---------- Back button ---------- */
.notifications-footer { margin-top: 18px; }
.back-dashboard-button {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    min-height: 44px; padding: 0 18px;
    color: #fff !important;
    background: #475569 !important;
    border: none !important;
    border-radius: 9px !important;
    font-size: 14px; font-weight: 700;
    text-decoration: none !important;
}
.back-dashboard-button:hover { background: #334155 !important; }

/* ---------- Responsive ---------- */
@media (max-width: 900px) {
    .notifications-header { flex-direction: column; align-items: flex-start; }
    .notifications-title { font-size: 25px !important; }
}
@media (max-width: 767px) {
    body { padding-top: 60px !important; }
    .notifications-page { padding: 17px 14px 40px; }
    .notifications-header { padding: 22px 20px; }
    .notification-item { gap: 12px; padding: 18px 16px; }
    .notification-icon { flex-basis: 38px; width: 38px; height: 38px; font-size: 15px; }
    .notification-view { width: 100%; }
    .back-dashboard-button { width: 100%; }
}

@media print {
    .notifications-footer, .notification-view { display: none !important; }
    body { background: #fff !important; padding: 0 !important; }
    .notifications-page { width: 100% !important; max-width: none !important; margin: 0 !important; padding: 0 !important; }
    .notifications-header, .notifications-card { box-shadow: none !important; border: 1px solid #ddd !important; }
}
</style>
</head>

<body>

<?php include('navbar.php'); ?>

<div class="notifications-page">

    <!-- Header -->
    <section class="notifications-header">
        <div class="notifications-header-content">
            <h1 class="notifications-title">
                <i class="fa-solid fa-bell"></i>Notifications
            </h1>
            <p class="notifications-subtitle">
                Updates on your requests, borrowed books and messages from the library.
            </p>
        </div>

        <div class="notifications-stats">
            <div class="stat-box">
                <strong><?= $new_count ?></strong>
                <span>New</span>
            </div>
            <div class="stat-box">
                <strong><?= $notification_count ?></strong>
                <span>Total</span>
            </div>
        </div>
    </section>

    <!-- List -->
    <section class="notifications-card">

        <div class="notifications-card-heading">
            <i class="fa-solid fa-clock-rotate-left"></i> Notification history
        </div>

        <?php if ($notification_count > 0): ?>

            <div class="notification-list">
            <?php foreach ($notifications as $n):
                $ts   = strtotime($n['created_at']);
                $link = safe_link($n['link'] ?? '');
            ?>
                <article class="notification-item<?= $n['_is_new'] ? ' is-new' : '' ?>">

                    <div class="notification-icon">
                        <i class="fa-solid fa-bell"></i>
                    </div>

                    <div class="notification-content">

                        <h3 class="notification-title">
                            <?= htmlspecialchars($n['title']) ?>
                            <?php if ($n['_is_new']): ?>
                                <span class="notification-new-badge">New</span>
                            <?php endif; ?>
                        </h3>

                        <p class="notification-message"><?= htmlspecialchars($n['message']) ?></p>

                        <div class="notification-meta">
                            <span class="notification-time">
                                <i class="fa-regular fa-clock"></i>
                                <?= $ts ? date('j M Y, g:i A', $ts) : htmlspecialchars($n['created_at']) ?>
                            </span>

                            <?php if ($link !== ''): ?>
                                <a href="<?= htmlspecialchars($link) ?>" class="notification-view">
                                    <i class="fa-solid fa-eye"></i> View details
                                </a>
                            <?php endif; ?>
                        </div>

                    </div>
                </article>
            <?php endforeach; ?>
            </div>

        <?php else: ?>

            <div class="notifications-empty">
                <div class="notifications-empty-icon"><i class="fa-solid fa-bell-slash"></i></div>
                <h3>No notifications yet</h3>
                <p>When the library updates a request or sends you a message, it will show up here.</p>
            </div>

        <?php endif; ?>

    </section>

    <div class="notifications-footer">
        <a href="dashboard.php" class="back-dashboard-button">
            <i class="fa-solid fa-arrow-left"></i> Back to dashboard
        </a>
    </div>

</div>

<script src="../js/jquery-1.7.2.min.js"></script>
<script src="../js/bootstrap.js"></script>

</body>
</html>