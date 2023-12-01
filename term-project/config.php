<?php
    $host = 'localhost';
    $username = 'root';
    $password = '$Jia#Pn858hGhgqN';
    $database = 'termproject';
    $conn = new mysqli($host, $username, $password, $database);

    // check connection
    if($conn === false){
        die("ERROR: Could not connect. " . mysqli_connect_error());
    }
?>