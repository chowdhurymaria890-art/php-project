<?php
$host = "localhost";
$user = "root" ;
$pass = "";
$name = "db09";

$connection = mysqli_connect($host, $user, $pass, $name);

if (!$connection) {
    die("db09 connection failed: " . mysqli_connect_error());
}
