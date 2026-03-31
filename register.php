<?php

$conn = mysqli_connect("localhost","root","","onlinebookshop");

if(!$conn){
    echo "Database connection failed";
}

if(isset($_POST['register'])){

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

/* 检查 email 是否存在 */

$check = "SELECT * FROM users_table WHERE email='$email'";
$result_check = mysqli_query($conn,$check);

if(mysqli_num_rows($result_check) > 0){

$error = "Email already registered";

}else{

$sql = "INSERT INTO users_table (username,email,password,role)
VALUES ('$username','$email','$password','user')";

$result = mysqli_query($conn,$sql);

if($result){
header("Location: login.php");
exit();
}else{
$error = "Register failed";
}

}

}

?>




<!DOCTYPE html>
<html>

<head>

<title>Online Bookshop Register</title>

<link rel="stylesheet" href="style.css">

</head>

<body class="login-page">

<div class="login-wrapper">

<!-- left side -->
<div class="login-left">

<h1>📚 Online Bookshop</h1>

<p>Create your account and start shopping your favourite books.</p>

</div>

<!-- right side -->
<div class="login-right">

<h2>Register</h2>

<?php
if(isset($error)){
echo "<p class='error'>$error</p>";
}
?>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="text" name="email" placeholder="Email" required>

<div class="password-box">
<input type="password" name="password" id="password" placeholder="Password" required>
<span onclick="togglePassword()">👁</span>
</div>

<button type="submit" name="register">Register</button>

</form>

<p class="register-text">
Already have an account?
<a href="login.php">Login</a>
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