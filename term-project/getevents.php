<?php
  require("config.php");
  session_start();
  $user = $_SESSION['username'];

  $sql = "SELECT `events` FROM `calendar` WHERE `user` = '" . $user . "';";
    $result = $conn->query($sql);

    // Check if the query was successful
    if ($result) {
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $data = $row["events"];
        }

        // Return the data as JSON
        echo json_encode(array("events" => $data));

        // Close the database connection
        $conn->close();
    }

?>