<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'] ?? '', ['employee', 'admin'])) {
    header('Location: MainPage.php');
    exit;
}