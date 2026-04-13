<?php
session_start();
include("config/db.php");

$error = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM students WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['student'] = $email;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Premium Login</title>

<style>

/* BODY */
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #1e3a8a, #7c3aed);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* MAIN CONTAINER */
.container {
    width: 950px;
    height: 520px;
    display: flex;
    border-radius: 30px;
    overflow: hidden;
    box-shadow: 0 30px 80px rgba(0,0,0,0.5);
}

/* LEFT SIDE */
.left {
    width: 50%;
    background: linear-gradient(135deg, #4f46e5, #06b6d4);
    position: relative;
    padding: 40px;
    color: white;
}

.left h2 {
    font-size: 22px;
    line-height: 1.6;
    margin-top: 40px;
}

/* ===== 3D BOOK STACK ===== */
.book {
    position: absolute;
    width: 160px;
    height: 200px;
    border-radius: 12px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.4);
    transform: rotate(-12deg);
    transition: 0.3s;
}

/* Book layers */
.book1 {
    background: linear-gradient(135deg, #f59e0b, #f97316);
    bottom: 60px;
    left: 40px;
    z-index: 1;
}
.book2 {
    background: linear-gradient(135deg, #22c55e, #06b6d4);
    bottom: 80px;
    left: 80px;
    z-index: 2;
}
.book3 {
    background: linear-gradient(135deg, #ec4899, #8b5cf6);
    bottom: 100px;
    left: 120px;
    z-index: 3;
}

/* Book pages effect */
.book::before {
    content: "";
    position: absolute;
    width: 100%;
    height: 100%;
    border-left: 6px solid rgba(255,255,255,0.6);
}

/* Hover animation */
.book:hover {
    transform: rotate(-12deg) scale(1.08);
}

/* RIGHT SIDE (PREMIUM DARK) */
.right {
    width: 50%;
    background: linear-gradient(135deg, #0f172a, #1e293b);
    padding: 50px;
    border-top-left-radius: 80px;
    border-bottom-left-radius: 80px;
    color: white;
    position: relative;
}

/* Glow background */
.right::before {
    content: "";
    position: absolute;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(59,130,246,0.4), transparent);
    top: -50px;
    right: -50px;
    border-radius: 50%;
}

/* TITLE */
.right h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #38bdf8;
}

/* INPUT */
input {
    width: 100%;
    padding: 12px;
    margin: 12px 0;
    border-radius: 8px;
    border: 1px solid #334155;
    background: rgba(255,255,255,0.05);
    color: white;
    transition: 0.3s;
}

/* INPUT FOCUS */
input:focus {
    border-color: #38bdf8;
    box-shadow: 0 0 10px #38bdf8;
    outline: none;
}

/* BUTTON */
button {
    width: 100%;
    padding: 12px;
    background: linear-gradient(90deg, #38bdf8, #06b6d4);
    color: black;
    border: none;
    border-radius: 10px;
    margin-top: 15px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

/* BUTTON HOVER */
button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 15px #38bdf8;
}

/* ERROR */
.error {
    color: #f87171;
    text-align: center;
}

/* FOOT TEXT */
.footer {
    text-align: center;
    margin-top: 10px;
    color: #94a3b8;
}

</style>

</head>
<body>

<div class="container">

    <!-- LEFT -->
    <div class="left">
        <h2>
            🎓 Student Management System<br>
            Smart & Secure Login Panel
        </h2>

        <div class="book book1"></div>
        <div class="book book2"></div>
        <div class="book book3"></div>
    </div>

    <!-- RIGHT -->
    <div class="right">
        <h2>Sign In</h2>

        <?php if($error != "") { ?>
            <div class="error"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Enter Email" required>
            <input type="password" name="password" placeholder="Enter Password" required>

            <button type="submit" name="login">Login</button>
        </form>

        <div class="footer">Created by Tarek</div>
    </div>

</div>

</body>
</html>