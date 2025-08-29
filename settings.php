<?php
include 'session.php';
require 'connection.php';

// Fetch current settings (from `settings` table)
$settings = [];
if ($result = $conn->query("SELECT * FROM settings LIMIT 1")) {
    $settings = $result->fetch_assoc() ?? [];
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $system_name = $conn->real_escape_string($_POST['system_name'] ?? '');
    $admin_email = $conn->real_escape_string($_POST['admin_email'] ?? '');
    $admin_password = $_POST['admin_password'] ?? '';

    $update_sql = "UPDATE settings SET system_name='$system_name', admin_email='$admin_email'";
    if (!empty($admin_password)) {
        $hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);
        $update_sql .= ", admin_password='$hashed_password'";
    }
    $update_sql .= " LIMIT 1";

    if ($conn->query($update_sql)) {
        $message = "Settings updated successfully.";
    } else {
        $error = "Error updating settings: " . $conn->error;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>System Settings</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family:"Segoe UI",sans-serif; background:#f5f5f5; margin:0; }

/* Sidebar */
.sidebar { background:#be185d; color:white; min-height:100vh; padding-top:20px; }
.sidebar h3 { text-align:center; margin-bottom:2rem; font-weight:bold; }
.sidebar a { color:white; text-decoration:none; padding:10px 20px; display:block; margin-bottom:5px; border-radius:6px; transition:0.2s; }
.sidebar a:hover, .sidebar a.active { background:#ec4899; }

/* Main content */
.app-content { flex:1; padding:20px; }

/* Cards */
.card { border-radius:12px; box-shadow:0 3px 10px rgba(0,0,0,0.1); }

/* Buttons */
.btn-pink { background:#ec4899; border:none; color:white; }
.btn-pink:hover { background:#d63384; }

/* Alerts */
.alert { border-radius:8px; }

/* Mobile adjustments */
@media (max-width:768px){
    .sidebar { width:100%; min-height:auto; display:flex; flex-direction:row; overflow-x:auto; }
    .sidebar a { margin:0 5px; padding:10px 15px; white-space:nowrap; }
    .app-content { padding:15px 10px; }
}
</style>
</head>
<body>

<div class="d-flex flex-wrap">
    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column col-md-2 p-2">
        <h3>Cargo Admin</h3>
        <a href="dashboard.php"><i class="fas fa-home me-2"></i> Dashboard</a>
        <a href="manage_shipments.php"><i class="fas fa-box me-2"></i> Manage Shipments</a>
        <a href="tracking.php"><i class="fas fa-truck me-2"></i> Tracking</a>
        <a href="supply.php"><i class="fas fa-warehouse me-2"></i> Supply</a>
        <a href="delivery_reports.php"><i class="fas fa-file-alt me-2"></i> Delivery Reports</a>
        <a href="crm.php"><i class="fas fa-users me-2"></i> Customer Relationship</a>
        <a href="sales.php"><span class="fas fa-coins me-2"></span>Sales</a>
        <a href="communication.php"><i class="fas fa-comments me-2"></i> Communication</a>
        <a href="reports.php"><i class="fas fa-chart-line me-2"></i> Reports</a>
        <a href="settings.php" class="active"><i class="fas fa-cog me-2"></i> Settings</a>
    </div>

    <!-- Main Content -->
    <div class="app-content col-md-10">
        <h1 class="mb-4">System Settings</h1>

        <?php if(!empty($message)): ?>
            <div class="alert alert-success"><?= $message ?></div>
        <?php endif; ?>
        <?php if(!empty($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <div class="card shadow p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">System Name</label>
                    <input type="text" name="system_name" class="form-control" value="<?= htmlspecialchars($settings['system_name'] ?? '2GO System') ?>" placeholder="Enter system name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Admin Email</label>
                    <input type="email" name="admin_email" class="form-control" value="<?= htmlspecialchars($settings['admin_email'] ?? '') ?>" placeholder="Enter admin email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Admin Password (leave blank to keep current)</label>
                    <input type="password" name="admin_password" class="form-control" placeholder="Enter new password">
                </div>
                <button type="submit" class="btn btn-pink"><i class="fas fa-save me-2"></i> Save Settings</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
