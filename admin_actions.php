<?php
require_once 'config.php';
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php?error=' . urlencode('Unauthorized'));
    exit();
}

$action = $_POST['action'] ?? '';

if ($action === 'edit_user') {
    $user_id = (int)$_POST['user_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $new_password = $_POST['new_password'] ?? '';

    $update = "UPDATE users SET contact_name='$name', email='$email', phone='$phone'";
    
    if (!empty($new_password)) {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $update .= ", password='$hashed'";
    }
    
    $update .= " WHERE id=$user_id";
    
    if (mysqli_query($conn, $update)) {
        header('Location: admin_panel.php?success=' . urlencode('User updated successfully'));
    } else {
        header('Location: admin_panel.php?error=' . urlencode('Update failed: ' . mysqli_error($conn)));
    }

} elseif ($action === 'delete_user') {
    $user_id = (int)$_POST['user_id'];
    
    // Delete user photos
    $photos = mysqli_query($conn, "SELECT photo_path FROM user_photos WHERE user_id=$user_id");
    while ($p = mysqli_fetch_assoc($photos)) {
        if (file_exists($p['photo_path'])) unlink($p['photo_path']);
    }
    
    // Delete user media
    $media = mysqli_query($conn, "SELECT file_path FROM user_media WHERE user_id=$user_id");
    while ($m = mysqli_fetch_assoc($media)) {
        if (file_exists($m['file_path'])) unlink($m['file_path']);
    }
    
    mysqli_query($conn, "DELETE FROM user_photos WHERE user_id=$user_id");
    mysqli_query($conn, "DELETE FROM user_media WHERE user_id=$user_id");
    mysqli_query($conn, "DELETE FROM users WHERE id=$user_id");
    
    header('Location: admin_panel.php?success=' . urlencode('User deleted successfully'));

} else {
    header('Location: admin_panel.php');
}
exit();
?>
