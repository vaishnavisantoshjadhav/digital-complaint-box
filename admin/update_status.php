<?php
session_start();
include("../db/connection.php");

if (isset($_GET['id'])) {

    $id = $_GET['id'];
    $message = isset($_GET['msg']) ? $_GET['msg'] : '';

    pg_query_params($conn,
        "UPDATE complaints SET status='Resolved' WHERE complaint_id=$1",
        array($id)
    );

    if(!empty($message)) {
        pg_query_params($conn,
            "INSERT INTO responses (complaint_id, response, type) VALUES ($1, $2, 'resolved')",
            array($id, $message)
        );
    }

    header("Location: dashboard.php");
    exit();
}
?>
