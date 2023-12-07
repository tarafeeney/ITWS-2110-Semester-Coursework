<!-- register.php -->
<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once('config.php');

    $user = $_POST['register_username'];
    $pass = $_POST['register_password'];

    ### ADD USERNAME DUPLICATION ERROR CHECKING HERE ###

    $sql = "INSERT INTO loginTable (user, pass) VALUES ('$user', '$pass');";

    if ($conn->query($sql) === TRUE) {
        # inititilize trackers to 0 upon new user registration
        $inithealth = "INSERT INTO `health`(`user`, `water`, `sleep`, `study`, `exercise`, `vegetables`, `protein`, `grain`, `fruit`) VALUES ('" . $user . "', 0, 0, 0, 0, 0, 0, 0, 0)";
        $conn->query($inithealth);
        $initcal = "INSERT INTO `calendar`(`user`, `events`) VALUES ('" . $user . "', '{'{events': []}')";
        $conn->query($initcal);

        $_SESSION['username'] = $user;
        header("Location: dashboard.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
