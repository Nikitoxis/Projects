<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/global.css">
</head>
<body>
        <header>

        <div class="topnav">
        <img class="icon" src="../main/css/icons8-dollar-color/icons8-dollar-48.png" alt="milianer">
        <a href="#about">FAQ</a>
        <a href="welcome.php">Home</a>
        <div class="menu-left"><a href="" class="logout">Logout</a></div>
        <div class="menu-right"> <span class="name_user"></span></div>
    </div>


    </header>
    
    <!-- <main class="container">
        <section class="video_block">
            <video src="" class="video"></video>
            <p class="video_content"></p>
        </section>

        <section class="list_lesson">
            <ul class="list"></ul>
        </section>
    </main> -->

    <main>
        <section class="video_block">
<?php include_once "./courses/php/index.php"?>
        </section>
    </main>
        <footer>
            <p>learnrme copyright©</p>
            <p><a class="mail" href="mailto:hege@example.com">hege@example.com</a></p>
         </footer>

    <script type="module" src="./js/main.js"></script>

</body>
</html>