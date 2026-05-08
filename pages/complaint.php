<?php
session_start();
include("../includes/header.php");
include("../db/connection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$department = $type = $description = "";
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $department = trim($_POST['department']);
    $type = trim($_POST['complaint_type']);
    $description = trim($_POST['description']);

    if (empty($department) || empty($type) || empty($description)) {
        $error = "All fields are required!";
    } else {
        $user_id = $_SESSION['user_id'];

        $query = "INSERT INTO complaints (user_id, department, complaint_type, description) 
                  VALUES ($1, $2, $3, $4)";

        // ✅ ONLY ONE QUERY CALL
        $result = pg_query_params($conn, $query, array($user_id, $department, $type, $description));

        if ($result) {
            $success = "✅ Complaint submitted successfully!";
            $department = $type = $description = "";
        } else {
            $error = "❌ Error: " . pg_last_error($conn);
        }
    }
}
?>

<h2>Submit Your Complaint</h2>

<?php if ($error) echo "<p class='error'>$error</p>"; ?>
<?php if ($success) echo "<p class='success'>$success</p>"; ?>

<form method="POST">

    Department:
    <input type="text" name="department" value="<?php echo htmlspecialchars($department); ?>">
    <br><br>

    Complaint Type:
    <input type="text" name="complaint_type" value="<?php echo htmlspecialchars($type); ?>">
    <br><br>

    Description:
    <textarea name="description"><?php echo htmlspecialchars($description); ?></textarea>
    <br><br>

    <button type="submit">Submit</button>
</form>

<?php include("../includes/footer.php"); ?>
