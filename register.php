<?php
require_once "db.php";
$message = "";
$trackingId = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $location = trim($_POST["location"] ?? "");

    if ($name === "" || $email === "" || $phone === "" || $title === "" ||
        $description === "" || $category === "" || $location === "") {
        $message = "Please complete all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $message = "Please enter a valid 10-digit phone number.";
    } else {
        // Generate a readable tracking ID and check that it is unique.
        do {
            $trackingId = "NS-" . date("Y") . "-" . strtoupper(bin2hex(random_bytes(3)));
            $check = $conn->prepare("SELECT complaint_id FROM complaints WHERE tracking_id = ?");
            $check->bind_param("s", $trackingId);
            $check->execute();
            $exists = $check->get_result()->num_rows > 0;
            $check->close();
        } while ($exists);

        $stmt = $conn->prepare(
            "INSERT INTO complaints (tracking_id, name, email, phone, title, description, category, location, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Submitted')"
        );
        $stmt->bind_param("ssssssss", $trackingId, $name, $email, $phone, $title, $description, $category, $location);
        if ($stmt->execute()) {
            $message = "Your complaint has been registered successfully.";
        } else {
            $message = "Unable to submit your complaint. Please try again.";
            $trackingId = "";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File a Complaint | Nirvaran Setu</title><link rel="stylesheet" href="css/style.css">
    <script src="js/validation.js" defer></script>
</head>
<body>
<header class="site-header"><a class="brand" href="index.php">Nirvaran <span>Setu</span></a>
<nav><a href="index.php">Home</a><a href="register.php">File a Complaint</a><a href="track.php">Track Complaint</a><a href="schemes.php">Schemes</a><a href="login.php">Officer Login</a></nav></header>
<main class="page-wrap">
    <div class="page-heading"><p class="eyebrow">CITIZEN SERVICES</p><h1>File a complaint</h1><p>Provide the details below. Fields marked are required.</p></div>
    <?php if ($message !== ""): ?>
        <div class="notice <?php echo $trackingId ? "success" : "info"; ?>">
            <?php echo htmlspecialchars($message); ?>
            <?php if ($trackingId): ?><br><strong>Your tracking ID: <?php echo htmlspecialchars($trackingId); ?></strong><br>Please save this ID to track your complaint.<?php endif; ?>
        </div>
    <?php endif; ?>
    <form class="form-card" method="post" action="register.php" onsubmit="return validateComplaintForm();">
        <div class="form-grid">
            <div class="form-group"><label for="name">Full name</label><input id="name" name="name" required maxlength="100" value="<?php echo htmlspecialchars($_POST["name"] ?? ""); ?>"></div>
            <div class="form-group"><label for="email">Email address</label><input id="email" name="email" type="email" required maxlength="100" value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>"></div>
            <div class="form-group"><label for="phone">Phone number</label><input id="phone" name="phone" inputmode="numeric" maxlength="10" required value="<?php echo htmlspecialchars($_POST["phone"] ?? ""); ?>"></div>
            <div class="form-group"><label for="category">Complaint category</label>
                <select id="category" name="category" required>
                    <option value="">Select category</option>
                    <?php foreach (["Water Supply","Roads and Potholes","Electricity","Sanitation and Waste","Public Health","Other"] as $cat): ?>
                    <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo (($_POST["category"] ?? "") === $cat) ? "selected" : ""; ?>><?php echo htmlspecialchars($cat); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group full"><label for="title">Complaint title</label><input id="title" name="title" required maxlength="150" value="<?php echo htmlspecialchars($_POST["title"] ?? ""); ?>"></div>
            <div class="form-group full"><label for="location">Location / locality</label><input id="location" name="location" required maxlength="150" value="<?php echo htmlspecialchars($_POST["location"] ?? ""); ?>"></div>
            <div class="form-group full"><label for="description">Describe the issue</label><textarea id="description" name="description" rows="5" required maxlength="3000"><?php echo htmlspecialchars($_POST["description"] ?? ""); ?></textarea></div>
        </div>
        <button class="button" type="submit">Submit Complaint</button>
    </form>
</main>
<footer class="footer">Nirvaran Setu · Your voice matters</footer>
</body></html>