<?php
require __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['id'])) {
    header('Location: users_list.php');
    exit;
}

$id = $_POST['id'];
$_SESSION['flash_msg'] = "User #$id deleted.";
header('Location: users_list.php?msg=' . urlencode($_SESSION['flash_msg']));
exit;
