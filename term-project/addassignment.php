<!-- login.php -->
<?php
    session_start();
    $user = $_SESSION['username'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        require_once('config.php');

        $name = $_POST['assignment-name'];
        $date = $_POST['assignment-date'];

        $sql = "INSERT INTO `academics`(`user`, `assignmentName`, `assignmentDate`) VALUES ('" . $user . "', '" . $name . "', '" . $date . "');";
        $result = $conn->query($sql);

        header('Location: academics.php');

        $conn->close();
    }
?>