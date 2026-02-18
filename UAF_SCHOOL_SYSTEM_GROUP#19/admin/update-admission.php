<?php
// admin/update-admission.php


require_once __DIR__ . "/layout/header.php";
require_once __DIR__ . "/../includes/db/database.php";
require_once __DIR__ . "/auth.php";



// Allow only admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'], $_GET['status'])) {
    header("Location: admissions.php");
    exit();
}

$id = (int) $_GET['id'];
$status = $_GET['status'];

$allowedStatus = ['Approved', 'Rejected', 'Pending'];
if (!in_array($status, $allowedStatus)) {
    header("Location: admissions.php");
    exit();
}

try {
    $db = (new Database())->getConnection();
    $stmt = $db->prepare("UPDATE admissions SET status = :status WHERE id = :id");
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
} catch (PDOException $e) {
    $_SESSION['error'] = "Failed to update admission status.";
}

header("Location: admissions.php");
exit();
?>

