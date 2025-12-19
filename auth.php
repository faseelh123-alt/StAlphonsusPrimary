<?php
// start session
session_start();

// include database connection
require_once 'db_connect.php';

// check if form submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // query login table for username
    $stmt = $conn->prepare("SELECT LoginID, Username, Password, Role, TeacherID, PupilID, ParentID 
                            FROM Login WHERE Username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // if user exists
    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // verify bcrypt password
        if (password_verify($password, $row['Password'])) {
            // set session variables
            $_SESSION['LoginID'] = $row['LoginID'];
            $_SESSION['Username'] = $row['Username'];
            $_SESSION['Role'] = $row['Role'];
            $_SESSION['TeacherID'] = $row['TeacherID'];
            $_SESSION['PupilID'] = $row['PupilID'];
            $_SESSION['ParentID'] = $row['ParentID'];

            // redirect based on role
            if ($row['Role'] === 'Admin') {
                header("Location: admin_dashboard.php");
            } elseif ($row['Role'] === 'Teacher') {
                header("Location: teacher_dashboard.php");
            } elseif ($row['Role'] === 'Pupil') {
                header("Location: pupil_dashboard.php");
            } elseif ($row['Role'] === 'Parent') {
                header("Location: parent_dashboard.php");
            }
            exit();
        } else {
            // wrong password
            $_SESSION['error'] = "Invalid password.";
            header("Location: login.php");
            exit();
        }
    } else {
        // no user found
        $_SESSION['error'] = "User not found.";
        header("Location: login.php");
        exit();
    }
}
?>