<?php
include("../config/db.php");
session_start();

if (!isset($_SESSION['student'])) {
    header("Location: ../login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Routine</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="navbar">Class Routine</div>

<div class="sidebar">
    <a href="../dashboard.php">Dashboard</a>
    <a href="profile.php">Profile</a>
    <a href="payment.php">Payment</a>
    <a href="result.php">Result</a>
    <a href="routine.php">Routine</a>
    <a href="course.php">Courses</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="content">

<a href="../dashboard.php" class="btn">⬅ Back</a>

<div class="card">
    <h2>Weekly Class Routine</h2>

<?php
$query = "SELECT * FROM routine";
$result = mysqli_query($conn, $query);
?>

<table>
<tr>
    <th>Day</th>
    <th>Course</th>
    <th>Time</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['day']; ?></td>
    <td><?php echo $row['course']; ?></td>
    <td><?php echo $row['time']; ?></td>
</tr>
<?php } ?>

</table>

</div>

</div>

</body>
</html>