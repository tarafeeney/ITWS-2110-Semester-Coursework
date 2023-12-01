<!-- index.php -->
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
        crossorigin="anonymous"
        />
        <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"
        ></script>
        <link rel="stylesheet" href="./assets/css/style.css" />
        <link rel="stylesheet" href="./assets/css/login.css" />
        <title>Login or Register</title>
    </head>
    <body>
        <div class="header">
            <h1>Welcome to Stealth.</h1>
            <h2>Login or register below to get started.</h2>
        </div>
        
        <div class="login-reg" id="log">
            <h2>Login</h2>
            <form method="post" action="login.php">
                <label for="login_username">Username:</label>
                <input type="text" name="login_username" required>
                <br>
                <label for="login_password">Password:</label>
                <input type="password" name="login_password" required>
                <br>
                <input type="submit" value="Login">
            </form>
        </div>

        <div class="login-reg" id="reg">
            <h2>Register</h2>
            <form method="post" action="register.php">
                <label for="register_username">Username:</label>
                <input type="text" name="register_username" required>
                <br>
                <label for="register_password">Password:</label>
                <input type="password" name="register_password" required>
                <br>
                <input type="submit" value="Register">
            </form>
        </div>
    </body>
</html>
