<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once('config.php');

    $user = $_POST['register_username'];
    $pass = $_POST['register_password'];

    ### ADD USERNAME DUPLICATION ERROR CHECKING HERE ###
    $hashPass = password_hash($pass, PASSWORD_DEFAULT);
    $sql = "INSERT INTO loginTable (user, pass, hashPass) VALUES ('$user', '$pass','$hashPass');";


    if ($conn->query($sql) === TRUE ) {
        # inititilize trackers to 0 upon new user registration
        $inithealth = "INSERT INTO `health`(`user`, `water`, `sleep`, `study`, `exercise`, `vegetables`, `protein`, `grain`, `fruit`) VALUES ('" . $user . "', 0, 0, 0, 0, 0, 0, 0, 0)";
        $conn->query($inithealth);
        $_SESSION['username'] = $user;
        header("Location: dashboard.php");
    } else {
        header("Location: error.html");

    }


    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO loginTable (user, pass) VALUES (?, ?)");
    $stmt->bind_param("ss", $user, $pass);

    if ($stmt->execute()) {
        # initialize trackers to 0 upon new user registration
        $inithealth = "INSERT INTO `health`(`user`, `water`, `sleep`, `study`, `exercise`, `vegetables`, `protein`, `grain`, `fruit`) VALUES (?, 0, 0, 0, 0, 0, 0, 0, 0)";
        $stmt_health = $conn->prepare($inithealth);
        $stmt_health->bind_param("s", $user);
        $stmt_health->execute();

        $initcal = 'INSERT INTO `calendar`(`user`, `events`) VALUES (?, "{\"events\": []}")';
        $stmt_cal = $conn->prepare($initcal);
        $stmt_cal->bind_param("s", $user);
        $stmt_cal->execute();

        $_SESSION['username'] = $user;
        header("Location: dashboard.php");
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close statements and connection
    $stmt->close();
    $stmt_health->close();
    $stmt_cal->close();

    $conn->close();
}
?>
