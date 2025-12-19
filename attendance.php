<?php
// attendance.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['Role'])) {
    header("Location: login.php");
    exit;
}

require_once 'header.php';
require_once 'db_connect.php';



function validate_attendance($data) {
    $errors = [];
    if (empty($data['PupilID']) || !is_numeric($data['PupilID'])) $errors[] = "Valid PupilID is required.";
    if (empty($data['Date'])) $errors[] = "Date is required.";
    if (empty($data['Status'])) $errors[] = "Status is required.";
    return $errors;
}

// Add Attendance (Admin + Teacher restricted to own pupils)
if (isset($_POST['add']) && in_array($_SESSION['Role'], ['Admin','Teacher'])) {
    $data = array_map('trim', $_POST);
    $errors = validate_attendance($data);

    if ($_SESSION['Role'] === 'Teacher') {
        if (!isset($_SESSION['TeacherID'])) {
            $errors[] = "Session not mapped to a TeacherID.";
        } else {
            $teacherId = (int)$_SESSION['TeacherID'];
            $pupilId   = (int)$data['PupilID'];
            $stmt = $conn->prepare("
                SELECT 1
                FROM pupils p
                JOIN classes c ON p.ClassID = c.ClassID
                WHERE p.PupilID = ? AND c.TeacherID = ?
            ");
            $stmt->bind_param("ii", $pupilId, $teacherId);
            $stmt->execute();
            if ($stmt->get_result()->num_rows === 0) {
                $errors[] = "Teachers can only add attendance for pupils in their own class.";
            }
        }
    }

    if ($errors) {
        foreach ($errors as $err) echo "<p style='color:red;'>".e($err)."</p>";
    } else {
        $stmt = $conn->prepare("INSERT INTO attendance (PupilID, Date, Status) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $data['PupilID'], $data['Date'], $data['Status']);
        $stmt->execute();
        echo "<p style='color:green;'>Attendance recorded.</p>";
    }
}

// Delete Attendance (Admin + Teacher restricted to own pupils)
if (isset($_GET['delete']) && in_array($_SESSION['Role'], ['Admin','Teacher'])) {
    $id = intval($_GET['delete']);
    if ($id > 0) {
        if ($_SESSION['Role'] === 'Teacher') {
            if (!isset($_SESSION['TeacherID'])) {
                echo "<p style='color:red;'>Session not mapped to a TeacherID.</p>";
                exit;
            }
            $teacherId = (int)$_SESSION['TeacherID'];
            $stmt = $conn->prepare("
                SELECT 1
                FROM attendance a
                JOIN pupils p ON a.PupilID = p.PupilID
                JOIN classes c ON p.ClassID = c.ClassID
                WHERE a.AttendanceID = ? AND c.TeacherID = ?
            ");
            $stmt->bind_param("ii", $id, $teacherId);
            $stmt->execute();
            if ($stmt->get_result()->num_rows === 0) {
                echo "<p style='color:red;'>Teachers can only delete attendance for their own pupils.</p>";
                exit;
            }
        }
        $conn->query("DELETE FROM attendance WHERE AttendanceID = $id");
        echo "<p style='color:green;'>Attendance record deleted.</p>";
    }
}

// Edit Attendance (Admin + Teacher restricted to own pupils)
if (isset($_POST['edit']) && in_array($_SESSION['Role'], ['Admin','Teacher'])) {
    $id = intval($_POST['AttendanceID'] ?? 0);
    $data = array_map('trim', $_POST);
    $errors = validate_attendance($data);

    if ($id <= 0) $errors[] = "Invalid AttendanceID.";

    if ($_SESSION['Role'] === 'Teacher') {
        if (!isset($_SESSION['TeacherID'])) {
            $errors[] = "Session not mapped to a TeacherID.";
        } else {
            $teacherId = (int)$_SESSION['TeacherID'];
            $stmt = $conn->prepare("
                SELECT 1
                FROM attendance a
                JOIN pupils p ON a.PupilID = p.PupilID
                JOIN classes c ON p.ClassID = c.ClassID
                WHERE a.AttendanceID = ? AND c.TeacherID = ?
            ");
            $stmt->bind_param("ii", $id, $teacherId);
            $stmt->execute();
            if ($stmt->get_result()->num_rows === 0) {
                $errors[] = "Teachers can only edit attendance for their own pupils.";
            }
        }
    }

    if ($errors) {
        foreach ($errors as $err) echo "<p style='color:red;'>".e($err)."</p>";
    } else {
        $stmt = $conn->prepare("UPDATE attendance SET PupilID=?, Date=?, Status=? WHERE AttendanceID=?");
        $stmt->bind_param("issi", $data['PupilID'], $data['Date'], $data['Status'], $id);
        $stmt->execute();
        echo "<p style='color:green;'>Attendance updated successfully.</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Attendance</title>
    <link rel="stylesheet" href="../css/style.css">
<script src="../js/script.js" defer></script>
</head>
<body>
<h2>Attendance</h2>

<?php if (in_array($_SESSION['Role'], ['Admin','Teacher'])): ?>
<form method="post" action="attendance.php" novalidate>
    Pupil ID: <input type="number" name="PupilID" required>
    Date: <input type="date" name="Date" required>
    Status: <select name="Status" required>
        <option value="Present">Present</option>
        <option value="Absent">Absent</option>
        <option value="Late">Late</option>
    </select>
    <button type="submit" name="add">Add Attendance</button>
</form>
<?php endif; ?>

<hr>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>AttendanceID</th><th>PupilID</th><th>Date</th><th>Status</th><th>Actions</th>
    </tr>
<?php
$role = $_SESSION['Role'];

if ($role === 'Admin') {
    $result = $conn->query("SELECT * FROM attendance ORDER BY AttendanceID DESC");
} elseif ($role === 'Teacher' && isset($_SESSION['TeacherID'])) {
    $teacherId = (int)$_SESSION['TeacherID'];
    $stmt = $conn->prepare("
        SELECT a.*
        FROM attendance a
        JOIN pupils p ON a.PupilID = p.PupilID
        JOIN classes c ON p.ClassID = c.ClassID
        WHERE c.TeacherID = ?
        ORDER BY a.AttendanceID DESC
    ");
    $stmt->bind_param("i", $teacherId);
    $stmt->execute();
    $result = $stmt->get_result();
} elseif ($role === 'Parent' && isset($_SESSION['ParentID'])) {
    $parentId = (int)$_SESSION['ParentID'];
    $stmt = $conn->prepare("
        SELECT a.*
        FROM attendance a
        JOIN pupils p ON a.PupilID = p.PupilID
        JOIN parents pr ON pr.PupilID = p.PupilID
        WHERE pr.ParentID = ?
        ORDER BY a.AttendanceID DESC
    ");
    $stmt->bind_param("i", $parentId);
    $stmt->execute();
    $result = $stmt->get_result();
} elseif ($role === 'Pupil' && isset($_SESSION['PupilID'])) {
    $pupilId = (int)$_SESSION['PupilID'];
    $stmt = $conn->prepare("SELECT * FROM attendance WHERE PupilID = ? ORDER BY AttendanceID DESC");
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
        echo "<td>".e($row['AttendanceID'])."</td>";
        echo "<td>".e($row['PupilID'])."</td>";
        echo "<td>".e($row['Date'])."</td>";
        echo "<td>".e($row['Status'])."</td>";
        echo "<td>";

        $canEditRow = ($role === 'Admin');

        if ($role === 'Teacher' && isset($_SESSION['TeacherID'])) {
            $teacherId = (int)$_SESSION['TeacherID'];
            $stmtCheck = $conn->prepare("
                SELECT 1
                FROM pupils p
                JOIN classes c ON p.ClassID = c.ClassID
                WHERE p.PupilID = ? AND c.TeacherID = ?
            ");
            $stmtCheck->bind_param("ii", $row['PupilID'], $teacherId);
            $stmtCheck->execute();
            $canEditRow = $canEditRow || ($stmtCheck->get_result()->num_rows > 0);
        }

        if ($canEditRow) {
            echo "<form method='post' action='attendance.php' style='display:inline;' novalidate>
                <input type='hidden' name='AttendanceID' value='".e($row['AttendanceID'])."'>
                Pupil ID: <input type='number' name='PupilID' value='".e($row['PupilID'])."' required>
                Date: <input type='date' name='Date' value='".e($row['Date'])."' required>
                Status: <select name='Status' required>
                    <option value='Present' ".($row['Status']=='Present'?'selected':'').">Present</option>
                    <option value='Absent' ".($row['Status']=='Absent'?'selected':'').">Absent</option>
                    <option value='Late' ".($row['Status']=='Late'?'selected':'').">Late</option>
                </select>
                <button type='submit' name='edit'>Save</button>
            </form>";
            echo " <a href='attendance.php?delete=".e($row['AttendanceID'])."' onclick=\"return confirm('Delete this record?');\">Delete</a>";
        } else {
            echo "View only";
        }

        echo "</td></tr>";
    }
}
?>
</table>

</body>
</html>