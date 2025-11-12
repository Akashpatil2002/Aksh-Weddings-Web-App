<?php
// session_start();
// session_destroy();
// header("Location: login.php?message=loggedout");
// exit();


session_start();
session_unset();
session_destroy();

// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

// Redirect to login
header("Location: login.php");
exit();
?>