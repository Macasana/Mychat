<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include('server.php');
// If still default image, redirect to upload
if ($myData['img'] == 'default.jpg') {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Friends – Chat App</title>
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<div class="header1">
    <h2>Friends</h2>
    
</div>

<section class="user">
    <header>
        <img src="uploads/<?php echo htmlspecialchars($myData['img']); ?>">
        <div class="details">
            <span><?php echo htmlspecialchars($me); ?></span>
            <p><?php echo htmlspecialchars($myData['status']); ?></p>
            <a href="?logout=1">Logout</a>
        </div>
    </header>

    <div class="search">
        <span class="text">🔍 Search:</span>
        <input type="text" id="searchInput" placeholder="Enter username...">
        <button id="searchBtn">Search</button>
    </div>

    <div class="users-list" id="usersList">
        <?php foreach ($users as $u): ?>
            <a href="chat.php?user=<?php echo urlencode($u['username']); ?>" class="user-card">
                <img src="uploads/<?php echo htmlspecialchars($u['img']); ?>">
                <div class="user-info">
                    <span><?php echo htmlspecialchars($u['username']); ?></span>
                    <p><?php echo htmlspecialchars($u['status']); ?></p>
                </div>
                <div class="status-dot <?php echo ($u['status'] == 'Online') ? 'online' : 'offline'; ?>"></div>
            </a>
        <?php endforeach; ?>
        <?php if (empty($users)): ?>
            <div class="no-results">No other users found</div>
        <?php endif; ?>
    </div>
</section>

<script>


// Live search
const searchInput = document.getElementById('searchInput');
const searchBtn = document.getElementById('searchBtn');
const usersList = document.getElementById('usersList');

function performSearch() {
    let query = searchInput.value.trim();
    if (query === "") {
        location.reload();
        return;
    }
    fetch(`search.php?q=${encodeURIComponent(query)}`)
        .then(response => response.text())
        .then(data => {
            usersList.innerHTML = data;
        });
}

searchBtn.addEventListener('click', performSearch);
searchInput.addEventListener('keyup', function(e) {
    if (e.key === 'Enter') performSearch();
});
</script>

</body>
</html>