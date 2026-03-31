<?php
session_start();

$conn = mysqli_connect("localhost","root","","onlinebookshop");

if(!$conn){
    die("Database connection failed");
}

$user_id = $_SESSION['user_id'] ?? null;
$method = $_POST['payment_method'] ?? '';

if(!$user_id){
    die("Please login first");
}

if(!$method){
    die("Payment method missing");
}

// ===== VALIDATION =====
if($method=="card"){
    if(empty($_POST['card_number']) || empty($_POST['expiry'])){
        die("Card details missing");
    }
}

if($method=="fpx"){
    if(empty($_POST['bank'])){
        die("Please select bank");
    }
}

if($method=="ewallet"){
    if(empty($_POST['ewallet'])){
        die("Please select e-wallet");
    }
}

// ===== GET CART + BOOK INFO =====
$sql = "SELECT cart_table.book_id, cart_table.quantity, 
               books_table.title, books_table.price
        FROM cart_table
        JOIN books_table 
        ON cart_table.book_id = books_table.book_id
        WHERE cart_table.user_id='$user_id'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)==0){
    die("Cart is empty");
}

$grand_total = 0;

echo "<h2>Payment Successful 🎉</h2>";

echo "<table border='1' cellpadding='10' cellspacing='0'>";
echo "<tr>
        <th>Book</th>
        <th>Quantity</th>
        <th>Price</th>
        <th>Total</th>
      </tr>";

// ===== LOOP + INSERT ORDER =====
while($row = mysqli_fetch_assoc($result)){

    $book_id = $row['book_id'];
    $qty = $row['quantity'];
    $price = $row['price'];
    $title = $row['title'];

    $total = $price * $qty;
    $grand_total += $total;

    // 🔥 关键 INSERT（你要的）
    mysqli_query($conn,"INSERT INTO orders_table 
    (user_id, book_id, quantity, total_price, payment_method, payment_status, order_date)
    VALUES 
    ('$user_id','$book_id','$qty','$total','$method','Paid', NOW())");

    echo "<tr>
            <td>$title</td>
            <td>$qty</td>
            <td>RM $price</td>
            <td>RM $total</td>
          </tr>";
}

// ===== CLEAR CART =====
mysqli_query($conn,"DELETE FROM cart_table WHERE user_id='$user_id'");

echo "</table>";

echo "<h3>Total Paid: RM $grand_total</h3>";

// 显示付款方式（更好看）
echo "<p>Payment Method: ".strtoupper($method)."</p>";

echo "<br><a href='order.php'>View My Orders</a>";
?>