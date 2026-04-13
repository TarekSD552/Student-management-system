<?php
include("../config/db.php");
session_start();

// login check
if (!isset($_SESSION['student'])) {
    header("Location: ../login.php");
    exit();
}

// id check
if (!isset($_GET['id'])) {
    header("Location: manage_students.php");
    exit();
}

$id = $_GET['id'];

// delete query
$query = "DELETE FROM students WHERE id=$id";

if (mysqli_query($conn, $query)) {
    header("Location: manage_students.php");
    exit();
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
?>