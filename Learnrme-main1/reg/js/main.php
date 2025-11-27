<?php
$file = '../../bd/users.json';

$username = trim($_POST['username']);
$email = trim($_POST['email']);
$password = trim($_POST['password']);

if (!$username || !$email || !$password) {
    echo "Missing fields";
    exit;
}

$data = json_decode(file_get_contents($file), true);

foreach ($data as $u) {
    if ($u['username'] === $username || $u['email'] === $email) {
        echo "User exists";
        exit;
    }
}

$data[] = [
    "username" => $username,
    "email" => $email,
    "password" => $password,
    "lessons_have" => []
];

file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

echo "Success";
header('Location: ../../main/login.php');
?>
