<?php
$users = [
["name" => "Ivan", "age" => 25],
["name" => "Petr", "age" => 17],
["name" => "Olga", "age" => 30]
];

$age = 0;

foreach ($users as $user) {
    $age += $user['age'];
}


echo "Средний возраст пользователей = " . $age / count($users);
?>