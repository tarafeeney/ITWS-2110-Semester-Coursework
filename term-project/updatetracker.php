<?php
require('config.php');

$waterval = 0;
$sleepval = 0;
$studyval = 0;
$exerciseval = 0;
$grainval = 0;
$fruitval = 0;
$vegval = 0;
$proteinval = 0;

// Process form data
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["change_value"])) {
    $trackerType = $_POST["tracker_type"];
    if($_POST["change_value"] == "+") {
        $changeValue = 1;
    } else {
        $changeValue = -1;
    }

    if($trackerType == 'water') {
        $waterval = $waterval + $changeValue;
    } else if($trackerType == 'sleep') {
        $sleepval = $sleepval + $changeValue;
    } else if($trackerType == 'study') {
        $studyval = $studyval + $changeValue;
    } else if($trackerType == 'exercise') {
        $exerciseval = $exerciseval + $changeValue;
    } else if($trackerType == 'fruit') {
        $fruitval = $fruitval + $changeValue;
    } else if($trackerType == 'vegetables') {
        $vegval = $vegval + $changeValue;
    } else if($trackerType == 'grain') {
        $grainval = $grainval + $changeValue;
    } else if($trackerType == 'protein') {
        $proteinval = $proteinval + $changeValue;
    } 

    // Update tracker in the database
    $sql = "UPDATE health SET " . "$trackerType" . " = " . " $trackerType " . " + " . $changeValue . " WHERE user = " . $user . ";";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $changeValue);
    
    if ($stmt->execute()) {
        echo "Tracker updated successfully!";
    } else {
        echo "Error updating tracker: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();

?>
