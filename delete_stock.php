<?php
session_start();
include 'config.php';

// Only admin/boss can delete
$user_role = $_SESSION['role'] ?? 'employee';
if($user_role != 'admin' && $user_role != 'boss'){
    die("Unauthorized");
}

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $conn->query("DELETE FROM daily_stock WHERE id=$id");
}

header("Location: stock.php");
exit;
?>