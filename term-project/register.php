<!-- register.php -->
<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once('config.php');

    $user = $_POST['register_username'];
    $pass = $_POST['register_password'];

    $sql = "INSERT INTO loginTable (user, pass) VALUES ('$user', '$pass');";

    if ($conn->query($sql) === TRUE) {
        echo "Registration successful! You can now log in.";
        $_SESSION['username'] = $user;
        header("Location: dashboard.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
