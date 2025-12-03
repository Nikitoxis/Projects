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
    <header class="header">
        <div class="topnav">
            <img class="icon" src="css/icons8-dollar-color/icons8-dollar-48.png" alt="milianer">
            <a href="welcome.php">Home</a>
            <a href="#about">FAQ</a>
            <a href="../reg/index.php" class="active">Registration</a>
        </div>

        <div class="menu-left"></div>
        <div class="menu-right"> <span class="name_user"></span></div>

    </header>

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
    <script src="../js/main.js" type="module"></script>
</body>

</html>