<?php
// DB connection
include '../includes/check.php'; // Ensure this sets up $conn
include '../includes/header.php'; 

$cutoffDate = date('Y-m-15', strtotime('first day of last month'));

// CSV Export Handling
if (isset($_POST['export_csv'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="active_stores_till_' . $cutoffDate . '.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['Store ID', 'Store Name', 'Active Date Time']);

    $sql = "
        SELECT id, store_name, active_date_time
        FROM stores
        WHERE status = 1
          AND id NOT IN (0, 507)
          AND DATE(active_date_time) <= ?
        ORDER BY active_date_time
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $cutoffDate);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [$row['id'], $row['store_name'], $row['active_date_time']]);
    }

    fclose($output);
    exit;
}

// Normal display logic
$sql = "
    SELECT id, store_name, active_date_time
    FROM stores
    WHERE status = 1
      AND id NOT IN (0, 507)
      AND DATE(active_date_time) <= ?
    ORDER BY active_date_time
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $cutoffDate);
$stmt->execute();
$result = $stmt->get_result();

$stores = [];
while ($row = $result->fetch_assoc()) {
    $stores[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Active Stores till <?= $cutoffDate ?></title>
</head>
<body class="p-4 bg-light">
<div class="container">
    <h3 class="mb-4">📋 Active Stores till <strong><?= $cutoffDate ?></strong></h3>

    <form method="post" class="mb-3">
        <button type="submit" name="export_csv" class="btn btn-success btn-sm">⬇️ Export CSV</button>
    </form>

    <table class="table table-bordered table-striped table-hover" id="storeTable">
        <thead class="thead-dark">
            <tr>
                <th>#</th>
                <th>Store ID</th>
                <th>Store Name</th>
                <th>Active Date Time</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($stores) === 0): ?>
                <tr><td colspan="4" class="text-center text-danger">No active stores found till <?= $cutoffDate ?>.</td></tr>
            <?php else: ?>
                <?php foreach ($stores as $i => $store): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($store['id']) ?></td>
                        <td><?= htmlspecialchars($store['store_name']) ?></td>
                        <td><?= htmlspecialchars($store['active_date_time']) ?></td>
                    </tr>
                <?php endforeach ?>
            <?php endif ?>
        </tbody>
    </table>
</div>
</body>
<script>
$(document).ready(function() {
    $('#storeTable').DataTable({
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        order: [[3, 'asc']] // Sort by active_date_time
    });
});
</script>
</html>
