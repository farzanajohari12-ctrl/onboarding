<?php
$errorLogin = "";
$successLogin = "";
$pageTitle = "";
$today = date("d/m/Y");
date_default_timezone_set("Asia/Kuala_Lumpur");
$msg = "";
$msg_user_add = "";
$msg_user_edit = "";
$msg_ack = "";
$msg_status= "";
$msg_form = "";
$msg_app1_form ="";
$msg_app2_form ="";
$msg_img_profile="";
$msg_category="";
$msg_role="";
$msg_c_edit ="";
$msg_r_edit="";
$msg_password ="";
$page = $_SERVER['PHP_SELF'];
$pageWasRefreshed = isset($_SERVER['HTTP_CACHE_CONTROL']);
$edit_project ="";
$msg_po = "";
$msg_as = "";
$msg_sf = "";
$upload_po = "";
$upload_so = "";
$msg_project="";
$msg_as_edit="";
$msg_so_edit="";
$msg_ar="";
$msg_so_ar="";
$date_time = date("d/m/Y, h:iA");
$msg_email_setting="";
$msg_ldap_setting="";
$msg_profile="";
$up_status="";
$up_status_poc="";
$pageWasRefreshed = isset($_SERVER['HTTP_CACHE_CONTROL']);

$idm = $_SESSION["idm"];
$email = $_SESSION["email"];

## ___________________tbl_user___________________ ##
$sql ="SELECT * FROM tbl_user WHERE idm='".$idm."'";
$res = mysqli_query($link, $sql);
$row=mysqli_fetch_array($res);

$role = $row["role"];
$designation = $row['position'];

$firstname = $row['firstname'];
$lastname = $row['lastname'];
$fullname = $firstname . ' ' . $lastname;

## ___________________image profile___________________ ##
$sqlimg ="SELECT * FROM image_profile WHERE piuserId='".$idm."' ORDER BY piId DESC LIMIT 1 ";
$resimg = mysqli_query($link, $sqlimg);
$rowimg=mysqli_fetch_array($resimg);

if($rowimg['profile_img']){
   $img = "../img/" . $rowimg['profile_img'];
}else{
   $img = "../img/person.jpg";
}




?>


