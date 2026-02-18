<?php
// user/dashboard.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/db/database.php';
require_once __DIR__ . '/auth.php';



$db = (new Database())->getConnection();

/* Fetch user */
$stmt = $db->prepare("SELECT * FROM admissions WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found.");
}

/* Update profile */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!password_verify($_POST['old_password'], $user['password'])) {
        $_SESSION['error'] = "Old password is incorrect.";
        header("Location: dashboard.php");
        exit;
    }

    if (!empty($_POST['new_password']) && $_POST['new_password'] !== $_POST['confirm_password']) {
        $_SESSION['error'] = "Passwords do not match.";
        header("Location: dashboard.php");
        exit;
    }

    $password = empty($_POST['new_password'])
        ? $user['password']
        : password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    $update = $db->prepare("
        UPDATE admissions SET
            email=:email,
            password=:password,
            student_name=:student_name,
            father_name=:father_name,
            age=:age,
            b_form=:b_form,
            contact_number=:contact_number,
            gender=:gender,
            class=:class,
            date_of_birth=:dob,
            address=:address
        WHERE id=:id
    ");

    $update->execute([
        ':email' => trim($_POST['email']),
        ':password' => $password,
        ':student_name' => trim($_POST['student_name']),
        ':father_name' => trim($_POST['father_name']),
        ':age' => trim($_POST['age']),
        ':b_form' => trim($_POST['b_form']),
        ':contact_number' => trim($_POST['contact_number']),
        ':gender' => trim($_POST['gender']),
        ':class' => trim($_POST['class']),
        ':dob' => trim($_POST['date_of_birth']),
        ':address' => trim($_POST['address']),
        ':id' => $_SESSION['user_id']
    ]);

    $_SESSION['success'] = "Profile updated successfully.";
    header("Location: dashboard.php");
    exit;
}

/* Status badge */
$statusStyle = [
    'Approved' => 'bg-green-100 text-green-700 border-green-300',
    'Rejected' => 'bg-red-100 text-red-700 border-red-300',
    'Pending'  => 'bg-yellow-100 text-yellow-700 border-yellow-300'
];
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="/styles/output.css">
</head>

<body class="bg-gray-50 text-gray-800">

    <!-- Page Container -->
    <div class="max-w-7xl mx-auto ">

        <!-- Header -->
        <!-- Header -->
        <header class="mb-10 border-b border-blue-700 bg-blue-600 shadow-md">
            <div class="max-w-7xl mx-auto flex items-center justify-between px-6 py-4">
                <div>
                    <h1 class="text-2xl font-semibold text-white leading-tight">
                        User Dashboard
                    </h1>
                    <p class="mt-1 text-sm text-blue-100">
                        Admission profile overview
                    </p>
                </div>

                <span class=" text-xs font-medium text-blue-100">
                    Last updated: <?= date('d M Y') ?>
                </span>
            </div>
        </header>





        <!-- Alerts -->
        <?php if (!empty($_SESSION['error'])): ?>
            <div class="mb-6 border border-red-300 bg-red-50 text-red-700 mx-6 px-4 py-3 rounded">
                <?= $_SESSION['error'];
                unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($_SESSION['success'])): ?>
            <div class="mb-6 border border-green-300 bg-green-50 text-green-700 mx-6 px-4 py-3 rounded">
                <?= $_SESSION['success'];
                unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <!-- Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 md:mx-6 gap-8">

            <!-- Left Column -->
            <div class="lg:col-span-1 mx-5 md:mx-0">
                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm">

                    <!-- Profile Header -->
                    <div class="bg-blue-600 px-6 py-5 flex items-center gap-4">
                        <!-- SVG Avatar -->
                        <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center shadow">
                            <svg class="w-16 h-16 text-blue-600" fill="none" stroke="currentColor" stroke-width="1.5"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4.5 20.25a7.5 7.5 0 0115 0" />
                            </svg>
                        </div>

                        <div>
                            <p class="text-white font-semibold leading-tight">
                                <?= htmlspecialchars($user['student_name']) ?>
                            </p>
                            <p class="text-white mt-2 text-sm">
                                <?= htmlspecialchars($user['email']) ?>
                            </p>
                        </div>
                    </div>

                    <!-- Profile Body -->
                    <div class="p-6 space-y-5">

                        <!-- Admission Status -->
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Admission Status</p>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium border
                    <?= $statusStyle[$user['status']] ?>">
                                <?= htmlspecialchars($user['status']) ?>
                            </span>
                        </div>

                        <!-- Divider -->
                        <div class="border-t"></div>

                        <!-- Logout -->
                        <a href="/logout.php"
                            class="block text-center text-sm font-medium text-white border rounded-md py-2
                      hover:bg-red-700 bg-red-600 shadow-md">
                            Logout
                        </a>
                    </div>
                </div>
            </div>


            <!-- Right Column -->
            <fieldset class=" max-w-3xl  md:col-span-2 border-2 border-l-4 border-blue-600 p-6 mb-6 mx-3 rounded-xl shadow-sm bg-white">
                <legend class="border-2 border-blue-600 rounded-xl px-3 text-2xl font-bold text-black">
                    Edit Profile
                </legend>
                <div class="">
                    <div class="bg-white border border-gray-400 rounded-lg p-6">

                        <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <?php
                            function input($label, $name, $value, $type = 'text')
                            {
                                echo "
                        <div>
                            <label class='block text-sm font-medium mb-1'>$label</label>
                            <input type='$type' name='$name' value='" . htmlspecialchars($value) . "'
                                   class='w-full border border-gray-400 rounded px-3 py-2'>
                        </div>";
                            }

                            input('Email', 'email', $user['email'], 'email');
                            input('Student Name', 'student_name', $user['student_name']);
                            input('Father Name', 'father_name', $user['father_name']);
                            input('Age', 'age', $user['age'], 'number');
                            input('B-Form', 'b_form', $user['b_form']);
                            input('Contact Number', 'contact_number', $user['contact_number']);

                            ?>

                            <div>
                                <label class="block text-sm font-medium mb-1">Gender</label>
                                <select name="gender" class="w-full border border-gray-400 rounded px-3 py-2">
                                    <option value="Male" <?= $user['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                                    <option value="Female" <?= $user['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                                    <option value="Other" <?= $user['gender'] === 'Other' ? 'selected' : '' ?>>Other</option>
                                </select>
                            </div>


                            <div>
                                <label class="block text-sm font-medium mb-1">Class</label>
                                <select name="class" class="w-full border border-gray-400 rounded px-3 py-2">
                                    <?php
                                    for ($i = 1; $i <= 10; $i++) {
                                        $val = "Class $i"; // matches what will be stored in DB
                                        $selected = $user['class'] === $val ? 'selected' : '';
                                        echo "<option value=\"$val\" $selected>$val</option>";
                                    }
                                    ?>
                                </select>
                            </div>



                            <?php
                            input('Date of Birth', 'date_of_birth', $user['date_of_birth'], 'date');
                            ?>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium mb-1">Address</label>
                                <textarea name="address" rows="3"
                                    class="w-full border border-gray-400 rounded px-3 py-2"><?= htmlspecialchars($user['address']) ?></textarea>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-gray-500 font-medium mb-1">Admission Form Submitted At:</label>

                                <p class="border border-gray-400 rounded-lg p-2.5 "><?= date('l, d F Y \a\t h:i A', strtotime($user['received_at'])) ?>
                                </p>
                            </div>

                            <input type="password" name="old_password" required
                                placeholder="Old Password"
                                class="border rounded px-3 py-2 md:col-span-2">


                            <div class="md:col-span-2 border-t pt-6">
                                <p class="font-medium mb-4">Change Password</p>
                            </div>



                            <input type="password" name="new_password"
                                placeholder="New Password"
                                class="border rounded px-3 py-2">

                            <input type="password" name="confirm_password"
                                placeholder="Confirm Password"
                                class="border rounded px-3 py-2">

                            <button class="md:col-span-2 bg-gray-800 text-white py-2 rounded hover:cursor-pointer hover:bg-gray-900">
                                Update Profile
                            </button>

                        </form>
                    </div>
                </div>
            </fieldset>

        </div>
    </div>

</body>

</html>

