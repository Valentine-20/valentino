<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header('Location: login.php');
    exit;
}

include 'config.php';

// Fetch stock data (price comes from daily_stock, not meat_types)
$query = "
    SELECT ds.stock_date, mt.name AS meat_name, ds.opening_stock, ds.delivered, 
           ds.sold_cash, ds.sold_mpesa, ds.closing_stock, ds.price_per_kg
    FROM daily_stock ds
    JOIN meat_types mt ON ds.meat_type_id = mt.id
    ORDER BY ds.stock_date ASC
";
$result = mysqli_query($conn, $query);

// Output headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="stock_report.csv"');

$output = fopen('php://output', 'w');

// Column headers
fputcsv($output, [
    'Date','Meat','Opening Stock','Delivered','Sold Cash','Sold Mpesa',
    'Closing Stock','Price per kg','Remaining Value','Money Earned'
]);

// Data rows
while($row = mysqli_fetch_assoc($result)) {
    $remaining_value = $row['closing_stock'] * $row['price_per_kg'];
    $money_earned = ($row['sold_cash'] + $row['sold_mpesa']) * $row['price_per_kg'];
    fputcsv($output, [
        $row['stock_date'],
        $row['meat_name'],
        $row['opening_stock'],
        $row['delivered'],
        $row['sold_cash'],
        $row['sold_mpesa'],
        $row['closing_stock'],
        $row['price_per_kg'],
        $remaining_value,
        $money_earned
    ]);
}

fclose($output);
exit;