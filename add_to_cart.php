<?php
session_start();

// ===== DATABASE =====
$conn = mysqli_connect("localhost","root","","onlinebookshop");

// ===== CHECK LOGIN =====
if(!isset($_SESSION['user_id'])){
    echo "<script>alert('Please login first');window.location='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];

// ===== GET BOOK ID =====
if(isset($_GET['id'])){
    $book_id = $_GET['id'];
}else{
    header("Location: homepage.php");
    exit;
}

// ===== GET BOOK INFO =====
$result = mysqli_query($conn,"SELECT * FROM books_table WHERE book_id=$book_id");
$book = mysqli_fetch_assoc($result);

if(!$book){
    echo "Book not found!";
    exit;
}

// ===== CHECK STOCK =====
if($book['quantity'] <= 0){
    echo "<script>alert('Book out of stock');window.location='homepage.php';</script>";
    exit;
}

// ===== CHECK IF ALREADY IN CART =====
$check = mysqli_query($conn,"SELECT * FROM cart_table 
    WHERE user_id='$user_id' AND book_id='$book_id'");

if(mysqli_num_rows($check) > 0){
    
    // ===== UPDATE QUANTITY =====
    mysqli_query($conn,"UPDATE cart_table SET 
        quantity = quantity + 1
        WHERE user_id='$user_id' AND book_id='$book_id'");
    
}else{
    
    // ===== INSERT NEW =====
    mysqli_query($conn,"INSERT INTO cart_table(user_id, book_id, quantity)
        VALUES('$user_id','$book_id',1)");
}

// ===== REDIRECT =====
echo "<script>alert('Added to cart');window.location='homepage.php';</script>";
?>