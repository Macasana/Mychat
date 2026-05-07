<?php
include('server.php');

$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$me = $_SESSION['username'];

if ($search !== '') {
    $stmt = mysqli_prepare($db, "SELECT username, img, status FROM users WHERE username != ? AND username LIKE ?");
    $like = "%$search%";
    mysqli_stmt_bind_param($stmt, "ss", $me, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $stmt = mysqli_prepare($db, "SELECT username, img, status FROM users WHERE username != ?");
    mysqli_stmt_bind_param($stmt, "s", $me);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
}

$users = [];
while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}

if (empty($users)) {
    echo '<div class="no-results">No users found</div>';
} else {
    foreach ($users as $u) {
        echo '<a href="chat.php?user=' . urlencode($u['username']) . '" class="user-card">
                <img src="uploads/' . htmlspecialchars($u['img']) . '">
                <div class="user-info">
                    <span>' . htmlspecialchars($u['username']) . '</span>
                    <p>' . htmlspecialchars($u['status']) . '</p>
                </div>
                <div class="status-dot ' . ($u['status'] == 'Online' ? 'online' : 'offline') . '"></div>
              </a>';
    }
}
?>