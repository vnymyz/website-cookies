<?php
// =============================================
// AUTH MIDDLEWARE
// Protects admin pages from unauthorized access
// =============================================

session_start();

// Cek apakah user sudah login
// Kalau belum → redirect ke halaman login
if (!isset($_SESSION['user_id'])) {
    header("Location: /admin/login.php");
    exit();
}