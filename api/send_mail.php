<?php
function sendMail($to, $subject, $message) {
    $headers = "From: admin@complaintbox.com";

    mail($to, $subject, $message, $headers);
}
?>
