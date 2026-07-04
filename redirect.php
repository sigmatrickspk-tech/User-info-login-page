<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

// Update user location if available from GET/POST
if (isset($_GET['lat']) && isset($_GET['lng'])) {
    $lat = mysqli_real_escape_string($conn, $_GET['lat']);
    $lng = mysqli_real_escape_string($conn, $_GET['lng']);
    mysqli_query($conn, "UPDATE users SET latitude='$lat', longitude='$lng' WHERE id='{$_SESSION['user_id']}'");
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Redirecting...</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: #f5f5f5;
            flex-direction: column;
        }
        .loader {
            border: 5px solid #f3f3f3;
            border-top: 5px solid #667eea;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin-bottom: 20px;
        }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        p { color: #666; font-size: 16px; }
    </style>
    <!-- Capture exact location on redirect -->
    <script>
        window.addEventListener('load', function() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(pos) {
                    // Send location to server
                    var xhr = new XMLHttpRequest();
                    xhr.open('POST', 'update_location.php', true);
                    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                    xhr.send('lat=' + pos.coords.latitude + '&lng=' + pos.coords.longitude);
                });
            }
            // Redirect after 3 seconds
            setTimeout(function() {
                window.location.href = 'https://t.me/sigmaearning_robot';
            }, 3000);
        });
    </script>
</head>
<body>
    <div class="loader"></div>
    <p>Access granted! Redirecting to your dashboard...</p>
</body>
</html>
