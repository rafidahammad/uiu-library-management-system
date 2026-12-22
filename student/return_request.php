<?php
// Legacy endpoint. All student returns now use return_book.php.
include('session.php');
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
header('Location: return_book.php' . ($id > 0 ? '?id=' . $id : ''));
exit();
?>
