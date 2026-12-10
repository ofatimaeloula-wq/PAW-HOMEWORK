<?php
// Exercise 5 - Restricting access to the Professor's Session Page
// Implemented by: sebbah malak groupe 4

// 1. Start the PHP session
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
  header("Location: login.php");
    exit();
}
if ($_SESSION['role'] !== 'professor') {
    header("Location: access_denied.php");
    exit();
}


?>
