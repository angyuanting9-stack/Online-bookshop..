<?php
session_start();

$conn = mysqli_connect("localhost","root","","onlinebookshop");

if(!isset($_SESSION['user_id'])){
    echo "<script>alert('Please login first');window.location='login.php';</script>";
    exit;
}

// ADD
if(isset($_POST['add'])){
    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $author = mysqli_real_escape_string($conn,$_POST['author']);
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $category = $_POST['category'];

    $imagePath = "";
    if($_FILES['image']['name']){
        $imageName = $_FILES['image']['name'];
        $tmpName = $_FILES['image']['tmp_name'];
        $imagePath = "images/" . time() . "_" . $imageName;
        move_uploaded_file($tmpName, $imagePath);
    }

    mysqli_query($conn,"INSERT INTO books_table(title,author,price,quantity,category,image)
    VALUES('$title','$author','$price','$quantity','$category','$imagePath')");
}

// DELETE
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    $res = mysqli_query($conn,"SELECT image FROM books_table WHERE book_id=$id");
    $data = mysqli_fetch_assoc($res);
    if($data && $data['image'] && file_exists($data['image'])){
        unlink($data['image']);
    }

    mysqli_query($conn,"DELETE FROM books_table WHERE book_id=$id");
}

// EDIT
$editData = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $res = mysqli_query($conn,"SELECT * FROM books_table WHERE book_id=$id");
    $editData = mysqli_fetch_assoc($res);
}

// UPDATE
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $author = mysqli_real_escape_string($conn,$_POST['author']);
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $category = $_POST['category'];

    if($_FILES['image']['name']){
        $imageName = $_FILES['image']['name'];
        $tmpName = $_FILES['image']['tmp_name'];
        $imagePath = "images/" . time() . "_" . $imageName;
        move_uploaded_file($tmpName, $imagePath);

        mysqli_query($conn,"UPDATE books_table SET 
            title='$title',
            author='$author',
            price='$price',
            quantity='$quantity',
            category='$category',
            image='$imagePath'
            WHERE book_id=$id");
    } else {
        mysqli_query($conn,"UPDATE books_table SET 
            title='$title',
            author='$author',
            price='$price',
            quantity='$quantity',
            category='$category'
            WHERE book_id=$id");
    }

    header("Location: admin.php");
    exit;
}

// SEARCH
$keyword = "";
if(isset($_GET['search'])){
    $keyword = mysqli_real_escape_string($conn,$_GET['keyword']);
    $result = mysqli_query($conn,"SELECT * FROM books_table 
        WHERE title LIKE '%$keyword%'");
}else{
    $result = mysqli_query($conn,"SELECT * FROM books_table");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Book System</title>

<style>
body{
    font-family:'Segoe UI', sans-serif;
    background:#f4f6f9;
    margin:0;
}

/* HEADER */
.header{
    background:#2c3e50;
    color:white;
    padding:15px;
    text-align:center;
    font-size:22px;
}

/* LOGOUT */
.top-bar{
    text-align:right;
    padding:10px 20px;
}
.top-bar a{
    background:#e74c3c;
    color:white;
    padding:8px 15px;
    border-radius:5px;
    text-decoration:none;
}

/* FORM */
.box{
    background:white;
    padding:30px;
    width:80%;
    max-width:900px;
    margin:30px auto;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

input, select{
    width:100%;
    padding:10px;
    margin:6px 0;
    border-radius:6px;
    border:1px solid #ccc;
}

button{
    width:100%;
    padding:10px;
    background:#3498db;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
button:hover{
    background:#2980b9;
}


.action-btn {
    padding:6px 12px;
    border:none;
    border-radius:5px;
    cursor:pointer;
    font-size:14px;
    margin:2px;
    color:white;
}

.edit-btn {
    background:#2980b9;
}

.edit-btn:hover {
    background:#1c5980;
}

.delete-btn {
    background:#e74c3c;
}

.delete-btn:hover {
    background:#c0392b;
}

/* SEARCH */
.search-box{
    text-align:center;
    margin:20px;
}

/* TABLE */
table{
    width:95%;
    margin:20px auto;
    border-collapse: collapse;
    background:white;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

th{
    background:#3498db;
    color:white;
}

th, td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#f1f1f1;
}

/* IMAGE */
img{
    border-radius:6px;
}

/* STATUS */
.instock{ color:green; font-weight:bold; }
.soldout{ color:red; font-weight:bold; }

/* ACTION */
a{ text-decoration:none; margin:0 5px; }
.edit{ color:#2980b9; }
.delete{ color:#e74c3c; }

</style>
</head>

<body>

<div class="header">📚 Admin Book Shop</div>

<div class="top-bar">
<a href="login.php">Logout</a>
</div>

<div class="box">
<h2><?php echo $editData ? "Edit Book" : "Add Book"; ?></h2>

<form method="POST" enctype="multipart/form-data">

<?php if($editData){ ?>
<input type="hidden" name="id" value="<?php echo $editData['book_id']; ?>">
<?php } ?>

<input type="text" name="title" placeholder="Book Name" value="<?php echo $editData['title'] ?? ''; ?>" required>
<input type="text" name="author" placeholder="Author" value="<?php echo $editData['author'] ?? ''; ?>" required>
<input type="number" name="price" placeholder="Price" value="<?php echo $editData['price'] ?? ''; ?>" required>
<input type="number" name="quantity" placeholder="Quantity" value="<?php echo $editData['quantity'] ?? ''; ?>" required>

<select name="category" required>
<option value="">Select Category</option>
<option value="Fiction" <?php if(($editData['category'] ?? '')=='Fiction') echo 'selected'; ?>>Fiction</option>
<option value="Non-fiction" <?php if(($editData['category'] ?? '')=='Non-fiction') echo 'selected'; ?>>Non-fiction</option>
<option value="Education" <?php if(($editData['category'] ?? '')=='Education') echo 'selected'; ?>>Education</option>
<option value="Comic" <?php if(($editData['category'] ?? '')=='Comic') echo 'selected'; ?>>Comic</option>
<option value="Science" <?php if(($editData['category'] ?? '')=='Science') echo 'selected'; ?>>Science</option>
</select>

<input type="file" name="image">

<?php if($editData){ ?>
<button name="update">Update Book</button>
<?php } else { ?>
<button name="add">Add Book</button>
<?php } ?>

</form>
</div>

<div class="search-box">
<form method="GET">
<input type="text" name="keyword" placeholder="Search book" value="<?php echo $keyword; ?>">
<button name="search">Search</button>
</form>
</div>

<table>
<tr>
<th>No</th>
<th>Image</th>
<th>Book</th>
<th>Author</th>
<th>Price</th>
<th>Stock</th>
<th>Category</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
$i=1;
while($row = mysqli_fetch_assoc($result)){
$statusClass = ($row['quantity']==0) ? "soldout" : "instock";
$status = ($row['quantity']==0) ? "Sold Out" : "In Stock";
?>

<tr>
<td><?php echo $i++; ?></td>

<td>
<?php if($row['image']){ ?>
<img src="<?php echo $row['image']; ?>" width="60">
<?php } else { echo "No Image"; } ?>
</td>

<td><?php echo $row['title']; ?></td>
<td><?php echo $row['author']; ?></td>
<td>RM<?php echo $row['price']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td><?php echo $row['category']; ?></td>

<td class="<?php echo $statusClass; ?>">
<?php echo $status; ?>
</td>

<td>
<form style="display:inline;" method="GET">
    <input type="hidden" name="edit" value="<?php echo $row['book_id']; ?>">
    <button class="action-btn edit-btn" type="submit">Edit</button>
</form>

<form style="display:inline;" method="GET" onsubmit="return confirm('Delete this book?');">
    <input type="hidden" name="delete" value="<?php echo $row['book_id']; ?>">
    <button class="action-btn delete-btn" type="submit">Delete</button>
</form>
</td>

</tr>
<?php } ?>

</table>

</body>
</html>