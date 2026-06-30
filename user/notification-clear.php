<?php
    include_once '../database/db.php';
    include '../database/define.php';

    if(isset($_GET["idm"])){
        $idm = $_GET['idm'];

        $query_run = mysqli_query($link, "UPDATE `tbl_notification` SET `ntystatus` = '1', `date_clear` = '$date_time' WHERE `ntyemail` = '$idm'") or die(mysqli_error());

        if($query_run){
            header('Location: ../user/index.php');
        }

    }
?>