<?php
include 'session.php';
require 'connection.php';

// Fetch overall stats
$total_shipments = $conn->query("SELECT COUNT(*) AS total FROM shipments")->fetch_assoc()['total'] ?? 0;
$total_sales = $conn->query("SELECT SUM(amount) AS total FROM sales")->fetch_assoc()['total'] ?? 0;
$total_customers = $conn->query("SELECT COUNT(*) AS total FROM customers")->fetch_assoc()['total'] ?? 0;
$total_notifications = $conn->query("SELECT COUNT(*) AS total FROM notifications")->fetch_assoc()['total'] ?? 0;

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reports Overview</title>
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
.card-header { background:#ec4899 !important; color:white !important; }
.text-pink { color:#ec4899; font-weight:bold; }

/* Table */
.scrollable-table { max-height:400px; overflow-y:auto; }
.table-striped tbody tr:nth-of-type(odd) { background:#ffe6f0; }
.table tbody tr:hover { background:#ffcee3; }
.table-dark th { background:#ec4899; color:white; }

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
        <a href="reports.php" class="active"><i class="fas fa-chart-line me-2"></i> Reports</a>
        <a href="settings.php"><i class="fas fa-cog me-2"></i> Settings</a>
    </div>

    <!-- Main Content -->
    <div class="app-content col-md-10">
        <h1 class="mb-4">Reports Overview</h1>

        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card shadow p-3 text-center">
                    <h6>Total Shipments</h6>
                    <p class="h3 text-pink"><?= $total_shipments ?></p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card shadow p-3 text-center">
                    <h6>Total Sales</h6>
                    <p class="h3 text-pink"><?= number_format($total_sales,2) ?></p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card shadow p-3 text-center">
                    <h6>Total Customers</h6>
                    <p class="h3 text-pink"><?= $total_customers ?></p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card shadow p-3 text-center">
                    <h6>Notifications</h6>
                    <p class="h3 text-pink"><?= $total_notifications ?></p>
                </div>
            </div>
        </div>

        <!-- Summary Table -->
        <div class="card shadow">
            <div class="card-header">Summary Table</div>
            <div class="card-body scrollable-table">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Type</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>Shipments</td><td><?= $total_shipments ?></td></tr>
                        <tr><td>Sales</td><td><?= number_format($total_sales,2) ?></td></tr>
                        <tr><td>Customers</td><td><?= $total_customers ?></td></tr>
                        <tr><td>Notifications</td><td><?= $total_notifications ?></td></tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
