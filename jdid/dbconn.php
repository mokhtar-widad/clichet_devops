<?php

$server = "db";        // <-- changer localhost par le nom du service MySQL dans docker-compose
$user = "root";
$password = "root";    // <-- correspond à MYSQL_ROOT_PASSWORD défini dans docker-compose
$db = "tecpap";

$conn = mysqli_connect($server, $user, $password, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
