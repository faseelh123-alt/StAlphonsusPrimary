<?php
// classes.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['Role'])) {
    header("Location: login.php");
    exit;
}

require_once 'header.php';
require_once 'db_connect.php';



function validate_class($data) {
    $errors = [];
    if (empty($data['ClassName'])) $errors[] = "Class name is required.";
    if (empty($data['TeacherID'])) $errors[] = "Teacher ID is required.";
    return $errors;
}

// Add Class (Admin only)
if (isset($_POST['add']) && $_SESSION['Role'] === 'Admin') {
    $data = array_map('trim', $_POST);
    $errors = validate_class($data);

    if ($errors) {
        foreach ($errors as $err) echo "<p style='color:red;'>".e($err)."</p>";
    } else {
        $stmt = $conn->prepare("INSERT INTO classes (ClassName, TeacherID) VALUES (?, ?)");
        $stmt->bind_param("si", $data['ClassName'], $data['TeacherID']);
        $stmt->execute();
        echo "<p style='color:green;'>Class added successfully.</p>";
    }
}

// Delete Class (Admin only)
if (isset($_GET['delete']) && $_SESSION['Role'] === 'Admin') {
    $id = intval($_GET['delete']);
    if ($id > 0) {
        $conn->query("DELETE FROM classes WHERE ClassID = $id");
        echo "<p style='color:green;'>Class deleted.</p>";
    }
}

// Edit Class (Admin only)
if (isset($_POST['edit']) && $_SESSION['Role'] === 'Admin') {
    $id = intval($_POST['ClassID'] ?? 0);
    $data = array_map('trim', $_POST);
    $errors = validate_class($data);

    if ($id <= 0) $errors[] = "Invalid ClassID.";

    if ($errors) {
        foreach ($errors as $err) echo "<p style='color:red;'>".e($err)."</p>";
    } else {
        $stmt = $conn->prepare("UPDATE classes SET ClassName=?, TeacherID=? WHERE ClassID=?");
        $stmt->bind_param("sii", $data['ClassName'], $data['TeacherID'], $id);
        $stmt->execute();
        echo "<p style='color:green;'>Class updated successfully.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Classes</title>
    <link rel="stylesheet" href="../css/style.css">
<script src="../js/script.js" defer></script>
</head>
<body>
<h2>Manage Classes</h2>

<?php if ($_SESSION['Role'] === 'Admin'): ?>
<form method="post" action="classes.php" novalidate>
    Class Name: <input type="text" name="ClassName" required>
    Teacher ID: <input type="number" name="TeacherID" required>
    <button type="submit" name="add">Add Class</button>
</form>
<?php endif; ?>

<hr>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ClassID</th><th>ClassName</th><th>TeacherID</th><th>Actions</th>
    </tr>
<?php
$result = $conn->query("SELECT * FROM classes ORDER BY ClassID DESC");
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>".e($row['ClassID'])."</td>";
    echo "<td>".e($row['ClassName'])."</td>";
    echo "<td>".e($row['TeacherID'])."</td>";
    echo "<td>";

    if ($_SESSION['Role'] === 'Admin') {
        echo "<form method='post' action='classes.php' style='display:inline;' novalidate>
            <input type='hidden' name='ClassID' value='".e($row['ClassID'])."'>
            Class Name: <input type='text' name='ClassName' value='".e($row['ClassName'])."' required>
            Teacher ID: <input type='number' name='TeacherID' value='".e($row['TeacherID'])."' required>
            <button type='submit' name='edit'>Save</button>
        </form>";
        echo " <a href='classes.php?delete=".e($row['ClassID'])."' onclick=\"return confirm('Delete this class?');\">Delete</a>";
    } else {
        echo "View only";
    }

    echo "</td></tr>";
}
?>
</table>

</body>
</html>