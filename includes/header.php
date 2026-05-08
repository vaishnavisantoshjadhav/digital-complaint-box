<?php
// Start session (IMPORTANT)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Digital Complaint Box</title>

    <!-- CSS -->
   <link rel="stylesheet" href="/project/css/style.css?v=2">

    <!-- ✅ EMAILJS (ONLY HERE) -->
    <script src="https://cdn.jsdelivr.net/npm/emailjs-com@3/dist/email.min.js"></script>

    <script>
    (function(){
       emailjs.init("sY6N6HTyUfZkOojLK"); // ✅ YOUR CORRECT PUBLIC KEY
    })();
    </script>

</head>
<body>

    <!-- HEADER TITLE -->
    <h1>Digital Complaint Box</h1>
    <hr>

    <!-- NAVBAR -->
    <nav>
        <a href="/project/index.php">Home</a> |
        <a href="/project/pages/register.php">Register</a> |
        <a href="/project/pages/login.php">Login</a> |
        <a href="/project/pages/complaint.php">Complaint</a> |
        <a href="/project/pages/track.php">Track</a> |
        <a href="/project/admin/dashboard.php">Admin</a> |

        <?php if (isset($_SESSION['user_id']) || isset($_SESSION['admin'])) { ?>
            <a href="/project/pages/logout.php">Logout</a>
        <?php } ?>
    </nav>

    <hr>

    <!-- MAIN CONTAINER -->
    <div class="container">
