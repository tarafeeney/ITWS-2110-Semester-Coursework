<!-- login.php -->

<?php
/*
    session_start();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        require_once('config.php');

        $user = $_POST['login_username'];
        $pass = $_POST['login_password'];
        
        $sql = "SELECT `hashPass` FROM `logintable` WHERE `user` = '" . $user . "'";
        $a = $conn->prepare($sql);
        $a->bind_param("s", $user);
        $a->execute();
        $a->bind_result($hashPass);
        $a->fetch();
        $a->close();
        if ($a->num_rows == 1 && password_verify($pass, $hashPass)) {
            $_SESSION['username'] = $user;
            header("Location: dashboard.php");
        } else {
            header("Location: error.html");
        }
        $conn->close();
    }
    */
    session_start();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        require_once('config.php');

        $user = $_POST['login_username'];
        $pass = $_POST['login_password'];

        $sql = "SELECT * FROM loginTable WHERE user = '$user' AND pass = '$pass'";
        $result = $conn->query($sql);

        if ($result->num_rows == 1) {
            $_SESSION['username'] = $user;
            header("Location: dashboard.php");
        } else {
            echo "Login failed. Check your credentials and try again.";
        }

        $conn->close();
    }

?>
