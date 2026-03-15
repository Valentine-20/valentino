<?php
include 'config.php';

$meat_type = $_POST['meat_type'];
$delivered = $_POST['delivered'];
$today = date("Y-m-d");

/* Save delivery in meat_inventory */
mysqli_query($conn, "INSERT INTO meat_inventory (meat_type_id, delivered, delivery_date)
VALUES ('$meat_type','$delivered','$today')");

/* Check if stock record exists today */
$check = mysqli_query($conn,"
SELECT * FROM daily_stock 
WHERE meat_type_id='$meat_type' AND stock_date='$today'
");

if(mysqli_num_rows($check) > 0){

    $row = mysqli_fetch_assoc($check);

    $opening = $row['opening_stock'];

    /* Calculate sold today */
    $sold_query = mysqli_query($conn,"
    SELECT SUM(amount) as sold
    FROM sales
    WHERE meat_type_id='$meat_type'
    AND DATE(sale_date)='$today'
    ");

    $sold = mysqli_fetch_assoc($sold_query)['sold'];
    if(!$sold){ $sold = 0; }

    $closing = $opening + $delivered - $sold;

    mysqli_query($conn,"
    UPDATE daily_stock 
    SET closing_stock='$closing'
    WHERE meat_type_id='$meat_type'
    AND stock_date='$today'
    ");

}
else{

    /* get previous closing stock */
    $prev = mysqli_query($conn,"
    SELECT closing_stock FROM daily_stock
    WHERE meat_type_id='$meat_type'
    ORDER BY stock_date DESC
    LIMIT 1
    ");

    $prev_row = mysqli_fetch_assoc($prev);
    $opening = $prev_row ? $prev_row['closing_stock'] : 0;

    $closing = $opening + $delivered;

    mysqli_query($conn,"
    INSERT INTO daily_stock
    (meat_type_id, opening_stock, closing_stock, stock_date)
    VALUES ('$meat_type','$opening','$closing','$today')
    ");

}

echo "Delivery recorded successfully! <br><br>";
echo "<a href='stock.php'>Back to Stock</a>";
?>