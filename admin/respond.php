<?php
session_start();
include("../includes/header.php");
include("../db/connection.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

// Get complaint + email
$complaint_query = "
    SELECT c.*, u.email 
    FROM complaints c
    JOIN users u ON c.user_id = u.user_id
    WHERE c.complaint_id=$1
";
$complaint_res = pg_query_params($conn, $complaint_query, array($id));
$complaint = pg_fetch_assoc($complaint_res);

// Get responses
$response_query = "SELECT * FROM responses WHERE complaint_id=$1 ORDER BY created_at ASC";
$response_res = pg_query_params($conn, $response_query, array($id));

// Insert response
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $response = $_POST['response'];

    $query = "INSERT INTO responses (complaint_id, response, type) VALUES ($1, $2, 'response')";
    pg_query_params($conn, $query, array($id, $response));

    pg_query($conn, "UPDATE complaints SET status='In Progress' WHERE complaint_id=$id");

    header("Location: respond.php?id=$id");
    exit();
}
?>

<h2>💬 Respond to Complaint</h2>

<div class="complaint-box">
    <p><b>Department:</b> <?php echo htmlspecialchars($complaint['department']); ?></p>
    <p><b>Type:</b> <?php echo htmlspecialchars($complaint['complaint_type']); ?></p>
    <p><b>Description:</b> <?php echo htmlspecialchars($complaint['description']); ?></p>
</div>

<?php if($complaint['status'] != 'Resolved') { ?>
<div style="margin:15px 0;">
    <a href="resolve.php?id=<?php echo $id; ?>" 
       onclick="return confirm('Are you sure you want to resolve this complaint?')">
        <button style="background:green; color:white; padding:10px 15px; border:none; border-radius:5px;">
            ✅ Mark as Resolved
        </button>
    </a>
</div>
<?php } ?>

<div class="chat-box">
<?php while ($row = pg_fetch_assoc($response_res)) { ?>
    <div class="message admin" 
         style="<?php echo (isset($row['type']) && $row['type']=='resolved') ? 'background:#d4edda;' : ''; ?>">
         
        <?php if(isset($row['type']) && $row['type']=='resolved') echo "<b>✔ Resolved:</b><br>"; ?>
        
        <?php echo nl2br(htmlspecialchars(trim($row['response']))); ?>
        <br>
        <small><?php echo $row['created_at']; ?></small>
    </div>
<?php } ?>
</div>

<form method="POST" onsubmit="return sendEmail(event)">
    <textarea name="response" id="responseBox" placeholder="Type your reply..." required></textarea>
    <button type="submit">Send</button>
</form>

<?php include("../includes/footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/emailjs-com@3/dist/email.min.js"></script>

<script>
(function(){
  emailjs.init("sY6N6HTyUfZkOojLK");
})();

function sendEmail(e) {
    e.preventDefault();

    var message = document.getElementById("responseBox").value;

    emailjs.send("service_1gxh3pr", "template_x9ehwon", {
        department: "<?php echo addslashes($complaint['department']); ?>",
        type: "<?php echo addslashes($complaint['complaint_type']); ?>",
        message: message,
        email: "<?php echo addslashes($complaint['email']); ?>"
    })
    .then(function() {
        alert("Email Sent Successfully ✅");
        e.target.submit();
    }, function() {
        alert("Email Failed ❌");
    });

    return false;
}
</script>
