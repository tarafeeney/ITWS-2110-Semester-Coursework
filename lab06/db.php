<!-- file to create the database with correct columns -->
<!-- do I need this at all? maybe just connect it in the archive file? -->

<?php
$servername = "localhost";
$username = "phpmyadmin";
$password = "J)f%'aL~gBR&qz9xYh8Kv^";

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

// add columns
$added = mysql_query("ALTER TABLE web_sys ADD crn INT(7) NOT NULL AUTO INCREMENT PRIMARY KEY FIRST");
$added = mysql_query("ALTER TABLE web_sys ADD event_type VARCHAR(8) NOT NULL AUTO INCREMENT PRIMARY KEY FIRST");
$added = mysql_query("ALTER TABLE web_sys ADD title VARCHAR(100) NOT NULL");
$added = mysql_query("ALTER TABLE web_sys ADD description VARCHAR(500) NOT NULL");
$added = mysql_query("ALTER TABLE web_sys ADD link VARCHAR(50) NOT NULL");

// Create database for archive
$sql = "CREATE DATABASE web_sys_archived";
if ($conn->query($sql) === TRUE) {
  echo "Database created successfully";
} else {
  echo "Error creating database: " . $conn->error;
}

// add columns to archive
$added = mysql_query("ALTER TABLE web_sys_archived ADD crn INT(7) NOT NULL AUTO INCREMENT PRIMARY KEY FIRST");
$added = mysql_query("ALTER TABLE web_sys_archived ADD event_type VARCHAR(8) NOT NULL AUTO INCREMENT PRIMARY KEY FIRST");
$added = mysql_query("ALTER TABLE web_sys_archived ADD title VARCHAR(100) NOT NULL");
$added = mysql_query("ALTER TABLE web_sys_archived ADD description VARCHAR(500) NOT NULL");
$added = mysql_query("ALTER TABLE web_sys_archived ADD link VARCHAR(50) NOT NULL");

$conn->close();
?>