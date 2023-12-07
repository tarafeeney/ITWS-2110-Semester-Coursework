<?php
  require("config.php");
  session_start();
  $user = $_SESSION['username'];

  $sql = "SELECT `events` FROM `calendar` WHERE `user` = '" . $user . "';";
    $result = $conn->query($sql);

    // Check if the query was successful
    if ($result) {
        $data = array();

        // Fetch the result as an associative array
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        // Return the data as JSON
        echo json_encode(array("events" => $data));

        // Close the database connection
        $conn->close();
    } else {
        // If the query fails, return an error message
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

?>