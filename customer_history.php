<?php
include 'config.php';

if(!isset($_GET['id'])){
    echo "No customer selected!";
    exit;
}

$customer_id = $_GET['id'];

// Get customer info
$customer_query = mysqli_query($conn, "SELECT * FROM customers WHERE id='$customer_id'");
$customer = mysqli_fetch_assoc($customer_query);

// Get purchases with points earned
$purchases_query = mysqli_query($conn, "
    SELECT sales.id, meat_types.name AS meat_name, sales.amount, sales.total_price, sales.points_earned, sales.sale_date
    FROM sales
    JOIN meat_types ON sales.meat_type_id = meat_types.id
    WHERE sales.customer_id='$customer_id'
    ORDER BY sales.sale_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $customer['name']; ?> - Purchase History</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
margin:0;
}

.header{
background:#8B0000;
color:white;
padding:15px;
text-align:center;
}

.container{
width:80%;
margin:auto;
margin-top:30px;
}

table{
width:100%;
border-collapse:collapse;
background:white;
box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

th{
background:#8B0000;
color:white;
padding:12px;
}

td{
padding:10px;
text-align:center;
border-bottom:1px solid #ddd;
}

tr:hover{
background:#f1f1f1;
}

.back-btn{
text-decoration:none;
background:#8B0000;
color:white;
padding:10px 20px;
border-radius:5px;
display:inline-block;
margin-top:20px;
}

.back-btn:hover{
background:#a80000;
}

</style>

</head>

<body>

<div class="header">
    <img src="logo.png" class="logo">
    <h2>👑 Queen's Meat Parlor Butchery</h2>
</div>

<div class="container">

<h3><?php echo $customer['name']; ?> - Purchase History</h3>

<table>
<tr>
<th>Sale ID</th>
<th>Meat</th>
<th>Amount (KES)</th>
<th>Total Price</th>
<th>Points Earned</th>
<th>Date</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($purchases_query)) {
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['meat_name']; ?></td>
<td><?php echo $row['amount']; ?></td>
<td><?php echo number_format($row['total_price'], 2); ?></td>
<td><?php echo $row['points_earned']; ?></td>
<td><?php echo date('d M Y H:i:s', strtotime($row['sale_date'])); ?></td>
</tr>
<?php } ?>

</table>

<a class="back-btn" href="customers.php">Back to Customers</a>

</div>

</body>
</html>