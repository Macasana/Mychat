<?php

if(isset($_POST['forgot_password'])){
    header('location: forgot_password.php');
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
     <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="header">
  	<h2>Forgot Password</h2>
     </div>

   
    <form class="auth-form" action="send_otp.php" method="post">
        <div class="input-group">
        <label>Email:</label>
        <input type="email" name="email" required>
        <div class="input-group">
        <button type="submit" class="btn">Send</button>
        </div>
    </form>
    <div class="scroll-text">
    <center><p>Send to receive OTP on your email</p></center>
</div>
    </div>
</body>
</html>
