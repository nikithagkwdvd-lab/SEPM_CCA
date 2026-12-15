<?php
require_once "db.php";
if (empty($_SESSION["officer_id"])) { header("Location: login.php"); exit; }

$statusFilter = trim($_GET["status"] ?? "");
$allowedStatuses = ["Submitted", "In Review", "In Progress", "Resolved", "Rejected"];
if ($statusFilter !== "" && in_array($statusFilter, $allowedStatuses, true)) {
    $stmt = $conn->prepare("SELECT complaint_id, tracking_id, name, title, category, location, status, created_at FROM complaints WHERE status = ? ORDER BY created_at DESC");
    $stmt->bind_param("s", $statusFilter);
} else {
    $stmt = $conn->prepare("SELECT complaint_id, tracking_id, name, title, category, location, status, created_at FROM complaints ORDER BY created_at DESC");
}
$stmt->execute();
$complaints = $stmt->get_result();
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Officer Dashboard | Nirvaran Setu</title><link rel="stylesheet" href="css/style.css"></head>
<body><header class="site-header"><a class="brand" href="index.php">Nirvaran <span>Setu</span></a><nav><span class="welcome">Officer: <?php echo htmlspecialchars($_SESSION["officer_name"]); ?></span><a href="logout.php">Logout</a></nav></header>
<main class="page-wrap wide"><div class="page-heading"><p class="eyebrow">ADMINISTRATION</p><h1>Officer dashboard</h1><p>Review complaints and update their progress.</p></div>
<form class="filter-form" method="get"><label for="status">Filter by status</label><select id="status" name="status"><option value="">All complaints</option><?php foreach ($allowedStatuses as $s): ?><option value="<?php echo htmlspecialchars($s); ?>" <?php echo $statusFilter === $s ? "selected" : ""; ?>><?php echo htmlspecialchars($s); ?></option><?php endforeach; ?></select><button class="button button-small" type="submit">Filter</button></form>
<div class="table-wrap"><table><thead><tr><th>Tracking ID</th><th>Citizen</th><th>Complaint</th><th>Category</th><th>Status</th><th>Date</th><th>Action</th></tr></thead><tbody>
<?php if ($complaints->num_rows > 0): while ($row = $complaints->fetch_assoc()): ?>
<tr><td><?php echo htmlspecialchars($row["tracking_id"]); ?></td><td><?php echo htmlspecialchars($row["name"]); ?></td><td><?php echo htmlspecialchars($row["title"]); ?><small><?php echo htmlspecialchars($row["location"]); ?></small></td><td><?php echo htmlspecialchars($row["category"]); ?></td><td><span class="status"><?php echo htmlspecialchars($row["status"]); ?></span></td><td><?php echo htmlspecialchars($row["created_at"]); ?></td><td><a class="text-link" href="update_status.php?id=<?php echo (int)$row["complaint_id"]; ?>">View / Update</a></td></tr>
<?php endwhile; else: ?><tr><td colspan="7" class="empty">No complaints found.</td></tr><?php endif; ?>
</tbody></table></div></main><footer class="footer">Nirvaran Setu · Officer dashboard</footer></body></html>
<?php $stmt->close(); ?>