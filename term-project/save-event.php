<?php
require("config.php");
$user = $_SESSION['username'];

// Retrieve data from the AJAX request
$name = $_POST['name'];
$day = $_POST['day'];
$start = $_POST['start-time'];
$end = $_POST['end-time'];
$category = $_POST['special-marker'];

// fix this with real column names when phpmyadmin is running
$sql = "INSERT INTO `calendar`(`user`, `eventName`, `day`, `startTime`, `endTime`) VALUES ('" . $user . "', '" . $name . "', '" . $day . "`, `" . $start . "', `" . $end . "`, `" . $category . "`);";
$conn->query($sql);

?>
