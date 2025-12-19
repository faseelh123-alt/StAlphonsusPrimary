<?php
// login.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db_connect.php';
require_once 'header.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username === '' || $password === '') {
        $error = "Both fields are required.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM login WHERE Username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Plaintext password check
            if ($password === $user['Password']) {
                $_SESSION['LoginID'] = $user['LoginID'];
                $_SESSION['Role']    = $user['Role'];

                switch ($user['Role']) {
                    case 'Admin':
                        header("Location: admin_dashboard.php");
                        break;
                    case 'Teacher':
                        header("Location: teacher_dashboard.php");
                        break;
                    case 'Parent':
                        header("Location: parent_dashboard.php");
                        break;
                    case 'Pupil':
                        header("Location: pupil_dashboard.php");
                        break;
                    default:
                        header("Location: index.php");
                }
                exit;
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "User not found.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../css/style.css">
<script src="../js/script.js" defer></script>
</head>
<body>
<h2>Login</h2>

<?php if ($error): ?>
    <p class="error"><?php echo e($error); ?></p>
<?php endif; ?>

<form method="post" action="login.php" novalidate>
    <label>Username:</label>
    <input type="text" name="username" required><br>
    <label>Password:</label>
    <input type="password" name="password" required><br>
    <button type="submit">Login</button>
</form>

</body>
</html>