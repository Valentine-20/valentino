<?php
$conn = new mysqli("localhost", "root", "", "crm_pos");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST['save_stock'])){
    $id = intval($_POST['stock_id']);
    $opening = floatval($_POST['opening_stock']);
    $delivered = floatval($_POST['delivered']);
    $waste = floatval($_POST['waste']);
    $closing = floatval($_POST['closing_stock']);
    $price = floatval($_POST['price_per_kg']);

    $conn->query("UPDATE daily_stock SET 
        opening_stock=$opening,
        delivered=$delivered,
        waste=$waste,
        closing_stock=$closing,
        price_per_kg=$price
        WHERE id=$id
    ");

    header("Location: stock.php"); // go back to stock page
    exit;
}
?>