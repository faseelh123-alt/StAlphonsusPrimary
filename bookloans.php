<?php
// bookloans.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['Role'])) {
    header("Location: login.php");
    exit;
}

require_once 'header.php';
require_once 'db_connect.php';



function validate_loan($data) {
    $errors = [];

    $pupilId   = $data['PupilID']   ?? '';
    $bookId    = $data['BookID']    ?? '';
    $issueDate = $data['IssueDate'] ?? '';

    if ($pupilId === '')   $errors[] = "PupilID is required.";
    if ($bookId === '')    $errors[] = "BookID is required.";
    if ($issueDate === '') $errors[] = "IssueDate is required.";

    // Basic date validation (YYYY-MM-DD)
    if ($issueDate !== '') {
        $dt = DateTime::createFromFormat('Y-m-d', $issueDate);
        if (!$dt || $dt->format('Y-m-d') !== $issueDate) {
            $errors[] = "IssueDate must be in YYYY-MM-DD format.";
        }
    }

    return $errors;
}

// Add Loan (Admin only)
if (isset($_POST['add']) && $_SESSION['Role'] === 'Admin') {
    $data = array_map('trim', $_POST);
    $errors = validate_loan($data);

    if ($errors) {
        foreach ($errors as $err) echo "<p style='color:red;'>".e($err)."</p>";
    } else {
        $stmt = $conn->prepare("INSERT INTO bookloans (BookID, PupilID, IssueDate, ReturnDate) VALUES (?, ?, ?, NULL)");
        $stmt->bind_param("iis", $data['BookID'], $data['PupilID'], $data['IssueDate']);
        $stmt->execute();
        echo "<p style='color:green;'>Loan recorded successfully.</p>";
    }
}

// Mark Return (Admins + Teachers)
if (isset($_POST['return']) && in_array($_SESSION['Role'], ['Admin','Teacher'])) {
    $loanId = intval($_POST['LoanID'] ?? 0);
    if ($loanId > 0) {
        $stmt = $conn->prepare("UPDATE bookloans SET ReturnDate = CURDATE() WHERE LoanID = ?");
        $stmt->bind_param("i", $loanId);
        $stmt->execute();
        echo "<p style='color:green;'>Book marked as returned.</p>";
    }
}

// Delete Loan (Admin only)
if (isset($_GET['delete']) && $_SESSION['Role'] === 'Admin') {
    $loanId = intval($_GET['delete']);
    if ($loanId > 0) {
        $conn->query("DELETE FROM bookloans WHERE LoanID = $loanId");
        echo "<p style='color:green;'>Loan deleted.</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Loans</title>
    <link rel="stylesheet" href="../css/style.css">
<script src="../js/script.js" defer></script>
</head>
<body>
<h2>Book Loans</h2>

<?php if ($_SESSION['Role'] === 'Admin'): ?>
<!-- Add Loan Form -->
<form method="post" action="bookloans.php" novalidate>
    Book ID: <input type="number" name="BookID" required>
    Pupil ID: <input type="number" name="PupilID" required>
    Issue Date: <input type="date" name="IssueDate" required>
    <button type="submit" name="add">Add Loan</button>
</form>
<?php endif; ?>

<hr>

<!-- Loan List -->
<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>LoanID</th><th>BookID</th><th>PupilID</th><th>IssueDate</th><th>ReturnDate</th><th>Actions</th>
    </tr>
<?php
$role   = $_SESSION['Role'];
$userID = $_SESSION['UserID']; // Assumes your login links UserID with roles

// Role-based data visibility
switch ($role) {
    case 'Admin':
        $result = $conn->query("SELECT * FROM bookloans ORDER BY LoanID DESC");
        break;

    case 'Teacher':
        // Loans for pupils in classes taught by this teacher
        $result = $conn->query("
            SELECT bl.*
            FROM bookloans bl
            WHERE bl.PupilID IN (
                SELECT p.PupilID
                FROM pupils p
                WHERE p.ClassID IN (
                    SELECT c.ClassID
                    FROM classes c
                    WHERE c.TeacherID = $userID
                )
            )
            ORDER BY bl.LoanID DESC
        ");
        break;

    case 'Parent':
        // Loans for this parent's child(ren)
        $result = $conn->query("
            SELECT bl.*
            FROM bookloans bl
            WHERE bl.PupilID IN (
                SELECT p.PupilID
                FROM parents pr
                JOIN pupils p ON p.PupilID = pr.PupilID
                WHERE pr.ParentID = $userID
            )
            ORDER BY bl.LoanID DESC
        ");
        break;

    case 'Pupil':
        // Loans for this pupil
        $result = $conn->query("
            SELECT bl.*
            FROM bookloans bl
            WHERE bl.PupilID IN (
                SELECT p.PupilID
                FROM pupils p
                WHERE p.PupilID = $userID
            )
            ORDER BY bl.LoanID DESC
        ");
        break;

    default:
        $result = false;
}

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".e($row['LoanID'])."</td>";
        echo "<td>".e($row['BookID'])."</td>";
        echo "<td>".e($row['PupilID'])."</td>";
        echo "<td>".e($row['IssueDate'])."</td>";
        echo "<td>".e($row['ReturnDate'] ?? 'Not returned')."</td>";
        echo "<td>";

        // Admin and Teacher can mark return; Parent/Pupil are read-only
        if (in_array($role, ['Admin','Teacher']) && empty($row['ReturnDate'])) {
            echo "<form method='post' action='bookloans.php' style='display:inline;'>
                <input type='hidden' name='LoanID' value='".e($row['LoanID'])."'>
                <button type='submit' name='return'>Mark Returned</button>
            </form>";
        }

        // Admin can delete loan
        if ($role === 'Admin') {
            echo " <a href='bookloans.php?delete=".e($row['LoanID'])."' onclick=\"return confirm('Delete this loan?');\">Delete</a>";
        }

        echo "</td></tr>";
    }
} else {
    echo "<tr><td colspan='6'>No loan records found.</td></tr>";
}
?>
</table>

</body>
</html>