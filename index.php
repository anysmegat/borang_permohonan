<?php
session_start();

$message = $_SESSION['message'] ?? '';
$errors = $_SESSION['errors'] ?? [];

unset($_SESSION['message'], $_SESSION['errors']);

$nama = $_SESSION['paparan_nama'] ?? '';
$email = $_SESSION['paparan_email'] ?? '';
$tujuan = $_SESSION['paparan_tujuan'] ?? '';

unset(
    $_SESSION['paparan_nama'],
    $_SESSION['paparan_email'],
    $_SESSION['paparan_tujuan']
);

require 'borang.view.php';
?>
