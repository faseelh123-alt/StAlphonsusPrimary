<?php
// teacher_dashboard.php
// teacher homepage after login

session_start();
include 'header.php';

// check if user is logged in and is teacher
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'Teacher') {
    header("Location: login.php");
    exit();
}
?>

<h2>Teacher Dashboard</h2>
<p>Welcome, <?php echo $_SESSION['Username']; ?>!</p>

<!-- teacher options -->
<ul>
    <li><a href="classes.php">View My Classes</a></li>
    <li><a href="pupils.php">View Pupils</a></li>
    <li><a href="attendance.php">Record Attendance</a></li>
    <li><a href="library.php">Library Access</a></li>
    <li><a href="dinnermoney.php">Dinner Money Records</a></li>
</ul>

<?php
include 'footer.php';
?>