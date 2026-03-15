<?php
// Show all PHP errors (debugging only)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'config.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header('Location: index.php');
    exit;
}

// ================================
// Total Sales Today
// ================================
$total_sales = 0;
$sold_data = [];

$sold_qty_query = mysqli_query($conn, "
    SELECT ds.meat_type_id, (ds.sold_cash + ds.sold_mpesa) as sold_qty, ds.price_per_kg
    FROM daily_stock ds
    WHERE DATE(ds.stock_date) = CURDATE()
");

if($sold_qty_query){
    while($row = mysqli_fetch_assoc($sold_qty_query)){
        $money = $row['sold_qty'] * $row['price_per_kg'];
        $total_sales += $money;
        $sold_data[$row['meat_type_id']] = $row['sold_qty'];
    }
}

// ================================
// Total Customers
// ================================
$total_customers = 0;
$total_customers_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM customers");
if($total_customers_query){
    $total_customers = mysqli_fetch_assoc($total_customers_query)['total'] ?? 0;
}

// ================================
// Best-Selling Meat Today
// ================================
$best_selling_name = 'N/A';
if(!empty($sold_data)){
    $max_sold_qty = max($sold_data);
    $max_sold_ids = array_keys($sold_data, $max_sold_qty);
    $max_sold_id = $max_sold_ids[0];
    
    $meat_query = mysqli_query($conn, "SELECT name FROM meat_types WHERE id='$max_sold_id'");
    if($meat_query){
        $best_selling_name = mysqli_fetch_assoc($meat_query)['name'] ?? 'N/A';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>👑 Queen's Meat Parlor - Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body{
            font-family: Arial;
            background:#f4f6f9;
            margin:0;
        }
        .header{
            background:#8B0000;
            color:white;
            padding:15px;
            text-align:center;
            position: relative;
        }
        .container{
            width:90%;
            max-width:1200px;
            margin:auto;
            margin-top:30px;
        }
        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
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
            display:flex;
            flex-wrap:wrap;
            gap:10px;
        }
        .quick-actions a{
            text-decoration:none;
            background:#8B0000;
            color:white;
            padding:10px 20px;
            border-radius:6px;
            display:inline-block;
            transition:0.3s;
            flex:1;
            text-align:center;
            min-width:120px;
        }
        .quick-actions a:hover{
            background:#a80000;
        }
        .settings-icon{
            position:absolute;
            top:15px;
            right:15px;
            font-size:28px;
            color:white;
            cursor:pointer;
            text-decoration:none;
        }
        .settings-icon:hover{
            color:#ccc;
        }
        @media(max-width:600px){
            .cards{
                grid-template-columns:1fr;
            }
        }
    </style>
</head>
<body>

<div class="header">
    <h1>👑 Queen's Meat Parlor - Dashboard</h1>

    <?php if(isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin','boss'])): ?>
        <a href="manage_users.php" class="settings-icon" title="Settings ⚙️">⚙️</a>
    <?php endif; ?>
</div>

<div class="container">

    <div class="cards">
        <div class="card">
            <h3>Total Sales Today</h3>
            <p>KES <?php echo number_format($total_sales, 2); ?></p>
        </div>
        <div class="card">
            <h3>Total Customers</h3>
            <p><?php echo $total_customers; ?></p>
        </div>
        <div class="card">
            <h3>Best-Selling Meat</h3>
            <p><?php echo htmlspecialchars($best_selling_name); ?></p>
        </div>
    </div>

    <div class="quick-actions">
        <a href="sales.php">Add Sale</a>
        <a href="customers.php">View Customers</a>
        <a href="stock.php">Stock Management</a>
        <a href="logout.php">Logout</a>
    </div>

</div>

</body>
</html>