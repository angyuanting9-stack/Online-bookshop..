<?php

include "navbar.php";

$conn = mysqli_connect("localhost","root","","onlinebookshop");

$user_id = $_SESSION['user_id'];

$sql = "SELECT books_table.title,
SUM(orders_table.quantity) AS total_qty,
SUM(orders_table.total_price) AS total_price,
MAX(orders_table.order_date) AS order_date,
MAX(orders_table.payment_method) AS payment_method,
MAX(orders_table.payment_status) AS payment_status
FROM orders_table
JOIN books_table 
ON orders_table.book_id = books_table.book_id
WHERE orders_table.user_id='$user_id'
GROUP BY orders_table.book_id";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Orders</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2>📦 My Orders</h2>

<div class="order-container">

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<div class="order-card">

<h3><?php echo $row['title']; ?></h3>

<div class="order-info">📦 Quantity: <?php echo $row['total_qty']; ?></div>
<div class="order-info">💰 Total: RM<?php echo $row['total_price']; ?></div>
<div class="order-info">📅 Date: <?php echo $row['order_date']; ?></div>
<div class="order-info">💳 Payment: <?php echo ucfirst($row['payment_method']); ?></div>

<?php
$status = strtolower($row['payment_status']);
?>

<div class="status <?php echo $status; ?>">
    <?php echo $row['payment_status']; ?>
</div>

</div>

<?php } ?>

</div>

</body>
</html>