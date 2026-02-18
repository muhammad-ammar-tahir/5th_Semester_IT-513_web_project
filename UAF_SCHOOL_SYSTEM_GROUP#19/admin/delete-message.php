<?php
// admin/delete-message.php  

require_once __DIR__ . "/layout/header.php";
require_once __DIR__ . "/../includes/db/database.php";
require_once __DIR__ . "/auth.php";

/* ===============================
   Admin Protection
================================ */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

/* ===============================
   Validate Request
================================ */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: messages.php");
    exit();
}

$id = (int) $_GET['id'];

try {
    $db = (new Database())->getConnection();
    $db->beginTransaction();

    /* ===============================
       1. Delete Message
    ================================ */
    $stmt = $db->prepare("DELETE FROM contact WHERE id = :id");
    $stmt->execute(['id' => $id]);

    /* ===============================
       2. Resequence IDs
       (SHIFT 5→4, 6→5, etc.)
    ================================ */
    $db->exec("SET @new_id = 0");

    $db->exec("
        UPDATE contact
        SET id = (@new_id := @new_id + 1)
        ORDER BY id
    ");

    /* ===============================
       3. Reset AUTO_INCREMENT
    ================================ */
    $db->exec("ALTER TABLE contact AUTO_INCREMENT = 1");

    $db->commit();

    $_SESSION['success'] = "Message deleted successfully.";

} catch (PDOException $e) {

    if ($db->inTransaction()) {
        $db->rollBack();
    }

    $_SESSION['error'] = "Failed to delete message.";
}

header("Location: messages.php");
exit();
?>
