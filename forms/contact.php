<?php
session_start();
include('config.php'); // Your DB connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Escape input
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $subject = mysqli_real_escape_string($conn, trim($_POST['subject']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));

    // Validate all fields
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $_SESSION['status'] = "⚠️ All fields are required!";
        $_SESSION['status_code'] = "warning";
        header("Location: ../index.php#contact");
        exit();
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['status'] = "❌ Please enter a valid email address!";
        $_SESSION['status_code'] = "error";
        header("Location: ../index.php#contact");
        exit();
    }

    // 🔹 Check for duplicate email
    $check_email_sql = "SELECT * FROM contact_messages WHERE email = '$email' LIMIT 1";
    $email_result = mysqli_query($conn, $check_email_sql);

    if (mysqli_num_rows($email_result) > 0) {
        $_SESSION['status'] = "⚠️ This email has already sent a message!";
        $_SESSION['status_code'] = "warning";
        header("Location: ../index.php#contact");
        exit();
    }

    // 🔹 Optional: Check for duplicate entry (same email + same subject)
    $check_sql = "SELECT * FROM contact_messages WHERE email='$email' AND subject='$subject' LIMIT 1";
    $result = mysqli_query($conn, $check_sql);
    if (mysqli_num_rows($result) > 0) {
        $_SESSION['status'] = "⚠️ You have already sent a message with this subject!";
        $_SESSION['status_code'] = "warning";
        header("Location: ../index.php#contact");
        exit();
    }

    // 🔹 Insert into database
    $sql = "INSERT INTO contact_messages (name, email, subject, message)
            VALUES ('$name', '$email', '$subject', '$message')";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['status'] = "✅ Your message has been sent successfully!";
        $_SESSION['status_code'] = "success";
    } else {
        $_SESSION['status'] = "❌ Something went wrong. Please try again.";
        $_SESSION['status_code'] = "error";
    }

    // Redirect back to contact section
    header("Location: ../index.php#contact");
    exit();
}

mysqli_close($conn);
