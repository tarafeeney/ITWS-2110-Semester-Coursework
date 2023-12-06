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
        <div class="login-container">
            <!-- Logo -->
            <div class="logo">
            <img src="./assets/images/Stealth.png" alt="Stealth Logo" width="150px">
            </div>

            <h2>Login</h2>
            <!-- Login Form -->
            <form id="login-form" method="post" action="login.php">
            <div class="form-group">
                <label for="login_username">Username:</label>
                <input type="text" id="username" name="login_username" required>
            </div>
            <div class="form-group">
                <label for="login_password">Password:</label>
                <input type="password" id="password" name="login_password" required>
            </div>
            <button type="submit">Login</button>
            </form>

            <div class="register-link">
                <p>Don't have an account? <a href="register.html" style="color: white;"><br>Create an Account</a></p>
            </div>
        </div>
    </body>
</html>
