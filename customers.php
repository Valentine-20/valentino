<?php
include 'config.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Queen's Meat Parlor - Customers</title>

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

a{
text-decoration:none;
background:#8B0000;
color:white;
padding:6px 12px;
border-radius:4px;
}

a:hover{
background:#a80000;
}

</style>

</head>

<body>

<div class="header">
    <h2>👑 Queen's Meat Parlor Butchery - Customers</h2>
</div>

<div class="container">

<table>


<?php
include 'config.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Queen's Meat Parlor - Customers</title>
<style>
/* your existing styles here */
</style>
</head>
<body>



<div class="container">

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Total Points</th>
<th>View Purchases</th>
</tr>

<?php
// Fetch all customers
$customers = mysqli_query($conn, "SELECT * FROM customers ORDER BY id DESC");
while($row = mysqli_fetch_assoc($customers)) {

    // Calculate total points dynamically
    $customer_id = $row['id'];
    $points_query = mysqli_query($conn, "SELECT SUM(points_earned) as total_points FROM sales WHERE customer_id='$customer_id'");
    $points_result = mysqli_fetch_assoc($points_query);
    $total_points = $points_result['total_points'] ?? 0; // If NULL, set 0
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $total_points; ?></td>
<td>
<a href="customer_history.php?id=<?php echo $row['id']; ?>">
View Purchases
</a>
</td>
</tr>

<?php } ?>

</table>

</div>
</body>
</html>