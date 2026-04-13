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
    <title>Courses</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="navbar">Course List</div>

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
    <h2>Registered Courses</h2>

<?php
$query = "SELECT * FROM courses";
$result = mysqli_query($conn, $query);
?>

<table>
<tr>
    <th>Course Name</th>
    <th>Course Code</th>
    <th>Credit</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['course_name']; ?></td>
    <td><?php echo $row['course_code']; ?></td>
    <td><?php echo $row['credit']; ?></td>
</tr>
<?php } ?>

</table>

</div>

</div>

</body>
</html>