<?php

$token = $_GET["token"] ?? null;

if (!$token) {
    die("No token provided");
}

$token_hash = hash("sha256", $token);

$mysqli = require __DIR__ . "/database.php";

$sql = "SELECT * FROM users WHERE reset_token = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("s", $token_hash);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user === null) {
    die("Invalid token");
}

if (strtotime($user["reset_token_expires"]) <= time()) {
    die("Token expired");
}
if(isset($_POST['register'])){
    header('location: register.php');
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<div class="header">
    <h2>Reset Password</h2>
</div>

<form class="auth-form" method="post" action="process-reset-password.php">
    
    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

    <div class="input-group">
        <label>New Password</label>
        <input type="password" name="password" required>
    </div>

    <div class="input-group">
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" required>
    </div>

    <div class="input-group">
        <button type="send" class="btn" >Reset Password</button>
    </div>

</form>

</body>
</html>