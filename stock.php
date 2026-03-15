<?php
session_start();
$conn = new mysqli("localhost", "root", "", "crm_pos");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$today = date("Y-m-d");
$user_role = $_SESSION['role'] ?? 'employee';

# =========================
# AUTOMATIC NEW DAY STOCK CREATION
# =========================
$last_stock = mysqli_query($conn, "SELECT MAX(DATE(stock_date)) AS last_date FROM daily_stock");
$last_row = mysqli_fetch_assoc($last_stock);
$last_date = $last_row['last_date'] ?? null;

if($last_date != $today){
    $meats = mysqli_query($conn, "SELECT * FROM meat_types");
    while($m = mysqli_fetch_assoc($meats)){
        $meat_id = $m['id'];

        $prev_stock = mysqli_query($conn, "
            SELECT closing_stock 
            FROM daily_stock 
            WHERE meat_type_id=$meat_id 
            ORDER BY stock_date DESC 
            LIMIT 1
        ");

        $prev_row = mysqli_fetch_assoc($prev_stock);
        $opening = floatval($prev_row['closing_stock'] ?? 0);

        $conn->query("
        INSERT INTO daily_stock 
        (stock_date, meat_type_id, opening_stock, delivered, waste, sold_cash, sold_mpesa, closing_stock, price_per_kg) 
        VALUES 
        ('$today', $meat_id, $opening, 0, 0, 0, 0, $opening, 0)
        ");
    }
}

# =========================
# INLINE STOCK UPDATE HANDLER
# =========================
if(isset($_POST['save_stock'])){

    $id = intval($_POST['stock_id']);
    $opening = floatval($_POST['opening_stock']);
    $delivered = floatval($_POST['delivered']);
    $waste = floatval($_POST['waste']);
    $sold = floatval($_POST['sold']);
    $price = floatval($_POST['price_per_kg']);

    # AUTO CALCULATE CLOSING STOCK
    $closing = $opening + $delivered - $waste - $sold;

    $conn->query("
        UPDATE daily_stock SET 
        opening_stock=$opening,
        delivered=$delivered,
        waste=$waste,
        sold_cash=$sold,
        sold_mpesa=0,
        closing_stock=$closing,
        price_per_kg=$price
        WHERE id=$id
    ");

    header("Location: stock.php");
    exit;
}

# =========================
# SAVE DAILY EXPENSES
# =========================
if (isset($_POST['save_expenses'])) {

    $notes = $_POST['expense_note'] ?? [];
    $amounts = $_POST['expense_amount'] ?? [];

    mysqli_query($conn, "DELETE FROM daily_expenses WHERE expense_date='$today'");

    for ($i = 0; $i < count($notes); $i++) {

        $note = mysqli_real_escape_string($conn, trim($notes[$i]));
        $amount = floatval($amounts[$i]);

        if ($note != "" && $amount > 0) {

            mysqli_query($conn, "
                INSERT INTO daily_expenses (expense_note, expense_amount, expense_date)
                VALUES ('$note', '$amount', '$today')
            ");
        }
    }
}

# =========================
# FETCH MEAT TYPES
# =========================
$meat_types = [];
$meat_query = mysqli_query($conn, "SELECT * FROM meat_types ORDER BY name ASC");
while ($m = mysqli_fetch_assoc($meat_query)) {
    $meat_types[$m['id']] = $m['name'];
}

# =========================
# GET LATEST DATE
# =========================
$latest_stock_date = mysqli_query($conn, "SELECT MAX(stock_date) AS last_date FROM daily_stock");
$latest_row = mysqli_fetch_assoc($latest_stock_date);
$latest_date = $latest_row['last_date'] ?? $today;

# =========================
# FETCH ALL STOCK HISTORY
# =========================
$stock_query = mysqli_query($conn, "
SELECT * FROM daily_stock
ORDER BY stock_date DESC, id ASC
");

# =========================
# FETCH DAILY EXPENSES
# =========================
$expense_query = mysqli_query($conn, "
SELECT * FROM daily_expenses
WHERE expense_date='$latest_date'
");

$expenses = [];
$total_expenses = 0;

while ($e = mysqli_fetch_assoc($expense_query)) {
    $expenses[] = $e;
    $total_expenses += floatval($e['expense_amount']);
}

# =========================
# CALCULATE TOTAL SALES
# =========================
$total_sales = 0;
$stock_for_total = mysqli_query($conn, "
SELECT * FROM daily_stock
WHERE DATE(stock_date)='$latest_date'
");

while($row = mysqli_fetch_assoc($stock_for_total)){
    $sold = floatval($row['sold_cash']);
    $price = floatval($row['price_per_kg']);
    $total_sales += $sold * $price;
}

$net_money = $total_sales - $total_expenses;

?>

<!DOCTYPE html>
<html>
<head>
<title>Queen's Meat Parlor - Stock</title>
<style>
body { font-family: Arial; background: #f5f5f5; margin:0; padding:0; }
.container { width: 95%; margin: auto; padding: 20px; }
h1 { background: #8B0000; color: white; padding: 15px; margin:0; margin-bottom: 25px;}
table { width: 100%; border-collapse: collapse; background: white; margin-top: 15px; }
th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
th { background: #8B0000; color: white; }
input { width: 80px; padding: 5px; text-align: center; }
button { padding: 5px 10px; border: none; background: #8B0000; color: white; cursor: pointer; margin: 0 5px; }
.expense-box { background:white; padding:20px; margin-top:20px; }
.total-box { background:#222; color:white; padding:20px; margin-top:20px; font-size:20px; }
a { text-decoration: none; }
.btn-group { display: flex; justify-content: center; gap:10px; }
.download-btn { margin-bottom: 25px; display: inline-block; }
</style>
</head>
<body>
<div class="container">
<h1>👑 Queen's Meat Parlor</h1>
<div class="download-btn">
<a href="report_csv.php"><button>DOWNLOAD REPORTS</button></a>
</div>

<table>
<tr>
<th>Date</th>
<th>Meat</th>
<th>Opening Stock (kg)</th>
<th>Delivered (kg)</th>
<th>Waste (kg)</th>
<th>Available (kg)</th>
<th>Sold (kg)</th>
<th>Closing Stock (kg)</th>
<th>Price/kg (KES)</th>
<th>Money Earned (KES)</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($stock_query)):

$is_today = (date("Y-m-d", strtotime($row['stock_date'])) == $today);

$opening = floatval($row['opening_stock']);
$delivered = floatval($row['delivered']);
$waste = floatval($row['waste']);
$sold = floatval($row['sold_cash']);
$price = floatval($row['price_per_kg']);

$available = $opening + $delivered - $waste;
$closing = $opening + $delivered - $waste - $sold;
$money_earned = $sold * $price;

?>
<tr>
<form method="POST">
<td><?= date("d M Y", strtotime($row['stock_date'])) ?></td>
<td><?= $meat_types[$row['meat_type_id']] ?? '' ?></td>
<td><input type="number" name="opening_stock" value="<?= $opening ?>" step="0.01" <?= (!$is_today && $user_role != 'admin' && $user_role != 'boss') ? 'readonly' : '' ?>></td>
<td><input type="number" name="delivered" value="<?= $delivered ?>" step="0.01" <?= (!$is_today && $user_role != 'admin' && $user_role != 'boss') ? 'readonly' : '' ?>></td>
<td><input type="number" name="waste" value="<?= $waste ?>" step="0.01" <?= (!$is_today && $user_role != 'admin' && $user_role != 'boss') ? 'readonly' : '' ?>></td>
<td><?= $available ?></td>
<td><input type="number" name="sold" value="<?= $sold ?>" step="0.01" <?= (!$is_today && $user_role != 'admin' && $user_role != 'boss') ? 'readonly' : '' ?>></td>
<td><?= $closing ?></td>
<td><input type="number" name="price_per_kg" value="<?= $price ?>" step="0.01" <?= (!$is_today && $user_role != 'admin' && $user_role != 'boss') ? 'readonly' : '' ?>></td>
<td><?= number_format($money_earned,2) ?></td>
<td class="btn-group">
<input type="hidden" name="stock_id" value="<?= $row['id'] ?>">

<?php if($is_today): ?>
    <button type="submit" name="save_stock">Update</button>
    <?php if($user_role == 'admin' || $user_role == 'boss'): ?>
        <a href="delete_stock.php?id=<?= intval($row['id']) ?>">
            <button type="button">Delete</button>
        </a>
    <?php endif; ?>
<?php else: ?>
    <?php if($user_role == 'admin' || $user_role == 'boss'): ?>
        🔒 Locked
        <a href="delete_stock.php?id=<?= intval($row['id']) ?>">
            <button type="button" style="background:red; color:white; padding:5px 10px;">Delete</button>
        </a>
    <?php else: ?>
        🔒 Locked
    <?php endif; ?>
<?php endif; ?>

</td>
</form>
</tr>
<?php endwhile; ?>
</table>

<div class="expense-box">
<h3>Daily Expenses (Today Only)</h3>
<form method="POST">
<table>
<tr>
<th>Expense Note</th>
<th>Amount (KES)</th>
</tr>

<?php foreach($expenses as $e): ?>
<tr>
<td><input type="text" name="expense_note[]" value="<?= htmlspecialchars($e['expense_note']) ?>"></td>
<td><input type="number" name="expense_amount[]" value="<?= $e['expense_amount'] ?>" step="0.01"></td>
</tr>
<?php endforeach; ?>

<?php for($i=0; $i<3; $i++): ?>
<tr>
<td><input type="text" name="expense_note[]" value=""></td>
<td><input type="number" name="expense_amount[]" value="" step="0.01"></td>
</tr>
<?php endfor; ?>

</table>
<br>
<button type="submit" name="save_expenses">Save Daily Expenses</button>
</form>
</div>

<div class="total-box">
TOTAL MEAT SALES: KES <?= number_format($total_sales) ?><br><br>
TOTAL EXPENSES: KES <?= number_format($total_expenses) ?><br><br>
NET MONEY: KES <?= number_format($net_money) ?>
</div>
</div>
</body>
</html>