<?php
$category = $_GET['category'] ?? "";

include "navbar.php";

$conn = mysqli_connect("localhost","root","","onlinebookshop");
if(!$conn){ echo "Database connection failed"; exit; }

// ===== CHECK LOGIN =====
if(!isset($_SESSION['user_id'])){
    echo "<script>alert('Please login first');window.location='login.php';</script>";
    exit;
}
$user_id = $_SESSION['user_id'];

// ===== ADD TO CART =====
if(isset($_GET['add'])){
    $book_id = $_GET['add'];

    // check stock
    $res = mysqli_query($conn,"SELECT * FROM books_table WHERE book_id=$book_id");
    $book = mysqli_fetch_assoc($res);

    if($book['quantity'] > 0){
        // check existing cart
        $check = mysqli_query($conn,"SELECT * FROM cart_table 
        WHERE user_id='$user_id' AND book_id='$book_id'");

        if(mysqli_num_rows($check) > 0){
            mysqli_query($conn,"UPDATE cart_table 
            SET quantity = quantity + 1 
            WHERE user_id='$user_id' AND book_id='$book_id'");
        }else{
            mysqli_query($conn,"INSERT INTO cart_table(user_id,book_id,quantity)
            VALUES('$user_id','$book_id',1)");
        }

        // 扣库存
        mysqli_query($conn,"UPDATE books_table 
        SET quantity = quantity - 1 
        WHERE book_id='$book_id'");

        // redirect 防止重复添加
        header("Location: books.php?success=$book_id&category=$category");
        exit;
    }
}

// ===== CATEGORY =====
if($category==""){
    $sql = "SELECT * FROM books_table";
}else{
    $sql = "SELECT * FROM books_table WHERE category='$category'";
}
$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Books</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Books</h2>

<div class="book-grid">
<?php while($row = mysqli_fetch_assoc($result)){ ?>
<div class="book-card">
<img src="<?php echo $row['image']; ?>" alt="book">
<h4><?php echo $row['title']; ?></h4>
<p>RM<?php echo $row['price']; ?></p>

<?php if(isset($_GET['success']) && $_GET['success'] == $row['book_id']){ ?>
    <button style="background:green;" disabled>Done ✅</button>
<?php } elseif($row['quantity'] > 0){ ?>
    <a href="books.php?add=<?php echo $row['book_id']; ?>&category=<?php echo $category; ?>">
        <button>Add to Cart</button>
    </a>
<?php } else { ?>
    <button disabled style="background:gray;">Out of Stock</button>
<?php } ?>

</div>
<?php } ?>
</div>

</body>
</html>