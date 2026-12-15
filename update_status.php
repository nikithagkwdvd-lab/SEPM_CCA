<?php
require_once "db.php";
if (empty($_SESSION["officer_id"])) { header("Location: login.php"); exit; }
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) { header("Location: dashboard.php"); exit; }

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $status = $_POST["status"] ?? "";
    $remarks = trim($_POST["remarks"] ?? "");
    $allowed = ["Submitted", "In Review", "In Progress", "Resolved", "Rejected"];
    if (in_array($status, $allowed, true)) {
        $stmt = $conn->prepare("UPDATE complaints SET status = ?, remarks = ? WHERE complaint_id = ?");
        $stmt->bind_param("ssi", $status, $remarks, $id);
        if ($stmt->execute() && $stmt->affected_rows >= 0) $message = "Complaint updated successfully.";
        else $message = "Unable to update complaint.";
        $stmt->close();
    } else {
        $message = "Invalid status selected.";
    }
}
$stmt = $conn->prepare("SELECT * FROM complaints WHERE complaint_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$complaint = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$complaint) { header("Location: dashboard.php"); exit; }
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Update Complaint | Nirvaran Setu</title><link rel="stylesheet" href="css/style.css"></head>
<body><header class="site-header"><a class="brand" href="index.php">Nirvaran <span>Setu</span></a><nav><a href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a></nav></header>
<main class="page-wrap narrow"><div class="page-heading"><p class="eyebrow">COMPLAINT MANAGEMENT</p><h1>Complaint details</h1></div>
<?php if ($message): ?><div class="notice success"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
<section class="result-card"><p class="eyebrow"><?php echo htmlspecialchars($complaint["tracking_id"]); ?></p><h2><?php echo htmlspecialchars($complaint["title"]); ?></h2><p><?php echo nl2br(htmlspecialchars($complaint["description"])); ?></p><div class="details-grid"><div><small>Citizen</small><strong><?php echo htmlspecialchars($complaint["name"]); ?></strong></div><div><small>Phone</small><strong><?php echo htmlspecialchars($complaint["phone"]); ?></strong></div><div><small>Email</small><strong><?php echo htmlspecialchars($complaint["email"]); ?></strong></div><div><small>Category</small><strong><?php echo htmlspecialchars($complaint["category"]); ?></strong></div><div><small>Location</small><strong><?php echo htmlspecialchars($complaint["location"]); ?></strong></div></div></section>
<form class="form-card" method="post"><div class="form-group"><label for="status">Update status</label><select id="status" name="status" required><?php foreach (["Submitted", "In Review", "In Progress", "Resolved", "Rejected"] as $s): ?><option value="<?php echo htmlspecialchars($s); ?>" <?php echo $complaint["status"] === $s ? "selected" : ""; ?>><?php echo htmlspecialchars($s); ?></option><?php endforeach; ?></select></div><div class="form-group"><label for="remarks">Officer remarks</label><textarea id="remarks" name="remarks" rows="4"><?php echo htmlspecialchars($complaint["remarks"] ?? ""); ?></textarea></div><button class="button" type="submit">Save Update</button><a class="button button-outline" href="dashboard.php">Back to Dashboard</a></form>
</main><footer class="footer">Nirvaran Setu</footer></body></html>