<?php
session_start();
if (!isset($_SESSION['student'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>🎓 SMS</h2>

    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="pages/profile.php">👤 Profile</a>
    <a href="pages/payment.php">💳 Payment</a>
    <a href="pages/result.php">📊 Result</a>
    <a href="pages/routine.php">📅 Routine</a>
    <a href="pages/course.php">📚 Courses</a>
    <a href="pages/resources.php">📚 Resources</a>
    <a href="pages/waiver.php">💸 Waiver</a>
    <a href="pages/manage_students.php">⚙ Manage Students</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<!-- Navbar -->
<div class="navbar">
    <h3>🎓 Student Management System</h3>
    <div>👋 <?php echo $_SESSION['student']; ?></div>
</div>

<!-- Content -->
<div class="content">

    <!-- Welcome Card -->
    <div class="card">
        <h2>Welcome 👋</h2>
        <p>Welcome to your Student Management Dashboard</p>
    </div>

    <!-- Dashboard Stats -->
    <div class="dashboard-cards">

        <div class="card-box">
            <h4>👨‍🎓 Students</h4>
            <p>50+</p>
        </div>

        <div class="card-box">
            <h4>📚 Courses</h4>
            <p>10+</p>
        </div>

        <div class="card-box">
            <h4>💳 Payments</h4>
            <p>Active</p>
        </div>

        <div class="card-box">
            <h4>📊 Results</h4>
            <p>Published</p>
        </div>

    </div>

    <!-- Quick Actions -->
    <div class="card">
        <h3>⚡ Quick Access</h3>

        <a class="btn" href="pages/profile.php">Profile</a>
        <a class="btn" href="pages/payment.php">Payment</a>
        <a class="btn" href="pages/result.php">Result</a>
        <a class="btn" href="pages/manage_students.php">Manage Students</a>
    </div>

    <!-- Features -->
    <div class="card">
        <h3>🚀 System Features</h3>
        <p>✔ View Profile</p>
        <p>✔ Manage Students</p>
        <p>✔ Payment System</p>
        <p>✔ Result System</p>
        <p>✔ Class Routine</p>
    </div>

</div>

</body>
</html>