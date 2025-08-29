<?php
include 'session.php';
require 'connection.php';

// Fetch sales stats
$total_sales = $conn->query("SELECT COUNT(*) AS total FROM sales")->fetch_assoc()['total'] ?? 0;
$pending_sales = $conn->query("SELECT COUNT(*) AS total FROM sales WHERE status='Pending'")->fetch_assoc()['total'] ?? 0;
$completed_sales = $conn->query("SELECT COUNT(*) AS total FROM sales WHERE status='Paid'")->fetch_assoc()['total'] ?? 0;

// Fetch recent sales
$sales = [];
$query = "SELECT sa.*, sh.customer_name, sh.origin, sh.destination
          FROM sales sa
          JOIN shipments sh ON sa.shipment_id = sh.shipment_id
          ORDER BY sa.created_at DESC LIMIT 20";
if ($result = $conn->query($query)) {
    while ($row = $result->fetch_assoc()) {
        $sales[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sales Management</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family:"Segoe UI", sans-serif; background:#f5f5f5; margin:0; }

/* Sidebar */
.sidebar { background:#be185d; color:white; min-height:100vh; padding-top:20px; }
.sidebar h3 { text-align:center; margin-bottom:2rem; font-weight:bold; }
.sidebar a { color:white; text-decoration:none; padding:10px 20px; display:block; margin-bottom:5px; border-radius:6px; transition:0.2s; }
.sidebar a:hover, .sidebar a.active { background:#ec4899; }

/* Main Content */
.app-content { flex:1; padding:20px; }

/* Cards */
.card { border-radius:12px; box-shadow:0 3px 10px rgba(0,0,0,0.1); }
.card h6 { color:#ffffff; margin-bottom:0.5rem; }
.card .h3 { color:white; }

/* Sales status */
.text-status-paid { color:#16a34a; font-weight:bold; }
.text-status-pending { color:#f59e0b; font-weight:bold; }

/* Table */
.scrollable-table { max-height:450px; overflow-y:auto; }
.table-dark th { background:#ec4899; color:white; }
.table-striped tbody tr:nth-of-type(odd) { background:#ffe6f0; }
.table tbody tr:hover { background:#ffcee3; }

/* Search input */
#salesSearch { border-color:#ec4899; margin-bottom:1rem; }

/* Mobile adjustments */
@media (max-width: 768px) {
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
        <a href="sales.php" class="active"><i class="fas fa-coins me-2"></i> Sales</a>
        <a href="communication.php"><i class="fas fa-comments me-2"></i> Communication</a>
        <a href="reports.php"><i class="fas fa-chart-line me-2"></i> Reports</a>
        <a href="settings.php"><i class="fas fa-cog me-2"></i> Settings</a>
        <a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="app-content col-md-10">
        <h1 class="mb-4">Sales Management</h1>

        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card text-center" style="background:#ec4899;">
                    <h6>Total Sales</h6>
                    <p class="h3"><?= $total_sales ?></p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card text-center" style="background:#f59e0b;">
                    <h6>Pending Payments</h6>
                    <p class="h3"><?= $pending_sales ?></p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card text-center" style="background:#16a34a;">
                    <h6>Completed Payments</h6>
                    <p class="h3"><?= $completed_sales ?></p>
                </div>
            </div>
        </div>

        <!-- Search -->
        <input type="text" id="salesSearch" class="form-control" placeholder="Search by customer, shipment, status...">

        <!-- Recent Sales Table -->
        <div class="card shadow">
            <div class="card-header text-white" style="background:#be185d;">Recent Sales</div>
            <div class="card-body scrollable-table">
                <table class="table table-bordered table-striped" id="salesTable">
                    <thead class="table-dark">
                        <tr>
                            <th>Sale ID</th>
                            <th>Customer</th>
                            <th>Shipment</th>
                            <th>Origin</th>
                            <th>Destination</th>
                            <th>Payment Method</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($sales)): ?>
                            <?php foreach($sales as $s): ?>
                                <tr>
                                    <td><?= htmlspecialchars($s['id']) ?></td>
                                    <td><?= htmlspecialchars($s['customer_name']) ?></td>
                                    <td><?= htmlspecialchars($s['shipment_id']) ?></td>
                                    <td><?= htmlspecialchars($s['origin']) ?></td>
                                    <td><?= htmlspecialchars($s['destination']) ?></td>
                                    <td><?= number_format($s['amount'],2) ?></td>
                                    <td><?= htmlspecialchars($s['payment_method']) ?></td>
                                    <td class="<?= $s['status']=='Paid'?'text-status-paid':'text-status-pending' ?>">
                                        <?= htmlspecialchars($s['status']) ?>
                                    </td>
                                    <td><?= htmlspecialchars($s['created_at']) ?></td>
                                    <td>
                                        <a href="view_sale.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-primary">View</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="10" class="text-center text-muted">No sales found.</td></tr>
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
// Table search filter
$('#salesSearch').on('keyup', function(){
    var value = $(this).val().toLowerCase();
    $('#salesTable tbody tr').filter(function(){
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
    });
});
</script>
</body>
</html>
