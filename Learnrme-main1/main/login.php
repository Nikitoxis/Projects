<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://fonts.googleapis.com/css2?family=Courgette&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/login.css">
    

</head>
<body>
    <h1 class="login_h1">Login Page</h1>
    <form class="login-form">
        <label for="username" class="username">Username:</label>
        <input type="text" id="username" name="username" required class="username-input">
        <br>
        <label for="password" class="password">Password:</label>
        <input type="password" id="password" name="password" required class="password-input">
        <br>
        <button type="submit" class="login-btn">Login</button>
    </form>
    <script src="./js/main.js" type="Module"></script>
</body>
</html>