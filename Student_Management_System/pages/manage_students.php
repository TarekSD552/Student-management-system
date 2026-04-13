<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../config/db.php");
session_start();

// login check
if (!isset($_SESSION['student'])) {
    header("Location: ../login.php");
    exit();
}

// search
$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $query = "SELECT * FROM students 
              WHERE name LIKE '%$search%' 
              OR email LIKE '%$search%' 
              OR department LIKE '%$search%'";
} else {
    $query = "SELECT * FROM students";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Students</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>🎓 DIU</h2>
    <a href="../dashboard.php">Dashboard</a>
    <a href="profile.php">Profile</a>
    <a href="manage_students.php">Manage Students</a>
    <a href="../logout.php">Logout</a>
</div>

<!-- Navbar -->
<div class="navbar">
    <h3>Manage Students</h3>
</div>

<!-- Content -->
<div class="content">

<div class="card">

<h2>All Students</h2>

<!-- 🔍 Search Box -->
<form method="GET">
    <input type="text" name="search" placeholder="Search student..." value="<?php echo $search; ?>">
    <button class="btn">Search</button>
    <a href="manage_students.php" class="btn">Reset</a>
</form>

<br>

<a href="add_student.php" class="btn">➕ Add Student</a><br><br>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Department</th>
    <th>Image</th> <!-- NEW -->
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['department']; ?></td>

    <!-- IMAGE SHOW -->
    <td>
        <?php if (!empty($row['image'])) { ?>
            <img src="../uploads/<?php echo $row['image']; ?>" width="50">
        <?php } else { ?>
            No Image
        <?php } ?>
    </td>

    <td>
        <a href="edit_student.php?id=<?php echo $row['id']; ?>" class="btn">✏ Edit</a>

        <a href="delete_student.php?id=<?php echo $row['id']; ?>" 
        onclick="return confirm('Are you sure to delete this student?')" 
        class="btn">🗑 Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</div>

</div>

</body>
</html>