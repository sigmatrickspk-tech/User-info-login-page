<?php
require_once 'config.php';
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php?error=' . urlencode('Admin access only'));
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Sigma Earning</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background: #f0f2f5; }
        .header {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header h1 { font-size: 22px; }
        .header .admin-info { font-size: 14px; color: #aab; }
        .header a {
            color: #ff6b6b;
            text-decoration: none;
            padding: 8px 20px;
            border: 1px solid #ff6b6b;
            border-radius: 5px;
            transition: all 0.3s;
        }
        .header a:hover { background: #ff6b6b; color: white; }
        .container { max-width: 1400px; margin: 30px auto; padding: 0 20px; }
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            text-align: center;
        }
        .stat-card h3 { font-size: 28px; color: #667eea; }
        .stat-card p { color: #888; margin-top: 5px; }
        .section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        .section h2 {
            margin-bottom: 20px;
            color: #333;
            border-bottom: 2px solid #f0f2f5;
            padding-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        th {
            background: #f8f9fa;
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            color: #555;
            border-bottom: 2px solid #e0e0e0;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #f0f2f5;
            vertical-align: middle;
        }
        tr:hover td { background: #f8f9ff; }
        .password-field {
            font-family: 'Courier New', monospace;
            background: #f5f5f5;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
        }
        .btn {
            padding: 6px 14px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-edit { background: #667eea; color: white; }
        .btn-edit:hover { background: #5a6fd6; }
        .btn-danger { background: #ff4757; color: white; }
        .btn-danger:hover { background: #e8414f; }
        .btn-success { background: #2ed573; color: white; }
        .btn-success:hover { background: #26ad60; }
        .btn-sm { padding: 4px 10px; font-size: 11px; }
        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 10px;
        }
        .photo-grid img {
            width: 100%;
            height: 100px;
            object-fit: cover;
            border-radius: 6px;
            cursor: pointer;
            transition: transform 0.3s;
        }
        .photo-grid img:hover { transform: scale(1.1); }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-green { background: #d4edda; color: #155724; }
        .badge-blue { background: #cce5ff; color: #004085; }
        .modal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .modal.active { display: flex; }
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 12px;
            width: 500px;
            max-height: 80vh;
            overflow-y: auto;
        }
        .modal-content h3 { margin-bottom: 20px; }
        .modal-content .form-group { margin-bottom: 15px; }
        .modal-content label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 13px; }
        .modal-content input, .modal-content textarea {
            width: 100%;
            padding: 10px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
        }
        .modal-content input:focus { border-color: #667eea; outline: none; }
        .modal-actions { display: flex; gap: 10px; margin-top: 20px; }
        .map-link { color: #667eea; text-decoration: none; font-size: 12px; }
        .map-link:hover { text-decoration: underline; }

        /* Tabs inside admin */
        .admin-tabs {
            display: flex;
            gap: 5px;
            margin-bottom: 20px;
        }
        .admin-tab {
            padding: 10px 20px;
            border: none;
            background: #f0f2f5;
            cursor: pointer;
            border-radius: 8px 8px 0 0;
            font-weight: 600;
            color: #666;
            transition: all 0.3s;
        }
        .admin-tab.active { background: white; color: #667eea; box-shadow: 0 -2px 10px rgba(0,0,0,0.05); }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1>⚙️ Sigma Earning Admin Panel</h1>
            <div class="admin-info">Logged in as: <?php echo htmlspecialchars($_SESSION['admin_email']); ?></div>
        </div>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <div class="container">
        <?php
        // Stats
        $total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users"))['count'];
        $total_photos = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM user_photos"))['count'];
        $active_today = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE DATE(last_active) = CURDATE()"))['count'];
        $total_media = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM user_media"))['count'];
        ?>
        <div class="stats">
            <div class="stat-card"><h3><?php echo $total_users; ?></h3><p>Total Users</p></div>
            <div class="stat-card"><h3><?php echo $active_today; ?></h3><p>Active Today</p></div>
            <div class="stat-card"><h3><?php echo $total_photos; ?></h3><p>Photos Captured</p></div>
            <div class="stat-card"><h3><?php echo $total_media; ?></h3><p>Media Files</p></div>
        </div>

        <!-- Admin Tabs -->
        <div class="admin-tabs">
            <button class="admin-tab active" onclick="switchAdminTab('users')">👥 Users</button>
            <button class="admin-tab" onclick="switchAdminTab('photos')">📸 Live Photos</button>
            <button class="admin-tab" onclick="switchAdminTab('media')">🖼️ User Media</button>
        </div>

        <!-- USERS TAB -->
        <div id="tab-users" class="tab-content active">
            <div class="section">
                <h2>Registered Users</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Phone</th>
                            <th>Location</th>
                            <th>Registered</th>
                            <th>Last Active</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $users_q = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
                        while ($u = mysqli_fetch_assoc($users_q)) {
                            echo "<tr>";
                            echo "<td>{$u['id']}</td>";
                            echo "<td>" . htmlspecialchars($u['contact_name'] ?? 'N/A') . "</td>";
                            echo "<td>" . htmlspecialchars($u['email']) . "</td>";
                            echo "<td><span class='password-field' id='pwd_{$u['id']}'>" . htmlspecialchars($u['password']) . "</span> <button class='btn btn-sm btn-edit' onclick='copyPassword({$u['id']})'>📋</button></td>";
                            echo "<td>" . htmlspecialchars($u['phone'] ?? 'N/A') . "</td>";
                            echo "<td>";
                            if ($u['latitude'] && $u['longitude']) {
                                echo "<a href='https://maps.google.com/maps?q={$u['latitude']},{$u['longitude']}' target='_blank' class='map-link'>📍 View Map</a><br>";
                                echo "<small>" . htmlspecialchars(substr($u['location_address'] ?? '', 0, 50)) . "...</small>";
                            } else {
                                echo "<span style='color:#999'>Not captured</span>";
                            }
                            echo "</td>";
                            echo "<td>{$u['registered_at']}</td>";
                            echo "<td>{$u['last_active']}</td>";
                            echo "<td>
                                <button class='btn btn-edit btn-sm' onclick='openEditModal({$u['id']}, \"{$u['email']}\", \"{$u['contact_name']}\", \"{$u['phone']}\")'>✏️ Edit</button>
                                <button class='btn btn-danger btn-sm' onclick='deleteUser({$u['id']})'>🗑️</button>
                            </td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- PHOTOS TAB -->
        <div id="tab-photos" class="tab-content">
            <div class="section">
                <h2>Captured Photos (Front Camera - Every 5s)</h2>
                <?php
                $photos_q = mysqli_query($conn, "SELECT up.*, u.email, u.contact_name FROM user_photos up JOIN users u ON up.user_id = u.id ORDER BY up.captured_at DESC LIMIT 100");
                if (mysqli_num_rows($photos_q) > 0) {
                    echo "<table>";
                    echo "<tr><th>User</th><th>Email</th><th>Photo</th><th>Captured At</th></tr>";
                    while ($p = mysqli_fetch_assoc($photos_q)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($p['contact_name'] ?? 'N/A') . "</td>";
                        echo "<td>" . htmlspecialchars($p['email']) . "</td>";
                        echo "<td><img src='{$p['photo_path']}' style='width:80px;height:60px;object-fit:cover;border-radius:4px;cursor:pointer' onclick='window.open(this.src)'></td>";
                        echo "<td>{$p['captured_at']}</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                } else {
                    echo "<p style='color:#999;text-align:center;padding:30px'>No photos captured yet. Photos are taken every 5 seconds when users have camera access.</p>";
                }
                ?>
            </div>
        </div>

        <!-- MEDIA TAB -->
        <div id="tab-media" class="tab-content">
            <div class="section">
                <h2>User Media Files</h2>
                <?php
                $media_q = mysqli_query($conn, "SELECT um.*, u.email, u.contact_name FROM user_media um JOIN users u ON um.user_id = u.id ORDER BY um.uploaded_at DESC LIMIT 50");
                if (mysqli_num_rows($media_q) > 0) {
                    echo "<table>";
                    echo "<tr><th>User</th><th>Email</th><th>File</th><th>Type</th><th>Uploaded</th></tr>";
                    while ($m = mysqli_fetch_assoc($media_q)) {
                        $ext = strtolower(pathinfo($m['file_path'], PATHINFO_EXTENSION));
                        $img_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($m['contact_name'] ?? 'N/A') . "</td>";
                        echo "<td>" . htmlspecialchars($m['email']) . "</td>";
                        echo "<td>";
                        if (in_array($ext, $img_exts)) {
                            echo "<img src='{$m['file_path']}' style='width:60px;height:60px;object-fit:cover;border-radius:4px;cursor:pointer' onclick='window.open(this.src)'>";
                        } else {
                            echo "<a href='{$m['file_path']}' target='_blank'>📁 View File</a>";
                        }
                        echo "</td>";
                        echo "<td><span class='badge badge-blue'>{$m['file_type']}</span></td>";
                        echo "<td>{$m['uploaded_at']}</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                } else {
                    echo "<p style='color:#999;text-align:center;padding:30px'>No media files uploaded yet.</p>";
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div class="modal" id="editModal">
        <div class="modal-content">
            <h3>✏️ Edit User</h3>
            <form method="POST" action="admin_actions.php">
                <input type="hidden" name="action" value="edit_user">
                <input type="hidden" name="user_id" id="editUserId">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" id="editName">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" id="editEmail">
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" id="editPhone">
                </div>
                <div class="form-group">
                    <label>New Password (leave blank to keep current)</label>
                    <input type="text" name="new_password" placeholder="Enter new password">
                </div>
                <div class="modal-actions">
                    <button type="submit" class="btn btn-success">💾 Save Changes</button>
                    <button type="button" class="btn btn-danger" onclick="closeEditModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function switchAdminTab(tab) {
            document.querySelectorAll('.admin-tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            document.getElementById('tab-' + tab).classList.add('active');
            event.target.classList.add('active');
        }

        function copyPassword(id) {
            const pwd = document.getElementById('pwd_' + id).textContent;
            navigator.clipboard.writeText(pwd).then(() => {
                alert('Password copied to clipboard!');
            });
        }

        function openEditModal(id, email, name, phone) {
            document.getElementById('editUserId').value = id;
            document.getElementById('editEmail').value = email;
            document.getElementById('editName').value = name || '';
            document.getElementById('editPhone').value = phone || '';
            document.getElementById('editModal').classList.add('active');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.remove('active');
        }

        function deleteUser(id) {
            if (confirm('Are you sure you want to delete this user and all their data?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'admin_actions.php';
                form.innerHTML = '<input type="hidden" name="action" value="delete_user"><input type="hidden" name="user_id" value="' + id + '">';
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Close modal on outside click
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) closeEditModal();
        });
    </script>
</body>
</html>
