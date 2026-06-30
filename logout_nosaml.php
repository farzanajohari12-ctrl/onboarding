<?php

require_once 'database/db.php';

$email = $_SESSION['email'];

$upLastLogin = $link->query("UPDATE tbl_user SET status_acc='0' WHERE email='$email'");

session_start();
unset($_SESSION['email']);
session_destroy();

header("Location: ".$domainURL."login.php");
exit;


?>