<!DOCTYPE html>
<html>
<head>

<title>Online Bookshop</title>
<link rel="stylesheet" href="style.css">

</head>

<body>

<!-- NAVBAR -->

<?php include "navbar.php"; ?>


<!-- MAIN -->

<div class="main">

<!-- SIDEBAR -->

<div class="sidebar">

<h3>Categories</h3>

<a href="books.php?category=Fiction">Fiction</a>
<a href="books.php?category=Non-fiction">Non-fiction</a>
<a href="books.php?category=Education">Educaation</a>
<a href="books.php?category=Comic">Comic</a>
<a href="books.php?category=Science">Science</a>


</div>


<!-- BOOKS -->

<div class="content">

<h2>Popular Books</h2>

<div class="book-grid">

<div class="book-card">

<img src="images/book1.jpg">

<h4>Atomic Habits</h4>

<p>RM45.00</p>

<button>Add to Cart</button>

</div>


<div class="book-card">

<img src="images/book2.jpg">

<h4>Rich Dad Poor Dad</h4>

<p>RM39.00</p>

<button>Add to Cart</button>

</div>


<div class="book-card">

<img src="images/book3.jpg">

<h4>English Grammar</h4>

<p>RM29.00</p>

<button>Add to Cart</button>

</div>


<div class="book-card">

<img src="images.jpg">

<h4>Harry Potter</h4>

<p>RM55.00</p>

<button>Add to Cart</button>

</div>

</div>

</div>

</div>


<!-- FOOTER -->

<div class="footer">

<p>© 2026 Online Bookshop</p>

</div>

</body>
</html>