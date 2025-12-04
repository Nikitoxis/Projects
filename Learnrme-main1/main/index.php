<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Courgette&family=Jersey+10&family=Lato&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learnrme</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/welcome.css">
</head>
<body>

<?php include_once '../_inc/header.php' ?>

  <div class="container">
    <img src="fotky/headr.jpg" alt="headr" class="uvod-img">
    <p class="courgette-regular container-text ">Greetings, friend!</p>
    <p class="container-text container-subtext courgette-regular">Your way to education - with us you will become much stronger, smarter, and better </p>
  </div>

<div class="greet">
    <p style="font-size: 55px; font-family: 'Courier New', Courier, monospace; " >Some of our courses</p>
</div>

<div class="gallery">
    <?php $json = file_get_contents("../bd/courses.json");
$courses = json_decode($json, true);

foreach ($courses as $course) {
    echo ' <div class="course-item"><p style="display:none">' . $course["id"] . '</p>';
    echo '<a href="./courses/php/inside.php?leson=' . $course["id"] . '"><img src="' . $course["thumbnail"] . '" alt="' . $course["name"] . '" class="course-img"></a>';
    echo '<p>' . $course["name"] . '</p>';
    echo '<p>' . $course["title"] . '</p>';
    echo '</div>';
}
 ?>

</div>

<div class="aboutus">
    <p>
Welcome to <strong>Learnrme</strong> — your online playground for growth, creativity, and shaping your own future. Here, learning isn’t boring theory or endless slides; it’s practical, inspiring, and built by real people with real experience. Whether you want to master programming, design stunning visuals, boost your marketing skills, or grow personally, we give you the tools, projects, and guidance to learn at your own pace. Join us and transform knowledge into action — because at Learnrme, your future starts today.
    </p>

</div>

<div class="button-way">
    <a href="courses.php" class="button-81">Way to education?</a>
</div>



</body>

<?php include_once '../_inc/footer.php' ?>

</html>