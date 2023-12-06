<?php
require('config.php');
session_start();
$user = $_SESSION['username'];

// Process form data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $trackerType = $_POST["tracker_type"];
    $changeValue = $_POST["change_value"];

    // Update tracker in the database
    
    $sql = "UPDATE `health` SET `" . $trackerType . "` = `" . $changeValue . " WHERE `user` = '" . $user . "';";
    $conn->query($sql);

}

$conn->close();
?>
