<?php
include 'session.php';
require 'connection.php';

// Fetch customers
$customers = [];
if ($result = $conn->query("SELECT * FROM customers ORDER BY created_at DESC")) {
    while ($row = $result->fetch_assoc()) {
        $customers[] = $row;
    }
}

// Fetch recent notifications (latest 5)
$notifications = [];
if ($notif_result = $conn->query("SELECT * FROM notifications ORDER BY created_at DESC LIMIT 5")) {
    while ($row = $notif_result->fetch_assoc()) {
        $notifications[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Customer Relationship Management</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: "Segoe UI", sans-serif; background:#f5f5f5; margin:0; }

/* Sidebar */
.sidebar { background:#e91e63; color:white; min-height:100vh; padding-top:20px; }
.sidebar h3 { text-align:center; margin-bottom:2rem; font-weight:bold; color:white; }
.sidebar a { color:white; text-decoration:none; padding:10px 20px; display:block; margin-bottom:5px; border-radius:6px; transition:0.2s; }
.sidebar a:hover, .sidebar a.active { background:#e754ab; }

/* Main content */
.app-content { flex:1; padding:20px; }
.card { border-radius:12px; box-shadow:0 0 15px rgba(231, 84, 171, 0.3); }

/* Table */
.scrollable-table { max-height:500px; overflow-y:auto; }
.table-dark th { background: linear-gradient(135deg, #e754ab, #d63384); color:white; }
.table-striped tbody tr:nth-of-type(odd) { background-color:#fde6f0; }
.table tbody tr:hover { background-color:#fcd7e5; }

/* Status colors */
.text-status-active { color:#e754ab; font-weight:bold; }
.text-status-inactive { color:#f59e0b; font-weight:bold; }

/* Buttons */
.btn-pink { background: linear-gradient(135deg, #e754ab, #d63384); color:white; border:none; }
.btn-pink:hover { background: linear-gradient(135deg, #d63384, #c2256f); color:white; }

/* Search input */
#searchInput { border:2px solid #e754ab; padding:0.5rem; border-radius:8px; width:100%; margin-bottom:15px; }

/* Navbar */
.top-navbar { background:#d63384; color:white; padding:0.5rem 1rem; display:flex; justify-content:flex-end; align-items:center; position:sticky; top:0; z-index:1000; }
.top-navbar a { color:white; margin-left:15px; text-decoration:none; }
.top-navbar a:hover { color:#e754ab; }

/* Notification badge */
.badge.bg-danger { background:#e754ab; color:white; }

/* Dropdown */
.dropdown-menu { max-height:300px; overflow-y:auto; width:300px; }

/* Mobile adjustments */
@media (max-width: 768px) {
    .sidebar { min-height:auto; width:100%; display:flex; flex-direction:row; overflow-x:auto; }
    .sidebar a { margin:0 5px; padding:10px 15px; white-space:nowrap; }
    .app-content { padding:15px 10px; }
}
</style>
</head>
<body>

<!-- Top Navbar -->
<div class="top-navbar">
    <div class="dropdown me-3">
        <a class="text-white dropdown-toggle" href="#" role="button" id="notifDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-bell"></i> Notifications
            <span id="notifCount" class="badge bg-danger"><?= count($notifications) ?></span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notifDropdown" id="notifList">
            <?php if(!empty($notifications)): ?>
                <?php foreach($notifications as $n): ?>
                    <li class="dropdown-item small"><?= htmlspecialchars($n['message']); ?> <br>
                        <span class="text-muted small"><?= date('M d, H:i', strtotime($n['created_at'])); ?></span>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                <?php endforeach; ?>
            <?php else: ?>
                <li class="dropdown-item text-center text-muted">No new notifications</li>
            <?php endif; ?>
        </ul>
    </div>
    <a href="logout.php" class="text-white"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="d-flex flex-wrap">
    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column col-md-2 p-2">
        <h3>Cargo Admin</h3>
        <a href="dashboard.php"><i class="fas fa-home me-2"></i> Dashboard</a>
        <a href="manage_shipments.php"><i class="fas fa-box me-2"></i> Manage Shipments</a>
        <a href="tracking.php"><i class="fas fa-truck me-2"></i> Tracking</a>
        <a href="supply.php"><i class="fas fa-warehouse me-2"></i> Supply</a>
        <a href="delivery_reports.php"><i class="fas fa-file-alt me-2"></i> Delivery Reports</a>
        <a href="crm.php" class="active"><i class="fas fa-users me-2"></i> Customer Relationship</a>
        <a href="sales.php"><span class="fas fa-coins me-2"></span>Sales</a>
        <a href="communication.php"><i class="fas fa-comments me-2"></i> Communication</a>
        <a href="reports.php"><i class="fas fa-chart-line me-2"></i> Reports</a>
        <a href="settings.php"><i class="fas fa-cog me-2"></i> Settings</a>
    </div>

    <!-- Main Content -->
    <div class="app-content col-md-10">
        <h2 class="mb-4">Customer Relationship Management</h2>

        <!-- Search Box -->
        <input type="text" id="searchInput" placeholder="Search by ID, Name, Email, Phone...">

        <!-- Customers Table -->
        <div class="card shadow">
            <div class="card-body scrollable-table p-3">
                <table class="table table-bordered table-striped" id="customersTable">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($customers)): ?>
                            <?php foreach($customers as $c): ?>
                                <tr>
                                    <td><?= htmlspecialchars($c['id']) ?></td>
                                    <td><?= htmlspecialchars($c['name']) ?></td>
                                    <td><?= htmlspecialchars($c['email']) ?></td>
                                    <td><?= htmlspecialchars($c['phone']) ?></td>
                                    <td class="<?= $c['status']=='Active'?'text-status-active':'text-status-inactive' ?>">
                                        <?= htmlspecialchars($c['status']) ?>
                                    </td>
                                    <td><?= htmlspecialchars($c['created_at']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center text-muted">No customers found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
// Live search filter
$('#searchInput').on('keyup', function(){
    var value = $(this).val().toLowerCase();
    $('#customersTable tbody tr').filter(function(){
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
});

// Auto-refresh notifications
function loadNotifications(){
    $.get('fetch_notifications.php', function(data){
        $('#notifList').html(data.list);
        $('#notifCount').text(data.count);
    }, 'json');
}
setInterval(loadNotifications, 10000);
</script>
</body>
</html>
