<?php
include("../config/db.php");
session_start();

$id = $_GET['id'];

// UPDATE
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $department = $_POST['department'];

    // image upload
    $image = $_FILES['image']['name'];

    if ($image != "") {
        $tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp, "../uploads/" . $image);

        $query = "UPDATE students 
                  SET name='$name', email='$email', department='$department', image='$image' 
                  WHERE id=$id";
    } else {
        $query = "UPDATE students 
                  SET name='$name', email='$email', department='$department' 
                  WHERE id=$id";
    }

    mysqli_query($conn, $query);

    header("Location: manage_students.php");
}

// GET DATA
$query = "SELECT * FROM students WHERE id=$id";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="sidebar">
    <h2>🎓 DIU</h2>
    <a href="../dashboard.php">Dashboard</a>
    <a href="manage_students.php">Manage Students</a>
</div>

<div class="navbar">
    <h3>Edit Student</h3>
</div>

<div class="content">
<div class="card">

<h2>Edit Student</h2>

<form method="POST" enctype="multipart/form-data">

<label>Name</label>
<input type="text" name="name" value="<?php echo $row['name']; ?>" required>

<label>Email</label>
<input type="email" name="email" value="<?php echo $row['email']; ?>" required>

<label>Department</label>
<input type="text" name="department" value="<?php echo $row['department']; ?>" required>

<br>

<!-- OLD IMAGE -->
<label>Current Image</label><br>
<img src="../uploads/<?php echo $row['image']; ?>" width="80"><br><br>

<!-- NEW IMAGE -->
<label>Change Image</label>
<input type="file" name="image">

<br>

<button type="submit" name="update" class="btn">Update Student</button>

</form>

</div>
</div>

</body>
</html>