<?php
include("server.php"); // provides $db and session

if (!isset($_SESSION['username'])) {
    echo "Offline";
    exit();
}

if (!isset($_GET['user'])) {
    echo "Offline";
    exit();
}

$user = $_GET['user'];
$stmt = mysqli_prepare($db, "SELECT status FROM users WHERE username=?");
mysqli_stmt_bind_param($stmt, "s", $user);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if ($row) {
    echo $row['status'];
} else {
    echo "Offline";
}
?>