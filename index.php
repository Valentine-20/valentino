<?php

// Enable full PHP error reporting to debug HTTP 500
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
include 'config.php';

// =======================
// CHECK DATABASE CONNECTION
// =======================
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// =======================
// LOGIN PROCESS
// =======================
if(isset($_POST['login'])){

    // ESCAPE INPUTS TO AVOID SQL ERRORS
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn,"SELECT * FROM users WHERE username='$username' AND password='$password'");

    if(mysqli_num_rows($query) > 0){

        $user = mysqli_fetch_assoc($query);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];  // <-- store role in session

        header("Location: dashboard.php");
        exit;

    } else {
        $error = "Invalid login details";
    }

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Queen's Meat Parlor Login</title>

<style>

body{
    font-family:Arial;
    background:linear-gradient(to right,#8B0000,#d32f2f);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    margin:0;
}

.login-box{
    background:white;
    padding:40px;
    border-radius:10px;
    width:350px;
    box-shadow:0 5px 20px rgba(0,0,0,0.2);
    text-align:center;
}

.login-box h2{
    margin-bottom:10px;
}

.logo{
    font-size:28px;
    font-weight:bold;
    color:#8B0000;
    margin-bottom:20px;
}

input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border-radius:6px;
    border:1px solid #ccc;
}

button{
    width:100%;
    padding:12px;
    background:#8B0000;
    color:white;
    border:none;
    border-radius:6px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#a80000;
}

.error{
    color:red;
    margin-bottom:10px;
}

</style>

</head>

<body>

<div class="login-box">

    <div class="logo">👑 Queen's Meat Parlor</div>

    <h2>Login</h2>

    <?php if(isset($error)){ ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST">

        <input type="text" name="username" placeholder="Username" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" name="login">Login</button>

    </form>

</div>

</body>
</html>