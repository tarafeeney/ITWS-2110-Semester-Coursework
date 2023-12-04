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

        if ($result->num_rows == 1) {
            header("Location: academics.php");
        } else {
            echo "Could not add assignment. Please refresh and try again.";
        }

        $conn->close();
    }
?>