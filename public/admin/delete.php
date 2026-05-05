<?php
// =============================================
// DELETE PRODUCT
// Protected by auth middleware
// =============================================
include '../../config/auth.php';
include '../../config/database.php';

$id = $_GET['id'] ?? null;

if ($id && is_numeric($id)) {
    // Prepared statement — aman dari SQL injection
    $stmt = mysqli_prepare($conn, "DELETE FROM product WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['flash'] = [
            'type' => 'success',
            'msg'  => "Product deleted successfully."
        ];
    } else {
        $_SESSION['flash'] = [
            'type' => 'error',
            'msg'  => "Failed to delete product."
        ];
    }
    mysqli_stmt_close($stmt);
}

header("Location: dashboard.php");
exit();