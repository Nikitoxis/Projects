<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/welcome.css">
</head>

<body>
   <header>
  <div class="topnav">
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="courses.php">Courses</a></li>
      <li><a href="about.php">About Us</a></li>
      <li><a href="contact.php">Contact</a></li>
    </ul>

    <input class="searchbar" type="text" placeholder="Search..">
    <a href="../main/login.php"><img src="../main/fotky/profile.png" height="45px" width="45px"></img></a>
  </div>
</header>
    <h1 class="login_h1">Registra page</h1>
    <form class="login-form" action="./js/main.php" method="POST">
        <label for="name" class="name">Name</label>
        <input type="text" id="name" name="name" required class="name-input">

        <label for="username" class="username">Username:</label>
        <input type="text" id="username" name="username" required class="username-input">

        <label for="email" class="email">Email:</label>
        <input type="email" id="email" name="email" required class="email-input">

        <label for="password" class="password">Password:</label>
        <input type="password" id="password" name="password" required class="password-input">

        <button type="submit" class="login-btn">Registration</button>
    </form>

</body>

</html>