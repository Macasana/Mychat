<?php
include("server.php");

if (!isset($_SESSION['username'])) {
    echo "no session";
    exit();
}

$sender = $_POST['sender'] ?? '';
$receiver = $_POST['receiver'] ?? '';
$message = trim($_POST['message'] ?? '');

if ($sender == "" || $receiver == "" || $message == "") {
    echo "missing data";
    exit();
}

$stmt = mysqli_prepare($db, "INSERT INTO messages (sender, receiver, message) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sss", $sender, $receiver, $message);

if (mysqli_stmt_execute($stmt)) {
    echo "success";
} else {
    echo "DB Error: " . mysqli_error($db);
}
?>