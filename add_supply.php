<?php
include 'session.php';
require 'connection.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_name = $conn->real_escape_string($_POST['item_name'] ?? '');
    $category = $conn->real_escape_string($_POST['category'] ?? '');
    $quantity = (int)($_POST['quantity'] ?? 0);

    if ($item_name && $category && $quantity >= 0) {
        $sql = "INSERT INTO supplies (item_name, category, quantity) VALUES ('$item_name', '$category', $quantity)";
        if ($conn->query($sql)) {
            $message = "Supply added successfully!";
        } else {
            $message = "Error: " . $conn->error;
        }
    } else {
        $message = "Please fill in all fields correctly.";
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Supply</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: "Segoe UI", sans-serif; background:#f5f5f5; margin:0; }

/* Card */
.card { border-radius:12px; box-shadow:0 3px 10px rgba(0,0,0,0.1); }

/* Buttons */
.btn-pink { background:#ec4899; border:none; color:white; }
.btn-pink:hover { background:#d63384; }

.btn-secondary { background:#6c757d; border:none; }

/* Mobile adjustments */
@media (max-width:768px){
    .container { padding:15px; }
}
</style>
</head>
<body>

<div class="container mt-5">
    <div class="card p-4">
        <h2 class="mb-4">Add New Supply</h2>

        <?php if($message): ?>
            <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST" action="add_supply.php">
            <div class="mb-3">
                <label for="item_name" class="form-label">Item Name</label>
                <input type="text" name="item_name" id="item_name" class="form-control" required placeholder="Enter item name">
            </div>
            <div class="mb-3">
                <label for="category" class="form-label">Category</label>
                <input type="text" name="category" id="category" class="form-control" required placeholder="Enter category">
            </div>
            <div class="mb-3">
                <label for="quantity" class="form-label">Quantity</label>
                <input type="number" name="quantity" id="quantity" class="form-control" min="0" required placeholder="Enter quantity">
            </div>

            <button type="submit" class="btn btn-pink"><i class="fas fa-plus me-2"></i> Add Supply</button>
            <a href="supply.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i> Back</a>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
