<?php
$servername = "localhost";
$username = "username";
$password = "password";

// Create connection
$conn = new mysqli($servername, $username, $password);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE web_sys";
if ($conn->query($sql) === TRUE) {
  echo "Database created successfully";
} else {
  echo "Error creating database: " . $conn->error;
}

$added = mysql_query("ALTER TABLE web_sys ADD crn INT(7) NOT NULL AUTO INCREMENT PRIMARY KEY FIRST");
if($added !== FALSE) {
    echo "columnn added";
} else {
    echo "column not added";
}

$added = mysql_query("ALTER TABLE web_sys ADD title VARCHAR(100) NOT NULL");
if($added !== FALSE) {
    echo "columnn added";
} else {
    echo "column not added";
}

$added = mysql_query("ALTER TABLE web_sys ADD description VARCHAR(500) NOT NULL");
if($added !== FALSE) {
    echo "columnn added";
} else {
    echo "column not added";
}

$added = mysql_query("ALTER TABLE web_sys ADD link VARCHAR(50) NOT NULL");
if($added !== FALSE) {
    echo "columnn added";
} else {
    echo "column not added";
}

$conn->close();
?>