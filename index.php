<?php
require_once "db.php";
$total = 0;
$result = $conn->query("SELECT COUNT(*) AS total FROM complaints");
if ($result) {
    $total = (int)$result->fetch_assoc()["total"];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nirvaran Setu | Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
    <a class="brand" href="index.php">Nirvaran <span>Setu</span></a>
    <nav>
        <a href="index.php">Home</a>
        <a href="register.php">File a Complaint</a>
        <a href="track.php">Track Complaint</a>
        <a href="schemes.php">Schemes</a>
        <a href="about.php">About</a>
        <a class="nav-login" href="login.php">Officer Login</a>
    </nav>
</header>

<main>
    <section class="hero">
        <div class="hero-content">
            <p class="eyebrow">A BRIDGE TO RESOLUTION</p>
            <h1>Your voice matters.<br><span>Your issues deserve action.</span></h1>
            <p class="hero-text">Nirvaran Setu helps citizens submit civic complaints and follow their progress transparently.</p>
            <div class="hero-actions">
                <a class="button" href="register.php">File a Complaint</a>
                <a class="button button-outline" href="track.php">Track a Complaint</a>
            </div>
        </div>
        <div class="hero-card">
            <div class="hero-icon">✓</div>
            <h3>One platform. Clear updates.</h3>
            <p>Submit an issue, keep your tracking ID, and check its status whenever you need.</p>
            <div class="stat"><strong><?php echo $total; ?></strong><span>complaints registered</span></div>
        </div>
    </section>

    <section class="section">
        <div class="section-heading">
            <p class="eyebrow">HOW IT WORKS</p>
            <h2>Simple steps towards resolution</h2>
        </div>
        <div class="steps-grid">
            <article class="info-card"><span class="step-number">01</span><h3>Submit</h3><p>Tell us about the civic issue and where it occurred.</p></article>
            <article class="info-card"><span class="step-number">02</span><h3>Track</h3><p>Use your unique tracking ID to check complaint progress.</p></article>
            <article class="info-card"><span class="step-number">03</span><h3>Resolve</h3><p>Officers review complaints and update their status.</p></article>
        </div>
    </section>
</main>
<footer class="footer">© <?php echo date("Y"); ?> Nirvaran Setu · Digital grievance management</footer>
</body>
</html>