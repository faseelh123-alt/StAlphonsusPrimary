<?php
// pupils.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['Role'])) {
    header("Location: login.php");
    exit;
}

require_once 'header.php';
require_once 'db_connect.php';



function validate_pupil($data) {
    $errors = [];
    if (empty($data['FirstName'])) $errors[] = "First name is required.";
    if (empty($data['LastName'])) $errors[] = "Last name is required.";
    if (empty($data['ClassID'])) $errors[] = "Class ID is required.";
    return $errors;
}

// Add Pupil (Admin only)
if (isset($_POST['add']) && $_SESSION['Role'] === 'Admin') {
    $data = array_map('trim', $_POST);
    $errors = validate_pupil($data);

    if ($errors) {
        foreach ($errors as $err) echo "<p style='color:red;'>".e($err)."</p>";
    } else {
        $stmt = $conn->prepare("INSERT INTO pupils (FirstName, LastName, ClassID) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $data['FirstName'], $data['LastName'], $data['ClassID']);
        $stmt->execute();
        echo "<p style='color:green;'>Pupil added successfully.</p>";
    }
}

// Delete Pupil (Admin only)
if (isset($_GET['delete']) && $_SESSION['Role'] === 'Admin') {
    $id = intval($_GET['delete']);
    if ($id > 0) {
        $conn->query("DELETE FROM pupils WHERE PupilID = $id");
        echo "<p style='color:green;'>Pupil deleted.</p>";
    }
}

// Edit Pupil (Admin + Teacher restricted to own class)
if (isset($_POST['edit']) && in_array($_SESSION['Role'], ['Admin','Teacher'])) {
    $id = intval($_POST['PupilID'] ?? 0);
    $data = array_map('trim', $_POST);
    $errors = validate_pupil($data);

    if ($id <= 0) $errors[] = "Invalid PupilID.";

    if ($_SESSION['Role'] === 'Teacher') {
        $teacherId = (int)$_SESSION['TeacherID'];
        $check = $conn->query("SELECT ClassID FROM pupils WHERE PupilID = $id");
        $row = $check->fetch_assoc();
        $classId = $row['ClassID'] ?? 0;
        $valid = $conn->query("SELECT 1 FROM classes WHERE ClassID = $classId AND TeacherID = $teacherId");
        if ($valid->num_rows === 0) {
            $errors[] = "Teachers can only edit pupils in their own class.";
        }
    }

    if ($errors) {
        foreach ($errors as $err) echo "<p style='color:red;'>".e($err)."</p>";
    } else {
        $stmt = $conn->prepare("UPDATE pupils SET FirstName=?, LastName=?, ClassID=? WHERE PupilID=?");
        $stmt->bind_param("ssii", $data['FirstName'], $data['LastName'], $data['ClassID'], $id);
        $stmt->execute();
        echo "<p style='color:green;'>Pupil updated successfully.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Pupils</title>
    <link rel="stylesheet" href="../css/style.css">
<script src="../js/script.js" defer></script>
</head>
<body>
<h2>Manage Pupils</h2>

<?php if ($_SESSION['Role'] === 'Admin'): ?>
<form method="post" action="pupils.php" novalidate>
    First Name: <input type="text" name="FirstName" required>
    Last Name: <input type="text" name="LastName" required>
    Class ID: <input type="number" name="ClassID" required>
    <button type="submit" name="add">Add Pupil</button>
</form>
<?php endif; ?>

<hr>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>PupilID</th><th>FirstName</th><th>LastName</th><th>ClassID</th><th>Actions</th>
    </tr>
<?php
$role = $_SESSION['Role'];

if ($role === 'Admin') {
    $result = $conn->query("SELECT * FROM pupils ORDER BY PupilID DESC");
} elseif ($role === 'Teacher' && isset($_SESSION['TeacherID'])) {
    $teacherId = (int)$_SESSION['TeacherID'];
    $stmt = $conn->prepare("SELECT p.* FROM pupils p WHERE p.ClassID IN (SELECT ClassID FROM classes WHERE TeacherID = ?) ORDER BY p.PupilID DESC");
    $stmt->bind_param("i", $teacherId);
    $stmt->execute();
    $result = $stmt->get_result();
} elseif ($role === 'Pupil') {
    $pupilId = (int)$_SESSION['PupilID'];
    $stmt = $conn->prepare("SELECT * FROM pupils WHERE PupilID = ?");
    $stmt->bind_param("i", $pupilId);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    echo "<tr><td colspan='5'>Access denied.</td></tr>";
    $result = false;
}

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".e($row['PupilID'])."</td>";
        echo "<td>".e($row['FirstName'])."</td>";
        echo "<td>".e($row['LastName'])."</td>";
        echo "<td>".e($row['ClassID'])."</td>";
        echo "<td>";

        $canEditRow = ($role === 'Admin')
            || ($role === 'Teacher' && isset($_SESSION['TeacherID'])
                && $conn->query("SELECT 1 FROM classes WHERE ClassID = ".$row['ClassID']." AND TeacherID = ".$_SESSION['TeacherID'])->num_rows > 0);

        if ($canEditRow) {
            echo "<form method='post' action='pupils.php' style='display:inline;' novalidate>
                <input type='hidden' name='PupilID' value='".e($row['PupilID'])."'>
                First Name: <input type='text' name='FirstName' value='".e($row['FirstName'])."' required>
                Last Name: <input type='text' name='LastName' value='".e($row['LastName'])."' required>
                Class ID: <input type='number' name='ClassID' value='".e($row['ClassID'])."' required>
                <button type='submit' name='edit'>Save</button>
            </form>";
        }

        if ($role === 'Admin') {
            echo " <a href='pupils.php?delete=".e($row['PupilID'])."' onclick=\"return confirm('Delete this pupil?');\">Delete</a>";
        }

        echo "</td></tr>";
    }
}
?>
</table>

</body>
</html>