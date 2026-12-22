<?php

include('header.php');
include('session.php');
include('navbar.php');


/* =========================================================
   QUICK STAT - STUDENTS WITH UNPAID FINES
   (original query, unchanged)
========================================================= */

$unpaid_fines_query = mysqli_query(
    $conn,
    "SELECT
        COUNT(*) AS unpaid_count,
        SUM(total_fine) AS unpaid_amount
     FROM fines
     WHERE payment_status = 'Unpaid'"
);


$unpaid_fines_row = mysqli_fetch_assoc(
    $unpaid_fines_query
);


$unpaid_fines_count =
    $unpaid_fines_row['unpaid_count']
    ? $unpaid_fines_row['unpaid_count']
    : 0;


$unpaid_fines_total =
    $unpaid_fines_row['unpaid_amount']
    ? $unpaid_fines_row['unpaid_amount']
    : 0;


/* =========================================================
   ANALYTICS - SCHEMA SETTINGS

   The dashboard looks for your tables and columns by
   common names. If a chart shows "not detected", open this
   page with ?debug=1 to see what was found, then type the
   real name below. Leave '' to keep auto-detect.
========================================================= */

$OVR = [

    'borrow'   => [ 'table' => '', 'date' => '', 'due' => '', 'member' => '', 'key' => '' ],

    'detail'   => [ 'table' => '', 'book' => '', 'status' => '', 'return' => '' ],

    'book'     => [ 'table' => '', 'id' => '', 'title' => '', 'author' => '', 'copies' => '', 'category' => '' ],

    'category' => [ 'table' => '', 'id' => '', 'name' => '' ],

    'member'   => [ 'table' => '', 'id' => '', 'first' => '', 'last' => '', 'name' => '' ],

    'fine'     => [ 'table' => 'fines', 'amount' => 'total_fine', 'status' => 'payment_status', 'date' => '', 'member' => '' ],

];


/* =========================================================
   ANALYTICS - HELPERS
========================================================= */

function dbx_ident($s)
{
    return preg_replace('/[^A-Za-z0-9_]/', '', (string) $s);
}

function dbx_h($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function dbx_n($v, $d = 0)
{
    return number_format((float) $v, $d);
}

function dbx_query($conn, $sql)
{
    try {
        $r = mysqli_query($conn, $sql);
    } catch (Throwable $e) {
        return false;
    }
    return ($r instanceof mysqli_result) ? $r : false;
}

function dbx_rows($conn, $sql)
{
    $out = [];
    $r = dbx_query($conn, $sql);
    if ($r) {
        while ($row = mysqli_fetch_assoc($r)) {
            $out[] = $row;
        }
    }
    return $out;
}

function dbx_one($conn, $sql)
{
    $rows = dbx_rows($conn, $sql);
    return $rows ? $rows[0] : [];
}

function dbx_tables($conn)
{
    $t = [];
    $r = dbx_query($conn, 'SHOW TABLES');
    if ($r) {
        while ($x = mysqli_fetch_row($r)) {
            $t[strtolower($x[0])] = $x[0];
        }
    }
    return $t;
}

function dbx_columns($conn, $table)
{
    $c = [];
    if ($table === '') {
        return $c;
    }
    $r = dbx_query($conn, 'SHOW COLUMNS FROM `' . dbx_ident($table) . '`');
    if ($r) {
        while ($x = mysqli_fetch_assoc($r)) {
            $c[strtolower($x['Field'])] = $x['Field'];
        }
    }
    return $c;
}

function dbx_table($tables, $override, $cands)
{
    $o = strtolower(dbx_ident($override));
    if ($o !== '' && isset($tables[$o])) {
        return $tables[$o];
    }
    foreach ($cands as $c) {
        if (isset($tables[$c])) {
            return $tables[$c];
        }
    }
    return '';
}

function dbx_col($cols, $cands, $override = '')
{
    $o = strtolower(dbx_ident($override));
    if ($o !== '') {
        $cands = [$o];
    }
    foreach ($cands as $c) {
        if (isset($cols[$c])) {
            return $cols[$c];
        }
    }
    return '';
}

/* find a column across several aliased tables, returns  alias.`col`  */
function dbx_find($sets, $cands, $override = '')
{
    foreach ($sets as $alias => $cols) {
        $c = dbx_col($cols, $cands, $override);
        if ($c !== '') {
            return $alias . '.`' . $c . '`';
        }
    }
    return '';
}

function dbx_initial($s)
{
    $s = trim((string) $s);
    if ($s === '') {
        return '';
    }
    return function_exists('mb_substr')
        ? mb_strtoupper(mb_substr($s, 0, 1, 'UTF-8'), 'UTF-8')
        : strtoupper(substr($s, 0, 1));
}

function dbx_pct($cur, $prev)
{
    return ($prev > 0) ? round((($cur - $prev) / $prev) * 100, 1) : null;
}

function dbx_badge($pct, $invert = false)
{
    if ($pct === null) {
        return '';
    }
    $up   = $pct >= 0;
    $good = $invert ? !$up : $up;
    return '<span class="kpi-badge ' . ($good ? 'good' : 'bad') . '">'
        . ($up ? '&#8599; +' : '&#8600; ')
        . rtrim(rtrim(number_format($pct, 1), '0'), '.') . '%</span>';
}


/* =========================================================
   ANALYTICS - DETECT TABLES AND COLUMNS
========================================================= */

$tables = dbx_tables($conn);


/* ----- borrow records ----- */

$bt = dbx_table($tables, $OVR['borrow']['table'], [
    'borrow', 'borrows', 'borrowed_books', 'borrow_books', 'borrowings', 'borrowing',
    'loans', 'loan', 'transactions', 'transaction', 'issue_books', 'issued_books',
    'book_issue', 'circulation'
]);

$dt = dbx_table($tables, $OVR['detail']['table'], [
    'borrowdetails', 'borrow_details', 'borrow_detail', 'borrowdetail',
    'borrow_items', 'loan_details'
]);

if ($dt === $bt) {
    $dt = '';
}

$bcols = dbx_columns($conn, $bt);
$dcols = dbx_columns($conn, $dt);


/* header <-> detail join key */

$key_b = '';
$key_d = '';

if ($bt !== '' && $dt !== '') {

    $kc = ($OVR['borrow']['key'] !== '')
        ? [strtolower(dbx_ident($OVR['borrow']['key']))]
        : ['borrow_id', 'borrowid', 'loan_id', 'transaction_id', 'borrow_no'];

    foreach ($kc as $c) {
        if (isset($bcols[$c]) && isset($dcols[$c])) {
            $key_b = $bcols[$c];
            $key_d = $dcols[$c];
            break;
        }
    }

}

$use_detail = ($key_b !== '');

$src_from = $bt !== '' ? '`' . $bt . '` b' : '';

if ($use_detail) {
    $src_from .= ' JOIN `' . $dt . '` d ON d.`' . $key_d . '` = b.`' . $key_b . '`';
}

$sets_bd = ['b' => $bcols];
$sets_db = ['b' => $bcols];

if ($use_detail) {
    $sets_bd['d'] = $dcols;
    $sets_db = ['d' => $dcols, 'b' => $bcols];
}

$E_date   = $bt !== '' ? dbx_find($sets_bd, ['date_borrow', 'borrow_date', 'borrowed_at', 'date_borrowed', 'borrowed_date', 'issue_date', 'date_issued', 'issued_at', 'checkout_date', 'created_at', 'date_created', 'date_added', 'date'], $OVR['borrow']['date']) : '';
$E_due    = $bt !== '' ? dbx_find($sets_bd, ['due_date', 'date_due', 'return_due', 'due'], $OVR['borrow']['due']) : '';
$E_member = $bt !== '' ? dbx_find($sets_bd, ['user_id', 'member_id', 'student_id', 'borrower_id', 'uiu_id'], $OVR['borrow']['member']) : '';
$E_book   = $bt !== '' ? dbx_find($sets_db, ['book_id', 'bookid'], $OVR['detail']['book']) : '';
$E_status = $bt !== '' ? dbx_find($sets_db, ['borrow_status', 'loan_status', 'transaction_status', 'status'], $OVR['detail']['status']) : '';
$E_return = $bt !== '' ? dbx_find($sets_db, ['date_return', 'return_date', 'date_returned', 'returned_at', 'returned_date'], $OVR['detail']['return']) : '';

$has_borrow = ($bt !== '' && $E_date !== '');


/* on-loan condition */

$cond_loan = '';

if ($E_status !== '') {
    $cond_loan = "LOWER(TRIM($E_status)) NOT LIKE 'return%'";
} elseif ($E_return !== '') {
    $cond_loan = "($E_return IS NULL OR CAST($E_return AS CHAR) LIKE '0000%')";
}


/* ----- books and categories ----- */

$bkt  = dbx_table($tables, $OVR['book']['table'], ['books', 'book', 'tbl_books', 'library_books']);
$bkc  = dbx_columns($conn, $bkt);

$bk_id     = dbx_col($bkc, ['book_id', 'bookid', 'id'], $OVR['book']['id']);
$bk_title  = dbx_col($bkc, ['book_title', 'title', 'name', 'book_name'], $OVR['book']['title']);
$bk_author = dbx_col($bkc, ['author', 'book_author', 'authors', 'writer', 'author_name'], $OVR['book']['author']);
$bk_copies = dbx_col($bkc, ['book_copies', 'copies', 'quantity', 'qty', 'total_copies', 'stock', 'no_of_copies'], $OVR['book']['copies']);
$bk_cat    = dbx_col($bkc, ['category_id', 'category', 'cat_id', 'book_category', 'classification'], $OVR['book']['category']);

$ct  = dbx_table($tables, $OVR['category']['table'], ['categories', 'category', 'book_categories', 'tbl_category']);
$cc  = dbx_columns($conn, $ct);

$cat_id = '';

if ($bk_cat !== '' && isset($cc[strtolower($bk_cat)])) {
    $cat_id = $cc[strtolower($bk_cat)];
} else {
    $cat_id = dbx_col($cc, ['category_id', 'id', 'cat_id'], $OVR['category']['id']);
}

$cat_name = dbx_col($cc, ['classname', 'category_name', 'name', 'category', 'title', 'cat_name'], $OVR['category']['name']);


/* category expression + join (falls back to the raw column) */

$cat_join = '';
$cat_expr = '';

if ($bk_cat !== '') {

    if ($ct !== '' && $cat_id !== '' && $cat_name !== '') {
        $cat_join = ' LEFT JOIN `' . $ct . '` c ON c.`' . $cat_id . '` = bk.`' . $bk_cat . '`';
        $cat_expr = 'COALESCE(c.`' . $cat_name . '`, bk.`' . $bk_cat . '`)';
    } else {
        $cat_expr = 'bk.`' . $bk_cat . '`';
    }

}

$can_join_books = ($has_borrow && $E_book !== '' && $bkt !== '' && $bk_id !== '');

$join_books = $can_join_books
    ? ' JOIN `' . $bkt . '` bk ON bk.`' . $bk_id . '` = ' . $E_book . $cat_join
    : '';


/* ----- fines ----- */

$ft  = dbx_table($tables, $OVR['fine']['table'], ['fines', 'fine']);
$fc  = dbx_columns($conn, $ft);

$f_amt    = dbx_col($fc, ['total_fine', 'fine_amount', 'amount'], $OVR['fine']['amount']);
$f_status = dbx_col($fc, ['payment_status', 'status'], $OVR['fine']['status']);
$f_date   = dbx_col($fc, ['fine_date', 'date_created', 'created_at', 'date_added', 'date_issued', 'date_fined', 'issue_date', 'date', 'due_date', 'return_date', 'date_return'], $OVR['fine']['date']);
$f_member = dbx_col($fc, ['user_id', 'member_id', 'student_id', 'borrower_id'], $OVR['fine']['member']);

$has_fines = ($ft !== '' && $f_amt !== '' && $f_status !== '');


/* ----- members (for names in the fines list) ----- */

$mt  = dbx_table($tables, $OVR['member']['table'], ['members', 'member', 'students', 'student', 'borrowers', 'borrower', 'users', 'user']);
$mc  = dbx_columns($conn, $mt);

$m_id = '';

if ($f_member !== '' && isset($mc[strtolower($f_member)])) {
    $m_id = $mc[strtolower($f_member)];
} else {
    $m_id = dbx_col($mc, ['member_id', 'user_id', 'student_id', 'id'], $OVR['member']['id']);
}

$m_first = dbx_col($mc, ['firstname', 'first_name', 'fname'], $OVR['member']['first']);
$m_last  = dbx_col($mc, ['lastname', 'last_name', 'lname'], $OVR['member']['last']);
$m_name  = dbx_col($mc, ['name', 'full_name', 'fullname', 'student_name', 'member_name', 'username'], $OVR['member']['name']);


/* =========================================================
   ANALYTICS - BORROWING NUMBERS
========================================================= */

$total_checkouts = null;
$on_loan         = null;
$overdue_loans   = null;
$borrowers_cur   = null;
$borrowers_prev  = null;

$days_labels = [];
$days_vals   = [];

$m_labels = [];
$m_keys   = [];
$m_counts = [];
$m_users  = [];
$m_fines  = [];

if ($has_borrow) {

    $row = dbx_one($conn, "SELECT COUNT(*) AS c FROM $src_from");
    $total_checkouts = (int) ($row['c'] ?? 0);

    if ($cond_loan !== '') {
        $row = dbx_one($conn, "SELECT COUNT(*) AS c FROM $src_from WHERE $cond_loan");
        $on_loan = (int) ($row['c'] ?? 0);

        if ($E_due !== '') {
            $row = dbx_one($conn, "SELECT COUNT(*) AS c FROM $src_from WHERE $cond_loan AND $E_due < CURDATE()");
            $overdue_loans = (int) ($row['c'] ?? 0);
        }
    }

    if ($E_member !== '') {
        $row = dbx_one($conn, "SELECT COUNT(DISTINCT $E_member) AS c FROM $src_from WHERE $E_date >= DATE_SUB(CURDATE(), INTERVAL 29 DAY)");
        $borrowers_cur = (int) ($row['c'] ?? 0);

        $row = dbx_one($conn, "SELECT COUNT(DISTINCT $E_member) AS c FROM $src_from WHERE $E_date >= DATE_SUB(CURDATE(), INTERVAL 59 DAY) AND $E_date < DATE_SUB(CURDATE(), INTERVAL 29 DAY)");
        $borrowers_prev = (int) ($row['c'] ?? 0);
    }

    /* last 60 days, day by day */

    $daily = [];

    foreach (dbx_rows($conn, "SELECT DATE($E_date) AS d, COUNT(*) AS c FROM $src_from WHERE $E_date >= DATE_SUB(CURDATE(), INTERVAL 59 DAY) GROUP BY DATE($E_date)") as $r) {
        $daily[$r['d']] = (int) $r['c'];
    }

    for ($i = 59; $i >= 0; $i--) {
        $d = date('Y-m-d', strtotime("-$i day"));
        $days_labels[] = date('j M', strtotime($d));
        $days_vals[]   = $daily[$d] ?? 0;
    }

}

$checkouts_30      = array_sum(array_slice($days_vals, -30));
$checkouts_prev_30 = array_sum(array_slice($days_vals, 0, 30));


/* last 12 months */

$m_cursor = new DateTime('first day of this month');
$m_cursor->setTime(0, 0, 0);
$m_cursor->modify('-11 months');
$m_start = $m_cursor->format('Y-m-d');

for ($i = 0; $i < 12; $i++) {
    $m_keys[]   = $m_cursor->format('Y-m');
    $m_labels[] = $m_cursor->format('M');
    $m_cursor->modify('+1 month');
}

$m_counts = array_fill(0, 12, 0);
$m_users  = array_fill(0, 12, 0);
$m_fines  = array_fill(0, 12, 0);

if ($has_borrow) {

    $du = ($E_member !== '') ? "COUNT(DISTINCT $E_member)" : '0';

    foreach (dbx_rows($conn, "SELECT DATE_FORMAT($E_date, '%Y-%m') AS ym, COUNT(*) AS c, $du AS u FROM $src_from WHERE $E_date >= '$m_start' GROUP BY DATE_FORMAT($E_date, '%Y-%m')") as $r) {
        $idx = array_search($r['ym'], $m_keys, true);
        if ($idx !== false) {
            $m_counts[$idx] = (int) $r['c'];
            $m_users[$idx]  = (int) $r['u'];
        }
    }

}


/* =========================================================
   ANALYTICS - COLLECTION
========================================================= */

$titles_total = null;
$copies_total = null;

if ($bkt !== '') {

    $sel = 'COUNT(*) AS t';

    if ($bk_copies !== '') {
        $sel .= ', COALESCE(SUM(`' . $bk_copies . '`), 0) AS c';
    }

    $row = dbx_one($conn, "SELECT $sel FROM `$bkt`");

    if ($row) {
        $titles_total = (int) $row['t'];
        $copies_total = isset($row['c']) ? (int) $row['c'] : null;
    }

}

$utilisation = null;

if ($on_loan !== null && $copies_total) {
    $utilisation = min(100, round(($on_loan / $copies_total) * 100, 1));
}


/* =========================================================
   ANALYTICS - POPULAR BOOKS AND CATEGORIES
========================================================= */

$popular = [];
$cats    = [];

if ($can_join_books && $bk_title !== '') {

    $sel = ['bk.`' . $bk_id . '` AS bid', 'bk.`' . $bk_title . '` AS t'];
    $grp = ['bk.`' . $bk_id . '`', 'bk.`' . $bk_title . '`'];

    if ($bk_author !== '') {
        $sel[] = 'bk.`' . $bk_author . '` AS a';
        $grp[] = 'bk.`' . $bk_author . '`';
    }

    if ($cat_expr !== '') {
        $sel[] = $cat_expr . ' AS cat';
        $grp[] = $cat_expr;
    }

    $popular = dbx_rows(
        $conn,
        'SELECT ' . implode(', ', $sel) . ', COUNT(*) AS c FROM ' . $src_from . $join_books
        . ' GROUP BY ' . implode(', ', $grp) . ' ORDER BY c DESC, bk.`' . $bk_title . '` ASC LIMIT 7'
    );

}

if ($can_join_books && $cat_expr !== '') {

    $cats = dbx_rows(
        $conn,
        'SELECT ' . $cat_expr . ' AS cat, COUNT(*) AS c FROM ' . $src_from . $join_books
        . ' GROUP BY ' . $cat_expr . ' ORDER BY c DESC LIMIT 7'
    );

}


/* =========================================================
   ANALYTICS - FINES
========================================================= */

$fine_slices = [];
$fine_total  = 0;

$aging   = null;
$unpaid_list = [];

$fines_cur  = null;
$fines_prev = null;

$fine_palette = ['#0ea5e9', '#8b5cf6', '#f59e0b', '#ec4899'];

if ($has_fines) {

    $fa = '`' . $f_amt . '`';
    $fs = '`' . $f_status . '`';

    foreach (dbx_rows($conn, "SELECT $fs AS s, COUNT(*) AS c, COALESCE(SUM($fa), 0) AS a FROM `$ft` GROUP BY $fs ORDER BY a DESC") as $r) {

        $name = trim((string) $r['s']) !== '' ? trim((string) $r['s']) : 'Other';
        $low  = strtolower($name);

        if ($low === 'unpaid') {
            $color = '#f0632f';
        } elseif ($low === 'paid') {
            $color = '#10b981';
        } else {
            $color = $fine_palette[count($fine_slices) % count($fine_palette)];
        }

        $fine_slices[] = [
            'name'  => $name,
            'count' => (int) $r['c'],
            'amt'   => (float) $r['a'],
            'color' => $color,
        ];

        $fine_total += (float) $r['a'];

    }

    if ($f_date !== '') {

        $fd = '`' . $f_date . '`';

        $row = dbx_one($conn, "SELECT
            COALESCE(SUM(CASE WHEN DATEDIFF(CURDATE(), $fd) <= 7 THEN $fa ELSE 0 END), 0) AS b1,
            COALESCE(SUM(CASE WHEN DATEDIFF(CURDATE(), $fd) BETWEEN 8 AND 30 THEN $fa ELSE 0 END), 0) AS b2,
            COALESCE(SUM(CASE WHEN DATEDIFF(CURDATE(), $fd) BETWEEN 31 AND 90 THEN $fa ELSE 0 END), 0) AS b3,
            COALESCE(SUM(CASE WHEN DATEDIFF(CURDATE(), $fd) > 90 THEN $fa ELSE 0 END), 0) AS b4
            FROM `$ft` WHERE $fs = 'Unpaid'");

        if ($row) {
            $aging = [(float) $row['b1'], (float) $row['b2'], (float) $row['b3'], (float) $row['b4']];
        }

        $row = dbx_one($conn, "SELECT
            COALESCE(SUM(CASE WHEN $fd >= DATE_SUB(CURDATE(), INTERVAL 29 DAY) THEN $fa ELSE 0 END), 0) AS cur,
            COALESCE(SUM(CASE WHEN $fd < DATE_SUB(CURDATE(), INTERVAL 29 DAY) AND $fd >= DATE_SUB(CURDATE(), INTERVAL 59 DAY) THEN $fa ELSE 0 END), 0) AS prev
            FROM `$ft`");

        if ($row) {
            $fines_cur  = (float) $row['cur'];
            $fines_prev = (float) $row['prev'];
        }

        foreach (dbx_rows($conn, "SELECT DATE_FORMAT($fd, '%Y-%m') AS ym, COALESCE(SUM($fa), 0) AS a FROM `$ft` WHERE $fd >= '$m_start' GROUP BY DATE_FORMAT($fd, '%Y-%m')") as $r) {
            $idx = array_search($r['ym'], $m_keys, true);
            if ($idx !== false) {
                $m_fines[$idx] = (float) $r['a'];
            }
        }

    }

    /* members with unpaid fines */

    if ($f_member !== '') {

        $name_sql = "''";

        if ($mt !== '' && $m_id !== '') {
            if ($m_first !== '' && $m_last !== '') {
                $name_sql = "CONCAT_WS(' ', m.`$m_first`, m.`$m_last`)";
            } elseif ($m_name !== '') {
                $name_sql = "m.`$m_name`";
            } elseif ($m_first !== '') {
                $name_sql = "m.`$m_first`";
            }
        }

        $join_m = ($mt !== '' && $m_id !== '' && $name_sql !== "''")
            ? " LEFT JOIN `$mt` m ON m.`$m_id` = f.`$f_member`"
            : '';

        $days_sql = ($f_date !== '') ? "DATEDIFF(CURDATE(), f.`$f_date`)" : 'NULL';
        $order    = ($f_date !== '') ? 'dd DESC, a DESC' : 'a DESC';

        $unpaid_list = dbx_rows(
            $conn,
            "SELECT f.`$f_member` AS mid, " . ($join_m !== '' ? $name_sql : "''") . " AS nm, f.`$f_amt` AS a, $days_sql AS dd
             FROM `$ft` f $join_m
             WHERE f.`$f_status` = 'Unpaid'
             ORDER BY $order LIMIT 4"
        );

    }

}

$fines_trend = dbx_pct($fines_cur, $fines_prev);


/* =========================================================
   ANALYTICS - VIEW VALUES
========================================================= */

$k1_label = ($on_loan !== null) ? 'Books on loan' : 'Total checkouts';
$k1_value = ($on_loan !== null) ? $on_loan : $total_checkouts;

$k1_cap = $has_borrow
    ? dbx_n($checkouts_30) . ' checkouts in the last 30 days'
      . (($overdue_loans !== null && $on_loan !== null) ? ' &middot; ' . dbx_n($overdue_loans) . ' overdue' : '')
    : 'Borrow records not detected';

$k1_trend = $has_borrow ? dbx_pct($checkouts_30, $checkouts_prev_30) : null;
$k2_trend = ($borrowers_cur !== null) ? dbx_pct($borrowers_cur, $borrowers_prev) : null;

$trend_ok = ($has_borrow && (array_sum($m_counts) > 0 || array_sum($days_vals) > 0));


/* ----- data handed to Chart.js ----- */

$payload = [

    'spark' => [
        's1' => $m_counts,
        's2' => $m_users,
        's3' => $m_fines,
    ],

    'trend' => [
        'week'  => [
            'labels' => array_slice($days_labels, -7),
            'values' => array_slice($days_vals, -7),
        ],
        'month' => [
            'labels' => array_slice($days_labels, -30),
            'values' => array_slice($days_vals, -30),
        ],
        'year'  => [
            'labels' => $m_labels,
            'values' => $m_counts,
        ],
    ],

    'fines' => [
        'labels' => array_column($fine_slices, 'name'),
        'values' => array_column($fine_slices, 'amt'),
        'colors' => array_column($fine_slices, 'color'),
    ],

    'cats' => [
        'labels' => array_map(function ($r) {
            return trim((string) $r['cat']) !== '' ? (string) $r['cat'] : 'Uncategorised';
        }, $cats),
        'values' => array_map(function ($r) {
            return (int) $r['c'];
        }, $cats),
    ],

];

?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet"
>

<style>

/* =========================================================
   UIU LIBRARY - ANALYTICAL DASHBOARD
   White canvas, white soft panels, orange accent
========================================================= */


/* =========================================================
   GLOBAL RESET
========================================================= */

html,
body {

    margin: 0 !important;

    padding: 0 !important;

    width: 100% !important;

    max-width: 100% !important;

}


*,
*::before,
*::after {

    box-sizing: border-box;

}


body {

    margin-left: 240px !important;

    width: calc(100% - 240px) !important;

    max-width: calc(100% - 240px) !important;

    min-height: 100vh;

    padding: 0 !important;

    background: #f8fafc !important;

    color: #1f2430 !important;

    overflow-x: hidden !important;

}


/* =========================================================
   DASHBOARD WRAPPER
========================================================= */

.library-dashboard {

    --orange: #f0632f;
    --orange-light: #ff8a4c;
    --orange-deep: #e24a1b;

    --ink: #1f2430;
    --muted: #7d8493;
    --line: #eef1f5;

    --card-shadow:
        0 1px 2px rgba(31,36,48,.05),
        0 10px 28px rgba(31,36,48,.07);

    width: calc(100% - 40px);

    max-width: 1480px;

    margin: 26px auto 46px;

    padding: 0;

    color: var(--ink);

    font-family:
        "Plus Jakarta Sans",
        -apple-system,
        BlinkMacSystemFont,
        "Segoe UI",
        Roboto,
        Arial,
        sans-serif;

}


/* =========================================================
   WELCOME HEADER
========================================================= */

.dashboard-welcome {

    display: flex;

    align-items: flex-end;

    justify-content: space-between;

    flex-wrap: wrap;

    gap: 16px 24px;

    width: 100%;

    margin-bottom: 22px;

    padding: 0 4px;

}


.dashboard-welcome-content {

    min-width: 0;

    flex: 1 1 420px;

}


.dashboard-welcome-label {

    display: inline-flex;

    align-items: center;

    gap: 7px;

    margin-bottom: 10px;

    padding: 5px 12px 5px 10px;

    color: #c2410c;

    background: #ffffff;

    border-radius: 999px;

    box-shadow: 0 2px 10px rgba(31,36,48,.08);

    font-size: 12px;

    font-weight: 600;

}


.dashboard-welcome-label i {

    color: var(--orange);

}


.dashboard-welcome h1 {

    margin: 0 0 8px;

    color: var(--ink);

    font-size: 28px;

    font-weight: 700;

    line-height: 1.2;

    letter-spacing: -.5px;

}


.dashboard-welcome h1 span {

    color: inherit;

}


.dashboard-welcome p {

    max-width: 640px;

    margin: 0;

    color: var(--muted);

    font-size: 14px;

    line-height: 1.65;

}


.dashboard-tools {

    display: flex;

    align-items: center;

    flex-wrap: wrap;

    gap: 10px;

}


.dashboard-date,
.dashboard-meta {

    display: inline-flex;

    align-items: center;

    gap: 8px;

    height: 38px;

    padding: 0 15px;

    color: #3b4252;

    background: #ffffff;

    border-radius: 999px;

    box-shadow: 0 2px 12px rgba(31,36,48,.07);

    font-size: 12px;

    font-weight: 600;

    white-space: nowrap;

}


.dashboard-date::before {

    content: "";

    width: 7px;

    height: 7px;

    border-radius: 50%;

    background: var(--orange);

}


.dashboard-meta i {

    color: var(--orange);

}


/* =========================================================
   KPI CARDS
========================================================= */

.kpi-grid {

    display: grid;

    grid-template-columns: repeat(4, minmax(0, 1fr));

    gap: 20px;

    margin-bottom: 20px;

}


.kpi {

    position: relative;

    display: flex;

    flex-direction: column;

    min-width: 0;

    min-height: 196px;

    overflow: hidden;

    padding: 20px 20px 0;

    background: #ffffff;

    border-radius: 22px;

    box-shadow: var(--card-shadow);

}


.kpi-top {

    display: flex;

    align-items: center;

    justify-content: space-between;

    margin-bottom: 14px;

}


.kpi-icon {

    width: 40px;

    height: 40px;

    display: flex;

    align-items: center;

    justify-content: center;

    color: var(--orange);

    background: #fff0e6;

    border-radius: 13px;

    font-size: 16px;

}


.kpi-badge {

    padding: 4px 9px;

    border-radius: 999px;

    font-size: 11px;

    font-weight: 700;

    white-space: nowrap;

}


.kpi-badge.good {

    color: #047857;

    background: #e4f7ef;

}


.kpi-badge.bad {

    color: #b91c1c;

    background: #fdeaea;

}


.kpi-label {

    color: var(--muted);

    font-size: 13px;

    font-weight: 500;

}


.kpi-value {

    margin: 2px 0 4px;

    font-size: 30px;

    font-weight: 800;

    line-height: 1.15;

    letter-spacing: -.8px;

}


.kpi-cap {

    color: var(--muted);

    font-size: 12px;

    line-height: 1.5;

}


.kpi-spark {

    position: relative;

    height: 58px;

    margin: auto -20px 0;

    padding-top: 6px;

}


.kpi-spark canvas {

    display: block;

}


.kpi-meter {

    margin: auto 0 20px;

}


.kpi-meter-track {

    height: 8px;

    overflow: hidden;

    background: #fff0e6;

    border-radius: 99px;

}


.kpi-meter-track i {

    display: block;

    height: 100%;

    background: linear-gradient(90deg, var(--orange-light), var(--orange-deep));

    border-radius: 99px;

}


.kpi-meter small {

    display: block;

    margin-top: 7px;

    color: var(--muted);

    font-size: 11px;

    font-weight: 600;

}


/* featured (orange) KPI */

.kpi-featured {

    background:
        linear-gradient(
            145deg,
            var(--orange-light) 0%,
            var(--orange) 55%,
            var(--orange-deep) 100%
        );

    color: #ffffff;

    box-shadow: 0 18px 36px rgba(240,99,47,.30);

}


.kpi-featured .kpi-icon {

    color: #ffffff;

    background: rgba(255,255,255,.22);

}


.kpi-featured .kpi-label,
.kpi-featured .kpi-cap {

    color: rgba(255,255,255,.88);

}


.kpi-featured .kpi-badge {

    color: #ffffff;

    background: rgba(255,255,255,.22);

}


/* =========================================================
   MAIN ANALYTICS GRID
========================================================= */

.dash-main {

    display: grid;

    grid-template-columns: minmax(0, 1.8fr) minmax(0, 1fr);

    gap: 20px;

    margin-bottom: 20px;

    align-items: start;

}


.dash-col {

    display: flex;

    flex-direction: column;

    gap: 20px;

    min-width: 0;

}


/* =========================================================
   PANEL
========================================================= */

.panel {

    min-width: 0;

    padding: 22px;

    background: #ffffff;

    border-radius: 22px;

    box-shadow: var(--card-shadow);

}


.panel-head {

    display: flex;

    align-items: flex-start;

    justify-content: space-between;

    flex-wrap: wrap;

    gap: 10px 16px;

    margin-bottom: 18px;

}


.panel-head h2 {

    margin: 0 0 3px;

    color: var(--ink);

    font-size: 17px;

    font-weight: 700;

    line-height: 1.3;

    letter-spacing: -.2px;

}


.panel-head p {

    margin: 0;

    color: var(--muted);

    font-size: 12px;

    line-height: 1.5;

}


.panel-link {

    color: var(--orange-deep);

    font-size: 12px;

    font-weight: 700;

    text-decoration: none;

}


.panel-link:hover {

    color: var(--orange-deep);

    text-decoration: underline;

}


.chart-box {

    position: relative;

    height: 270px;

}


.empty-note {

    padding: 34px 16px;

    color: var(--muted);

    background: #f8fafc;

    border-radius: 16px;

    font-size: 13px;

    line-height: 1.6;

    text-align: center;

}


.peak-chip {

    display: inline-block;

    margin-left: 8px;

    padding: 3px 9px;

    color: #c2410c;

    background: #fff0e6;

    border-radius: 999px;

    font-size: 11px;

    font-weight: 700;

    vertical-align: middle;

}


/* segmented toggle */

.seg {

    display: inline-flex;

    padding: 4px;

    background: #f1f5f9;

    border-radius: 999px;

}


.seg button {

    height: 30px;

    padding: 0 14px;

    color: var(--muted);

    background: transparent;

    border: 0;

    border-radius: 999px;

    box-shadow: none;

    font-family: inherit;

    font-size: 12px;

    font-weight: 600;

    line-height: 30px;

    cursor: pointer;

    text-shadow: none;

}


.seg button.on {

    color: var(--ink);

    background: #ffffff;

    box-shadow: 0 2px 8px rgba(31,36,48,.12);

}


.seg button:focus-visible {

    outline: 2px solid var(--orange);

    outline-offset: 1px;

}


/* =========================================================
   POPULAR BOOKS
========================================================= */

.book-row {

    display: grid;

    grid-template-columns:
        22px
        34px
        minmax(0, 1.5fr)
        auto
        minmax(70px, 1fr)
        44px;

    align-items: center;

    gap: 14px;

    padding: 11px 0;

    border-top: 1px solid var(--line);

}


.book-row:first-of-type {

    border-top: 0;

}


.book-rank {

    color: #b4b9c5;

    font-size: 12px;

    font-weight: 700;

    text-align: center;

}


.book-cover {

    width: 34px;

    height: 46px;

    border-radius: 6px 9px 9px 6px;

    box-shadow: 0 6px 12px rgba(31,36,48,.14);

}


.book-info {

    min-width: 0;

}


.book-info strong {

    display: block;

    overflow: hidden;

    font-size: 13px;

    font-weight: 700;

    text-overflow: ellipsis;

    white-space: nowrap;

}


.book-info span {

    display: block;

    overflow: hidden;

    color: var(--muted);

    font-size: 11px;

    text-overflow: ellipsis;

    white-space: nowrap;

}


.book-cat {

    justify-self: start;

    max-width: 110px;

    overflow: hidden;

    padding: 3px 10px;

    color: #6b7280;

    background: #f5f6f8;

    border-radius: 999px;

    font-size: 11px;

    font-weight: 600;

    text-overflow: ellipsis;

    white-space: nowrap;

}


.book-bar {

    height: 6px;

    overflow: hidden;

    background: #f1f5f9;

    border-radius: 99px;

}


.book-bar i {

    display: block;

    height: 100%;

    background: linear-gradient(90deg, var(--orange-light), var(--orange-deep));

    border-radius: 99px;

}


.book-count {

    font-size: 13px;

    font-weight: 700;

    text-align: right;

}


/* =========================================================
   FINES DONUT
========================================================= */

.donut-box {

    position: relative;

    width: 210px;

    height: 210px;

    margin: 4px auto 18px;

}


.donut-center {

    position: absolute;

    left: 0;

    right: 0;

    top: 50%;

    transform: translateY(-50%);

    text-align: center;

    pointer-events: none;

}


.donut-center small {

    display: block;

    color: var(--muted);

    font-size: 11px;

}


.donut-center strong {

    display: block;

    font-size: 22px;

    font-weight: 800;

    letter-spacing: -.5px;

}


.legend-row {

    display: flex;

    align-items: center;

    gap: 12px;

    padding: 9px 0;

}


.legend-row i {

    flex: 0 0 5px;

    height: 34px;

    border-radius: 99px;

}


.legend-row div {

    flex: 1 1 auto;

    min-width: 0;

}


.legend-row strong {

    display: block;

    font-size: 13px;

    font-weight: 700;

}


.legend-row span {

    display: block;

    color: var(--muted);

    font-size: 11px;

}


.legend-row b {

    font-size: 13px;

    font-weight: 700;

    white-space: nowrap;

}


/* =========================================================
   OUTSTANDING FINES (AGING)
========================================================= */

.aging {

    padding: 18px 18px 16px;

    color: #ffffff;

    background:
        linear-gradient(
            145deg,
            var(--orange-light) 0%,
            var(--orange) 55%,
            var(--orange-deep) 100%
        );

    border-radius: 18px;

}


.aging small {

    display: block;

    color: rgba(255,255,255,.85);

    font-size: 12px;

}


.aging strong {

    display: block;

    margin: 2px 0 14px;

    font-size: 28px;

    font-weight: 800;

    letter-spacing: -.6px;

}


.aging-bar {

    display: flex;

    gap: 3px;

    height: 8px;

    margin-bottom: 12px;

    overflow: hidden;

    background: rgba(255,255,255,.18);

    border-radius: 99px;

}


.aging-bar i {

    display: block;

    height: 100%;

}


.aging-legend {

    display: grid;

    grid-template-columns: repeat(4, 1fr);

    gap: 6px;

}


.aging-legend span {

    display: block;

    color: rgba(255,255,255,.82);

    font-size: 10px;

    line-height: 1.4;

}


.aging-legend b {

    display: block;

    color: #ffffff;

    font-size: 12px;

    font-weight: 700;

}


.unpaid-head {

    display: flex;

    align-items: center;

    justify-content: space-between;

    margin: 20px 0 6px;

    font-size: 13px;

    font-weight: 700;

}


.unpaid-row {

    display: flex;

    align-items: center;

    gap: 12px;

    padding: 10px 0;

    border-top: 1px solid var(--line);

}


.unpaid-row:first-of-type {

    border-top: 0;

}


.unpaid-row .avatar {

    flex: 0 0 38px;

    width: 38px;

    height: 38px;

    display: flex;

    align-items: center;

    justify-content: center;

    color: #ffffff;

    background: linear-gradient(145deg, var(--orange-light), var(--orange-deep));

    border-radius: 50%;

    font-size: 12px;

    font-weight: 700;

    line-height: 1;

}


.unpaid-row div {

    flex: 1 1 auto;

    min-width: 0;

}


.unpaid-row strong {

    display: block;

    overflow: hidden;

    font-size: 13px;

    font-weight: 700;

    text-overflow: ellipsis;

    white-space: nowrap;

}


.unpaid-row span {

    display: block;

    color: var(--muted);

    font-size: 11px;

}


.unpaid-row b {

    font-size: 13px;

    font-weight: 700;

    white-space: nowrap;

}


/* =========================================================
   QUICK ACCESS
========================================================= */

.section-title {

    margin: 8px 4px 14px;

    font-size: 17px;

    font-weight: 700;

    letter-spacing: -.2px;

}


.quick-grid {

    display: grid;

    grid-template-columns: repeat(4, minmax(0, 1fr));

    gap: 16px;

    margin-bottom: 16px;

}


.quick-card {

    --accent: #f0632f;
    --tint: #fff0e6;

    display: flex;

    align-items: center;

    gap: 14px;

    min-width: 0;

    padding: 16px 18px;

    color: var(--ink) !important;

    background: #ffffff;

    border-radius: 18px;

    box-shadow: var(--card-shadow);

    text-decoration: none !important;

    transition: box-shadow .2s ease;

}


.quick-card:hover,
.quick-card:focus-visible {

    color: var(--ink) !important;

    box-shadow:
        0 1px 2px rgba(31,36,48,.06),
        0 16px 36px rgba(31,36,48,.12);

    text-decoration: none !important;

}


.quick-card:focus-visible {

    outline: 2px solid var(--accent);

    outline-offset: 2px;

}


.quick-card.card-blue {

    --accent: #0ea5e9;
    --tint: #e6f5fd;

}


.quick-card.card-green {

    --accent: #10b981;
    --tint: #e4f7ef;

}


.quick-card.card-red {

    --accent: #ef4444;
    --tint: #fdeaea;

}


.quick-icon {

    flex: 0 0 44px;

    width: 44px;

    height: 44px;

    display: flex;

    align-items: center;

    justify-content: center;

    color: var(--accent);

    background: var(--tint);

    border-radius: 14px;

    font-size: 17px;

}


.quick-text {

    flex: 1 1 auto;

    min-width: 0;

}


.quick-text h3 {

    margin: 0 0 2px;

    color: inherit;

    font-size: 14px;

    font-weight: 700;

    line-height: 1.3;

}


.quick-text p {

    margin: 0;

    color: var(--muted);

    font-size: 12px;

    line-height: 1.45;

}


.quick-text p strong {

    color: #dc2626;

    font-weight: 700;

}


.quick-go {

    flex: 0 0 auto;

    color: var(--accent);

    font-size: 18px;

    line-height: 1;

}


/* =========================================================
   DEBUG (only with ?debug=1)
========================================================= */

.debug-box {

    margin: 18px 0 0;

    padding: 16px 18px;

    overflow-x: auto;

    color: #3b4252;

    background: #ffffff;

    border-radius: 16px;

    font-size: 12px;

    line-height: 1.6;

}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (min-width: 1201px) {

    body {

        margin-left: 240px !important;

        width: calc(100% - 240px) !important;

    }

}


@media (max-width: 1100px) {

    body {

        margin-left: 220px !important;

        width: calc(100% - 220px) !important;

        max-width: calc(100% - 220px) !important;

    }

    .library-dashboard {

        width: calc(100% - 32px);

    }

    .dashboard-welcome h1 {

        font-size: 25px;

    }

    .dash-main {

        grid-template-columns: 1fr;

    }

    .quick-grid,
    .kpi-grid {

        gap: 16px;

    }

}


@media (max-width: 900px) {

    .kpi-grid,
    .quick-grid {

        grid-template-columns: repeat(2, minmax(0, 1fr));

    }

}


@media (max-width: 767px) {

    body {

        margin-left: 0 !important;

        width: 100% !important;

        max-width: 100% !important;

        padding-top: 60px !important;

    }

    .library-dashboard {

        width: 92% !important;

        margin: 16px auto 40px;

    }

    .dashboard-welcome {

        margin-bottom: 18px;

        padding: 0;

    }

    .dashboard-welcome h1 {

        font-size: 22px;

    }

    .dashboard-welcome p {

        font-size: 13px;

    }

    .kpi-grid,
    .quick-grid {

        grid-template-columns: 1fr;

        gap: 14px;

    }

    .panel {

        padding: 18px;

    }

    .book-row {

        grid-template-columns: 22px 34px minmax(0, 1fr) 44px;

    }

    .book-cat,
    .book-bar {

        display: none;

    }

}


@media (max-width: 480px) {

    .library-dashboard {

        width: 94% !important;

    }

    .dashboard-welcome h1 {

        font-size: 20px;

    }

}


@media (prefers-reduced-motion: reduce) {

    .quick-card {

        transition: none;

    }

}


/* =========================================================
   PRINT
========================================================= */

@media print {

    .uiu-sidebar,
    .uiu-sidebar-toggle,
    .uiu-sidebar-overlay,
    .seg {

        display: none !important;

    }

    body {

        margin-left: 0 !important;

        width: 100% !important;

        max-width: 100% !important;

        padding: 0 !important;

        background: #ffffff !important;

    }

    .library-dashboard {

        width: 100% !important;

        max-width: none !important;

        margin: 0 !important;

    }

    .panel,
    .kpi,
    .quick-card {

        box-shadow: none !important;

        border: 1px solid #e2e8f0 !important;

    }

}

</style>


<!-- =========================================================
     LIBRARIAN ANALYTICS DASHBOARD
========================================================= -->

<div class="library-dashboard">


    <!-- =====================================================
         WELCOME HEADER
    ====================================================== -->

    <section class="dashboard-welcome">

        <div class="dashboard-welcome-content">

            <div class="dashboard-welcome-label">

                <i class="icon-dashboard"></i>

                Librarian Portal

            </div>

            <h1>

                Welcome to the

                <span>
                    UIU Library Management System
                </span>

            </h1>

            <p>

                Manage books, members, borrowing activities,
                requests, fines and reports from one centralized
                administration dashboard.

            </p>

        </div>

        <div class="dashboard-tools">

            <div class="dashboard-date">

                <?php echo date('l, F j Y'); ?>

            </div>

            <div class="dashboard-meta">

                <i class="icon-shield"></i>

                Library Administration

            </div>

        </div>

    </section>



    <!-- =====================================================
         KPI CARDS
    ====================================================== -->

    <div class="kpi-grid">


        <!-- BOOKS ON LOAN -->

        <div class="kpi kpi-featured">

            <div class="kpi-top">

                <span class="kpi-icon"><i class="icon-book"></i></span>

                <?php echo dbx_badge($k1_trend); ?>

            </div>

            <div class="kpi-label"><?php echo dbx_h($k1_label); ?></div>

            <div class="kpi-value"><?php echo $k1_value !== null ? dbx_n($k1_value) : '&mdash;'; ?></div>

            <div class="kpi-cap"><?php echo $k1_cap; ?></div>

            <?php if ($has_borrow) { ?>
                <div class="kpi-spark"><canvas id="spark1"></canvas></div>
            <?php } ?>

        </div>


        <!-- ACTIVE BORROWERS -->

        <div class="kpi">

            <div class="kpi-top">

                <span class="kpi-icon" style="color:#0ea5e9;background:#e6f5fd"><i class="icon-group"></i></span>

                <?php echo dbx_badge($k2_trend); ?>

            </div>

            <div class="kpi-label">Active borrowers</div>

            <div class="kpi-value"><?php echo $borrowers_cur !== null ? dbx_n($borrowers_cur) : '&mdash;'; ?></div>

            <div class="kpi-cap">

                <?php echo $borrowers_cur !== null ? 'unique members &middot; last 30 days' : 'Member column not detected'; ?>

            </div>

            <?php if ($borrowers_cur !== null) { ?>
                <div class="kpi-spark"><canvas id="spark2"></canvas></div>
            <?php } ?>

        </div>


        <!-- OUTSTANDING FINES -->

        <div class="kpi">

            <div class="kpi-top">

                <span class="kpi-icon" style="color:#f59e0b;background:#fef4dc"><i class="icon-money"></i></span>

                <?php echo dbx_badge($fines_trend, true); ?>

            </div>

            <div class="kpi-label">Outstanding fines</div>

            <div class="kpi-value">&#2547; <?php echo dbx_n($unpaid_fines_total); ?></div>

            <div class="kpi-cap">

                <?php echo dbx_n($unpaid_fines_count); ?> unpaid fine(s)

            </div>

            <?php if ($f_date !== '') { ?>
                <div class="kpi-spark"><canvas id="spark3"></canvas></div>
            <?php } ?>

        </div>


        <!-- TOTAL COLLECTION -->

        <div class="kpi">

            <div class="kpi-top">

                <span class="kpi-icon" style="color:#8b5cf6;background:#f0eafe"><i class="icon-folder-open"></i></span>

            </div>

            <div class="kpi-label">Total collection</div>

            <div class="kpi-value">

                <?php

                $coll = ($copies_total !== null && $copies_total > 0) ? $copies_total : $titles_total;

                echo $coll !== null ? dbx_n($coll) : '&mdash;';

                ?>

            </div>

            <div class="kpi-cap">

                <?php

                if ($titles_total !== null) {
                    echo dbx_n($titles_total) . ' titles'
                        . (($copies_total !== null && $copies_total > 0) ? ' &middot; ' . dbx_n($copies_total) . ' copies' : '');
                } else {
                    echo 'Book table not detected';
                }

                ?>

            </div>

            <?php if ($utilisation !== null) { ?>

                <div class="kpi-meter">

                    <div class="kpi-meter-track"><i style="width:<?php echo $utilisation; ?>%"></i></div>

                    <small><?php echo $utilisation; ?>% of copies on loan</small>

                </div>

            <?php } ?>

        </div>


    </div>



    <!-- =====================================================
         ANALYTICS
    ====================================================== -->

    <div class="dash-main">


        <!-- ================= LEFT COLUMN ================= -->

        <div class="dash-col">


            <!-- BORROWING TREND -->

            <section class="panel">

                <div class="panel-head">

                    <div>

                        <h2>

                            Borrowing activity

                            <span class="peak-chip" id="trendPeak" style="display:none"></span>

                        </h2>

                        <p id="trendSub">Checkouts over time</p>

                    </div>

                    <?php if ($trend_ok) { ?>

                        <div class="seg" id="trendSeg">

                            <button type="button" data-range="week">Week</button>

                            <button type="button" data-range="month" class="on">Month</button>

                            <button type="button" data-range="year">Year</button>

                        </div>

                    <?php } ?>

                </div>

                <?php if ($trend_ok) { ?>

                    <div class="chart-box"><canvas id="trendChart"></canvas></div>

                <?php } else { ?>

                    <div class="empty-note">

                        <?php echo $has_borrow
                            ? 'No checkouts recorded in the last 12 months.'
                            : 'Borrow records were not detected. Open this page with ?debug=1 to see what was found.'; ?>

                    </div>

                <?php } ?>

            </section>


            <!-- MOST POPULAR BOOKS -->

            <section class="panel">

                <div class="panel-head">

                    <div>

                        <h2>Most popular books</h2>

                        <p>Top titles ranked by total checkouts</p>

                    </div>

                    <a class="panel-link" href="books.php">View books</a>

                </div>

                <?php

                if ($popular) {

                    $covers = [
                        ['#ff8a4c', '#f0552b'], ['#10b981', '#34d399'], ['#f59e0b', '#fbbf24'],
                        ['#ec4899', '#f472b6'], ['#0ea5e9', '#38bdf8'], ['#8b5cf6', '#a78bfa'],
                        ['#4b5563', '#1f2937'],
                    ];

                    $top = max(1, (int) $popular[0]['c']);

                    foreach ($popular as $i => $b) {

                        $cv = $covers[$i % count($covers)];

                ?>

                        <div class="book-row">

                            <span class="book-rank"><?php echo $i + 1; ?></span>

                            <span class="book-cover" style="background:linear-gradient(160deg,<?php echo $cv[0]; ?>,<?php echo $cv[1]; ?>)"></span>

                            <div class="book-info">

                                <strong><?php echo dbx_h($b['t']); ?></strong>

                                <span><?php echo dbx_h($b['a'] ?? ''); ?></span>

                            </div>

                            <span class="book-cat"><?php echo dbx_h($b['cat'] ?? ''); ?></span>

                            <div class="book-bar"><i style="width:<?php echo round(($b['c'] / $top) * 100); ?>%"></i></div>

                            <span class="book-count"><?php echo dbx_n($b['c']); ?></span>

                        </div>

                <?php

                    }

                } else {

                ?>

                    <div class="empty-note">

                        No borrowed books to rank yet, or the book table was not detected.

                    </div>

                <?php } ?>

            </section>


        </div>



        <!-- ================= RIGHT COLUMN ================= -->

        <div class="dash-col">


            <!-- FINES BY STATUS -->

            <section class="panel">

                <div class="panel-head">

                    <div>

                        <h2>Fines by status</h2>

                        <p>Collected versus outstanding</p>

                    </div>

                </div>

                <?php if ($fine_total > 0) { ?>

                    <div class="donut-box">

                        <canvas id="fineDonut"></canvas>

                        <div class="donut-center">

                            <small>Total fines</small>

                            <strong>&#2547; <?php echo dbx_n($fine_total); ?></strong>

                        </div>

                    </div>

                    <?php foreach ($fine_slices as $s) { ?>

                        <div class="legend-row">

                            <i style="background:<?php echo $s['color']; ?>"></i>

                            <div>

                                <strong><?php echo dbx_h($s['name']); ?></strong>

                                <span>

                                    <?php echo number_format(($s['amt'] / $fine_total) * 100, 1); ?>% of total
                                    &middot; <?php echo dbx_n($s['count']); ?> fine(s)

                                </span>

                            </div>

                            <b>&#2547; <?php echo dbx_n($s['amt']); ?></b>

                        </div>

                    <?php } ?>

                <?php } else { ?>

                    <div class="empty-note">No fines recorded yet.</div>

                <?php } ?>

            </section>


            <!-- OUTSTANDING FINES -->

            <section class="panel">

                <div class="panel-head">

                    <div>

                        <h2>Outstanding fines</h2>

                        <p>

                            <?php echo $aging !== null ? 'Aging breakdown' : 'Unpaid balance'; ?>
                            &middot; <?php echo dbx_n($unpaid_fines_count); ?> fine(s)

                        </p>

                    </div>

                    <a class="panel-link" href="fines.php">Manage</a>

                </div>

                <div class="aging">

                    <small>Total unpaid balance</small>

                    <strong>&#2547; <?php echo dbx_n($unpaid_fines_total, 2); ?></strong>

                    <?php

                    if ($aging !== null) {

                        $at    = array_sum($aging);
                        $tones = ['rgba(255,255,255,.95)', 'rgba(255,255,255,.7)', 'rgba(255,255,255,.45)', 'rgba(120,30,0,.45)'];
                        $names = ['1-7 days', '8-30 days', '31-90 days', '90+ days'];

                    ?>

                        <div class="aging-bar">

                            <?php foreach ($aging as $i => $v) {
                                if ($at > 0 && $v > 0) { ?>
                                    <i style="width:<?php echo max(3, round(($v / $at) * 100, 1)); ?>%;background:<?php echo $tones[$i]; ?>"></i>
                            <?php } } ?>

                        </div>

                        <div class="aging-legend">

                            <?php foreach ($aging as $i => $v) { ?>

                                <span>

                                    <?php echo $names[$i]; ?>

                                    <b>&#2547;<?php echo dbx_n($v); ?></b>

                                </span>

                            <?php } ?>

                        </div>

                    <?php } ?>

                </div>

                <?php if ($unpaid_list) { ?>

                    <div class="unpaid-head">

                        <span>Members with unpaid fines</span>

                    </div>

                    <?php foreach ($unpaid_list as $u) {

                        $nm = trim((string) $u['nm']);

                        if ($nm === '') {
                            $nm = 'Member #' . $u['mid'];
                        }

                        $parts = preg_split('/\s+/', $nm);
                        $init  = dbx_initial($parts[0]) . (isset($parts[1]) ? dbx_initial($parts[1]) : '');

                    ?>

                        <div class="unpaid-row">

                            <span class="avatar"><?php echo dbx_h($init); ?></span>

                            <div>

                                <strong><?php echo dbx_h($nm); ?></strong>

                                <span>

                                    <?php echo ($u['dd'] !== null && $u['dd'] >= 0) ? dbx_n($u['dd']) . 'd outstanding' : 'Unpaid'; ?>

                                </span>

                            </div>

                            <b>&#2547; <?php echo dbx_n($u['a']); ?></b>

                        </div>

                    <?php } ?>

                <?php } ?>

            </section>


        </div>


    </div>



    <!-- =====================================================
         BORROWING BY CATEGORY
    ====================================================== -->

    <section class="panel" style="margin-bottom:24px">

        <div class="panel-head">

            <div>

                <h2>Borrowing by category</h2>

                <p>Which subjects members borrow most</p>

            </div>

            <a class="panel-link" href="category.php">Manage categories</a>

        </div>

        <?php if ($cats) { ?>

            <div class="chart-box" style="height:<?php echo max(150, count($cats) * 44 + 30); ?>px">

                <canvas id="catChart"></canvas>

            </div>

        <?php } else { ?>

            <div class="empty-note">

                No category data yet. Categories are linked to books and borrow records.

            </div>

        <?php } ?>

    </section>



    <!-- =====================================================
         QUICK ACCESS (all original links)
    ====================================================== -->

    <h2 class="section-title">Quick access</h2>


    <div class="quick-grid">


        <a href="books.php" class="quick-card">

            <span class="quick-icon"><i class="icon-book"></i></span>

            <div class="quick-text">

                <h3>Advanced Book Search</h3>

                <p>Search by title, author, ISBN, publisher or category.</p>

            </div>

            <span class="quick-go">&#8250;</span>

        </a>


        <a href="member.php" class="quick-card card-blue">

            <span class="quick-icon"><i class="icon-group"></i></span>

            <div class="quick-text">

                <h3>Members</h3>

                <p>Manage students, faculty and library members.</p>

            </div>

            <span class="quick-go">&#8250;</span>

        </a>


        <a href="view_borrow.php" class="quick-card card-green">

            <span class="quick-icon"><i class="icon-refresh"></i></span>

            <div class="quick-text">

                <h3>Transactions</h3>

                <p>View borrowed and returned library books.</p>

            </div>

            <span class="quick-go">&#8250;</span>

        </a>


        <a href="fines.php" class="quick-card card-red">

            <span class="quick-icon"><i class="icon-money"></i></span>

            <div class="quick-text">

                <h3>Fine Management</h3>

                <p>

                    <?php if ($unpaid_fines_count > 0) { ?>

                        <strong>

                            <?php echo $unpaid_fines_count; ?> unpaid fine(s)
                            &nbsp;&bull;&nbsp;
                            &#2547; <?php echo number_format($unpaid_fines_total, 2); ?>

                        </strong>

                    <?php } else { ?>

                        No unpaid fines right now.

                    <?php } ?>

                </p>

            </div>

            <span class="quick-go">&#8250;</span>

        </a>


        <a href="book_requests.php" class="quick-card card-blue">

            <span class="quick-icon"><i class="icon-list-alt"></i></span>

            <div class="quick-text">

                <h3>Book Requests</h3>

                <p>Review student requests for library books.</p>

            </div>

            <span class="quick-go">&#8250;</span>

        </a>


        <a href="category.php" class="quick-card">

            <span class="quick-icon"><i class="icon-folder-open"></i></span>

            <div class="quick-text">

                <h3>Categories</h3>

                <p>Organize and manage book categories.</p>

            </div>

            <span class="quick-go">&#8250;</span>

        </a>


        <a href="report.php" class="quick-card card-blue">

            <span class="quick-icon"><i class="icon-bar-chart"></i></span>

            <div class="quick-text">

                <h3>Reports</h3>

                <p>View borrowing and library management reports.</p>

            </div>

            <span class="quick-go">&#8250;</span>

        </a>


        <a href="users.php" class="quick-card card-green">

            <span class="quick-icon"><i class="icon-user"></i></span>

            <div class="quick-text">

                <h3>Users</h3>

                <p>Manage librarian and system user accounts.</p>

            </div>

            <span class="quick-go">&#8250;</span>

        </a>


    </div>


    <?php if (isset($_GET['debug'])) { ?>

        <pre class="debug-box"><?php

            echo dbx_h(print_r([
                'borrow table'   => $bt,
                'detail table'   => $use_detail ? $dt : '(none / not joined)',
                'date'           => $E_date,
                'due'            => $E_due,
                'member'         => $E_member,
                'book'           => $E_book,
                'status'         => $E_status,
                'return'         => $E_return,
                'book table'     => [$bkt, $bk_id, $bk_title, $bk_author, $bk_copies, $bk_cat],
                'category table' => [$ct, $cat_id, $cat_name],
                'fines'          => [$ft, $f_amt, $f_status, $f_date, $f_member],
                'member table'   => [$mt, $m_id, $m_first, $m_last, $m_name],
            ], true));

        ?></pre>

    <?php } ?>


</div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>

<script>

(function () {

    if (typeof Chart === 'undefined') { return; }

    var D = <?php echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_PARTIAL_OUTPUT_ON_ERROR); ?>;

    var TAKA = '\u09F3';

    Chart.defaults.font.family = '"Plus Jakarta Sans", -apple-system, "Segoe UI", Roboto, Arial, sans-serif';
    Chart.defaults.font.size   = 11;
    Chart.defaults.color       = '#8a90a0';

    function vgrad(chart, c1, c2) {
        var a = chart.chartArea;
        var g = chart.ctx.createLinearGradient(0, a.top, 0, a.bottom);
        g.addColorStop(0, c1);
        g.addColorStop(1, c2);
        return g;
    }

    function hgrad(chart, c1, c2) {
        var a = chart.chartArea;
        var g = chart.ctx.createLinearGradient(a.left, 0, a.right, 0);
        g.addColorStop(0, c1);
        g.addColorStop(1, c2);
        return g;
    }

    function fmt(n) { return Number(n).toLocaleString(); }


    /* ---------- sparklines ---------- */

    function spark(id, data, line, f1, f2) {

        var el = document.getElementById(id);

        if (!el || !data || !data.length) { return; }

        new Chart(el, {
            type: 'line',
            data: {
                labels: data.map(function (_, i) { return i; }),
                datasets: [{
                    data: data,
                    borderColor: line,
                    borderWidth: 2,
                    tension: 0.4,
                    pointRadius: 0,
                    fill: true,
                    backgroundColor: function (c) {
                        if (!c.chart.chartArea) { return 'transparent'; }
                        return vgrad(c.chart, f1, f2);
                    }
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                events: [],
                animation: { duration: 700 },
                layout: { padding: { top: 6 } },
                plugins: { legend: { display: false }, tooltip: { enabled: false } },
                scales: {
                    x: { display: false },
                    y: { display: false, beginAtZero: true }
                }
            }
        });

    }

    spark('spark1', D.spark.s1, '#ffffff',  'rgba(255,255,255,.38)', 'rgba(255,255,255,0)');
    spark('spark2', D.spark.s2, '#0ea5e9',  'rgba(14,165,233,.22)',  'rgba(14,165,233,0)');
    spark('spark3', D.spark.s3, '#f59e0b',  'rgba(245,158,11,.24)',  'rgba(245,158,11,0)');


    /* ---------- borrowing activity ---------- */

    var trendEl = document.getElementById('trendChart');

    if (trendEl) {

        var names = { week: 'last 7 days', month: 'last 30 days', year: 'last 12 months' };
        var sub   = document.getElementById('trendSub');
        var peak  = document.getElementById('trendPeak');
        var btns  = document.querySelectorAll('#trendSeg button');

        function peakIdx(v) {
            var m = 0, k = -1;
            v.forEach(function (x, i) { if (x > m) { m = x; k = i; } });
            return k;
        }

        var trend = new Chart(trendEl, {
            type: 'bar',
            data: {
                labels: D.trend.month.labels,
                datasets: [{
                    data: D.trend.month.values,
                    borderRadius: 8,
                    borderSkipped: false,
                    maxBarThickness: 34,
                    backgroundColor: function (c) {
                        if (!c.chart.chartArea) { return '#ffd9c5'; }
                        var pk = peakIdx(c.chart.data.datasets[0].data);
                        return c.dataIndex === pk
                            ? vgrad(c.chart, '#ff8a4c', '#f0552b')
                            : vgrad(c.chart, '#ffcdb2', '#ffeadf');
                    }
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1f2430',
                        padding: 10,
                        cornerRadius: 10,
                        displayColors: false,
                        callbacks: {
                            label: function (c) { return fmt(c.raw) + ' checkouts'; }
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false }, border: { display: false }, ticks: { maxRotation: 0, autoSkipPadding: 12 } },
                    y: { beginAtZero: true, border: { display: false }, grid: { color: '#f1f5f9' }, ticks: { precision: 0 } }
                }
            }
        });

        function setRange(k) {

            var s = D.trend[k];

            trend.data.labels = s.labels;
            trend.data.datasets[0].data = s.values;
            trend.update();

            var total = s.values.reduce(function (a, b) { return a + b; }, 0);

            sub.textContent = fmt(total) + ' checkouts \u00B7 ' + names[k];

            var pi = peakIdx(s.values);

            if (pi > -1) {
                peak.textContent = 'Peak ' + s.labels[pi] + ' \u00B7 ' + s.values[pi];
                peak.style.display = '';
            } else {
                peak.style.display = 'none';
            }

            btns.forEach(function (b) {
                b.className = (b.getAttribute('data-range') === k) ? 'on' : '';
            });

        }

        btns.forEach(function (b) {
            b.addEventListener('click', function () { setRange(b.getAttribute('data-range')); });
        });

        setRange('month');

    }


    /* ---------- fines donut ---------- */

    var donutEl = document.getElementById('fineDonut');

    if (donutEl) {

        new Chart(donutEl, {
            type: 'doughnut',
            data: {
                labels: D.fines.labels,
                datasets: [{
                    data: D.fines.values,
                    backgroundColor: D.fines.colors,
                    borderWidth: 0,
                    spacing: 3,
                    borderRadius: 8
                }]
            },
            options: {
                cutout: '74%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1f2430',
                        padding: 10,
                        cornerRadius: 10,
                        callbacks: {
                            label: function (c) { return ' ' + c.label + ': ' + TAKA + fmt(c.raw); }
                        }
                    }
                }
            }
        });

    }


    /* ---------- borrowing by category ---------- */

    var catEl = document.getElementById('catChart');

    if (catEl) {

        new Chart(catEl, {
            type: 'bar',
            data: {
                labels: D.cats.labels,
                datasets: [{
                    data: D.cats.values,
                    borderRadius: 8,
                    borderSkipped: false,
                    maxBarThickness: 22,
                    backgroundColor: function (c) {
                        if (!c.chart.chartArea) { return '#ffb98f'; }
                        return hgrad(c.chart, '#ffcdb2', '#f0632f');
                    }
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1f2430',
                        padding: 10,
                        cornerRadius: 10,
                        displayColors: false,
                        callbacks: {
                            label: function (c) { return fmt(c.raw) + ' checkouts'; }
                        }
                    }
                },
                scales: {
                    x: { beginAtZero: true, border: { display: false }, grid: { color: '#f1f5f9' }, ticks: { precision: 0 } },
                    y: { grid: { display: false }, border: { display: false }, ticks: { color: '#1f2430', font: { weight: '600' } } }
                }
            }
        });

    }

})();

</script>


<?php

include('footer.php');

?>