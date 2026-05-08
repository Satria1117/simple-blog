<?php
session_start();
include "../config/database.php";

if(isset($_POST['login'])){

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = mysqli_query($conn,"
SELECT * FROM users
WHERE username='$username'
AND password='$password'
");

$cek = mysqli_num_rows($query);

if($cek > 0){

$_SESSION['login'] = true;

header("Location: dashboard.php");

}else{
echo "Login gagal";
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark">

<div class="container mt-5">

<div class="col-md-4 mx-auto">

<div class="card">

<div class="card-body">

<h3>Login Admin</h3>

<form method="POST">

<input type="text"
name="username"
class="form-control mb-3"
placeholder="Username">

<input type="password"
name="password"
class="form-control mb-3"
placeholder="Password">

<button name="login"
class="btn btn-dark w-100">
Login
</button>

</form>

</div>
</div>
</div>
</div>

</body>
</html>