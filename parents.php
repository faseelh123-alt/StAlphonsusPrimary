<?php
// parents.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db_connect.php';
require_once 'header.php';

// Only allow Admins
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'Admin') {
    header("Location: login.php");
    exit;
}

// Handle Create
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $stmt = $conn->prepare("INSERT INTO parents (FirstName, Email, Phone, Address, City, Postcode) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $_POST['FirstName'], $_POST['Email'], $_POST['Phone'], $_POST['Address'], $_POST['City'], $_POST['Postcode']);
    $stmt->execute();
    $stmt->close();
}

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $stmt = $conn->prepare("UPDATE parents SET FirstName=?, Email=?, Phone=?, Address=?, City=?, Postcode=? WHERE ParentID=?");
    $stmt->bind_param("ssssssi", $_POST['FirstName'], $_POST['Email'], $_POST['Phone'], $_POST['Address'], $_POST['City'], $_POST['Postcode'], $_POST['ParentID']);
    $stmt->execute();
    $stmt->close();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM parents WHERE ParentID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// Fetch all parents
$result = $conn->query("SELECT * FROM parents ORDER BY ParentID ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Parents</title>
    <link rel="stylesheet" href="../css/style.css">
<script src="../js/script.js" defer></script>
</head>
<body>
<h2>Manage Parents</h2>

<!-- Add Parent Form -->
<form method="post" action="parents.php">
    <label>First Name:</label>
    <input type="text" name="FirstName" required><br>
    <label>Email:</label>
    <input type="email" name="Email" required><br>
    <label>Phone:</label>
    <input type="text" name="Phone" required><br>
    <label>Address:</label>
    <input type="text" name="Address" required><br>
    <label>City:</label>
    <input type="text" name="City" required><br>
    <label>Postcode:</label>
    <input type="text" name="Postcode" required><br>
    <button type="submit" name="add">Add Parent</button>
</form>

<hr>

<!-- Parent List -->
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>First Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Address</th>
        <th>City</th>
        <th>Postcode</th>
        <th>Actions</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo e($row['ParentID']); ?></td>
        <td><?php echo e($row['FirstName']); ?></td>
        <td><?php echo e($row['Email']); ?></td>
        <td><?php echo e($row['Phone']); ?></td>
        <td><?php echo e($row['Address']); ?></td>
        <td><?php echo e($row['City']); ?></td>
        <td><?php echo e($row['Postcode']); ?></td>
        <td>
            <!-- Edit Form -->
            <form method="post" action="parents.php" style="display:inline;">
                <input type="hidden" name="ParentID" value="<?php echo $row['ParentID']; ?>">
                <input type="text" name="FirstName" value="<?php echo e($row['FirstName']); ?>" required>
                <input type="email" name="Email" value="<?php echo e($row['Email']); ?>" required>
                <input type="text" name="Phone" value="<?php echo e($row['Phone']); ?>" required>
                <input type="text" name="Address" value="<?php echo e($row['Address']); ?>" required>
                <input type="text" name="City" value="<?php echo e($row['City']); ?>" required>
                <input type="text" name="Postcode" value="<?php echo e($row['Postcode']); ?>" required>
                <button type="submit" name="update">Update</button>
            </form>
            <!-- Delete Link -->
            <a href="parents.php?delete=<?php echo $row['ParentID']; ?>" onclick="return confirm('Delete this parent?');">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>