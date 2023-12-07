<?php
  require("config.php");
  session_start();
  $user = $_SESSION['username'];

  function getEvents() {
    $sql = "SELECT `events` FROM `calendar` WHERE `user` = 'test';";
    $result = $conn->query($sql);
    if($result->num_rows > 0) {
      $row = $result->fetch_assoc();
      $previous = $row['events'];
    }
    echo $previous;
  }

    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        getEvents();
    }
?>