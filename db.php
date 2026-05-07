<?php
$mysqli = new mysqli("MySQL-8.2", "root", "", "profsouz_db");
if ($mysqli->connect_error) {
    die("Ошибка подключения к базе данных");
}

$mysqli->set_charset("utf8mb4");
?>