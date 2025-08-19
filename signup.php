<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/style.css">
    <title>Sign Up - Learnify</title>
</head>
<body>
    <div class="container">
        <h1>Create Your Learnify Account</h1>
        <form id="signupForm"action="server1S.php" method="POST">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="name" placeholder=" username" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="xyz@gmail.com" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" name="submit" >Sign Up</button>
            <p>Or sign up with:</p>
            <button class="google-btn" type="button">
                <img src="https://cdn.iconscout.com/icon/free/png-512/free-google-icon-download-in-svg-png-gif-file-formats--logo-search-engine-font-awesome-pack-user-interface-icons-46241.png?f=webp&w=512" alt="Google Logo"> Google
            </button>
            <p>Already have an account? <a href="login.php">Login</a></p>
        </form>
    </div>
</body>
</html>