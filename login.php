<?php include('server.php'); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<div class="header"><h2>Login</h2></div>
<form class="auth-form" method="post" action="login.php">
  <?php include('errors.php'); ?>
  <div class="input-group"><label>Username</label><input type="text" name="username"></div>
  <div class="input-group"><label>Password</label><input type="password" name="password"></div>
  <div class="input-group"><button type="submit" class="btn" name="login_user">Login</button></div>
  <div class="nav-links"><a href="forgot_password.php">Forgot Password?</a></div>
  <center><p>Not a member? <a href="register.php">Sign up</a></p></center>
</form>
</body>
</html>