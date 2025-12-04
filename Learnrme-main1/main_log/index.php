<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/global.css">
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
      <li>            <div class="menu-left"><a href="./js/main.js" class="logout">Logout</a></div></li>
    </ul>

    <input class="searchbar" type="text" placeholder="Search..">
<img src="../main/fotky/profile.png" height="45px" width="45px"></img>

  </div>
</header>

    <main>
        <section class="video_block">
            <?php include_once "./courses/php/index.php" ?>
        </section>
    </main>
    <footer>
        <p>learnrme copyright©</p>
        <p><a class="mail" href="mailto:hege@example.com">hege@example.com</a></p>
    </footer>

    <script type="module" src="./js/main.js"></script>

</body>

</html>