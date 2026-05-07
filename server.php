<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();

}

$db = mysqli_connect('localhost', 'root', '', 'project');
if (!$db) {
    die("Database connection failed: " . mysqli_connect_error());
}

$errors = [];
$username = '';
$email = '';

// REGISTER
if (isset($_POST['reg_user'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password_1 = trim($_POST['password_1']);
    $password_2 = trim($_POST['password_2']);
    $role = trim($_POST['role']);

    if ($password_1 !== $password_2) {
        $errors[] = "Passwords do not match";
    }

    $check = mysqli_prepare($db, "SELECT user_id FROM users WHERE username=? OR email=?");
    mysqli_stmt_bind_param($check, "ss", $username, $email);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);
    if (mysqli_stmt_num_rows($check) > 0) {
        $errors[] = "Username or email already exists";
    }

    if (empty($errors)) {
        $hashed = password_hash($password_1, PASSWORD_DEFAULT);
        $default_img = 'default.jpg';
        $status = 'Offline';
        $stmt = mysqli_prepare($db, "INSERT INTO users (username, email, password, img, role, status) VALUES (?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "ssssss", $username, $email, $hashed, $default_img, $role, $status);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: login.php?registered=1");
            exit();
        } else {
            $errors[] = "Registration failed: " . mysqli_error($db);
        }
    }
}

// LOGIN
if (isset($_POST['login_user'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $errors[] = "Username and password required";
    } else {
        $stmt = mysqli_prepare($db, "SELECT * FROM users WHERE username=? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Set Online
            $update = mysqli_prepare($db, "UPDATE users SET status='Online' WHERE username=?");
            mysqli_stmt_bind_param($update, "s", $username);
            mysqli_stmt_execute($update);

            // Redirect based on profile picture
            if ($user['img'] == 'default.jpg') {
                header("Location: index.php");
            } else {
                header("Location: user_profile.php");
            }
            exit();
        } else {
            $errors[] = "Wrong login details";
        }
    }
}

// Ensure logged in for protected pages
if (!isset($_SESSION['username']) && basename($_SERVER['PHP_SELF']) != 'login.php' && basename($_SERVER['PHP_SELF']) != 'register.php' && basename($_SERVER['PHP_SELF']) != 'forgot_password.php' && basename($_SERVER['PHP_SELF']) != 'resert_password.php' && basename($_SERVER['PHP_SELF']) != 'process-reset-password.php' && basename($_SERVER['PHP_SELF']) != 'send_otp.php') {
    header("Location: login.php");
    exit();
}

// If logged in, fetch user data
if (isset($_SESSION['username'])) {
    $me = $_SESSION['username'];
    $stmt = mysqli_prepare($db, "SELECT * FROM users WHERE username=?");
    mysqli_stmt_bind_param($stmt, "s", $me);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $myData = mysqli_fetch_assoc($result);
    if (!$myData) {
        // User not found in DB – destroy session
        session_destroy();
        header("Location: login.php");
        exit();
    }

    // Get all other users
    $users = [];
    $stmt = mysqli_prepare($db, "SELECT username, img, status FROM users WHERE username != ?");
    mysqli_stmt_bind_param($stmt, "s", $me);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
}

// PROFILE IMAGE UPLOAD (only from index.php)
if (isset($_POST['upload_image'])) {
    if (!isset($_SESSION['username'])) {
        header("Location: login.php");
        exit();
    }
    $user = $_SESSION['username'];
    if (!empty($_FILES['image']['name'])) {
        $img_name = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];
        $ext = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];

        if (in_array($ext, $allowed)) {
            $new_name = uniqid("IMG-", true) . "." . $ext;
            $path = "uploads/" . $new_name;

            // Create uploads folder if missing
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }

            if (move_uploaded_file($tmp_name, $path)) {
                $stmt = mysqli_prepare($db, "UPDATE users SET img=? WHERE username=?");
                mysqli_stmt_bind_param($stmt, "ss", $new_name, $user);
                if (mysqli_stmt_execute($stmt)) {
                    // Update session data to reflect new image (optional)
                    $_SESSION['profile_uploaded'] = true;
                    header("Location: user_profile.php");
                    exit();
                } else {
                    $_SESSION['upload_error'] = "Database update failed.";
                    header("Location: index.php");
                    exit();
                }
            } else {
                $_SESSION['upload_error'] = "Failed to move uploaded file. Check folder permissions.";
                header("Location: index.php");
                exit();
            }
        } else {
            $_SESSION['upload_error'] = "Only JPG, JPEG, PNG allowed.";
            header("Location: index.php");
            exit();
        }
    } else {
        $_SESSION['upload_error'] = "No file selected.";
        header("Location: index.php");
        exit();
    }
}

// LOGOUT
if (isset($_GET['logout'])) {
    if (isset($_SESSION['username'])) {
        $user = $_SESSION['username'];
        $stmt = mysqli_prepare($db, "UPDATE users SET status='Offline' WHERE username=?");
        mysqli_stmt_bind_param($stmt, "s", $user);
        mysqli_stmt_execute($stmt);
    }
    session_destroy();
    header("Location: login.php");
    exit();
}
?>