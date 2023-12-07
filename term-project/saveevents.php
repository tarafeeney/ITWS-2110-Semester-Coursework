<?php
  require("config.php");
  session_start();
  $user = $_SESSION['username'];

  $sql = "UPDATE `calendar` SET `events`= '" . $_GET["events"] . "' WHERE `user` = '" . $user ."';";
$result = $conn->query($sql);

?>