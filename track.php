<?php
require_once "db.php";
$complaint = null;
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $trackingId = strtoupper(trim($_POST["tracking_id"] ?? ""));
    if ($trackingId !== "") {
        $stmt = $conn->prepare("SELECT tracking_id, title, description, category, location, status, remarks, created_at FROM complaints WHERE tracking_id = ?");
        $stmt->bind_param("s", $trackingId);
        $stmt->execute();
        $complaint = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$complaint) $error = "No complaint was found with that tracking ID.";
    } else {
        $error = "Please enter your tracking ID.";
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Track Complaint | Nirvaran Setu</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<header class="site-header"><a class="brand" href="index.php">Nirvaran <span>Setu</span></a><nav><a href="index.php">Home</a><a href="register.php">File a Complaint</a><a href="track.php">Track Complaint</a><a href="schemes.php">Schemes</a><a href="login.php">Officer Login</a></nav></header>
<main class="page-wrap narrow">
    <div class="page-heading"><p class="eyebrow">COMPLAINT STATUS</p><h1>Track your complaint</h1><p>Enter the tracking ID provided when you submitted your complaint.</p></div>
    <form class="form-card" method="post" action="track.php"><div class="form-group"><label for="tracking_id">Tracking ID</label><input id="tracking_id" name="tracking_id" placeholder="Example: NS-2026-A1B2C3" required></div><button class="button" type="submit">Check Status</button></form>
    <?php if ($error): ?><div class="notice error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <?php if ($complaint): ?>
    <section class="result-card">
        <div class="result-top"><div><p class="eyebrow">TRACKING ID</p><h2><?php echo htmlspecialchars($complaint["tracking_id"]); ?></h2></div><span class="status"><?php echo htmlspecialchars($complaint["status"]); ?></span></div>
        <h3><?php echo htmlspecialchars($complaint["title"]); ?></h3>
        <p><?php echo nl2br(htmlspecialchars($complaint["description"])); ?></p>
        <div class="details-grid"><div><small>Category</small><strong><?php echo htmlspecialchars($complaint["category"]); ?></strong></div><div><small>Location</small><strong><?php echo htmlspecialchars($complaint["location"]); ?></strong></div><div><small>Submitted</small><strong><?php echo htmlspecialchars($complaint["created_at"]); ?></strong></div></div>
        <div class="remarks"><strong>Officer remarks</strong><p><?php echo $complaint["remarks"] ? nl2br(htmlspecialchars($complaint["remarks"])) : "No remarks have been added yet."; ?></p></div>
    </section>
    <?php endif; ?>
</main><footer class="footer">Nirvaran Setu · Your voice matters</footer></body></html>