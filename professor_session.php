<?php
// Exercise 5 - Restricting access to the Professor's Session Page
// Implemented by: sebbah malak groupe 4

// 1. Start the PHP session
session_start();

// 2. Check whether the user is authenticated
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    // Not authenticated -> redirect to login.php
    header("Location: login.php");
    exit();
}

// 3. Check whether the user's role is professor
if ($_SESSION['role'] !== 'professor') {
    // Authenticated but not a professor -> deny access
    header("Location: access_denied.php");
    exit();
}

// 4. Authenticated and professor -> access allowed
?>
