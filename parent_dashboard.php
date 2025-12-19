<?php
// parent_dashboard.php
// parent homepage after login

session_start();
include 'header.php';

// check if user is logged in and is parent
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'Parent') {
    header("Location: login.php");
    exit();
}
?>

<h2>Parent Dashboard</h2>
<p>Welcome, <?php echo $_SESSION['Username']; ?>!</p>

<!-- parent options -->
<ul>
    <li><a href="pupils.php">View My Child's Details</a></li>
    <li><a href="attendance.php">View Attendance Records</a></li>
    <li><a href="library.php">Library Access</a></li>
    <li><a href="bookloans.php">My Child's Book Loans</a></li>
    <li><a href="dinnermoney.php">Dinner Money Balance</a></li>
</ul>

<?php
include 'footer.php';
?>