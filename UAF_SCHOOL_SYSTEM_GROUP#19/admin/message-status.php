<?php
// admin/delete-admission.php


require_once __DIR__ . "/layout/header.php";
require_once __DIR__ . "/../includes/db/database.php";
require_once __DIR__ . "/auth.php";



if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'], $_GET['status'])) {
    header("Location: messages.php");
    exit();
} 

$id = (int) $_GET['id'];
$status = $_GET['status'];

$allowed = ['Read', 'Unread'];
if (!in_array($status, $allowed)) {
    header("Location: messages.php");
    exit();
}

try {
    $db = (new Database())->getConnection();
    $stmt = $db->prepare("UPDATE contact SET status = :status WHERE id = :id");
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
} catch (PDOException $e) {
    $_SESSION['error'] = "Failed to update message status.";
}

header("Location: messages.php");
exit();
?>