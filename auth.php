<?php
require_once 'config.php';

$action = $_POST['action'] ?? '';

if ($action === 'login') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Check admin login first
    $admin_query = mysqli_query($conn, "SELECT * FROM admins WHERE email='$email' AND password='$password'");
    if (mysqli_num_rows($admin_query) > 0) {
        $admin = mysqli_fetch_assoc($admin_query);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_email'] = $admin['email'];
        header('Location: admin_panel.php');
        exit();
    }

    // Check user login
    $user_query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($user_query) > 0) {
        $user = mysqli_fetch_assoc($user_query);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            
            // Update location if sent via AJAX
            if (isset($_POST['latitude']) && isset($_POST['longitude'])) {
                $lat = mysqli_real_escape_string($conn, $_POST['latitude']);
                $lng = mysqli_real_escape_string($conn, $_POST['longitude']);
                mysqli_query($conn, "UPDATE users SET latitude='$lat', longitude='$lng' WHERE id='{$user['id']}'");
            }
            
            header('Location: redirect.php');
            exit();
        } else {
            header('Location: index.php?error=' . urlencode('Invalid email or password'));
            exit();
        }
    } else {
        header('Location: index.php?error=' . urlencode('No account found with this email'));
        exit();
    }

} elseif ($action === 'register') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    // Validation
    if ($password !== $confirm) {
        header('Location: index.php?error=' . urlencode('Passwords do not match'));
        exit();
    }
    if (strlen($password) < 6) {
        header('Location: index.php?error=' . urlencode('Password must be at least 6 characters'));
        exit();
    }

    // Check if email exists
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        header('Location: index.php?error=' . urlencode('Email already registered'));
        exit();
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $insert = mysqli_query($conn, "INSERT INTO users (email, password, phone, contact_name) VALUES ('$email', '$hashed', '$phone', '$name')");
    if ($insert) {
        $user_id = mysqli_insert_id($conn);
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_email'] = $email;
        header('Location: redirect.php');
        exit();
    } else {
        header('Location: index.php?error=' . urlencode('Registration failed: ' . mysqli_error($conn)));
        exit();
    }
} else {
    header('Location: index.php');
    exit();
}
?>
