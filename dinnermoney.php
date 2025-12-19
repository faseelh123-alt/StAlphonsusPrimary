<?php
// dinnermoney.php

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
    $stmt = $conn->prepare("INSERT INTO dinnermoney (PupilID, Amount, DatePaid, BalanceAfter) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("idss", $_POST['PupilID'], $_POST['Amount'], $_POST['DatePaid'], $_POST['BalanceAfter']);
    $stmt->execute();
    $stmt->close();
}

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $stmt = $conn->prepare("UPDATE dinnermoney SET PupilID=?, Amount=?, DatePaid=?, BalanceAfter=? WHERE PaymentID=?");
    $stmt->bind_param("idssi", $_POST['PupilID'], $_POST['Amount'], $_POST['DatePaid'], $_POST['BalanceAfter'], $_POST['PaymentID']);
    $stmt->execute();
    $stmt->close();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM dinnermoney WHERE PaymentID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// Fetch all records
$result = $conn->query("SELECT * FROM dinnermoney ORDER BY PaymentID ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dinner Money Management</title>
    <link rel="stylesheet" href="../css/style.css">
<script src="../js/script.js" defer></script>
</head>
<body>
<h2>Dinner Money Records</h2>

<!-- Add Payment Form -->
<form method="post" action="dinnermoney.php">
    <label>Pupil ID:</label>
    <input type="number" name="PupilID" required><br>
    <label>Amount:</label>
    <input type="number" step="0.01" name="Amount" required><br>
    <label>Date Paid:</label>
    <input type="date" name="DatePaid" required><br>
    <label>Balance After:</label>
    <input type="text" name="BalanceAfter" required><br>
    <button type="submit" name="add">Add Payment</button>
</form>

<hr>

<!-- Payment List -->
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>PaymentID</th>
        <th>PupilID</th>
        <th>Amount</th>
        <th>Date Paid</th>
        <th>Balance After</th>
        <th>Actions</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo e($row['PaymentID']); ?></td>
        <td><?php echo e($row['PupilID']); ?></td>
        <td><?php echo e($row['Amount']); ?></td>
        <td><?php echo e($row['DatePaid']); ?></td>
        <td><?php echo e($row['BalanceAfter']); ?></td>
        <td>
            <!-- Edit Form -->
            <form method="post" action="dinnermoney.php" style="display:inline;">
                <input type="hidden" name="PaymentID" value="<?php echo $row['PaymentID']; ?>">
                <input type="number" name="PupilID" value="<?php echo e($row['PupilID']); ?>" required>
                <input type="number" step="0.01" name="Amount" value="<?php echo e($row['Amount']); ?>" required>
                <input type="date" name="DatePaid" value="<?php echo e($row['DatePaid']); ?>" required>
                <input type="text" name="BalanceAfter" value="<?php echo e($row['BalanceAfter']); ?>" required>
                <button type="submit" name="update">Update</button>
            </form>
            <!-- Delete Link -->
            <a href="dinnermoney.php?delete=<?php echo $row['PaymentID']; ?>" onclick="return confirm('Delete this payment?');">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>