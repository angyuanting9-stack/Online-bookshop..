<?php

session_start();

$conn = mysqli_connect("localhost","root","","onlinebookshop");

if(!$conn){
    echo "Database connection failed";
}

if(isset($_POST['login'])){ 

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users_table WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) == 1){

$row = mysqli_fetch_assoc($result);
$_SESSION['user_id'] = $row['user_id'];
$role = $row['role'];

if($role == "admin"){
header("Location: admin.php");
}else{
header("Location: home.php");
}

exit();

}else{

$error = "Invalid email or password";

}

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Online Bookshop Login</title>

<link rel="stylesheet" href="style.css">

</head>

<body class="login-page">

<div class="login-wrapper">

<!-- left side -->
<div class="login-left">
<h1>📚 Online Bookshop</h1>
<p>Welcome back! Login to continue shopping your favourite books.</p>
</div>

<!-- right side -->
<div class="login-right">

<h2>Login</h2>

<?php
if(isset($error)){
echo "<p class='error'>$error</p>";
}
?>

<form method="POST">

<input type="text" name="email" placeholder="Email" required>

<div class="password-box">
<input type="password" name="password" id="password" placeholder="Password" required>
<span onclick="togglePassword()">👁</span>
</div>

<button type="submit" name="login">Login</button>

</form>

<p class="register-text">
Don't have an account?
<a href="register.php">Register</a>
</p>

</div>

</div>

<script>

function togglePassword(){
var x = document.getElementById("password");

if(x.type === "password"){
x.type = "text";
}else{
x.type = "password";
}
}

</script>

</body>
</html>