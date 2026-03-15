<?php
session_start();
include 'config.php';

// Only allow admin/boss
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    die("Access denied. Only admin can manage users.");
}

// Handle update
if(isset($_POST['update_user'])){
    $user_id = intval($_POST['user_id']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    if($username && $password){
        mysqli_query($conn, "UPDATE users SET username='$username', password='$password' WHERE id=$user_id");
        $success = "User updated successfully!";
    } else {
        $error = "Username and password cannot be empty!";
    }
}

// Fetch all users
$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Users - Queen's Meat Parlor</title>
<style>
body { font-family: Arial; background:#f5f5f5; padding:20px; }
h1 { color:#8B0000; }
table { width:100%; border-collapse: collapse; margin-top:20px; }
th, td { padding:10px; border:1px solid #ccc; text-align:center; }
th { background:#8B0000; color:white; }
input { padding:5px; width:90%; }
button { padding:5px 10px; background:#8B0000; color:white; border:none; cursor:pointer; }
.success { color:green; }
.error { color:red; }
</style>
</head>
<body>

<h1>Manage Users</h1>

<?php if(isset($success)) echo "<div class='success'>$success</div>"; ?>
<?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

<table>
<tr>
<th>ID</th>
<th>Username</th>
<th>Password</th>
<th>Role</th>
<th>Action</th>
</tr>

<?php while($user = mysqli_fetch_assoc($users)): ?>
<tr>
<form method="POST">
<td><?= $user['id'] ?></td>
<td><input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>"></td>
<td><input type="text" name="password" value="<?= htmlspecialchars($user['password']) ?>"></td>
<td><?= $user['role'] ?></td>
<td>
    <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
    <button type="submit" name="update_user">Update</button>
</td>
</form>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>