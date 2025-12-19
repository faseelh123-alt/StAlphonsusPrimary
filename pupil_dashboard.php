<?php
// pupil_dashboard.php
// pupil homepage after login

session_start();
include 'header.php';

// check if user is logged in and is pupil
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'Pupil') {
    header("Location: login.php");
    exit();
}
?>

<h2>Pupil Dashboard</h2>
<p>Welcome, <?php echo $_SESSION['Username']; ?>!</p>

<!-- pupil options -->
<ul>
    <li><a href="classes.php">View My Classes</a></li>
    <li><a href="attendance.php">View Attendance</a></li>
    <li><a href="library.php">Library Access</a></li>
    <li><a href="bookloans.php">My Book Loans</a></li>
    <li><a href="dinnermoney.php">Dinner Money Balance</a></li>
</ul>

<?php
include 'footer.php';
?>