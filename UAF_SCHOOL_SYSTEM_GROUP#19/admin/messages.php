<?php
// admin/messages.php

require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/layout/header.php";
require_once __DIR__ . "/../includes/db/database.php";

$db = (new Database())->getConnection();

// Optional: Filter by status
$selectedStatus = $_GET['status'] ?? '';
$params = [];
$sql = "SELECT * FROM contact";

if (!empty($selectedStatus) && in_array($selectedStatus, ['Read', 'Unread'])) {
    $sql .= " WHERE status = :status";
    $params[':status'] = $selectedStatus;
}

$sql .= " ORDER BY id DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$msgs = $stmt->fetchAll(PDO::FETCH_ASSOC);
$totalMsgs = $db->query("SELECT COUNT(*) FROM contact")->fetchColumn();
$filteredMsgs = count($msgs);
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Messages</h1>
        <p class="text-sm text-gray-500">Click a message row to view full details</p>
    </div>

    <!-- Filter -->
    <form method="GET" class="bg-white p-4 rounded-xl border mb-6 flex flex-col sm:flex-row sm:items-end gap-4 shadow-sm">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Filter by Status</label>
            <select name="status"
                    class="w-full sm:w-48 rounded-md border border-gray-400 p-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                <option value="">All</option>
                <option value="Read" <?= ($selectedStatus === 'Read') ? 'selected' : '' ?>>Read</option>
                <option value="Unread" <?= ($selectedStatus === 'Unread') ? 'selected' : '' ?>>Unread</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit"
                    class="px-4 py-2 rounded-md bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 transition">
                Apply Filter
            </button>
            <a href="messages.php"
               class="px-4 py-2 rounded-md bg-gray-100 text-gray-700 text-sm font-medium hover:bg-gray-200 transition">
                Reset
            </a>
        </div>
    </form>

    <!-- Table Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left font-bold uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left font-bold uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left font-bold uppercase tracking-wider">Email</th>
                    
                    <th class="px-6 py-3 text-left font-bold uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-center font-bold uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if ($filteredMsgs > 0): ?>
                    <?php foreach ($msgs as $m): ?>
                        <?php
                            $statusClass = $m['status'] === 'Read'
                                ? 'bg-green-100 text-green-700'
                                : 'bg-yellow-100 text-yellow-700';
                        ?>
                        <tr onclick="window.location='view-message.php?id=<?= $m['id'] ?>'"
                            class="cursor-pointer hover:bg-blue-50 transition border-b">
                            <td class="px-6 py-4 text-gray-600"><?= $m['id'] ?></td>
                            <td class="px-6 py-4 font-medium text-gray-800"><?= htmlspecialchars($m['name']) ?></td>
                            <td class="px-6 py-4 text-gray-700"><?= htmlspecialchars($m['email']) ?></td>
                            
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold <?= $statusClass ?>">
                                    <?= htmlspecialchars($m['status']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <?php if ($m['status'] === 'Read'): ?>
                                    <a href="message-status.php?id=<?= $m['id'] ?>&status=Unread"
                                       class="px-3 py-1.5 rounded-md text-xs font-medium bg-blue-600 text-white hover:bg-blue-700 transition">
                                        Mark Unread
                                    </a>
                                <?php else: ?>
                                    <a href="message-status.php?id=<?= $m['id'] ?>&status=Read"
                                       class="px-3 py-1.5 rounded-md text-xs font-medium bg-blue-600 text-white hover:bg-blue-700 transition">
                                        Mark Read
                                    </a>
                                <?php endif; ?>
                                <a href="delete-message.php?id=<?= $m['id'] ?>"
                                   onclick="event.stopPropagation(); return confirm('Delete this message?')"
                                   class="px-3 py-1.5 rounded-md text-xs font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                            No messages found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Footer -->
        <div class="flex flex-col sm:flex-row justify-between items-center gap-3 px-6 py-4 bg-gray-50 border-t text-sm">
            <div class="text-gray-700">
                <span class="font-semibold">Showing:</span>
                <span class="text-blue-600 font-bold"><?= $filteredMsgs ?></span> message<?= $filteredMsgs !== 1 ? 's' : '' ?>
                <?php if (!empty($selectedStatus)): ?>
                    <span class="text-gray-500">(<?= htmlspecialchars($selectedStatus) ?>)</span>
                <?php endif; ?>
            </div>
            <div class="text-gray-700">
                <span class="font-semibold">Total Messages:</span>
                <span class="text-green-600 font-bold"><?= $totalMsgs ?></span>
            </div>
        </div>
    </div>
</div>

<?php require_once "layout/footer.php"; ?>

