<?php
require('config.php');
session_start();
$user = $_SESSION['username'];

$data = json_decode(file_get_contents('php://input'), true);

// Check if data is received
if ($data) {
    // Extract data
    $trackerType = $data['trackerType'];
    $changeValue = $data['changeValue'];
    
    $sql = "UPDATE `health` SET `" . $trackerType . "` = `" . $changeValue . " WHERE `user` = '" . $user . "';";
    $conn->query($sql);

}

$conn->close();
?>
