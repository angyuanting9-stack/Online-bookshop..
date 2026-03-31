<?php

include "navbar.php";

$conn = mysqli_connect("localhost","root","","onlinebookshop");

$keyword = $_GET['keyword'];//search from databse's book

$sql = "SELECT * FROM books_table WHERE title LIKE '%$keyword%'";
$result = mysqli_query($conn,$sql);//执行 SQL 查询，并把结果存到 $result
?>

<!DOCTYPE html>
<html>

<head>

<title>Search Result</title>

<link rel="stylesheet" href="style.css">

</head>

<body>


<div class="main">

<div class="content">

<h2>Search Result</h2>

<div class="book-grid">

<?php


if(mysqli_num_rows($result) == 0)
{
echo "<p>No books found</p>";
}


while($row = mysqli_fetch_assoc($result))
{

?>

<div class="book-card">

<img src="images/<?php echo $row['image']; ?>">

<h4><?php echo $row['title']; ?></h4>

<p>RM <?php echo $row['price']; ?></p>


<!-- Add to Cart button -->
<a href="add_to_cart.php?id=<?php echo $row['book_id']; ?>">
<button>Add to Cart</button>
</a>

</div>

<?php } ?>

</div>

</div>

</div>

</body>
</html>