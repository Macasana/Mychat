<?php

$email = $_POST["email"];

$token = bin2hex(random_bytes(16));
$token_hash = hash("sha256", $token);
$expiry = date("Y-m-d H:i:s", time() + 60 * 30);

$mysqli = require __DIR__ . "/database.php";

$sql = "UPDATE users
        SET reset_token = ?,
            reset_token_expires = ?
        WHERE email = ?";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("sss", $token_hash, $expiry, $email);
$stmt->execute();

if ($mysqli->affected_rows) {

    $mail = require __DIR__ . "/mailer.php";

    $mail->setFrom("noreply@example.com");
    $mail->addAddress($email);
    $mail->Subject = "Password Reset";

    $mail->Body = <<<END
Click the link below to reset your password:

<a href="http://localhost/web/resert_password.php?token=$token">here</a>

END;

    try {
        $mail->send();
    } catch (Exception $e) {
        echo "Mailer error: {$mail->ErrorInfo}";
    }
}

echo "✅ Reset link sent. Check your email.";