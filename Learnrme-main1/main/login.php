<!DOCTYPE html>
<html lang="en">

<head>
    <link href="https://fonts.googleapis.com/css2?family=Courgette&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/login.css">
<link rel="stylesheet" href="css/welcome.css">

</head>

<body>
    <header>
  <div class="topnav">
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="courses.php">Courses</a></li>
      <li><a href="about.php">About Us</a></li>
      <li><a href="contact.php">Contact</a></li>
      <li><a href="../reg/index.php">Registration</a></li>
      
    </ul>

    <input class="searchbar" type="text" placeholder="Search..">
    <a href="login.php"><img src="fotky/profile.png" height="45px" width="45px"></img></a>
  </div>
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