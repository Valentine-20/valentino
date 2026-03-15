<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header('Location: login.php');
    exit;
}
include 'config.php';

// Fetch meat types
$meat_query = mysqli_query($conn, "SELECT * FROM meat_types");

// Fetch customers for dropdown
$customers_query = mysqli_query($conn, "SELECT * FROM customers ORDER BY name ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>👑 Queen's Meat Parlor - New Sale</title>
<style>
body{font-family:Arial;background:#f4f6f9;margin:0;}
.header{background:#8B0000;color:white;padding:15px;text-align:center;}
.container{width:70%;margin:auto;margin-top:30px;}
.form-box{background:white;padding:25px;border-radius:10px;box-shadow:0 3px 10px rgba(0,0,0,0.1);}
label{font-weight:bold;}
select,input[type=text]{width:100%;padding:10px;margin-top:5px;margin-bottom:15px;border-radius:6px;border:1px solid #ccc;}
.amount-box{display:grid;grid-template-columns:repeat(5,1fr);gap:10px;margin-bottom:20px;}
.amount-box label{background:#ffd54f;padding:10px;border-radius:6px;cursor:pointer;text-align:center;font-weight:bold;}
.amount-box label:hover{background:#ffb300;}
.total-box{font-size:20px;margin-bottom:10px;}
.points{color:green;font-weight:bold;margin-bottom:20px;}
button{background:#8B0000;color:white;padding:12px 25px;border:none;border-radius:6px;cursor:pointer;font-size:16px;}
button:hover{background:#a80000;}
</style>
</head>
<body>

<div class="header">
<h2>👑 Queen's Meat Parlor - New Sale</h2>
</div>

<div class="container">
<div class="form-box">

<form action="save_sale.php" method="POST">

Customer: <br>
<select name="existing_customer" id="existing_customer" onchange="checkCustomer()">
<option value="">-- Select Existing Customer --</option>
<?php while($row = mysqli_fetch_assoc($customers_query)) { ?>
<option value="<?= $row['id']; ?>"><?= $row['name']; ?></option>
<?php } ?>
</select>

Or Enter New Customer Name: <br>
<input type="text" name="customer_name" id="customer_name">

Meat Type: <br>
<select name="meat_type" id="meat_type" onchange="updatePrice()">
<?php
mysqli_data_seek($meat_query, 0);
while($row = mysqli_fetch_assoc($meat_query)) { ?>
<option value="<?= $row['id']; ?>" data-price="<?= $row['price_per_kg'] ?? 0; ?>"><?= $row['name']; ?></option>
<?php } ?>
</select>

Amount (KES): <br>
<div class="amount-box">
<?php for($i=100; $i<=1500; $i+=100){ ?>
<label>
<input type="radio" name="amount" value="<?= $i; ?>" onchange="updatePrice()"> <?= $i; ?>
</label>
<?php } ?>
</div>

Total Price: <br>
<input type="text" name="total_price" id="total_price" readonly>

<div class="points">
Points Earned: <span id="points">0</span>
</div>

<button type="submit">Save Sale</button>

</form>
</div>
</div>

<script>
function updatePrice() {
    var meatSelect = document.getElementById('meat_type');
    // Keep price_per_kg in case you want to use it later
    var price_per_kg = parseFloat(meatSelect.options[meatSelect.selectedIndex].getAttribute('data-price')) || 0;

    var amounts = document.getElementsByName('amount');
    var amountValue = 0;
    for(var i=0;i<amounts.length;i++){
        if(amounts[i].checked){
            amountValue = parseFloat(amounts[i].value);
            break;
        }
    }

    // Total price is the amount selected (not multiplied by meat price)
    document.getElementById('total_price').value = amountValue.toFixed(2);

    // Points = 1 per 100 KES
    var points = Math.floor(amountValue / 100);
    document.getElementById('points').innerText = points;
}

// Disable new customer input if existing customer selected
function checkCustomer(){
    var select = document.getElementById('existing_customer');
    var input = document.getElementById('customer_name');
    input.disabled = select.value != "";
}

// Run updatePrice on page load to show 0 points
window.onload = function(){
    updatePrice();
};
</script>
</body>
</html>