<?php
// processing_page/process-login.php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../includes/db/database.php';

// ❌ Block direct access
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit;
}

// 1️⃣ Validate input
$email    = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($email === '' || $password === '') {
    $_SESSION['error'] = 'All fields are required';
    header('Location: ../login.php');
    exit;
}

// 2️⃣ DB connection
$db = (new Database())->getConnection();

/* =========================
   CHECK USER + ADMIN TOGETHER
   ========================= */
$stmt = $db->prepare("
    SELECT id, email, password, 'user' AS role
    FROM admissions
    WHERE email = :email

    UNION ALL

    SELECT id, email, password, 'admin' AS role
    FROM admin
    WHERE email = :email

    LIMIT 1
");

$stmt->bindParam(':email', $email, PDO::PARAM_STR);
$stmt->execute();

$account = $stmt->fetch(PDO::FETCH_ASSOC);

// ✅ Verify hashed password
if ($account && password_verify($password, $account['password'])) {

    session_regenerate_id(true);

    if ($account['role'] === 'admin') {

        $_SESSION['admin_id']    = $account['id'];
        $_SESSION['admin_email'] = $account['email'];
        $_SESSION['role']        = 'admin';

        header('Location: ../admin/dashboard.php');
        exit;

    } else {

        $_SESSION['user_id']    = $account['id'];
        $_SESSION['user_email'] = $account['email'];
        $_SESSION['role']       = 'user';

        header('Location: ../user/dashboard.php');
        exit;
    }
}

// ❌ Invalid login
$_SESSION['error'] = 'Invalid email or password';
header('Location: ../login.php');
exit;
?>

