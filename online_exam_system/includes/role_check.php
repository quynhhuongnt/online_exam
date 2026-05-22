<?php
include 'auth.php';

function requireRole($allowedRoles = []) {
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowedRoles)) {
        echo "<h3 style='color:red; text-align:center; margin-top:50px;'>Bạn không có quyền truy cập trang này!</h3>";
        exit();
    }
}
?>