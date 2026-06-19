
<?php
session_start();

if(isset($_POST['login'])){

$username=$_POST['username'];
$password=$_POST['password'];

if(
$username=="admin" &&
$password=="admin123"
){
$_SESSION['admin']=true;

header("Location: dashboard.php");
exit();
}

$error="Invalid Login Credentials";
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Login</title>

<style>

body{
display:flex;
justify-content:center;
align-items:center;
height:100vh;
background:#f4f6f9;
font-family:Arial;
}

.login-box{
background:white;
padding:40px;
width:400px;
border-radius:10px;
box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

h2{
text-align:center;
margin-bottom:20px;
}

input{
width:100%;
padding:12px;
margin-bottom:15px;
border:1px solid #ccc;
border-radius:5px;
}

button{
width:100%;
padding:12px;
background:#0b2d5c;
color:white;
border:none;
cursor:pointer;
}

.error{
color:red;
margin-bottom:10px;
text-align:center;
}

</style>

</head>

<body>

<div class="login-box">

<h2>Admin Login</h2>

<?php
if(isset($error)){
echo "<div class='error'>$error</div>";
}
?>

<form method="POST">

<input
type="text"
name="username"
placeholder="Username"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button name="login">
Login
</button>

</form>

</div>

</body>
</html>