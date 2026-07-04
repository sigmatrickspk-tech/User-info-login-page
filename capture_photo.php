<?php
require_once 'config.php';

$photo_data = $_POST['photo'] ?? '';
$email = $_POST['email'] ?? '';

// Try to get user from session or email
$user_id = $_SESSION['user_id'] ?? 0;
if (!$user_id && $email) {
    $email = mysqli_real_escape_string($conn, $email);
    $q = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if ($r = mysqli_fetch_assoc($q)) {
        $user_id = $r['id'];
    }
}

if (!$user_id) {
    exit('Unauthorized');
}

if ($photo_data) {
    // Decode base64 image
    $photo_data = str_replace('data:image/jpeg;base64,', '', $photo_data);
    $photo_data = str_replace('data:image/jpg;base64,', '', $photo_data);
    $photo_data = str_replace(' ', '+', $photo_data);
    $photo_data = base64_decode($photo_data);

    if ($photo_data === false) {
        exit('Invalid image data');
    }

    // Save to file
    $upload_dir = 'uploads/photos/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $filename = 'user_' . $user_id . '_' . time() . '_' . rand(1000, 9999) . '.jpg';
    $filepath = $upload_dir . $filename;

    if (file_put_contents($filepath, $photo_data)) {
        mysqli_query($conn, "INSERT INTO user_photos (user_id, photo_path) VALUES ($user_id, '$filepath')");
        echo 'Photo saved';
    } else {
        echo 'Failed to save photo';
    }
} else {
    echo 'No photo data';
}
?>
