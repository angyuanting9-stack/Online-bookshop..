<?php
include "navbar.php";

$conn = mysqli_connect("localhost","root","","onlinebookshop");
if(!$conn){ echo "Database connection failed"; exit; }

$user_id = $_SESSION['user_id'] ?? null;
if(!$user_id){
    echo "<script>alert('Please login first');window.location='login.php';</script>";
    exit;
}

// ===== REMOVE ITEM =====
if(isset($_GET['remove'])){
    $cart_id = $_GET['remove'];

    // 先拿資料加回庫存
    $res = mysqli_query($conn,"SELECT * FROM cart_table WHERE cart_id='$cart_id'");
    $row = mysqli_fetch_assoc($res);
    mysqli_query($conn,"UPDATE books_table 
        SET quantity = quantity + ".$row['quantity']." 
        WHERE book_id=".$row['book_id']);

    // 刪除
    mysqli_query($conn,"DELETE FROM cart_table WHERE cart_id='$cart_id'");
    header("Location: cart.php");
    exit;
}

// ===== INCREASE QUANTITY =====
if(isset($_GET['add'])){
    $cart_id = $_GET['add'];

    // 查询 cart 和书籍库存
    $res = mysqli_query($conn,"SELECT cart_table.quantity AS cart_qty, books_table.quantity AS book_qty, books_table.book_id 
        FROM cart_table 
        JOIN books_table ON cart_table.book_id = books_table.book_id 
        WHERE cart_table.cart_id='$cart_id'");
    $row = mysqli_fetch_assoc($res);

    if($row['book_qty'] > 0){ // 确保库存 >0
        mysqli_query($conn,"UPDATE cart_table SET quantity = quantity + 1 WHERE cart_id='$cart_id'");
        mysqli_query($conn,"UPDATE books_table SET quantity = quantity - 1 WHERE book_id=".$row['book_id']);
    }

    header("Location: cart.php");
    exit;
}

// ===== DECREASE QUANTITY =====
if(isset($_GET['minus'])){
    $cart_id = $_GET['minus'];

    $res = mysqli_query($conn,"SELECT * FROM cart_table WHERE cart_id='$cart_id'");
    $row = mysqli_fetch_assoc($res);

    if($row['quantity'] > 1){
        mysqli_query($conn,"UPDATE cart_table SET quantity = quantity - 1 WHERE cart_id='$cart_id'");
        mysqli_query($conn,"UPDATE books_table SET quantity = quantity + 1 WHERE book_id=".$row['book_id']);
    }

    header("Location: cart.php");
    exit;
}

// ===== FETCH CART ITEMS =====
$sql = "SELECT cart_table.*, books_table.title, books_table.price, books_table.image 
        FROM cart_table 
        JOIN books_table ON cart_table.book_id = books_table.book_id
        WHERE cart_table.user_id='$user_id'";
$result = mysqli_query($conn,$sql);

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Cart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class='cart-container'>
<h2>My Shopping Cart</h2>

<div class='cart-grid'>
<?php while($row = mysqli_fetch_assoc($result)){
    $subtotal = $row['price'] * $row['quantity'];
    $total += $subtotal;
?>
<div class='cart-card'>
<img src='images/<?php echo $row['image']; ?>' class='cart-img'>
<h3><?php echo $row['title']; ?></h3>
<p>Price: RM<?php echo $row['price']; ?></p>

<!-- Quantity control -->
<div class='quantity-box'>
    <a class='qty-btn' href='cart.php?minus=<?php echo $row['cart_id']; ?>'>-</a>
    <span><?php echo $row['quantity']; ?></span>
    <a class='qty-btn' href='cart.php?add=<?php echo $row['cart_id']; ?>'>+</a>
</div>

<p>Subtotal: RM<?php echo $subtotal; ?></p>
<a class='remove-btn' href='cart.php?remove=<?php echo $row['cart_id']; ?>'>Remove</a>
</div>
<?php } ?>
</div>

<!-- Total + Checkout -->
<div class='cart-total'>
<h3>Total: RM<?php echo $total; ?></h3>
<a class='checkout-btn' href='checkout.php'>Checkout</a>
</div>

</div>
</body>
</html>