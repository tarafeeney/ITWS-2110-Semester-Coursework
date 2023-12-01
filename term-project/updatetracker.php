<?php
require('config.php');

// Process form data
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["change_value"])) {
    $trackerType = $_POST["tracker_type"];
    $changeValue = ($_POST["change_value"] == "+") ? 1 : -1;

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
