<?php
session_start();
$conn = mysqli_connect("localhost","root","","onlinebookshop");

$user_id = $_SESSION['user_id'];

$sql = "SELECT SUM(quantity) AS total FROM cart_table WHERE user_id='$user_id'";//SUM(quantity) is count cart book quantity
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);

$cart_count = $row['total'];//把 SQL 查询到的 总数量 存进 $cart_count

if($cart_count == NULL){
    $cart_count = 0;
}
?>



<link rel="stylesheet" href="style.css">

<div class="navbar">

<div class="logo">
📚 Online Bookshop
</div>


<div class="nav-links">
<a href="home.php">Home</a>
<a href="books.php">Books</a>
<a href="cart.php">Cart 🛒 <?php if($cart_count > 0){ echo $cart_count; } ?></a><!--if cart=0 no number-->
<a href="order.php">My Order</a>
<a href="login.php">Logout</a>
</div>

<form class="search-box" action="search.php" method="GET">
<input type="text" name="keyword" placeholder="Search book...">
<button type="submit">Search</button>
</form>

</div>