<?php
session_start();
include("../includes/header.php");
include("../db/connection.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$query = "
    SELECT c.*, u.email 
    FROM complaints c
    JOIN users u ON c.user_id = u.user_id
    WHERE c.complaint_id=$1
";
$res = pg_query_params($conn, $query, array($id));
$data = pg_fetch_assoc($res);
?>

<h2>✅ Resolve Complaint</h2>

<div class="complaint-box">
    <p><b>Department:</b> <?php echo htmlspecialchars($data['department']); ?></p>
    <p><b>Type:</b> <?php echo htmlspecialchars($data['complaint_type']); ?></p>
    <p><b>Description:</b> <?php echo htmlspecialchars($data['description']); ?></p>
</div>

<form onsubmit="return sendResolveEmail(event)">
    <textarea id="resolveMsg" placeholder="Type resolve message..." required></textarea><br><br>
    <button type="submit" id="resolveBtn">Send Resolve Mail</button>
</form>

<?php include("../includes/footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/emailjs-com@3/dist/email.min.js"></script>

<script>
(function(){
    emailjs.init("sY6N6HTyUfZkOojLK");
})();

function sendResolveEmail(e) {
    e.preventDefault();

    var btn = document.getElementById("resolveBtn");
    btn.disabled = true;

    var message = document.getElementById("resolveMsg").value;

    emailjs.send("service_1gxh3pr", "template_x9ehwon", {
        department: "<?php echo addslashes($data['department']); ?>",
        type: "<?php echo addslashes($data['complaint_type']); ?>",
        message: "Your complaint has been RESOLVED.\n\n" + message,
        email: "<?php echo addslashes($data['email']); ?>"
    })
    .then(function() {

        alert("Resolve Email Sent ✅");

        window.location.href = "update_status.php?id=<?php echo $id; ?>&msg=" + encodeURIComponent(message);

    }, function(error) {
        console.log(error);
        alert("Email Failed ❌");
        btn.disabled = false;
    });

    return false;
}
</script>
