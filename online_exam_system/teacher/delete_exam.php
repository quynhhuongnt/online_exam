<?php
include '../includes/auth.php';
include '../config/db.php';

$teacher_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "UPDATE exams 
        SET deleted = 1 
        WHERE id = $id 
        AND teacher_id = $teacher_id";
    if ($conn->query($sql) === TRUE) {
        header("Location: create_exam.php");
        exit();
    } else {
        echo "Lỗi xóa: " . $conn->error;
    }
}
?>