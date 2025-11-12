<?php
session_start();
include './includes/config.php';

if (isset($_GET['id'])) {
  $id = $_GET['id'];

  $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ?");
  $stmt->bind_param("i", $id);

  if ($stmt->execute()) {
    $_SESSION['status'] = "Booking Deleted Successfully!";
    $_SESSION['status_code'] = "success";
  } else {
    $_SESSION['status'] = "Error Deleting Booking!";
    $_SESSION['status_code'] = "error";
  }

  $stmt->close();
  $conn->close();

  header("Location: tables.php");
  exit();
}
?>
