<?php
include '../includes/auth.php';
include '../includes/db.php';

// Handle Restore Request
if (isset($_POST['restore'])) {
    $id = $_POST['material_id'];

    $result = $conn->query("SELECT * FROM archived_materials WHERE id=$id");
    if ($result && $material = $result->fetch_assoc()) {
        // Insert back to materials with category
        $stmt = $conn->prepare("INSERT INTO materials (name, category, stock_quantity, minimum_threshold) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssdd", $material['name'], $material['category'], $material['stock_quantity'], $material['minimum_threshold']);
        $stmt->execute();
        $stmt->close();

        // Remove from archived table
        $conn->query("DELETE FROM archived_materials WHERE id=$id");
    }
}

// Fetch all archived materials (Alphabetical)
$archived = $conn->query("SELECT * FROM archived_materials ORDER BY name ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Archived Materials</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2>📦 Archived Materials</h2>

        <?php if ($archived->num_rows === 0): ?>
            <div class="alert alert-info mt-4">No archived materials.</div>
        <?php else: ?>
            <div class="row mt-4">
                <?php while ($row = $archived->fetch_assoc()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
                                <p class="card-text mb-1"><strong>Category:</strong> <?= htmlspecialchars($row['category']) ?></p>
                                <p class="card-text mb-1"><strong>Stock Qty:</strong> <?= htmlspecialchars($row['stock_quantity']) ?></p>
                                <p class="card-text mb-1"><strong>Threshold:</strong> <?= htmlspecialchars($row['minimum_threshold']) ?></p>
                                <p class="card-text text-muted"><small>Archived: <?= date('M d, Y h:i A', strtotime($row['date_archived'])) ?></small></p>
                                <form method="POST" class="mt-2">
                                    <input type="hidden" name="material_id" value="<?= $row['id'] ?>">
                                    <button name="restore" class="btn btn-success btn-sm" onclick="return confirm('Restore this material?')">Restore</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>

        <a href="materials.php" class="btn btn-secondary mt-3">← Back to Materials</a>
    </div>
</body>
</html>
