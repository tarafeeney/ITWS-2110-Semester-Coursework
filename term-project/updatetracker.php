<?php
require('config.php');
session_start();

// Process form data
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["tracker_type"]) && isset($_POST["change_value"])) {
    $user = $_SESSION[]'username'];
    $trackerType = $_POST["tracker_type"];
    $changeValue = (int)$_POST["change_value"];

    // Update tracker in the database
    
    $sql = "UPDATE `health` SET `" . $trackerType . "` = `" . $trackerType . "` + " . $changeValue . " WHERE `user` = '" . $user . "';";
    $conn->query($sql);

    header("Location: health.php");

}

$conn->close();

?>
