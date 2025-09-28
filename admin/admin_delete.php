<?php
include 'config.php';
$id = intval($_GET['id']);

$stmt = $pdo->prepare("DELETE FROM content WHERE id = :id");
$stmt->execute(['id' => $id]);

header("Location: admin_index.php");
exit();