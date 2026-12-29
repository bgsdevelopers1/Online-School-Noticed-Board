<?php
session_start();
require_once('../connection.php');
if (empty($_SESSION['admin'])) {
    header('location:login.php');
    exit;
}

$nid = $_GET['id'] ?? '';
if ($nid !== '') {
    d1_execute('DELETE FROM user WHERE id = ?', [$nid]);
}

header('location:index.php?page=manage_users');
exit;
?>
