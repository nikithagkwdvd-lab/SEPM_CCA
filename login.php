<?php
require_once "db.php";
if (!empty($_SESSION["officer_id"])) {
    header("Location: dashboard.php"); exit;
}
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $stmt = $conn->prepare("SELECT officer_id, username, password, department FROM officers WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $officer = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($officer && password_verify($password, $officer["password"])) {
        session_regenerate_id(true);
        $_SESSION["officer_id"] = $officer["officer_id"];
        $_SESSION["officer_name"] = $officer["username"];
        $_SESSION["department"] = $officer["department"];
        header("Location: dashboard.php"); exit;
    }
    $error = "Invalid username or password.";
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Officer Login | Nirvaran Setu</title><link rel="stylesheet" href="css/style.css"></head>
<body><header class="site-header"><a class="brand" href="index.php">Nirvaran <span>Setu</span></a><nav><a href="index.php">Home</a><a href="register.php">File a Complaint</a><a href="track.php">Track Complaint</a></nav></header>
<main class="page-wrap narrow"><div class="page-heading"><p class="eyebrow">OFFICER ACCESS</p><h1>Officer login</h1><p>Sign in to manage citizen complaints.</p></div>
<?php if ($error): ?><div class="notice error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<form class="form-card" method="post"><div class="form-group"><label for="username">Username</label><input id="username" name="username" required></div><div class="form-group"><label for="password">Password</label><input id="password" name="password" type="password" required></div><button class="button" type="submit">Login</button></form>
<p class="hint">Create your first officer account using the instructions in README.txt.</p></main><footer class="footer">Nirvaran Setu</footer></body></html>