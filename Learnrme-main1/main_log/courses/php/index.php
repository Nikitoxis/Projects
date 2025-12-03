<?php
$json = file_get_contents("../bd/courses.json");
$courses = json_decode($json, true);

foreach ($courses as $course) {
    echo ' <div class="course-item"><p style="display:none">' . $course["id"] . '</p>';
    echo '<a href="./courses/php/inside.php?leson=' . $course["id"] . '"><img src="' . $course["thumbnail"] . '" alt="' . $course["name"] . '" class="course-img"></a>';
    echo '<p>' . $course["name"] . '</p>';
    echo '<p>' . $course["title"] . '</p>';
    echo '</div>';
}
