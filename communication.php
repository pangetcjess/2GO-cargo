<?php
include 'session.php';
require 'connection.php';

// Fetch messages (latest 20)
$messages = [];
$query = "SELECT * FROM communications ORDER BY created_at DESC LIMIT 20";
if ($result = $conn->query($query)) {
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
}

// Handle new message submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recipient'], $_POST['message'])) {
    $recipient = $conn->real_escape_string($_POST['recipient']);
    $message = $conn->real_escape_string($_POST['message']);
    $sender = $_SESSION['username'] ?? 'Admin';

    $insert = "INSERT INTO communications (sender, recipient, message, created_at) 
               VALUES ('$sender', '$recipient', '$message', NOW())";
    if ($conn->query($insert)) {
        header("Location: communication.php");
        exit;
    } else {
        $error = "Failed to send message: " . $conn->error;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Communication</title>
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
.card-header { background:#ec4899 !important; color:white !important; }
.btn-pink { background:#ec4899; color:white; border:none; }
.btn-pink:hover { background:#be185d; color:white; }

/* Table */
.scrollable-table { max-height:450px; overflow-y:auto; }
.table-striped tbody tr:nth-of-type(odd) { background:#ffe6f0; }
.table tbody tr:hover { background:#ffcee3; }
.table-dark th { background:#ec4899; color:white; }
.text-muted-small { font-size:0.8rem; color:#6c757d; }

/* Form */
.form-control { border-color:#ec4899; }
.form-label { font-weight:bold; }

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
        <a href="sales.php"><span class="fas fa-coins me-2"></span>Sales</a>
        <a href="communication.php" class="active"><i class="fas fa-comments me-2"></i> Communication</a>
        <a href="reports.php"><i class="fas fa-chart-line me-2"></i> Reports</a>
        <a href="settings.php"><i class="fas fa-cog me-2"></i> Settings</a>
        
    </div>

    <!-- Main Content -->
    <div class="app-content col-md-10">
        <h1 class="mb-4">Communication</h1>

        <?php if(!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

        <!-- New Message Form -->
        <div class="card mb-4 shadow">
            <div class="card-header">Send New Message</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label for="recipient" class="form-label">Recipient</label>
                        <input type="text" name="recipient" id="recipient" class="form-control" required placeholder="Customer or Staff Name">
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea name="message" id="message" class="form-control" rows="3" required placeholder="Type your message here..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-pink"><i class="fas fa-paper-plane"></i> Send</button>
                </form>
            </div>
        </div>

        <!-- Messages Table -->
        <div class="card shadow">
            <div class="card-header">Recent Messages</div>
            <div class="card-body scrollable-table">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Sender</th>
                            <th>Recipient</th>
                            <th>Message</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($messages)): ?>
                            <?php foreach($messages as $m): ?>
                                <tr>
                                    <td><?= htmlspecialchars($m['id']) ?></td>
                                    <td><?= htmlspecialchars($m['sender']) ?></td>
                                    <td><?= htmlspecialchars($m['recipient']) ?></td>
                                    <td><?= htmlspecialchars($m['message']) ?></td>
                                    <td class="text-muted-small"><?= date('M d, Y H:i', strtotime($m['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center text-muted">No messages found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
