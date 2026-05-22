<?php

include '../config/db.php';

$id = $_GET['id'];

$sql = "UPDATE users
        SET status='blocked'
        WHERE id=?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $id);

$stmt->execute();

header("Location: users.php");