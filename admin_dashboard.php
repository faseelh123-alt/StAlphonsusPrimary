<?php
// admin_dashboard.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'header.php';

// Only allow Admins
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'Admin') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
<script src="../js/script.js" defer></script>
</head>
<body>
<h2>Welcome, Admin</h2>

<ul>
    <li><a href="teachers.php">Manage Teachers</a></li>
    <li><a href="pupils.php">Manage Pupils</a></li>
    <li><a href="parents.php">Manage Parents</a></li>
    <li><a href="classes.php">Manage Classes</a></li>
    <li><a href="attendance.php">View Attendance</a></li>
    <li><a href="librarybooks.php">Manage Library</a></li>
    <li><a href="bookloans.php">View Book Loans</a></li>
    <li><a href="dinnermoney.php">Manage Dinner Money</a></li>
</ul>

<footer>
    <p>&copy; 2025 St Alphonsus School</p>
</footer>
</body>
</html>