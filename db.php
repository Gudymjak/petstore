<?php
$conn = mysqli_connect('localhost', 'root', '', 'petstore_db');
if (!$conn) die("Помилка підключення до БД: " . mysqli_connect_error());
?>