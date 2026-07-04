<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) {
    exit('Unauthorized');
}

$user_id = $_SESSION['user_id'];

if (isset($_FILES['media_file']) && $_FILES['media_file']['error'] === 0) {
    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'video/mp4', 'video/avi', 'video/mov'];
    if (!in_array($_FILES['media_file']['type'], $allowed)) {
        exit('Invalid file type');
    }

    $upload_dir = 'uploads/media/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $ext = pathinfo($_FILES['media_file']['name'], PATHINFO_EXTENSION);
    $filename = 'media_' . $user_id . '_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
    $filepath = $upload_dir . $filename;

    if (move_uploaded_file($_FILES['media_file']['tmp_name'], $filepath)) {
        $filetype = mysqli_real_escape_string($conn, $_FILES['media_file']['type']);
        mysqli_query($conn, "INSERT INTO user_media (user_id, file_path, file_type) VALUES ($user_id, '$filepath', '$filetype')");
        echo 'Media uploaded';
    } else {
        echo 'Upload failed';
    }
} else {
    echo 'No file uploaded';
}
?>
