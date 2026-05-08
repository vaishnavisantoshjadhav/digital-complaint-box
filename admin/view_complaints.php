<?php
session_start();
include("../includes/header.php");
include("../db/connection.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Filter
$status = "";
if (isset($_GET['status']) && $_GET['status'] != "") {
    $status = $_GET['status'];

    $query = "SELECT * FROM complaints WHERE status=$1 ORDER BY created_at DESC";
    $res = pg_query_params($conn, $query, array($status));
} else {
    $query = "SELECT * FROM complaints ORDER BY created_at DESC";
    $res = pg_query($conn, $query);
}
?>

<h2>📋 View Complaints</h2>

<!-- FILTER BUTTONS -->
<div style="text-align:center; margin-bottom:20px;">
    <a href="view_complaints.php">All</a> |
    <a href="view_complaints.php?status=Pending">Pending</a> |
    <a href="view_complaints.php?status=Resolved">Resolved</a>
</div>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>User ID</th>
    <th>Department</th>
    <th>Type</th>
    <th>Description</th>
    <th>Status</th>
    <th>Date</th>
    <th>Action</th>
</tr>

<?php
while ($row = pg_fetch_assoc($res)) {
    echo "<tr>";
    echo "<td>{$row['complaint_id']}</td>";
    echo "<td>{$row['user_id']}</td>";
    echo "<td>{$row['department']}</td>";
    echo "<td>{$row['complaint_type']}</td>";
    echo "<td>{$row['description']}</td>";
    echo "<td>{$row['status']}</td>";
    echo "<td>{$row['created_at']}</td>";
    echo "<td>
        <a href='update_status.php?id={$row['complaint_id']}'>Resolve</a> |
        <a href='respond.php?id={$row['complaint_id']}'>Respond</a>
    </td>";
    echo "</tr>";
}
?>

</table>

<?php include("../includes/footer.php"); ?>
