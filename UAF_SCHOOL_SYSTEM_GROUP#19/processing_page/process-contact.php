<?php
// process-contact.php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/db/database.php';

// Declare errors array
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form inputs
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    // Required fields validation
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $_SESSION['error'] = "All fields are required.";
        header("Location: ../Contactus.php");
        exit();
    }

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Invalid email format.";
        header("Location: ../Contactus.php");
        exit();
    }
    $email = strtolower($email);

    // If no validation errors, insert into database
    try {
        $database = new Database();
        $db = $database->getConnection();

        if ($db) {

            $query = "INSERT INTO contact (name, email, subject, message) 
                  VALUES (:name, :email, :subject, :message)";

            $stmt = $db->prepare($query);

            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':subject', $subject);
            $stmt->bindParam(':message', $message);

            if ($stmt->execute()) {
                $_SESSION['success'] = "Your message has been sent successfully.";

                // Redirect to success page
                header("Location: ../status_page/success/contact-success.php");
                exit();
            } else {
                $_SESSION['error'] = "Error sending your message. Please try again.";
                header("Location: ../Contactus.php");
                exit();
            }
        } else {
            $errors[] = "Database connection failed. Please try again later.";
        }
    } catch (PDOException $exception) {
        $_SESSION['error'] = "Database error: " . $exception->getMessage();
        header("Location: ../Contactus.php");
        exit();
    }
} else {
    header("Location: ../Contactus.php");
    exit();
}

