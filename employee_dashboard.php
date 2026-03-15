<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header('Location: login.php');
    exit;
}

include 'config.php';

// Fetch total sales today (for info only)
$sales_today_query = mysqli_query($conn, "SELECT SUM(total_price) as total FROM sales WHERE DATE(sale_date) = CURDATE()");
$sales_today = mysqli_fetch_assoc($sales_today_query)['total'];

// Fetch total customers
$total_customers_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM customers");
$total_customers = mysqli_fetch_assoc($total_customers_query)['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>👑 Queen's Meat Parlor - Employee Dashboard</title>
    <style>
        body{
            font-family: Arial;
            background:#f4f6f9;
            margin:0;
        }
        .header{
            display:flex;
            align-items:center;
            gap:15px;
            background:#8B0000;
            color:white;
            padding:15px;
        }
        .header h1{
            font-size:22px;
            margin:0;
        }
        .container{
            width:90%;
            margin:auto;
            margin-top:30px;
        }
        .cards{
            display:grid;
            grid-template-columns:repeat(2,1fr);
            gap:20px;
            margin-bottom:20px;
        }
        .card{
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 3px 10px rgba(0,0,0,0.1);
            text-align:center;
        }
        .card h3{
            margin:10px 0;
            color:#8B0000;
        }
        .quick-actions{
            margin-top:30px;
        }
        .quick-actions a{
            text-decoration:none;
            background:#8B0000;
            color:white;
            padding:10px 20px;
            border-radius:6px;
            margin-right:10px;
            display:inline-block;
        }
        .quick-actions a:hover{
            background:#a80000;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>👑 Queen's Meat Parlor - Employee Dashboard</h1>
</div>

<div class="container">

    <div class="cards">
        <div class="card">
            <h3>Total Sales Today</h3>
            <p>KES <?php echo $sales_today ? $sales_today : 0; ?></p>
        </div>
        <div class="card">
            <h3>Total Customers</h3>
            <p><?php echo $total_customers; ?></p>
        </div>
    </div>

    <div class="quick-actions">
        <a href="sales.php">Add Sale</a>
        <a href="customers.php">View Customers</a>
        <a href="logout.php">Logout</a>
    </div>

</div>

</body>
</html>