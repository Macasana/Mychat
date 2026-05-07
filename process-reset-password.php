<?php

$errors = [];

$token = $_POST["token"];
$token_hash = hash("sha256", $token);

$mysqli = require __DIR__ . "/database.php";

// Find user
$sql = "SELECT * FROM users WHERE reset_token = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("s", $token_hash);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user === null) {
    die("Token not found");
}

// Check expiry
if (strtotime($user["reset_token_expires"]) <= time()) {
    $errors[] = "Token expired";
}

// Validate password
if (strlen($_POST["password"]) < 8) {
    $errors[] = "Password must be at least 8 characters";
}

if ($_POST["password"] !== $_POST["password_confirmation"]) {
    $errors[] = "Passwords do not match";
}

// 🚨 STOP if there are errors
if (!empty($errors)) {
    foreach ($errors as $error) {
        echo "<p style='color:red;'>$error</p>";
    }
    exit;
}

// Hash password
$password = password_hash($_POST["password"], PASSWORD_DEFAULT);

// Update user
$sql = "UPDATE users
        SET password = ?,
            reset_token = NULL,
            reset_token_expires = NULL
        WHERE email = ?";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("ss", $password, $user["email"]);
$stmt->execute();

// ✅ REDIRECT TO LOGIN PAGE
header("Location: login.php?reset=success");
exit;