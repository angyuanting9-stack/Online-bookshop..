<?php
include "navbar.php";

$conn = mysqli_connect("localhost","root","","onlinebookshop");

$user_id = $_SESSION['user_id'] ?? null;

if(!$user_id){
    echo "Please login";
    exit;
}

// 🔥 关键修复：SUM + GROUP BY
$sql = "SELECT books_table.title, books_table.price,
SUM(cart_table.quantity) AS qty
FROM cart_table
JOIN books_table ON cart_table.book_id = books_table.book_id
WHERE cart_table.user_id='$user_id'
GROUP BY cart_table.book_id";

$result = mysqli_query($conn,$sql);

$total = 0;

echo "<h2>Checkout</h2>";

while($row = mysqli_fetch_assoc($result)){

    $qty = $row['qty'];
    $price = $row['price'];

    $subtotal = $price * $qty;
    $total += $subtotal;

    echo $row['title']."<br>";
    echo "Quantity: ".$qty."<br>";
    echo "Subtotal: RM".$subtotal."<br><br>";
}

echo "<h3>Total: RM".$total."</h3>";

echo "<a href='payment.php'>Proceed Payment</a>";
?>