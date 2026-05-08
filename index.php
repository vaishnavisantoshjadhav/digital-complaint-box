<?php 
include("db/connection.php");   // ✅ ADD THIS
include("includes/header.php"); 
?>
<?php
// Total complaints
$total_query = "SELECT COUNT(*) AS total FROM complaints";
$total_result = pg_query($conn, $total_query);
$total_row = pg_fetch_assoc($total_result);
$total_complaints = $total_row['total'];

// Resolved complaints
$resolved_query = "SELECT COUNT(*) AS resolved FROM complaints WHERE status='Resolved'";
$resolved_result = pg_query($conn, $resolved_query);
$resolved_row = pg_fetch_assoc($resolved_result);
$resolved_complaints = $resolved_row['resolved'];

// Total users
$user_query = "SELECT COUNT(*) AS users FROM users";
$user_result = pg_query($conn, $user_query);
$user_row = pg_fetch_assoc($user_result);
$total_users = $user_row['users'];
?>

<!-- HERO SECTION -->
<div class="hero">
    <h2>Welcome to Digital Complaint Box</h2>
    <p>Smart, fast and reliable complaint management system for better communication.</p>

    <a href="pages/register.php" class="btn">Get Started</a>
    <a href="pages/login.php" class="btn secondary">Login</a>
</div>

<!-- ===== IMAGE SLIDER ===== -->
<div class="slider">
    <div class="slides">
        <img src="assets/slide1.svg" class="slide active">
        <img src="assets/slide2.svg" class="slide">
        <img src="assets/slide3.svg" class="slide">
    </div>

    <!-- Overlay Text -->
    <div class="slider-text">
        <h2>Submit Complaint Easily</h2>
        <p>User → Admin → Quick Resolution</p>
    </div>
</div>

<!-- FEATURES -->
<div class="features">

    <div class="card" onclick="window.location='pages/complaint.php'">
        <div class="icon">📩</div>
        <h3>Submit Complaint</h3>
        <p>Easily submit complaints anytime from anywhere.</p>
    </div>

    <div class="card" onclick="window.location='pages/track.php'">
        <div class="icon">📊</div>
        <h3>Track Status</h3>
        <p>Check your complaint status in real-time.</p>
    </div>

    <div class="card" onclick="window.location='pages/login.php'">
        <div class="icon">⚡</div>
        <h3>Fast Response</h3>
        <p>Get quick replies from the admin team.</p>
    </div>

</div>

<!-- STATS SECTION (NEW 🔥) -->
<div class="stats">
    <div class="stat-box">
        <h2><?php echo $resolved_complaints; ?>+</h2>
        <p>Complaints Resolved</p>
    </div>

    <div class="stat-box">
        <h2><?php echo $total_users; ?>+</h2>
        <p>Active Users</p>
    </div>

    <div class="stat-box">
        <h2><?php echo $total_complaints; ?>+</h2>
        <p>Total Complaints</p>
    </div>
</div>


<?php include("includes/footer.php"); ?>
