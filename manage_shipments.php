<?php
include 'session.php';
require 'connection.php';

// Fetch dashboard stats
$total_shipments = $conn->query("SELECT COUNT(*) AS total FROM shipments")->fetch_assoc()['total'] ?? 0;
$pending_shipments = $conn->query("SELECT COUNT(*) AS total FROM shipments WHERE status='Pending'")->fetch_assoc()['total'] ?? 0;
$delivered_shipments = $conn->query("SELECT COUNT(*) AS total FROM shipments WHERE status='Delivered'")->fetch_assoc()['total'] ?? 0;

// Fetch recent shipments
$shipments = [];
if ($shipments_result = $conn->query("SELECT * FROM shipments ORDER BY shipment_date DESC LIMIT 20")) {
    while ($row = $shipments_result->fetch_assoc()) {
        $shipments[] = $row;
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
<title>Cargo Admin Dashboard</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: "Segoe UI", sans-serif; background:#fce4ec; margin:0; }

/* Sidebar */
.sidebar { background:#e91e63; color:white; min-height:100vh; padding-top:20px; }
.sidebar h3 { text-align:center; margin-bottom:2rem; font-weight:bold; color:white; }
.sidebar a { color:white; text-decoration:none; padding:10px 20px; display:block; margin-bottom:5px; border-radius:6px; transition:0.2s; }
.sidebar a:hover, .sidebar a.active { background:#d63384; }

/* Navbar */
.top-navbar { background:#e91e63; color:white; padding:0.5rem 1rem; display:flex; justify-content:flex-end; align-items:center; position:sticky; top:0; z-index:1000; }
.top-navbar a { color:white; margin-left:15px; text-decoration:none; }
.top-navbar a:hover { color:#d63384; }

/* Cards */
.card { border-radius:12px; box-shadow:0 0 15px rgba(233, 30, 99, 0.3); }

/* Recent Shipments Table */
.card-header { background: linear-gradient(135deg, #e91e63, #d63384); color:white; }
.scrollable-table { max-height:400px; overflow-y:auto; }
.table-dark th { background: linear-gradient(135deg, #e91e63, #d63384); color:white; }

/* Status Colors */
.text-status-delivered { color:#4caf50; font-weight:bold; }
.text-status-pending { color:#f06292; font-weight:bold; }
.badge.bg-warning.text-dark { background:#f06292; color:white; }

/* Buttons */
.btn-pink { background: linear-gradient(135deg, #e91e63, #d63384); color:white; border:none; }
.btn-pink:hover { background: linear-gradient(135deg, #d63384, #c2256f); color:white; }

/* Notification badge */
.badge.bg-danger { background:#d63384; color:white; }

/* Table adjustments */
.table th, .table td { vertical-align:middle !important; }

/* Search Box */
#shipmentSearch { margin-bottom:15px; }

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
        <a href="dashboard.php" class="active"><i class="fas fa-home me-2"></i> Dashboard</a>
        <a href="manage_shipments.php"><i class="fas fa-box me-2"></i> Manage Shipments</a>
        <a href="tracking.php"><i class="fas fa-truck me-2"></i> Tracking</a>
        <a href="supply.php"><i class="fas fa-warehouse me-2"></i> Supply</a>
        <a href="delivery_reports.php"><i class="fas fa-file-alt me-2"></i> Delivery Reports</a>
        <a href="crm.php"><i class="fas fa-users me-2"></i> Customer Relationship</a>
        <a href="sales.php"><span class="fas fa-coins me-2"></span> Sales</a>
        <a href="communication.php"><i class="fas fa-comments me-2"></i> Communication</a>
        <a href="reports.php"><i class="fas fa-chart-line me-2"></i> Reports</a>
        <a href="settings.php"><i class="fas fa-cog me-2"></i> Settings</a>
    </div>

    <!-- Main Content -->
    <div class="app-content col-md-10">
        <h1 class="mb-4">Welcome, <?= htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?> 👋</h1>

        <!-- Dashboard Cards -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card shadow p-3 text-center">
                    <h6>Total Shipments</h6>
                    <p class="h3 text-primary"><?= $total_shipments ?></p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card shadow p-3 text-center">
                    <h6>Pending Shipments</h6>
                    <p class="h3 text-status-pending"><?= $pending_shipments ?></p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card shadow p-3 text-center">
                    <h6>Delivered Shipments</h6>
                    <p class="h3 text-status-delivered"><?= $delivered_shipments ?></p>
                </div>
            </div>
        </div>

        <!-- Search Box -->
        <input type="text" class="form-control" id="shipmentSearch" placeholder="Search shipments...">

        <!-- Recent Shipments Table -->
        <div class="card shadow">
            <div class="card-header">Recent Shipments</div>
            <div class="card-body scrollable-table">
                <table class="table table-hover table-bordered table-striped" id="shipmentsTable">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Origin</th>
                            <th>Destination</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($shipments)): ?>
                            <?php foreach($shipments as $s): ?>
                                <tr class="shipment-row" data-id="<?= $s['shipment_id'] ?>">
                                    <td><?= htmlspecialchars($s['shipment_id']) ?></td>
                                    <td><?= htmlspecialchars($s['customer_name']) ?></td>
                                    <td><?= htmlspecialchars($s['origin']) ?></td>
                                    <td><?= htmlspecialchars($s['destination']) ?></td>
                                    <td>
                                        <span class="badge <?= $s['status']=='Delivered'?'bg-success':'bg-warning text-dark' ?>">
                                            <?= htmlspecialchars($s['status']) ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($s['shipment_date']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center text-muted">No recent shipments found.</td></tr>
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
// Search/filter shipments
$('#shipmentSearch').on('keyup', function() {
    var value = $(this).val().toLowerCase();
    $('#shipmentsTable tbody tr').filter(function() {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
});

// Clickable row
$('.shipment-row').on('click', function() {
    var shipmentId = $(this).data('id');
    alert('Open details for Shipment ID: ' + shipmentId);
});

// AJAX notifications auto-refresh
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
