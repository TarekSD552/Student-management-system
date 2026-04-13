<?php
include("../config/db.php");
session_start();

// login check
if (!isset($_SESSION['student'])) {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $department = $_POST['department'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // check duplicate email
    $check = "SELECT * FROM students WHERE email='$email'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('Email already exists!');</script>";
    } else {

        $query = "INSERT INTO students (name, email, password, department, phone, address) 
                  VALUES ('$name', '$email', '$password', '$department', '$phone', '$address')";

        if (mysqli_query($conn, $query)) {
            header("Location: manage_students.php");
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>🎓 DIU</h2>
    <a href="../dashboard.php">Dashboard</a>
    <a href="manage_students.php">Manage Students</a>
    <a href="../logout.php">Logout</a>
</div>

<!-- Navbar -->
<div class="navbar">
    <h3>Add Student</h3>
</div>

<!-- Content -->
<div class="content">

<div class="card">
<h2>Add New Student</h2>

<form method="POST">

<label>Name</label>
<input type="text" name="name" placeholder="Enter name" required>

<label>Email</label>
<input type="email" name="email" placeholder="Enter email" required>

<label>Password</label>
<input type="text" name="password" placeholder="Enter password" required>

<label>Department</label>
<input type="text" name="department" placeholder="CSE / BBA" required>

<label>Phone</label>
<input type="text" name="phone" placeholder="01XXXXXXXXX">

<label>Address</label>
<textarea name="address" placeholder="Enter address"></textarea>

<button type="submit" name="submit" class="btn">➕ Add Student</button>

</form>

<br>
<a href="manage_students.php" class="btn">⬅ Back</a>

</div>

</div>

</body>
</html>