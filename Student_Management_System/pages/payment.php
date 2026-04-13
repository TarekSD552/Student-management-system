<?php
session_start();
if (!isset($_SESSION['student'])) {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>🎓 DIU</h2>
    <a href="../dashboard.php">Dashboard</a>
    <a href="profile.php">Profile</a>
    <a href="payment.php">Payment</a>
    <a href="result.php">Result</a>
    <a href="routine.php">Routine</a>
    <a href="../logout.php">Logout</a>
</div>

<!-- Navbar -->
<div class="navbar">
    <h3>💳 Payment Dashboard</h3>
</div>

<!-- Content -->
<div class="content">

<div class="card">

<h2>Payment Overview</h2>

<!-- Summary Cards -->
<div class="payment-cards">

    <div class="pay-box total">
        <h4>Total Payable</h4>
        <p>567750 ৳</p>
    </div>

    <div class="pay-box paid">
        <h4>Total Paid</h4>
        <p>509150 ৳</p>
    </div>

    <div class="pay-box due">
        <h4>Total Due</h4>
        <p>58600 ৳</p>
    </div>

</div>

<!-- Progress -->
<h4>Payment Progress</h4>

<div class="progress">
    <div class="progress-bar payment-progress"></div>
</div>

<p><b>Completion:</b> 90%</p>

</div>

</div>

</body>
</html>