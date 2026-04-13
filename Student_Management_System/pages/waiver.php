<?php
include("../config/db.php");
session_start();

if (!isset($_SESSION['student'])) {
    header("Location: ../login.php");
    exit();
}

// demo query (later dynamic করবা)
$query = "SELECT * FROM waiver WHERE student_id=1";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

// default values
$total_fee = $data['total_fee'] ?? 100000;
$waiver_percent = $data['waiver_percent'] ?? 20;

// calculation
$discount = ($total_fee * $waiver_percent) / 100;
$final_fee = $total_fee - $discount;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Waiver</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <h3>🎓 Waiver / Scholarship</h3>
</div>

<!-- Sidebar -->
<div class="sidebar">
    <a href="../dashboard.php">🏠 Dashboard</a>
    <a href="profile.php">👤 Profile</a>
    <a href="payment.php">💳 Payment</a>
    <a href="result.php">📊 Result</a>
    <a href="routine.php">📅 Routine</a>
    <a href="course.php">📚 Courses</a>
    <a href="waiver.php">💸 Waiver</a>
    <a href="../logout.php">🚪 Logout</a>
</div>

<!-- Content -->
<div class="content">

<a href="../dashboard.php" class="btn">⬅ Back</a>

<div class="card">

<h2 class="title">💸 Waiver Details</h2>

<div class="waiver-box">

<div class="waiver-card">
    <h4>Total Fee</h4>
    <p>৳ <?php echo $total_fee; ?></p>
</div>

<div class="waiver-card">
    <h4>Waiver (%)</h4>
    <p><?php echo $waiver_percent; ?>%</p>
</div>

<div class="waiver-card">
    <h4>Discount</h4>
    <p>৳ <?php echo $discount; ?></p>
</div>

<div class="waiver-card highlight">
    <h4>Final Payable</h4>
    <p>৳ <?php echo $final_fee; ?></p>
</div>

</div>

</div>

</div>

</body>
</html>