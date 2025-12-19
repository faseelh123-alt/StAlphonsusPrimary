<?php
// index.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'header.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
    <link rel="stylesheet" href="../css/style.css">
<script src="../js/script.js" defer></script>
</head>
<body>
<h2>Welcome to the School Management System</h2>

<?php if (!isset($_SESSION['Role'])): ?>
    <p>Please <a href="login.php">login</a> to access your dashboard.</p>
<?php else: ?>
    <p>You are logged in as <strong><?php echo e($_SESSION['Role']); ?></strong>.</p>
<?php endif; ?>

</body>
</html>