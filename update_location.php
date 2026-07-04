<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) {
    exit('Unauthorized');
}

$lat = mysqli_real_escape_string($conn, $_POST['lat'] ?? '');
$lng = mysqli_real_escape_string($conn, $_POST['lng'] ?? '');

if ($lat && $lng) {
    // Reverse geocode to get address
    $address = '';
    $geo_url = "https://nominatim.openstreetmap.org/reverse?format=json&lat=$lat&lon=$lng&zoom=18";
    $ch = curl_init($geo_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'SigmaPanel/1.0');
    $response = curl_exec($ch);
    curl_close($ch);
    $geo_data = json_decode($response, true);
    if (isset($geo_data['display_name'])) {
        $address = mysqli_real_escape_string($conn, $geo_data['display_name']);
    }

    mysqli_query($conn, "UPDATE users SET latitude='$lat', longitude='$lng', location_address='$address', last_active=NOW() WHERE id='{$_SESSION['user_id']}'");
    echo 'OK';
} else {
    echo 'No location data';
}
?>
