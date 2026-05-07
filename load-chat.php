<?php
session_start();
if (!isset($_SESSION['username'])) {
    exit(); // silently fail – no output
}

// Connect to database directly (avoid server.php redirects)
$db = mysqli_connect('localhost', 'root', '', 'project');
if (!$db) {
    exit();
}

$me = $_SESSION['username'];
$other = $_GET['user'] ?? '';

if ($other === '') exit();

$stmt = mysqli_prepare($db, "SELECT * FROM messages 
                              WHERE (sender=? AND receiver=?) 
                                 OR (sender=? AND receiver=?) 
                              ORDER BY created_at ASC");
mysqli_stmt_bind_param($stmt, "ssss", $me, $other, $other, $me);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

while ($row = mysqli_fetch_assoc($result)) {
    $message = htmlspecialchars($row['message']);
    $time = date("H:i", strtotime($row['created_at']));
    $is_read = (int)$row['is_read'];

    if ($row['sender'] == $me) {
        $tick = $is_read ? '✓✓' : '✓';
        echo '<div class="chat outgoing">
                <div class="details">
                    <p>' . $message . '</p>
                    <span class="time-tick">' . $time . ' ' . $tick . '</span>
                </div>
              </div>';
    } else {
        echo '<div class="chat incoming">
                <div class="details">
                    <p>' . $message . '</p>
                    <span class="time">' . $time . '</span>
                </div>
              </div>';
    }
}
?>