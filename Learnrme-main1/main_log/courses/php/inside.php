<?php
$idcorse = $_GET['leson'] ?? null;
$idepisode = $_GET['episode'] ?? null;
$json = file_get_contents("../../../bd/courses.json");
$courses = json_decode($json, true);
$courrent_course = null;
$selected_lesson = null;

foreach ($courses as $course) {
    if ($course["id"] == $idcorse) {
        $courrent_course = $course;
        break;
    }
}
if ($idepisode !== null) {
    foreach ($courrent_course['lessons'] as $lesson) {
        if ($lesson['id'] == $idepisode) {
            $selected_lesson = $lesson;
            break;
        }
    }
} else {
    $selected_lesson = $courrent_course['lessons'][0];
}
function getYoutubeId($url)
{
    parse_str(parse_url($url, PHP_URL_QUERY), $vars);
    return $vars['v'] ?? '';
}
$ytId = getYoutubeId($selected_lesson['url']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../css/global.css">
</head>

<body>
<header>
  <div class="topnav">
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="courses.php">Courses</a></li>
      <li><a href="about.php">About Us</a></li>
      <li><a href="contact.php">Contact</a></li>
      <li>            <div class="menu-left"><a href="../../js/main.js" class="logout">Logout</a></div></li>
    </ul>

    <input class="searchbar" type="text" placeholder="Search..">
<img src="../../../main/fotky/profile.png" height="45px" width="45px"></img>

  </div>
</header>

    <main class="container">
        <section class="video_block_main">
            <?php

            echo "<h2 class='h2_video'>{$selected_lesson['title']}</h2>";
            echo '<iframe width="720" height="405"
                src="https://www.youtube.com/embed/' . $ytId . '"
                frameborder="0"
                allowfullscreen class="video"></iframe>';
            echo "<p class='contend_video'>{$selected_lesson['content']}</p>";


            ?>
        </section>

        <section class="list_lesson">
            <ul class="list"><?php
                                foreach ($courses as $course) {
                                    if ($course["id"] == $idcorse) {
                                        foreach ($course['lessons'] as $lesson) {

                                            echo '<li><a href="inside.php?leson=' . $idcorse . '&episode=' . $lesson['id'] . '">' . $lesson['title'] . '</a></li>';
                                        }
                                    }
                                }
                                ?></ul>
        </section>
    </main>
    <script type="module" src="../../js/main.js"></script>

</body>

</html>