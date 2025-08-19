<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/style.css">
    <title>Login - Learnify</title>
</head>
<body>


    <div class="container">
        <h1>Welcome Back to Learnify!</h1>
        <form id="loginForm"action="server1.php" method="post">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="xyz@gmail.com" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Password" required>

            <button type="submit" name="submit">Login</button>
            <p>Or log in with:</p>
            <button class="google-btn" type="button">
                <img src="https://cdn.iconscout.com/icon/free/png-512/free-google-icon-download-in-svg-png-gif-file-formats--logo-search-engine-font-awesome-pack-user-interface-icons-46241.png?f=webp&w=512" alt="Google Logo"> Google
            </button>
            <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
            <a href="index.php">Go to index Page</a>
        </form>
    </div>
</body>
</html>