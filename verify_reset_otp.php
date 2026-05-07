<?php //verify_reset_otp.php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $enteredOtp = $_POST['otp'];

    if (isset($_SESSION['reset_otp']) && time() < $_SESSION['reset_otp_expiry']) {
        if ($enteredOtp == $_SESSION['reset_otp']) {
            echo "✅ OTP verified. <a href='reset_password.php'>Reset your password</a>";
            $_SESSION['otp_verified'] = true;
        } else {
            echo "❌ Invalid OTP.";
        }
    } else {
        echo "❌ OTP expired. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP</title>
</head>
<body>
    <h2>Enter OTP</h2>
    <form method="post">
        <input type="text" name="otp" required>
        <button type="submit">Verify</button>
    </form>
</body>
</html>
