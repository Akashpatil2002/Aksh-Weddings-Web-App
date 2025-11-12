<?php
session_start();
include('config.php');
date_default_timezone_set('Asia/Kolkata');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $guests = trim($_POST['guests']);
    $message = trim($_POST['message']);
    $created_at = date('Y-m-d H:i:s');

    if (!empty($name) && !empty($email) && !empty($guests)) {

        // 🔹 Check if email already exists
        $check = $conn->prepare("SELECT id FROM bookings WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            // Duplicate email found
            $_SESSION['status'] = "⚠️ This email is already registered for booking!";
            $_SESSION['status_code'] = "error";
            $check->close();
            header('Location: ../index.php#rsvpform');
            exit(0);
        }

        $check->close();

        // 🔹 If email not duplicate, insert record
        $stmt = $conn->prepare("INSERT INTO bookings (name, email, guests, message, created_at) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $guests, $message, $created_at);

        if ($stmt->execute()) {
            $_SESSION['status'] = "🎉 Your booking has been confirmed successfully";
            $_SESSION['status_code'] = "success";
        } else {
            $_SESSION['status'] = "⚠️ Oops! Something went wrong while processing your booking. Please try again.";
            $_SESSION['status_code'] = "error";
        }

        $stmt->close();
    } else {
        $_SESSION['status'] = "Please fill all required fields.";
        $_SESSION['status_code'] = "warning";
    }

    $conn->close();

    header('Location: ../index.php#rsvpform');
    exit(0);
} else {
    $_SESSION['status'] = "Invalid Request. Only POST submissions are allowed.";
    $_SESSION['status_code'] = "error";
    header('Location: ../index.php#rsvpform');
    exit(0);
}
