<?php
session_start();
include './includes/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $guests = $_POST['guests'];
    $message = $_POST['message'];

    $stmt = $conn->prepare("UPDATE bookings SET name=?, email=?, guests=?, message=? WHERE id=?");
    $stmt->bind_param("ssssi", $name, $email, $guests, $message, $id);

    if ($stmt->execute()) {
        $_SESSION['status'] = "Booking Updated Successfully!";
        $_SESSION['status_code'] = "success";
    } else {
        $_SESSION['status'] = "Error Updating Booking!";
        $_SESSION['status_code'] = "error";
    }

    $stmt->close();
    $conn->close();

    header("Location: tables.php");
    exit();
}
