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
<title>Resources</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="navbar">
    <h3>📚 Study Resources</h3>
</div>

<div class="sidebar">
    <a href="../dashboard.php">🏠 Dashboard</a>
    <a href="profile.php">👤 Profile</a>
    <a href="resources.php">📚 Resources</a>
    <a href="../logout.php">🚪 Logout</a>
</div>

<div class="content">

<div class="card">
<h2>📚 Learning Materials</h2>

<div class="resource-grid">

<!-- Resource 1 -->
<div class="resource-card">
    <h3>📘 Data Structure Notes</h3>
    <p>PDF Notes for study</p>
    <a href="#" class="btn">Download</a>
</div>

<!-- Resource 2 -->
<div class="resource-card">
    <h3>🎥 OOP Video</h3>
    <p>Watch lecture video</p>
    <a href="#" class="btn">Watch</a>
</div>

<!-- Resource 3 -->
<div class="resource-card">
    <h3>📝 Assignment</h3>
    <p>Download assignment file</p>
    <a href="#" class="btn">Download</a>
</div>

</div>

</div>

</div>

</body>
</html>