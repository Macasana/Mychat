<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include('server.php');

if (!isset($_GET['user'])) {
    die("No user selected");
}

$me = $_SESSION['username'];
$other = $_GET['user'];

// Get other user's info
$stmt = mysqli_prepare($db, "SELECT img, status FROM users WHERE username=?");
mysqli_stmt_bind_param($stmt, "s", $other);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$otherData = mysqli_fetch_assoc($result);
if (!$otherData) {
    die("User not found");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Chat with <?php echo htmlspecialchars($other); ?></title>
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<div class="chat-container">
    <section class="chat-area">
        <header>
            <a href="user_profile.php" class="back-btn">← Back</a>
            <img src="uploads/<?php echo htmlspecialchars($otherData['img']); ?>">
            <div class="details">
                <span><?php echo htmlspecialchars($other); ?></span>
                <p id="statusText"><?php echo htmlspecialchars($otherData['status']); ?></p>
            </div>
            <button id="darkModeChat" class="dark-toggle-small">🌙</button>
        </header>

        <div class="chat-box" id="chatBox">
            <!-- messages load here -->
        </div>

        <form id="chatForm" class="typing-area">
            <input type="hidden" id="receiver" value="<?php echo htmlspecialchars($other); ?>">
            <div class="input-field">
                <textarea id="message" placeholder="Type a message..."></textarea>
            </div>
            <button type="submit">➤</button>
        </form>
    </section>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>

let me = "<?php echo $me; ?>";
let other = "<?php echo $other; ?>";

function loadChat() {
    $("#chatBox").load("load-chat.php?user=" + other, function(response, status) {
        if (status === "success") {
            $("#chatBox").scrollTop($("#chatBox")[0].scrollHeight);
            // Wait 500ms to ensure DOM is updated, then mark as read
            setTimeout(function() {
                markAsRead();
            }, 300);
        }
    });
}

function markAsRead() {
    $.post("mark_read.php", { other: other }, function(response) {
        // Optional: you could reload chat to update ticks, but not necessary
        // because ticks will update on next periodic refresh anyway
    });
}

function updateStatus() {
    $.get("get_status.php?user=" + other, function(data) {
        $("#statusText").text(data);
    });
}

// Initial load
loadChat();
updateStatus();

// Refresh every 2 seconds (not 1 second – saves server load)
setInterval(loadChat, 2000);
setInterval(updateStatus, 3000);

// Send message
$("#chatForm").on("submit", function(e) {
    e.preventDefault();
    let msg = $("#message").val().trim();
    if(msg === "") return;
    
    $.post("send_message.php", {
        sender: me,
        receiver: other,
        message: msg
    }, function(response) {
        if(response === "success") {
            $("#message").val("");
            loadChat();  // instantly show the new message
        } else {
            alert("Error: " + response);
        }
    });
});
// Dark mode
if (localStorage.getItem('darkMode') === 'enabled') {
    document.body.classList.add('dark-mode');
    $('#darkModeChat').text('☀️');
}
$('#darkModeChat').click(function() {
    document.body.classList.toggle('dark-mode');
    if (document.body.classList.contains('dark-mode')) {
        localStorage.setItem('darkMode', 'enabled');
        $(this).text('☀️');
    } else {
        localStorage.setItem('darkMode', 'disabled');
        $(this).text('🌙');
    }
});
</script>

</body>
</html>