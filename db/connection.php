<?php
$conn = pg_connect("host=localhost dbname=digital_complaint_box user=postgres");

if (!$conn) {
    die("Connection failed");
}
?>
