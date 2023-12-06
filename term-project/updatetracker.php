<?php
require('config.php');
session_start();
$user = $_SESSION['username'];

$trackerType = $_GET["tracker_type"];
$changeValue = $_GET["change_value"];

$sql = "UPDATE `health` SET `" . $trackerType . "` = '" . $changeValue . "' WHERE `user` = '" . $user . "';";
$conn->query($sql);


$conn->close();
?>
