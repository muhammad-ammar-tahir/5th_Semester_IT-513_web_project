<?php
// process-admission.php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/db/database.php';

// Declare errors array
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Account Information
    $username   = trim($_POST['username']);
    $email      = trim($_POST['email']);
    $password   = trim($_POST['password']);
    $confirm_password = trim($_POST["confirm_password"]);

    // Personal Information
    $student_name = trim($_POST['student_name']);
    $father_name  = trim($_POST['father_name']);
    $age          = trim($_POST['age']);
    $b_form        = trim($_POST['B_Form']);
    $contact_number = trim($_POST['contact_number']);
    $gender         = trim($_POST['gender']);
    $class          = trim($_POST['class']);
    $date_of_birth  = trim($_POST['date_of_birth']);
    $address        = trim($_POST['address']);

    // Required fields check
    if (
        empty($username) || empty($email) || empty($password) ||
        empty($confirm_password) || empty($student_name) ||
        empty($father_name) || empty($age) || empty($b_form) || empty($contact_number) ||
        empty($gender) || empty($class) || empty($date_of_birth) ||
        empty($address)
    ) {
        $_SESSION['error'] = "All fields are required.";
        header("Location: ../Admission.php");
        exit();
    }

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Invalid email format.";
        header("Location: ../Admission.php");
        exit();
    }

    $email = strtolower($email);

    // Password match
    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match.";
        header("Location: ../Admission.php");
        exit();
    }

    // If no errors, save to database
    try {

        $database = new Database();
        $db = $database->getConnection();

        if ($db) {

            $query = "INSERT INTO admissions 
            (username, email, password, student_name, father_name, age, b_form ,contact_number, gender, class, date_of_birth, address)
            VALUES 
            (:username, :email, :password, :student_name, :father_name, :age, :b_form ,:contact_number, :gender, :class, :date_of_birth, :address)";

            $stmt = $db->prepare($query);

            // password_hash($password, PASSWORD_DEFAULT);
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);


            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashed_password);
            $stmt->bindParam(':student_name', $student_name);
            $stmt->bindParam(':father_name', $father_name);
            $stmt->bindParam(':age', $age);
            $stmt->bindParam(':b_form', $b_form);
            $stmt->bindParam(':contact_number', $contact_number);
            $stmt->bindParam(':gender', $gender);
            $stmt->bindParam(':class', $class);
            $stmt->bindParam(':date_of_birth', $date_of_birth);
            $stmt->bindParam(':address', $address);

            if ($stmt->execute()) {
                $_SESSION['success'] = "Admission form submitted successfully.";
                header("Location: /../status_page/success/admission-success.php");
                exit();
            } else {
                $_SESSION['error'] = "Error submitting the form. Try again.";
            }
        } else {
            $errors[] = "Database connection failed. Please try again later.";
        }
    } catch (PDOException $exception) {
        $_SESSION['error'] = "Database error: " . $exception->getMessage();
    }

    header("Location: ../Admission.php");
    exit();
} else {
    header("Location: ../Admission.php");
    exit();
}


