<?php
include("../config/db.php");
session_start();

if(!isset($_SESSION['student'])){
    header("Location: ../login.php");
}

if(isset($_POST['submit'])){

    $student_id = 1; // later dynamic korbo
    $course = $_POST['course'];
    $rating = $_POST['rating'];
    $feedback = $_POST['feedback'];

    $query = "INSERT INTO evaluations (student_id, course, rating, feedback)
              VALUES ('$student_id','$course','$rating','$feedback')";

    mysqli_query($conn, $query);

    echo "<script>alert('Evaluation Submitted Successfully!');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Course Evaluation</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="navbar">Course Evaluation</div>

<div class="sidebar">
    <a href="../dashboard.php">Dashboard</a>
    <a href="profile.php">Profile</a>
    <a href="result.php">Result</a>
    <a href="evaluation.php">Evaluation</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="content">

<div class="card">
    <h2>Evaluate Your Course</h2>

<form method="POST">

    <label>Course Name</label><br>
    <input type="text" name="course" required><br><br>

    <label>Rating (1-5)</label><br>
    <select name="rating">
        <option value="1">1 - Poor</option>
        <option value="2">2</option>
        <option value="3">3 - Average</option>
        <option value="4">4</option>
        <option value="5">5 - Excellent</option>
    </select><br><br>

    <label>Feedback</label><br>
    <textarea name="feedback" rows="5" required></textarea><br><br>

    <button type="submit" name="submit">Submit</button>

</form>

</div>

</div>

</body>
</html>