<?php
include 'config.php';

// Determine customer
if(!empty($_POST['existing_customer'])){
    // Existing customer selected
    $customer_id = $_POST['existing_customer'];
} else if(!empty($_POST['customer_name'])) {
    // Add new customer
    $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    mysqli_query($conn, "INSERT INTO customers (name, total_points) VALUES ('$customer_name', 0)");
    $customer_id = mysqli_insert_id($conn);
} else {
    echo "No customer selected!";
    exit;
}

// Get sale info
$meat_type_id = $_POST['meat_type'];
$amount = $_POST['amount'];
$total_price = $_POST['total_price'];

// Calculate points (1 point per 100 KES)
$points_earned = $total_price / 100;

// Save sale
mysqli_query($conn, "
    INSERT INTO sales (customer_id, meat_type_id, amount, total_price, points_earned, sale_date)
    VALUES ('$customer_id','$meat_type_id','$amount','$total_price','$points_earned', NOW())
");

// Update total points in customers table
mysqli_query($conn, "
    UPDATE customers 
    SET total_points = total_points + $points_earned 
    WHERE id = '$customer_id'
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Queen's Meat Parlor - Sale Saved</title>

<style>
body{
font-family:Arial;
background:#f4f6f9;
margin:0;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}
.box{
background:white;
padding:40px;
border-radius:10px;
box-shadow:0 5px 20px rgba(0,0,0,0.1);
text-align:center;
width:400px;
}
.logo{
font-size:26px;
font-weight:bold;
color:#8B0000;
margin-bottom:15px;
}
.success{
color:green;
font-size:18px;
margin-bottom:20px;
}
.buttons a{
text-decoration:none;
background:#8B0000;
color:white;
padding:10px 20px;
border-radius:6px;
margin:5px;
display:inline-block;
}
.buttons a:hover{
background:#a80000;
}
</style>

</head>
<body>

<div class="box">

<div class="logo">👑 Queen's Meat Parlor</div>

<div class="success">
Sale saved successfully! Points Earned: <?php echo $points_earned; ?>
</div>

<div class="buttons">
<a href="sales.php">Add Another Sale</a>
<a href="customers.php">View Customers</a>
</div>

</div>

</body>
</html>