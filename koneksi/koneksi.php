<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "school";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if(!$koneksi){
    echo "404 Not Found" . mysqli_connect_error();
}
?>