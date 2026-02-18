<?php
// admin/view-message.php

require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/layout/header.php";
require_once __DIR__ . "/../includes/db/database.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: messages.php");
    exit;
}

$id = (int) $_GET['id'];
$db = (new Database())->getConnection();

/* ======================================
   FETCH MESSAGE DATA
====================================== */
$stmt = $db->prepare("SELECT * FROM contact WHERE id = :id LIMIT 1");
$stmt->execute(['id' => $id]);
$message = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$message) {
    echo "<p class='p-6 text-red-600'>Message not found.</p>";
    require_once "layout/footer.php";
    exit;
}

?>

<div class="max-w-4xl mx-auto px-4 py-8">

    <h2 class="text-3xl font-bold text-center text-blue-600 mb-8 text-shadow-black">
        Message Details
    </h2>

    <div class="bg-white p-8 shadow-md rounded-xl space-y-8">

        <!-- Sender Information -->
        <legend class="border-b-2 border-blue-600 px-3 text-2xl font-bold text-black">
            Sender Information
        </legend>

        <fieldset class="border-l-4 border-blue-600 p-6 shadow-sm bg-white">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">

                <div>
                    <label class="block text-gray-500 font-medium mb-1">Name</label>
                    <p class="border border-gray-300 rounded-lg p-2.5 bg-gray-50"><?= htmlspecialchars($message['name']) ?></p>
                </div>

                <div>
                    <label class="block text-gray-500 font-medium mb-1">Email</label>
                    <p class="border border-gray-300 rounded-lg p-2.5 bg-gray-50"><?= htmlspecialchars($message['email']) ?></p>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-gray-500 font-medium mb-1">Subject / Topic</label>
                    <p class="border border-gray-300 rounded-lg p-2.5 bg-gray-50"><?= htmlspecialchars($message['subject'] ?? '-') ?></p>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-gray-500 font-medium mb-1">Message</label>
                    <p class="border border-gray-300 rounded-lg p-2.5 bg-gray-50 whitespace-pre-wrap"><?= htmlspecialchars($message['message']) ?></p>
                </div>

                <div class="md:col-span-1">
                    <label class="block text-gray-500 font-medium mb-1">Status</label>
                    <p class="border border-gray-300 rounded-lg p-2.5 bg-gray-50"><?= htmlspecialchars($message['status']) ?></p>
                </div>

                <div class="md:col-span-1">
                    <label class="block text-gray-500 font-medium mb-1">Message ID</label>
                    <p class="border border-gray-300 rounded-lg p-2.5 bg-gray-50"><?= $message['id'] ?></p>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-gray-500 font-medium mb-1">Received At</label>

                    <p class="border border-gray-300 rounded-lg p-2.5 bg-gray-50"><?= date('l, d F Y \a\t h:i A', strtotime($message['received_at'])) ?>
                    </p>
                </div>

            </div>
        </fieldset>

        <div class="text-center">
            <a href="messages.php"
                class="px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                Back to Messages
            </a>
        </div>

    </div>
</div>

<?php require_once "layout/footer.php"; ?>

