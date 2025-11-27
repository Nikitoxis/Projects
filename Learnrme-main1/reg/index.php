<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <header>        <div class="topnav">
        <img class="icon" src="../main/css/icons8-dollar-color/icons8-dollar-48.png" alt="milianer">
        <a href="welcome.php">Home</a>
        <a href="#about">FAQ</a>
        <a class="active" href="../main/login.php">Log in</a>
        </div>

        <div class="menu-left"></div>
        <div class="menu-right"> <span class="name_user"></span></div></header>
    <h1 class="login_h1">Registra page</h1>
    <form class="login-form" action="./js/main.php" method="POST">
        <label for="name" class="name">Name</label>
        <input type="text" id="name" name="name" required class="name-input">
        
        <label for="username" class="username">Username:</label>
        <input type="text" id="username" name="username" required class="username-input">
        
        <label for="email"class="email">Email:</label>
        <input type="email" id="email" name="email" required class="email-input">
        
        <label for="password" class="password">Password:</label>
        <input type="password" id="password" name="password" required class="password-input">
        
        <button type="submit" class="login-btn">Registration</button>
    </form>

</body>
</html>