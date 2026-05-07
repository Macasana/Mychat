<?php
include("server.php");

if (!isset($_SESSION['username'])) {
    exit();
}

$me = $_SESSION['username'];
$other = $_POST['other'] ?? '';

if ($other == '') exit();

// Mark as read only messages from $other to $me
$stmt = mysqli_prepare($db, "UPDATE messages SET is_read = 1 
                              WHERE sender = ? AND receiver = ? AND is_read = 0");
mysqli_stmt_bind_param($stmt, "ss", $other, $me);
mysqli_stmt_execute($stmt);

// Return nothing (just success)
echo "ok";
?>