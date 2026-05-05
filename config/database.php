<?php
// =============================================
// DATABASE CONNECTION
// =============================================

$conn = mysqli_connect("localhost", "root", "", "cookies_shop");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to UTF-8 (good practice)
mysqli_set_charset($conn, "utf8");