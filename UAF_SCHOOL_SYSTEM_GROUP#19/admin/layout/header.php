<?php
require_once __DIR__ . "/../auth.php";

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="/styles/output.css" rel="stylesheet">
</head>

<body class="bg-gray-100">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-40 md:w-64 bg-slate-900 text-white flex flex-col">
            <div class="p-6 text-2xl font-bold border-b border-slate-700">
                Admin Panel
            </div>

            <nav class="flex-1 p-4 space-y-2">
                <a href="dashboard.php" class="block px-4 py-2 rounded hover:bg-slate-700">Dashboard</a>
                <a href="admissions.php" class="block px-4 py-2 rounded hover:bg-slate-700">Admissions</a>
                <a href="messages.php" class="block px-4 py-2 rounded hover:bg-slate-700">Messages</a>
            </nav>

            <div class="p-4 border-t border-slate-700">
                <a href="../logout.php" class="block text-center bg-red-600 hover:bg-red-700 px-4 py-2 rounded">
                    Logout
                </a>
            </div>
        </aside>

        <!-- Main Content  -->
        <main class="flex-1 p-6">

        