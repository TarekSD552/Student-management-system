<?php
include("../config/db.php");
session_start();

// login check
if (!isset($_SESSION['student'])) {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Academic Result</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <h3>📊 Academic Result</h3>
</div>

<!-- Sidebar -->
<div class="sidebar">
    <a href="../dashboard.php">🏠 Dashboard</a>
    <a href="profile.php">👤 Profile</a>
    <a href="payment.php">💳 Payment</a>
    <a href="result.php">📊 Result</a>
    <a href="routine.php">📅 Routine</a>
    <a href="course.php">📚 Courses</a>
    <a href="../logout.php">🚪 Logout</a>
</div>

<!-- Content -->
<div class="content">

<a href="../dashboard.php" class="btn">⬅ Back</a>

<div class="card">

<h2 class="title">📊 Semester Results</h2>

<?php
$query = "SELECT * FROM results WHERE student_id=1";
$result = mysqli_query($conn, $query);
?>

<table class="result-table">

<tr>
    <th>Semester</th>
    <th>CGPA</th>
    <th>Status</th>
</tr>

<?php 
if (mysqli_num_rows($result) > 0) {

while($row = mysqli_fetch_assoc($result)) { 

    $cgpa = $row['cgpa'];

    // status logic
    if ($cgpa >= 3.5) {
        $status = "<span class='good'>Excellent</span>";
    } elseif ($cgpa >= 2.5) {
        $status = "<span class='avg'>Good</span>";
    } else {
        $status = "<span class='bad'>Poor</span>";
    }
?>
<tr>
    <td><?php echo $row['semester']; ?></td>
    <td class="cgpa"><?php echo $cgpa; ?></td>
    <td><?php echo $status; ?></td>
</tr>

<?php 
} 
} else {
?>
<tr>
    <td colspan="3">No Result Found</td>
</tr>
<?php } ?>

</table>

</div>

</div>

</body>
</html>