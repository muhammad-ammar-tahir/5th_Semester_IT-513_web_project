<?php


?>
<!-- header.php file -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <script src="https://cdn.tailwindcss.com"></script> -->
    <link rel="stylesheet" href="/styles/output.css">
    <title>UAF School</title>
    <?php
    if (isset($pageTitle)) {
        echo "<title>" . htmlspecialchars($pageTitle) . "</title>";
    } else {
        echo "<title>Home</title>";
    }

    ?>
    <!----------------------- PRINT STYLES ------------------------------------>
    <style>
        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                background: white;
                margin: 0;
                padding: 0;
            }

            .no-print {
                display: none !important;
            }

            fieldset {
                page-break-inside: avoid;
                break-inside: avoid;
            }
        }
    </style>
</head>

<body class="bg-gray-50">


    <!-- Header -->


    <header class="bg-white shadow-md py-3 md:sticky md:top-0 md:z-50">
        <div class="flex items-center justify-between max-w-6xl mx-auto px-6">

            <!-- Logo -->
            <h1 class="text-3xl font-extrabold bg-gradient-to-r from-blue-500 via-indigo-600 to-purple-600
            text-transparent bg-clip-text transition-transform  cursor-pointer">
                <a href="/index.php">UAF School</a>

            </h1>
            <!-- <img src="/images/uaf-logo (100 x 95 px).svg" alt=""> -->


            <!-- Mobile Menu Button -->
            <button id="menuBtn" class="md:hidden  text-3xl focus:outline-none">
                ☰
            </button>


            <!-- Navbar -->
            <?php
            require_once __DIR__ . '/navigation.php';
            ?>

            <!-- Navbar -->



            <!-- Desktop SignUp Button -->
            <a href="/login.php" class="hidden md:inline-block">
                <button id="login" name="login"
                    class=" bg-blue-500 text-white font-bold p-3 rounded-2xl duration-300 hover:scale-110">
                    Login
                </button>
            </a>






        </div>
    </header>


    