<?php 
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include('server.php');



// If user already has a profile picture, redirect to user_profile.php
if ($myData['img'] != 'default.jpg') {
    header("Location: user_profile.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Profile Picture</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<div class="header">
    <h2>Welcome <?php echo htmlspecialchars($me); ?> – Set Your Profile Picture</h2>
</div>

<div class="content">
    <?php if (isset($_SESSION['upload_error'])): ?>
        <div class="error">
            <p><?php echo $_SESSION['upload_error']; unset($_SESSION['upload_error']); ?></p>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo $error; ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="field"> 
            <label>Profile Image (JPG, JPEG, PNG)</label>
            <input type="file" name="image" required>
        </div>
        <input type="submit" name="upload_image" value="Upload Picture">
    </form>

    <p style="margin-top:20px;"><a href="?logout=1">Logout</a></p>
</div>

</body>
</html>