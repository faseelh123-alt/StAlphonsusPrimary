<?php
// teachers.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['Role'])) {
    header("Location: login.php");
    exit;
}

require_once 'header.php';
require_once 'db_connect.php';



function validate_teacher($data) {
    $errors = [];
    if (empty($data['FirstName'])) $errors[] = "First name is required.";
    if (empty($data['LastName'])) $errors[] = "Last name is required.";
    if (!empty($data['Phone']) && strlen($data['Phone']) > 20) $errors[] = "Phone must be ≤ 20 chars.";
    if (!empty($data['AnnualSalary']) && !is_numeric($data['AnnualSalary'])) $errors[] = "Annual salary must be numeric.";
    if (!empty($data['HireDate'])) {
        $dt = DateTime::createFromFormat('Y-m-d', $data['HireDate']);
        if (!$dt || $dt->format('Y-m-d') !== $data['HireDate']) $errors[] = "Hire date must be YYYY-MM-DD.";
    }
    return $errors;
}

// Add Teacher (Admin only)
if (isset($_POST['add']) && $_SESSION['Role'] === 'Admin') {
    $data = array_map('trim', $_POST);
    $errors = validate_teacher($data);

    if ($errors) {
        foreach ($errors as $err) echo "<p style='color:red;'>".e($err)."</p>";
    } else {
        $stmt = $conn->prepare("INSERT INTO teachers (FirstName, LastName, Phone, Address, City, Postcode, AnnualSalary, BackgroundCheck, HireDate) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssdss", $data['FirstName'], $data['LastName'], $data['Phone'], $data['Address'], $data['City'], $data['Postcode'], $data['AnnualSalary'], $data['BackgroundCheck'], $data['HireDate']);
        $stmt->execute();
        echo "<p style='color:green;'>Teacher added successfully.</p>";
    }
}

// Delete Teacher (Admin only)
if (isset($_GET['delete']) && $_SESSION['Role'] === 'Admin') {
    $id = intval($_GET['delete']);
    if ($id > 0) {
        $conn->query("DELETE FROM teachers WHERE TeacherID = $id");
        echo "<p style='color:green;'>Teacher deleted.</p>";
    }
}

// Edit Teacher (Admin or Teacher editing own record)
if (isset($_POST['edit']) && in_array($_SESSION['Role'], ['Admin','Teacher'])) {
    $id = intval($_POST['TeacherID'] ?? 0);
    $data = array_map('trim', $_POST);
    $errors = validate_teacher($data);

    if ($id <= 0) $errors[] = "Invalid TeacherID.";

    if ($_SESSION['Role'] === 'Teacher') {
        if (!isset($_SESSION['TeacherID']) || $_SESSION['TeacherID'] !== $id) {
            $errors[] = "Teachers can only edit their own record.";
        }
    }

    if ($errors) {
        foreach ($errors as $err) echo "<p style='color:red;'>".e($err)."</p>";
    } else {
        $stmt = $conn->prepare("UPDATE teachers SET FirstName=?, LastName=?, Phone=?, Address=?, City=?, Postcode=?, AnnualSalary=?, BackgroundCheck=?, HireDate=? WHERE TeacherID=?");
        $stmt->bind_param("ssssssdssi", $data['FirstName'], $data['LastName'], $data['Phone'], $data['Address'], $data['City'], $data['Postcode'], $data['AnnualSalary'], $data['BackgroundCheck'], $data['HireDate'], $id);
        $stmt->execute();
        echo "<p style='color:green;'>Teacher updated successfully.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../css/style.css">
<script src="../js/script.js" defer></script>
</head>
<body>
<h2>Manage Teachers</h2>

<?php if ($_SESSION['Role'] === 'Admin'): ?>
<form method="post" action="teachers.php" novalidate>
    First Name: <input type="text" name="FirstName" required>
    Last Name: <input type="text" name="LastName" required>
    Phone: <input type="text" name="Phone" maxlength="20">
    Address: <input type="text" name="Address">
    City: <input type="text" name="City">
    Postcode: <input type="text" name="Postcode">
    Annual Salary: <input type="number" step="0.01" name="AnnualSalary">
    Background Check: <input type="text" name="BackgroundCheck">
    Hire Date: <input type="date" name="HireDate">
    <button type="submit" name="add">Add Teacher</button>
</form>
<?php endif; ?>

<hr>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>TeacherID</th><th>FirstName</th><th>LastName</th><th>Phone</th><th>Address</th><th>City</th><th>Postcode</th><th>AnnualSalary</th><th>BackgroundCheck</th><th>HireDate</th><th>Actions</th>
    </tr>
<?php
$role = $_SESSION['Role'];

if ($role === 'Admin') {
    // Admins see all teachers
    $result = $conn->query("SELECT * FROM teachers ORDER BY TeacherID DESC");
} elseif ($role === 'Teacher' && isset($_SESSION['TeacherID'])) {
    // Teachers only see their own record
    $teacherId = (int)$_SESSION['TeacherID'];
    $stmt = $conn->prepare("SELECT * FROM teachers WHERE TeacherID = ?");
    $stmt->bind_param("i", $teacherId);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    echo "<tr><td colspan='11'>Access denied.</td></tr>";
    $result = false;
}

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".e($row['TeacherID'])."</td>";
        echo "<td>".e($row['FirstName'])."</td>";
        echo "<td>".e($row['LastName'])."</td>";
        echo "<td>".e($row['Phone'])."</td>";
        echo "<td>".e($row['Address'])."</td>";
        echo "<td>".e($row['City'])."</td>";
        echo "<td>".e($row['Postcode'])."</td>";
        echo "<td>".e($row['AnnualSalary'])."</td>";
        echo "<td>".e($row['BackgroundCheck'])."</td>";
        echo "<td>".e($row['HireDate'])."</td>";
        echo "<td>";

        $canEditRow = ($role === 'Admin')
            || ($role === 'Teacher'
                && isset($_SESSION['TeacherID'])
                && $_SESSION['TeacherID'] === (int)$row['TeacherID']);

        if ($canEditRow) {
            echo "<form method='post' action='teachers.php' style='display:inline;' novalidate>
                <input type='hidden' name='TeacherID' value='".e($row['TeacherID'])."'>
                First Name: <input type='text' name='FirstName' value='".e($row['FirstName'])."' required>
                Last Name: <input type='text' name='LastName' value='".e($row['LastName'])."' required>
                Phone: <input type='text' name='Phone' value='".e($row['Phone'])."' maxlength='20'>
                Address: <input type='text' name='Address' value='".e($row['Address'])."'>
                City: <input type='text' name='City' value='".e($row['City'])."'>
                Postcode: <input type='text' name='Postcode' value='".e($row['Postcode'])."'>
                Annual Salary: <input type='number' step='0.01' name='AnnualSalary' value='".e($row['AnnualSalary'])."'>
                Background Check: <input type='text' name='BackgroundCheck' value='".e($row['BackgroundCheck'])."'>
                Hire Date: <input type='date' name='HireDate' value='".e($row['HireDate'])."'>
                <button type='submit' name='edit'>Save</button>
            </form>";
        }

        if ($role === 'Admin') {
            echo " <a href='teachers.php?delete=".e($row['TeacherID'])."' onclick=\"return confirm('Delete this teacher?');\">Delete</a>";
        }

        echo "</td></tr>";
    }
}
?>
</table>

</body>
</html>