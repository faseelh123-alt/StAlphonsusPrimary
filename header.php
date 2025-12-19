<?php
// header.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('e')) {
    function e($str) {
        return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>School Management System</title>
    <link rel="stylesheet" href="../css/style.css">
<script src="../js/script.js" defer></script>
</head>
<body>

<nav style="margin-bottom:20px;">
    <a href="index.php">Home</a> |

    <?php if (!isset($_SESSION['Role'])): ?>
        <a href="login.php">Login</a>
    <?php else: ?>
        <?php if ($_SESSION['Role'] === 'Admin'): ?>
            <a href="admin_dashboard.php">Admin Dashboard</a> |
        <?php elseif ($_SESSION['Role'] === 'Teacher'): ?>
            <a href="teacher_dashboard.php">Teacher Dashboard</a> |
        <?php elseif ($_SESSION['Role'] === 'Parent'): ?>
            <a href="parent_dashboard.php">Parent Dashboard</a> |
        <?php elseif ($_SESSION['Role'] === 'Pupil'): ?>
            <a href="pupil_dashboard.php">Pupil Dashboard</a> |
        <?php endif; ?>
        <a href="logout.php">Logout</a>
    <?php endif; ?>
</nav>