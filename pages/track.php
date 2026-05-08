<?php
session_start();
include("../includes/header.php");
include("../db/connection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "SELECT c.*, r.response 
FROM complaints c
LEFT JOIN responses r 
ON c.complaint_id = r.complaint_id
WHERE c.user_id='$user_id'
ORDER BY c.created_at DESC";

$result = pg_query($conn, $query);
?>

<h2>📊 Your Complaints Status</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Department</th>
        <th>Type</th>
        <th>Description</th>
        <th>Status</th>
        <th>Date</th>
        <th>Response</th>
    </tr>

<?php
while ($row = pg_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row['complaint_id'] . "</td>";
    echo "<td>" . $row['department'] . "</td>";
    echo "<td>" . $row['complaint_type'] . "</td>";
    echo "<td>" . $row['description'] . "</td>";
    echo "<td>" . $row['status'] . "</td>";
    echo "<td>" . $row['created_at'] . "</td>";
    echo "<td>" . ($row['response'] ?? 'No response') . "</td>";
    echo "</tr>";
}
?>

</table>

<?php include("../includes/footer.php"); ?>
