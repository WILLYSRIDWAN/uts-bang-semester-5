<?php
include '../config/db.php';
$id = $_GET['id'];

$stmt = $pdo->prepare("UPDATE jurusan SET deleted_at = NOW() WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
?>
