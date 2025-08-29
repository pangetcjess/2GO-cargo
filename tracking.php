<?php
include 'session.php';
require 'connection.php';

// Fetch all shipments for tracking
$shipments = [];
if ($result = $conn->query("SELECT * FROM shipments ORDER BY shipment_date DESC")) {
    while ($row = $result->fetch_assoc()) {
        $shipments[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cargo Admin - Tracking</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family:"Segoe UI", sans-serif; background:#fce4ec; margin:0; }

/* Sidebar */
.sidebar { background:#e91e63; color:white; min-height:100vh; padding-top:20px; }
.sidebar h3 { text-align:center; margin-bottom:2rem; font-weight:bold; color:white; }
.sidebar a { color:white; text-decoration:none; padding:10px 20px; display:block; margin-bottom:5px; border-radius:6px; transition:0.2s; }
.sidebar a:hover, .sidebar a.active { background:#d63384; }

/* Main content */
.app-content { flex:1; padding:20px; }
.card { border-radius:12px; box-shadow:0 0 15px rgba(233, 30, 99, 0.3); }
.scrollable-table { max-height:500px; overflow-y:auto; }
.table th, .table td { vertical-align:middle !important; }

/* Status Colors */
.text-status-delivered { color:#4caf50; font-weight:bold; }
.text-status-pending { color:#f06292; font-weight:bold; }
.badge.bg-warning.text-dark { background:#f06292; color:white; }

/* Card header */
.card-header { background: linear-gradient(135deg, #e91e63, #d63384); color:white; }

/* Mobile adjustments */
@media (max-width: 768px) {
    .sidebar { min-height:auto; width:100%; display:flex; flex-direction:row; overflow-x:auto; }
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
        <a href="tracking.php" class="active"><i class="fas fa-truck me-2"></i> Tracking</a>
        <a href="supply.php"><i class="fas fa-warehouse me-2"></i> Supply</a>
        <a href="delivery_reports.php"><i class="fas fa-file-alt me-2"></i> Delivery Reports</a>
        <a href="crm.php"><i class="fas fa-users me-2"></i> Customer Relationship</a>
        <a href="sales.php"><span class="fas fa-coins me-2"></span> Sales</a>
        <a href="communication.php"><i class="fas fa-comments me-2"></i> Communication</a>
        <a href="reports.php"><i class="fas fa-chart-line me-2"></i> Reports</a>
        <a href="settings.php"><i class="fas fa-cog me-2"></i> Settings</a>
        <a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="app-content col-md-10">
        <h1 class="mb-4">Shipment Tracking</h1>

        <!-- Search -->
        <div class="mb-3">
            <input type="text" id="searchInput" class="form-control" placeholder="Search by ID, Customer, Origin, Destination...">
        </div>

        <!-- Shipments Table -->
        <div class="card shadow">
            <div class="card-header">All Shipments</div>
            <div class="card-body scrollable-table">
                <table class="table table-hover table-bordered table-striped" id="trackingTable">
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
                        <?php if(!empty($shipments)): ?>
                            <?php foreach($shipments as $s): ?>
                                <tr>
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
                            <tr><td colspan="6" class="text-center text-muted">No shipments found.</td></tr>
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
// Filter table on search
$('#searchInput').on('keyup', function(){
    var value = $(this).val().toLowerCase();
    $('#trackingTable tbody tr').filter(function(){
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
});
</script>
</body>
</html>
