<?php
session_start();
include("../includes/header.php");
include("../db/connection.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$query = "SELECT * FROM complaints ORDER BY created_at DESC";
$res = pg_query($conn, $query);
?>

<h2>Admin Dashboard</h2>

<!-- BUTTON -->
<div style="text-align:center; margin-bottom:20px;">
    <a href="view_complaints.php" class="btn">
        View All Complaints
    </a>
</div>

<!-- DASHBOARD TABLE -->
<table class="modern-table">
<tr>
    <th>ID</th>
    <th>User</th>
    <th>Department</th>
    <th>Type</th>
    <th>Description</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php
while ($row = pg_fetch_assoc($res)) {

    // Status style
    $statusClass = "";
    if ($row['status'] == "Pending") {
        $statusClass = "status pending";
    } elseif ($row['status'] == "In Progress") {
        $statusClass = "status progress";
    } elseif ($row['status'] == "Resolved") {
        $statusClass = "status resolved";
    }

    echo "<tr>";
    echo "<td>{$row['complaint_id']}</td>";
    echo "<td>User {$row['user_id']}</td>";
    echo "<td>{$row['department']}</td>";
    echo "<td>{$row['complaint_type']}</td>";
    echo "<td>{$row['description']}</td>";

    echo "<td><span class='$statusClass'>{$row['status']}</span></td>";

    // ✅ FIXED ACTION BUTTONS
    echo "<td>
        <a class='action-btn' href='resolve.php?id={$row['complaint_id']}'>Resolve</a>
        <a class='action-btn reply' href='respond.php?id={$row['complaint_id']}'>Respond</a>
    </td>";

    echo "</tr>";
}
?>

</table>

<?php include("../includes/footer.php"); ?>
