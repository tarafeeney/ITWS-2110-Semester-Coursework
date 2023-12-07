<!-- login.php -->
<?php
    session_start();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        require_once('config.php');

        $user = $_POST['login_username'];
        $pass = $_POST['login_password'];

        $sql = "SELECT * FROM loginTable WHERE user = '$user' AND pass = '$pass' ";
        $sql2 = "SELECT hashPass FROM logintable WHERE user = '$user'";
        $a = $conn->prepare($sql2);
        $a->bind_param("s", $user);
        $a->execute();
        $a->bind_result($hashedPass);
        $a->fetch();
        $a->close();
        if ($result->num_rows == 1 && password_verify($pass, $hashedPass)) {
            $_SESSION['username'] = $user;
            header("Location: dashboard.php");
        } else {
            header("Location: error.html");
        }
        $conn->close();
    }
?>
