<?php 
$host = "localhost";
$username = "root";
$password = "";
$user = "file_manager";

//establish connection
$dbConnection = new mysqli($host, $username,$password, $user);

//check connection error
if ($dbConnection->connect_error) {
    die('connecion faild: ' . $dbConnetion->connect_error);
}
?>