<?php
session_start();
require_once('../connection.php');
if (empty($_SESSION['admin'])) {
    header('location:login.php');
    exit;
}

$nid = $_GET['id'] ?? '';
if ($nid !== '') {
    d1_execute('DELETE FROM notice WHERE notice_id = ?', [$nid]);
}

header('location:index.php?page=notification');
exit;
?>
