<?php
// librarybooks.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['Role'])) {
    header("Location: login.php");
    exit;
}

require_once 'header.php';
require_once 'db_connect.php';



function validate_book($data) {
    $errors = [];
    $title = $data['Title'] ?? '';
    $author = $data['Author'] ?? '';
    $status = $data['Status'] ?? '';

    if ($title === '') $errors[] = "Title is required.";
    if ($author === '') $errors[] = "Author is required.";
    if ($status === '') $errors[] = "Status is required.";

    // Optional: enforce known statuses (adjust if your DB allows free text)
    $validStatuses = ['Available','On Loan','Reserved','Damaged'];
    if ($status !== '' && !in_array($status, $validStatuses)) {
        $errors[] = "Invalid status. Use Available, On Loan, Reserved, or Damaged.";
    }

    return $errors;
}

// Add Book (Admin only)
if (isset($_POST['add']) && $_SESSION['Role'] === 'Admin') {
    $data = array_map('trim', $_POST);
    $errors = validate_book($data);

    if ($errors) {
        foreach ($errors as $err) echo "<p style='color:red;'>".e($err)."</p>";
    } else {
        $stmt = $conn->prepare("INSERT INTO librarybooks (Title, Author, Status) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $data['Title'], $data['Author'], $data['Status']);
        $stmt->execute();
        echo "<p style='color:green;'>Book added successfully.</p>";
    }
}

// Delete Book (Admin only)
if (isset($_GET['delete']) && $_SESSION['Role'] === 'Admin') {
    $id = intval($_GET['delete']);
    if ($id > 0) {
        $conn->query("DELETE FROM librarybooks WHERE BooksID = $id");
        echo "<p style='color:green;'>Book deleted.</p>";
    }
}

// Edit Book (Admin + Teacher)
if (isset($_POST['edit']) && in_array($_SESSION['Role'], ['Admin','Teacher'])) {
    $id = intval($_POST['BooksID'] ?? 0);
    $data = array_map('trim', $_POST);
    $errors = validate_book($data);

    if ($id <= 0) $errors[] = "Invalid BooksID.";

    if ($errors) {
        foreach ($errors as $err) echo "<p style='color:red;'>".e($err)."</p>";
    } else {
        $stmt = $conn->prepare("UPDATE librarybooks SET Title=?, Author=?, Status=? WHERE BooksID=?");
        $stmt->bind_param("sssi", $data['Title'], $data['Author'], $data['Status'], $id);
        $stmt->execute();
        echo "<p style='color:green;'>Book updated successfully.</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Library Books</title>
    <link rel="stylesheet" href="../css/style.css">
<script src="../js/script.js" defer></script>
</head>
<body>
<h2>Library Books</h2>

<?php if ($_SESSION['Role'] === 'Admin'): ?>
<!-- Add Book Form -->
<form method="post" action="librarybooks.php" novalidate>
    Title: <input type="text" name="Title" required>
    Author: <input type="text" name="Author" required>
    Status:
    <select name="Status" required>
        <option value="Available">Available</option>
        <option value="On Loan">On Loan</option>
        <option value="Reserved">Reserved</option>
        <option value="Damaged">Damaged</option>
    </select>
    <button type="submit" name="add">Add Book</button>
</form>
<?php endif; ?>

<hr>

<!-- Book List -->
<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>BooksID</th><th>Title</th><th>Author</th><th>Status</th><th>Actions</th>
    </tr>
<?php
$result = $conn->query("SELECT * FROM librarybooks ORDER BY BooksID DESC");

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".e($row['BooksID'])."</td>";
        echo "<td>".e($row['Title'])."</td>";
        echo "<td>".e($row['Author'])."</td>";
        echo "<td>".e($row['Status'])."</td>";
        echo "<td>";

        // Admin and Teacher can edit; Parent/Pupil are read-only
        if (in_array($_SESSION['Role'], ['Admin','Teacher'])) {
            echo "<form method='post' action='librarybooks.php' style='display:inline;' novalidate>
                <input type='hidden' name='BooksID' value='".e($row['BooksID'])."'>
                Title: <input type='text' name='Title' value='".e($row['Title'])."' required>
                Author: <input type='text' name='Author' value='".e($row['Author'])."' required>
                Status: <select name='Status'>
                    <option value='Available' ".($row['Status']=='Available'?'selected':'').">Available</option>
                    <option value='On Loan' ".($row['Status']=='On Loan'?'selected':'').">On Loan</option>
                    <option value='Reserved' ".($row['Status']=='Reserved'?'selected':'').">Reserved</option>
                    <option value='Damaged' ".($row['Status']=='Damaged'?'selected':'').">Damaged</option>
                </select>
                <button type='submit' name='edit'>Save</button>
            </form>";
        }

        if ($_SESSION['Role'] === 'Admin') {
            echo " <a href='librarybooks.php?delete=".e($row['BooksID'])."' onclick=\"return confirm('Delete this book?');\">Delete</a>";
        }

        echo "</td></tr>";
    }
} else {
    echo "<tr><td colspan='5'>No books found.</td></tr>";
}
?>
</table>

</body>
</html>