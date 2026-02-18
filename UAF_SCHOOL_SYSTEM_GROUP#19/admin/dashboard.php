<?php
// admin/dashboard.php



require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/layout/header.php";
require_once __DIR__ . "/../includes/db/database.php";

$db = (new Database())->getConnection();

$totalAdmissions = $db->query("SELECT COUNT(*) FROM admissions")->fetchColumn();
$unreadMessages = $db->query("SELECT COUNT(*) FROM contact WHERE status='Unread'")->fetchColumn();
?>

<h1 class="text-3xl font-bold mb-6">Dashboard</h1>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-black font-bold">Total Admissions</h2>
        <p class="text-4xl font-bold"><?= $totalAdmissions ?></p>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-black font-bold">Unread Messages</h2>
        <p class="text-4xl font-bold"><?= $unreadMessages ?></p>
    </div>
</div>

<?php require_once "layout/footer.php"; ?>

