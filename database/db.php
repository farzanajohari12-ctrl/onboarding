<?php 

session_start();

/* Database credentials. Assuming you are running MySQL
server with default setting (user 'root' with no password) */
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '3I3lTwlqvJJC');
define('DB_NAME', 'onboarding.intralogyc');
 
/* Attempt to connect to MySQL database */
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
 
// Check connection
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}


$based = "";
$request = $_SERVER['REQUEST_URI'];
$requests = str_replace("/", "", $request);

$domainURL = "https://dev.intralogyc.com/onboarding/";
$domainURLs = "https://dev.intralogyc.com/onboarding/";
$mainDOMAIN = "https://dev.intralogyc.com/onboarding/";
$webtitle = "File Management";

$actual_link = $domainURLs.$_SERVER['REQUEST_URI'];



?>