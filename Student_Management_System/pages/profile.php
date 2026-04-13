<?php
include("../config/db.php");
session_start();

// Login check
if (!isset($_SESSION['student'])) {
    header("Location: ../login.php");
    exit();
}

$email = $_SESSION['student'];

$query = "SELECT * FROM students WHERE email='$email'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Profile</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>🎓 DIU</h2>
    <a href="../dashboard.php">Dashboard</a>
    <a href="profile.php">Student Profile</a>
    <a href="payment.php">Payment</a>
    <a href="result.php">Result</a>
    <a href="routine.php">Routine</a>
    <a href="evaluation.php">Evaluation</a>
    <a href="../logout.php">Logout</a>
</div>

<!-- Navbar -->
<div class="navbar">
    <h3>Student Profile</h3>
    <div><?php echo $row['name']; ?></div>
</div>

<!-- Content -->
<div class="content">

<div class="profile-box">

    <!-- LEFT -->
    <div class="profile-left">

        <div class="profile-card">
            <div class="profile-header">
                <img src="https://via.placeholder.com/100" alt="Profile">
                <div>
                    <h3><?php echo $row['name']; ?></h3>
                    <p>📞 <?php echo $row['phone']; ?></p>
                    <p>📧 <?php echo $row['email']; ?></p>
                    <span class="status">Active</span>
                </div>
            </div>
        </div>

        <div class="profile-card">
            <h4>Profile Status</h4>

            <div class="progress">
                <div class="progress-bar"></div>
            </div>

            <div class="status-list">
                <div><span class="ok">✔</span> Person Info</div>
                <div><span class="ok">✔</span> Academic Info</div>
                <div><span class="ok">✔</span> Payment</div>
                <div><span class="no">✖</span> Bank Info</div>
                <div><span class="ok">✔</span> Address</div>
            </div>
        </div>

    </div>

    <!-- RIGHT -->
    <div class="profile-right">

        <div class="profile-card">
            <h3>Academic Information</h3>

            <table>
                <tr>
                    <th>Department</th>
                    <td><?php echo $row['department']; ?></td>
                </tr>
                <tr>
                    <th>Program</th>
                    <td>BSc in Software Engineering</td>
                </tr>
                <tr>
                    <th>Student ID</th>
                    <td>232-35-333</td>
                </tr>
                <tr>
                    <th>Phone</th>
                    <td><?php echo $row['phone']; ?></td>
                </tr>
                <tr>
                    <th>Address</th>
                    <td><?php echo $row['address']; ?></td>
                </tr>
            </table>

        </div>

    </div>

</div>

</div>

</body>
</html>