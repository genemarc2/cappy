<?php
include '../includes/auth.php';
include '../includes/db.php';

// RESTORE PRODUCT
if (isset($_POST['restore'])) {
    $id = $_POST['product_id'];

    // Copy back to products
    $stmt = $conn->prepare("INSERT INTO products (name, category, price)
                            SELECT name, category, price 
                            FROM archived_products WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    // Delete from archive
    $stmt = $conn->prepare("DELETE FROM archived_products WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// Fetch archived
$result = $conn->query("SELECT * FROM archived_products ORDER BY date_archived DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Archived Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>📦 Archived Products</h2>
    <a href="products.php" class="btn btn-outline-dark mb-3">⬅ Back to Products</a>

    <?php if ($result->num_rows == 0): ?>
        <div class="alert alert-info mt-4">No archived products found.</div>
    <?php else: ?>
        <div class="row g-3">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-md-3">
                    <div class="card shadow-sm p-3 h-100">
                        <h6 class="mb-2"><?= htmlspecialchars($row['name']) ?></h6>
                        <p class="text-muted mb-1">Category: <strong><?= htmlspecialchars($row['category']) ?></strong></p>
                        <p class="text-muted mb-1">Price: ₱<?= number_format($row['price'], 2) ?></p>
                        <p class="text-muted"><small>Archived: <?= date("M d, Y h:i A", strtotime($row['date_archived'])) ?></small></p>
                        <form method="POST" class="mt-2">
                            <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                            <button type="submit" name="restore" class="btn btn-success w-100">♻ Restore</button>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
