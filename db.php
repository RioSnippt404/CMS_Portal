<?php

$dbserver = "localhost";
$db_user = "root";
$db_password = "root";
$db_name = "test1";

$connection = mysqli_connect($dbserver, $db_user, $db_password, $db_name);

if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}

else{
    
}
