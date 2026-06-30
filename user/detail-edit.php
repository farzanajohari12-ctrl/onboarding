<!doctype html>
<html class="no-js" lang="en">

<?php include 'includes/header.php' ?>

<body class="materialdesign">

    <?php include 'includes/sidebar.php' ?>
    <?php include 'includes/topbar.php' ?>
    <?php include '../database/define.php' ?>
    <?php include 'includes/mobile-menu.php' ?>
    

    <?php

        $projectid = $_GET['project'];

        $tprojectc ="SELECT * FROM tbl_project WHERE pId='$projectid'";
        $sqlprojectc = mysqli_query($link, $tprojectc);
        $rowprojectc = mysqli_fetch_assoc($sqlprojectc);

        ##___________________ send email ___________________##
        use PHPMailer\PHPMailer\PHPMailer;
        use PHPMailer\PHPMailer\Exception;
        use PHPMailer\PHPMailer\SMTP;
        use PHPMailer\PHPMailer\OAuth;

        //Include PHPMailer library files
        require '../PHPMailer/src/Exception.php';
        require '../PHPMailer/src/PHPMailer.php';
        require '../PHPMailer/src/SMTP.php';
        require '../PHPMailer/src/OAuth.php';

        $mail = new PHPMailer(true);

        ##___________________ table email-setting ___________________##
        $select_smtp_email = "SELECT * FROM tbl_email_setting WHERE email_id='1' AND statusemailset='1'";
        $sql1 = mysqli_query($link, $select_smtp_email);
        $row = mysqli_fetch_assoc($sql1);

        $smtp_server = $row['smtp_server'];
        $smtp_username = $row['smtp_username'];
        $smtp_password = $row['smtp_password'];
        $smtp_secure = $row['smtp_secure'];
        $port = $row['port'];

        ##___________________ update so_project ##
        if(isset($_POST['update-project'])){

            $pId = $_POST['pId'];
            $date_project = $_POST['date_project'];
            $project_name = $link -> real_escape_string($_POST['project_name']);
            $job_scope = $link -> real_escape_string($_POST['job_scope']);
            $userIdPJ = $_POST['userIdPJ'];
            $company = $_POST['company'];
            $partner = $_POST['partner'];
            $end_user = $_POST['end_user'];
            $project_status = $_POST['project_status'];
            $poc = $_POST['poc'];
            $userIdPO = $_POST['userIdPO'];
            $project_code = $_POST['project_code'];
            $project_value = $_POST['project_value'];
            $updated_status = $_POST['updated_status'];
            $end_user_contact = $_POST['end_user_contact'];
            $contact_number = $_POST['contact_number'];
            $start_date = $_POST['start_date'];
            $end_date = $_POST['end_date'];
            $categoryId = $_POST['categoryId'];

            $tuser ="SELECT * FROM tbl_user WHERE idm='$idm'";
            $sqluser = mysqli_query($link, $tuser);
            $rowuser = mysqli_fetch_assoc($sqluser);

            $firstnameuser = $rowuser['firstname'];
            $lastnameuser = $rowuser['lastname'];
            $fullnameuser = $firstnameuser . ' ' . $lastnameuser;

            $tprojectn ="SELECT * FROM tbl_project WHERE pId ='$pId'";
            $sqlprojectname = mysqli_query($link, $tprojectn);
            $rowprojectname = mysqli_fetch_assoc($sqlprojectname);

            $projectname = $rowprojectname['project_name'];
            
           
           
            $query_run = mysqli_query($link, "UPDATE `tbl_project` SET `userIdPJ` = '$userIdPJ', `date_project` = '$date_project', `project_name` = '$project_name', `categoryId` = '$categoryId', `job_scope` = '$job_scope', `company` = '$company', `partner` = '$partner', `end_user` = '$end_user', `project_manager` = '0', `poc` = '$poc', `project_code` = '$project_code', `project_value` = '$project_value', `end_user_contact` = '$end_user_contact', `contact_number` = '$contact_number', `start_date` = '$start_date', `end_date` = '$end_date' WHERE `pId` = '$pId'") or die(mysqli_error());
            
            if($query_run){

                $_SESSION['status'] = "Project updated successfully!";
                $_SESSION['status_code'] = "success";
                
            }
            else{
                echo 'Error: '.mysqli_error($link);
            }

           

        }

        ##___________________ update so_project admin___________________##
        if(isset($_POST['update-status-project'])){

            $pId = $_POST['pId'];
            $project_status = $_POST['project_status'];
            $userIdPO = $_POST['userIdPO'];

            $tuser ="SELECT * FROM tbl_user WHERE idm='$idm'";
            $sqluser = mysqli_query($link, $tuser);
            $rowuser = mysqli_fetch_assoc($sqluser);

            $firstnameuser = $rowuser['firstname'];
            $lastnameuser = $rowuser['lastname'];
            $fullnameuser = $firstnameuser . ' ' . $lastnameuser;

            $tprojectn ="SELECT * FROM tbl_project WHERE pId ='$pId'";
            $sqlprojectname = mysqli_query($link, $tprojectn);
            $rowprojectname = mysqli_fetch_assoc($sqlprojectname);
        
            $projectname = $rowprojectname['project_name'];
            $job_scope = $rowprojectname['job_scope'];

            date_default_timezone_set('Asia/Kuala_Lumpur');
            $formatted_commented_on = date('Y-m-d H:i:s');

            $query_run = mysqli_query($link, "UPDATE `tbl_project` SET `statusP` = '$project_status' WHERE `pId` = '$pId'") or die(mysqli_error());
            
            if($query_run){

                // if project status complete
                if($project_status == "5"){

                    // 1) ##########################################################################################
                    //receive notification
                    $noty = mysqli_query($link, "SELECT * FROM tbl_user WHERE idm != '0' AND role IN (1, 3, 4, 5, 6)");
                    while($rowem = mysqli_fetch_array($noty))
                    {
                        $idms = $rowem['idm'];
                        
                        $tnotification = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, formatted_commented_on) VALUES ('$userIdPO', '$pId', '5', '$idms', '0', '1', '$formatted_commented_on')";
                        $query_nty = mysqli_query($link, $tnotification);
                    }
                    
                    // 2) ##########################################################################################
                    $checkpm= "SELECT * FROM tbl_notification WHERE ntyemail='$userIdPO'";
                    $sql_pm = mysqli_query($link, $checkpm);
                    $row_pm = mysqli_fetch_assoc($sql_pm);
        
                    if($row_pm > 0){
                        //if email = who create project
                        $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, formatted_commented_on) VALUES ('$userIdPO', '$pId', '5', '0', '0', '1', 'sales user', '$formatted_commented_on')";
                        $query_nty_user = mysqli_query($link, $tnotificationuser); 

                    }else{
                        $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, formatted_commented_on) VALUES ('$userIdPO', '$pId', '5', '$userIdPO', '0', '1', 'sales user', '$formatted_commented_on')";
                        $query_nty_user = mysqli_query($link, $tnotificationuser);   
                    }
                    
                    // 3) ################################################################################################

                    $checkpm2= "SELECT * FROM tbl_notification WHERE ntypid='$pId' AND ntytitle='14' AND from_as_yes='4'";
                    $sql_pm2 = mysqli_query($link, $checkpm2);
                    $row_pm2 = mysqli_fetch_assoc($sql_pm2);
        
                    if($row_pm2 > 0){
                        $useriddss = $row_pm2['ntyemail'];

                        $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, formatted_commented_on) VALUES ('$userIdPO', '$pId', '5', '$useriddss', '0', '1', 'pm', '$formatted_commented_on')";
                        $query_nty_user = mysqli_query($link, $tnotificationuser);  
                    }
                         
                    // 4) #######################################################################################################

                    $query_pic = "SELECT * FROM tbl_notification WHERE ntypid='$pId' AND ntytitle='14' AND from_as_yes='5'";
                    $query_run_pic = mysqli_query($link, $query_pic);

                    while ($row_pm22 = mysqli_fetch_assoc($query_run_pic)) {
                        if ($row_pm22 > 0) {
                            $useriddss2 = $row_pm22['ntyemail'];

                            $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, formatted_commented_on) 
                                                VALUES ('$userIdPO', '$pId', '5', '$useriddss2', '0', '1', 'pic', '$formatted_commented_on')";
                            $query_nty_user = mysqli_query($link, $tnotificationuser);
                        }
                    }
                    // 5) #######################################################################################################


                    $query_run_c = mysqli_query($link, "UPDATE `tbl_project` SET `statusP` = '5', `completed_name` = '$fullnameuser', `completed_date` = '$date_time', `rejected_name` = NULL, `rejected_date` = NULL, `updated_status` = '5' WHERE `pId` = '$pId'") or die(mysqli_error());

                    //send email
                    include_once ('../send_email/completed.php');

                
                }// if project status In progress
                else if($project_status == "4"){

                    // 1) ##########################################################################################
                    //receive notification
                    $noty = mysqli_query($link, "SELECT * FROM tbl_user WHERE idm != '0' AND role IN (1, 3, 4, 5, 6)");
                    while($rowem = mysqli_fetch_array($noty))
                    {
                        $idms = $rowem['idm'];
                        
                        $tnotification = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, formatted_commented_on) VALUES ('$userIdPO', '$pId', '4', '$idms', '0', '1', '$formatted_commented_on')";
                        $query_nty = mysqli_query($link, $tnotification);
                    }
                    
                    // 2) ##########################################################################################
                    $checkpm= "SELECT * FROM tbl_notification WHERE ntyemail='$userIdPO'";
                    $sql_pm = mysqli_query($link, $checkpm);
                    $row_pm = mysqli_fetch_assoc($sql_pm);
        
                    if($row_pm > 0){
                        //if email = who create project
                        $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, formatted_commented_on) VALUES ('$userIdPO', '$pId', '4', '0', '0', '1', 'sales user', '$formatted_commented_on')";
                        $query_nty_user = mysqli_query($link, $tnotificationuser); 

                    }else{
                        $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, formatted_commented_on) VALUES ('$userIdPO', '$pId', '4', '$userIdPO', '0', '1', 'sales user', '$formatted_commented_on')";
                        $query_nty_user = mysqli_query($link, $tnotificationuser);   
                    }
                    
                    // 3) ################################################################################################

                    $checkpm2= "SELECT * FROM tbl_notification WHERE ntypid='$pId' AND ntytitle='14' AND from_as_yes='4'";
                    $sql_pm2 = mysqli_query($link, $checkpm2);
                    $row_pm2 = mysqli_fetch_assoc($sql_pm2);
        
                    if($row_pm2 > 0){
                        $useriddss = $row_pm2['ntyemail'];

                        $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, formatted_commented_on) VALUES ('$userIdPO', '$pId', '4', '$useriddss', '0', '1', 'pm', '$formatted_commented_on')";
                        $query_nty_user = mysqli_query($link, $tnotificationuser);  
                    }
                         
                    // 4) #######################################################################################################

                    $query_pic = "SELECT * FROM tbl_notification WHERE ntypid='$pId' AND ntytitle='14' AND from_as_yes='5'";
                    $query_run_pic = mysqli_query($link, $query_pic);

                    while ($row_pm22 = mysqli_fetch_assoc($query_run_pic)) {
                        if ($row_pm22 > 0) {
                            $useriddss2 = $row_pm22['ntyemail'];

                            $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, formatted_commented_on) 
                                                VALUES ('$userIdPO', '$pId', '4', '$useriddss2', '0', '1', 'pic', '$formatted_commented_on')";
                            $query_nty_user = mysqli_query($link, $tnotificationuser);
                        }
                    }
                    // 5) #######################################################################################################


                    $query_run_c = mysqli_query($link, "UPDATE `tbl_project` SET `statusP` = '4', `completed_name` = NULL, `completed_date` = NULL, `rejected_name` = NULL, `rejected_date` = NULL, `updated_status` = '4' WHERE `pId` = '$pId'") or die(mysqli_error());

                    //send email
                    include_once ('../send_email/in_progress.php');

                
                }// if project status on hold
                else if($project_status == "7"){

                    // 1) ##########################################################################################
                    //receive notification
                    $noty = mysqli_query($link, "SELECT * FROM tbl_user WHERE idm != '0' AND role IN (1, 3, 4, 5, 6)");
                    while($rowem = mysqli_fetch_array($noty))
                    {
                        $idms = $rowem['idm'];
                        
                        $tnotification = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, formatted_commented_on) VALUES ('$userIdPO', '$pId', '7', '$idms', '0', '1', '$formatted_commented_on')";
                        $query_nty = mysqli_query($link, $tnotification);
                    }
                    
                    // 2) ##########################################################################################
                    $checkpm= "SELECT * FROM tbl_notification WHERE ntyemail='$userIdPO'";
                    $sql_pm = mysqli_query($link, $checkpm);
                    $row_pm = mysqli_fetch_assoc($sql_pm);
        
                    if($row_pm > 0){
                        //if email = who create project
                        $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, formatted_commented_on) VALUES ('$userIdPO', '$pId', '7', '0', '0', '1', 'sales user', '$formatted_commented_on')";
                        $query_nty_user = mysqli_query($link, $tnotificationuser); 

                    }else{
                        $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, formatted_commented_on) VALUES ('$userIdPO', '$pId', '7', '$userIdPO', '0', '1', 'sales user', '$formatted_commented_on')";
                        $query_nty_user = mysqli_query($link, $tnotificationuser);   
                    }
                    
                    // 3) ################################################################################################

                    $checkpm2= "SELECT * FROM tbl_notification WHERE ntypid='$pId' AND ntytitle='14' AND from_as_yes='4'";
                    $sql_pm2 = mysqli_query($link, $checkpm2);
                    $row_pm2 = mysqli_fetch_assoc($sql_pm2);
        
                    if($row_pm2 > 0){
                        $useriddss = $row_pm2['ntyemail'];

                        $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, formatted_commented_on) VALUES ('$userIdPO', '$pId', '7', '$useriddss', '0', '1', 'pm', '$formatted_commented_on')";
                        $query_nty_user = mysqli_query($link, $tnotificationuser);  
                    }
                         
                    // 4) #######################################################################################################

                    $query_pic = "SELECT * FROM tbl_notification WHERE ntypid='$pId' AND ntytitle='14' AND from_as_yes='5'";
                    $query_run_pic = mysqli_query($link, $query_pic);

                    while ($row_pm22 = mysqli_fetch_assoc($query_run_pic)) {
                        if ($row_pm22 > 0) {
                            $useriddss2 = $row_pm22['ntyemail'];

                            $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, formatted_commented_on) 
                                                VALUES ('$userIdPO', '$pId', '7', '$useriddss2', '0', '1', 'pic', '$formatted_commented_on')";
                            $query_nty_user = mysqli_query($link, $tnotificationuser);
                        }
                    }
                    // 5) #######################################################################################################


                    $query_run_c = mysqli_query($link, "UPDATE `tbl_project` SET `statusP` = '7', `completed_name` = NULL, `completed_date` = NULL, `rejected_name` = NULL, `rejected_date` = NULL, `updated_status` = '7' WHERE `pId` = '$pId'") or die(mysqli_error());

                    //send email
                    include_once ('../send_email/on_hold.php');

                
                }// if project status invoiced
                else if($project_status == "6"){

                    // 1) ##########################################################################################
                    //receive notification
                    $noty = mysqli_query($link, "SELECT * FROM tbl_user WHERE idm != '0' AND role IN (1, 3, 4, 5, 6)");
                    while($rowem = mysqli_fetch_array($noty))
                    {
                        $idms = $rowem['idm'];
                        
                        $tnotification = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, formatted_commented_on) VALUES ('$userIdPO', '$pId', '6', '$idms', '0', '1', '$formatted_commented_on')";
                        $query_nty = mysqli_query($link, $tnotification);
                    }
                    
                    // 2) ##########################################################################################
                    $checkpm= "SELECT * FROM tbl_notification WHERE ntyemail='$userIdPO'";
                    $sql_pm = mysqli_query($link, $checkpm);
                    $row_pm = mysqli_fetch_assoc($sql_pm);
        
                    if($row_pm > 0){
                        //if email = who create project
                        $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, formatted_commented_on) VALUES ('$userIdPO', '$pId', '6', '0', '0', '1', 'sales user', '$formatted_commented_on')";
                        $query_nty_user = mysqli_query($link, $tnotificationuser); 

                    }else{
                        $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, formatted_commented_on) VALUES ('$userIdPO', '$pId', '6', '$userIdPO', '0', '1', 'sales user', '$formatted_commented_on')";
                        $query_nty_user = mysqli_query($link, $tnotificationuser);   
                    }
                    
                    // 3) ################################################################################################

                    $checkpm2= "SELECT * FROM tbl_notification WHERE ntypid='$pId' AND ntytitle='14' AND from_as_yes='4'";
                    $sql_pm2 = mysqli_query($link, $checkpm2);
                    $row_pm2 = mysqli_fetch_assoc($sql_pm2);
        
                    if($row_pm2 > 0){
                        $useriddss = $row_pm2['ntyemail'];

                        $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, formatted_commented_on) VALUES ('$userIdPO', '$pId', '6', '$useriddss', '0', '1', 'pm', '$formatted_commented_on')";
                        $query_nty_user = mysqli_query($link, $tnotificationuser);  
                    }
                         
                    // 4) #######################################################################################################

                    $query_pic = "SELECT * FROM tbl_notification WHERE ntypid='$pId' AND ntytitle='14' AND from_as_yes='5'";
                    $query_run_pic = mysqli_query($link, $query_pic);

                    while ($row_pm22 = mysqli_fetch_assoc($query_run_pic)) {
                        if ($row_pm22 > 0) {
                            $useriddss2 = $row_pm22['ntyemail'];

                            $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, formatted_commented_on) 
                                                VALUES ('$userIdPO', '$pId', '6', '$useriddss2', '0', '1', 'pic', '$formatted_commented_on')";
                            $query_nty_user = mysqli_query($link, $tnotificationuser);
                        }
                    }
                    // 5) #######################################################################################################


                    $query_run_c = mysqli_query($link, "UPDATE `tbl_project` SET `statusP` = '6', `rejected_name` = NULL, `rejected_date` = NULL, `updated_status` = '6' WHERE `pId` = '$pId'") or die(mysqli_error());

                    //send email
                    include_once ('../send_email/invoiced.php');

                
                }else{
                    $_SESSION['status'] = "Already updated!";
                    $_SESSION['status_code'] = "error";

                }

                $_SESSION['status'] = "Project status updated successfully!";
                $_SESSION['status_code'] = "success";
                
            }
            else{
                echo 'Error: '.mysqli_error($link);
            }

           

        }

        ##___________________ resubmit so_project ___________________##
        if(isset($_POST['resubmit-project'])){
            $pId = $_POST['pId'];
            $date_project = $_POST['date_project'];
            $project_name = $link -> real_escape_string($_POST['project_name']);
            $job_scope = $link -> real_escape_string($_POST['job_scope']);
            $userIdPJ = $_POST['userIdPJ'];
            $company = $_POST['company'];
            $partner = $_POST['partner'];
            $end_user = $_POST['end_user'];
            $project_manager = $_POST['project_manager'];
            $pic = $_POST['pic'];
            $project_status = $_POST['project_status'];
            $poc = $_POST['poc'];
            $userIdPO = $_POST['userIdPO'];
            $project_code = $_POST['project_code'];
            $project_value = $_POST['project_value'];
            $end_user_contact = $_POST['end_user_contact'];
            $contact_number = $_POST['contact_number'];
            $start_date = $_POST['start_date'];
            $end_date = $_POST['end_date'];
            date_default_timezone_set('Asia/Kuala_Lumpur');
            $formatted_commented_on = date('Y-m-d H:i:s');
        
            $tuser ="SELECT * FROM tbl_user WHERE idm='$idm'";
            $sqluser = mysqli_query($link, $tuser);
            $rowuser = mysqli_fetch_assoc($sqluser);
        
            $firstnameuser = $rowuser['firstname'];
            $lastnameuser = $rowuser['lastname'];
            $fullnameuser = $firstnameuser . ' ' . $lastnameuser;
        
            $tprojectn ="SELECT * FROM tbl_project WHERE pId ='$pId'";
            $sqlprojectname = mysqli_query($link, $tprojectn);
            $rowprojectname = mysqli_fetch_assoc($sqlprojectname);
        
            $projectname = $rowprojectname['project_name'];
            // $job_scope = $rowprojectname['job_scope'];
        
            $checkemail = "SELECT * FROM tbl_email_setting WHERE email_id='1'";
            $sql_check_email = mysqli_query($link, $checkemail);
            $row_check_email = mysqli_fetch_assoc($sql_check_email);

            if($row_check_email['statusemailset'] == "1"){
                
                $query_run = mysqli_query($link, "UPDATE `tbl_project` SET `userIdPJ` = '$userIdPJ', `date_project` = '$date_project', `project_name` = '$project_name', `job_scope` = '$job_scope', `company` = '$company', `partner` = '$partner', `end_user` = '$end_user', `project_manager` = '0', `statusP` = '1', `rejected_name` = NULL, `rejected_date` = NULL, `reason` = NULL, `poc` = '$poc', `project_code` = '$project_code', `project_value` = '$project_value', `end_user_contact` = '$end_user_contact', `contact_number` = '$contact_number', `start_date` = '$start_date', `end_date` = '$end_date', `formatted_commented_on_resubmit` = '$formatted_commented_on' WHERE `pId` = '$pId'") or die(mysqli_error());
                
                if($query_run){
            
                    // $checkpm= "SELECT * FROM tbl_project_manager WHERE pm_pid='$pId'";
                    // $sql_pm = mysqli_query($link, $checkpm);
                    // $row_pm = mysqli_fetch_assoc($sql_pm);

                    // if($row_pm > 0){
                    //     $query_runpm = mysqli_query($link, "UPDATE `tbl_project_manager` SET `pm_pic` = '$project_manager' WHERE `pm_pid` = '$pId'") or die(mysqli_error());
                
                    // }else{
                    //     $query_runpm = mysqli_query($link, "INSERT INTO tbl_project_manager (pm_pid,pm_pic) VALUES ('$pId', '$project_manager')") or die(mysqli_error());
                
                    // }

                    // $query_pic = "SELECT * FROM tbl_person_in_charge WHERE pid_pic='$pId'";
                    // $query_run_pic = mysqli_query($link, $query_pic);
            
                    // $pic_values = []; //to store database 
                    // foreach($query_run_pic as $pic_data){
                    //     $pic_values[] = $pic_data['mid_pic'];
                    // }
            
                    // //insert new data
                    // foreach($pic as $input_val){
                    //     if(!in_array($input_val, $pic_values)){
                    //         // echo $input_val." Insert here <br>";
                    //         $insert_query = "INSERT INTO tbl_person_in_charge (pid_pic,mid_pic) VALUES ('$pId', '$input_val')";
                    //         $insert_query_run = mysqli_query($link, $insert_query);
            
                    //     }
                    // }
            
                    // //delete old data
                    // foreach($pic_values as $pic_row){
                    //     if(!in_array($pic_row, $pic)){
                    //         // echo ." Delete this one <br>";
                    //         $delete_query = "DELETE FROM tbl_person_in_charge WHERE pid_pic='$pId' AND mid_pic='$pic_row'";
                    //         $delete_query_run = mysqli_query($link, $delete_query);
                    //     }
                    // }
            
                    // if project status rejected
                    if($project_status == "0"){
                        //receive notification
                        $noty = mysqli_query($link, "SELECT * FROM tbl_user WHERE idm != '0' AND status='1' AND role != '2' AND role <= '6'");
                        while($rowem = mysqli_fetch_array($noty))
                        {
                            $idms = $rowem['idm'];
                            
                            $tnotification = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$pId', '9', '$idms', '0', '1', 'resubmit project')";
                            $query_nty = mysqli_query($link, $tnotification);
                        }
            

                        ## _________role user _______________##
                        $sql ="SELECT * FROM tbl_user WHERE idm='".$idm."'";
                        $res = mysqli_query($link, $sql);
                        $row=mysqli_fetch_array($res);
                        $roleuser = $row["role"];
                       
                       
                        if($roleuser == "2"){
                            $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$pId', '9', '$userIdPO', '0', '1', 'resubmit project user')";
                            $query_nty_user = mysqli_query($link, $tnotificationuser);   

                        }else if($roleuser == "1" || $roleuser == "3" || $roleuser == "4" || $roleuser == "5" || $roleuser == "6"){
                            $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$pId', '9', '0', '0', '1', 'resubmit project')";
                            $query_nty_user = mysqli_query($link, $tnotificationuser);   
                        }else{
                            $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$pId', '9', '$userIdPO', '0', '1', 'resubmit project other user')";
                            $query_nty_user = mysqli_query($link, $tnotificationuser);  
                        }
                              
            
                        $query_run_c = mysqli_query($link, "UPDATE `tbl_project` SET `statusP` = '1', `completed_name` = NULL, `completed_date` = NULL, `rejected_name` = NULL, `rejected_date` = NULL WHERE `pId` = '$pId'") or die(mysqli_error());
                        //send email
                        include_once ('../send_email/resubmit.php');//
            
                    }
                    $_SESSION['status'] = "Project successfully resubmit!";
                    $_SESSION['status_code'] = "success";
                    // header("location: ../approval/detail.php?project=$projectid");

                    // $edit_project  = "<div class='alert alert-success alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button> Project updated successfully !</div>";
                
                }
                else{
                    echo 'Error: '.mysqli_error($link);
                }

            }else if($row_check_email['statusemailset'] == "0"){
                
                $query_run = mysqli_query($link, "UPDATE `tbl_project` SET `userIdPJ` = '$userIdPJ', `date_project` = '$date_project', `project_name` = '$project_name', `job_scope` = '$job_scope', `company` = '$company', `partner` = '$partner', `end_user` = '$end_user', `project_manager` = '0', `statusP` = '1', `rejected_name` = NULL, `rejected_date` = NULL, `reason` = NULL, `poc` = '$poc', `project_code` = '$project_code', `project_value` = '$project_value', `end_user_contact` = '$end_user_contact', `contact_number` = '$contact_number', `start_date` = '$start_date', `end_date` = '$end_date', `formatted_commented_on_resubmit` = '$formatted_commented_on' WHERE `pId` = '$pId'") or die(mysqli_error());
                
                if($query_run){
            
                    // $checkpm= "SELECT * FROM tbl_project_manager WHERE pm_pid='$pId'";
                    // $sql_pm = mysqli_query($link, $checkpm);
                    // $row_pm = mysqli_fetch_assoc($sql_pm);

                    // if($row_pm > 0){
                    //     $query_runpm = mysqli_query($link, "UPDATE `tbl_project_manager` SET `pm_pic` = '$project_manager' WHERE `pm_pid` = '$pId'") or die(mysqli_error());
                
                    // }else{
                    //     $query_runpm = mysqli_query($link, "INSERT INTO tbl_project_manager (pm_pid,pm_pic) VALUES ('$pId', '$project_manager')") or die(mysqli_error());
                
                    // }

                    // $query_pic = "SELECT * FROM tbl_person_in_charge WHERE pid_pic='$pId'";
                    // $query_run_pic = mysqli_query($link, $query_pic);
            
                    // $pic_values = []; //to store database 
                    // foreach($query_run_pic as $pic_data){
                    //     $pic_values[] = $pic_data['mid_pic'];
                    // }
            
                    // //insert new data
                    // foreach($pic as $input_val){
                    //     if(!in_array($input_val, $pic_values)){
                    //         // echo $input_val." Insert here <br>";
                    //         $insert_query = "INSERT INTO tbl_person_in_charge (pid_pic,mid_pic) VALUES ('$pId', '$input_val')";
                    //         $insert_query_run = mysqli_query($link, $insert_query);
            
                    //     }
                    // }
            
                    // //delete old data
                    // foreach($pic_values as $pic_row){
                    //     if(!in_array($pic_row, $pic)){
                    //         // echo ." Delete this one <br>";
                    //         $delete_query = "DELETE FROM tbl_person_in_charge WHERE pid_pic='$pId' AND mid_pic='$pic_row'";
                    //         $delete_query_run = mysqli_query($link, $delete_query);
                    //     }
                    // }
            
                    // if project status rejected
                    if($project_status == "0"){
                        //receive notification
                        $noty = mysqli_query($link, "SELECT * FROM tbl_user WHERE idm != '0' AND status='1' AND role != '2' AND role <= '6'");
                        while($rowem = mysqli_fetch_array($noty))
                        {
                            $idms = $rowem['idm'];
                            
                            $tnotification = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$pId', '9', '$idms', '0', '1', 'resubmit project')";
                            $query_nty = mysqli_query($link, $tnotification);
                        }
            

                        ## _________role user _______________##
                        $sql ="SELECT * FROM tbl_user WHERE idm='".$idm."'";
                        $res = mysqli_query($link, $sql);
                        $row=mysqli_fetch_array($res);
                        $roleuser = $row["role"];
                       
                       
                        if($roleuser == "2"){
                            $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$pId', '9', '$userIdPO', '0', '1', 'resubmit project user')";
                            $query_nty_user = mysqli_query($link, $tnotificationuser);   

                        }else if($roleuser == "1" || $roleuser == "3" || $roleuser == "4" || $roleuser == "5" || $roleuser == "6"){
                            $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$pId', '9', '0', '0', '1', 'resubmit project')";
                            $query_nty_user = mysqli_query($link, $tnotificationuser);   
                        }else{
                            $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$pId', '9', '$userIdPO', '0', '1', 'resubmit project other user')";
                            $query_nty_user = mysqli_query($link, $tnotificationuser);  
                        }
                              
            
                        $query_run_c = mysqli_query($link, "UPDATE `tbl_project` SET `statusP` = '1', `completed_name` = NULL, `completed_date` = NULL, `rejected_name` = NULL, `rejected_date` = NULL WHERE `pId` = '$pId'") or die(mysqli_error());
                        //send email
                        // include_once ('../send_email/resubmit.php');//
            
                    }
                    $_SESSION['status'] = "Project successfully resubmit!";
                    $_SESSION['status_code'] = "success";
                    // header("location: ../approval/detail.php?project=$projectid");

                    // $edit_project  = "<div class='alert alert-success alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button> Project updated successfully !</div>";
                
                }
                else{
                    echo 'Error: '.mysqli_error($link);
                }

            }
        }

        
    
    ?>

    <!-- Breadcome start-->
    <div class="breadcome-area mg-b-30 small-dn">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcome-list shadow-reset">
                        <div class="row">
                            <div class="col-lg-6">
                               
                            </div>
                            <div class="col-lg-6">
                                <ul class="breadcome-menu">
                                    <li><a href="index.php">Home</a> <span class="bread-slash">/</span>
                                    </li>
                                    <li><a href="detail.php?project=<?php echo $projectid; ?>">Project Details</a> <span class="bread-slash">/</span>
                                    </li>
                                    <li><span class="bread-blod">Edit Project</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcome End-->

    <!-- Breadcome start-->
    <div class="breadcome-area mg-b-30 des-none">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="breadcome-list map-mg-t-40-gl shadow-reset">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                               
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <ul class="breadcome-menu">
                                    <li><a href="#">Home</a> <span class="bread-slash">/</span>
                                    </li>
                                    <li><a href="detail.php?project=<?php echo $projectid; ?>">Project Details</a> <span class="bread-slash">/</span>
                                    </li>
                                    <li><span class="bread-blod">Edit Project</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcome End-->

    <?php
        if($role == "2" || $role == "6"){
            ?>
            <!-- Static Table Start -->
            <div class="data-table-area mg-b-15">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="sparkline13-list shadow-reset">
                                <div class="sparkline13-hd">
                                    <div class="main-sparkline13-hd">
                                        <h1><i class="fa big-icon fa-folder"></i> Project Details</h1>
                                    </div>
                                </div>
                                <div class="sparkline13-graph">
                                    <div class="datatable-dashv1-list custom-datatable-overright">

                                        <div class="row">
                                            <div class="col-lg-3">
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="basic-login-inner"><br><br>
                                                    <h3>Edit Detail Project</h3><br>

                                                    <?php echo $edit_project; ?>

                                                    <?php
                                                        ##___________________ table so_project ___________________##
                                                        $tproject ="SELECT * FROM tbl_project WHERE pId='$projectid'";
                                                        $sqlproject = mysqli_query($link, $tproject);
                                                        $rowproject = mysqli_fetch_assoc($sqlproject);
                                                    ?>

                                                    <form action="" method="post">

                                                        <input name="pId" type="hidden" class="form-control" id="pId" value="<?php echo $projectid; ?>">
                                                        <input name="userIdPJ" type="hidden" class="form-control" id="userIdPJ" value="<?php echo $idm; ?>">
                                                        <input name="userIdPO" type="hidden" class="form-control" id="userIdPO" value="<?php echo $rowproject['userIdPJ']; ?>">
                                                        <input name="updated_status" type="hidden" class="form-control" id="updated_status" value="<?php echo $rowproject['updated_status']; ?>">
                                                                                 
                                                        

                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Type <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                <input type="radio" id="other" name="poc" value="0" <?php if ($rowproject['poc'] == "0") echo "checked"; ?>>
                                                                <label for="css">With Professional Services</label><br>
                                                                <input type="radio" id="without_service" name="poc" value="2" <?php if ($rowproject['poc'] == "2") echo "checked"; ?>>
                                                                <label for="css">Without Professional Services</label><br>
                                                                <input type="radio" id="poc" name="poc" value="1" <?php if ($rowproject['poc'] == "1") echo "checked"; ?>>
                                                                <label for="html">Proof Of Concept (POC)</label><br>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Date & Time</label>
                                                                <div class="col-lg-12">
                                                                    <input type="text" value="<?php echo $rowproject['date_project']; ?>" name="date_project" id="date_project" class="form-control"
                                                                        placeholder="Date" readonly/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Name <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                    <input type="text" value="<?php echo $rowproject['project_name']; ?>" name="project_name" id="project_name" class="form-control"
                                                                        placeholder="Project Name" required/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                       
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Value (RM) <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                    <!-- <input type="text" value="<?php echo $rowproject['project_value']; ?>" autofocus pattern="^\d+\.{0,1}\d{0,2}$" oninput="isDecimalKey(event,this)" name="project_value" id="project_value" class="form-control"
                                                                        placeholder="Project value in RM" required/> -->
                                                                        <!-- <input
                                                                    type="text" value="<?php echo $rowproject['project_value']; ?>"
                                                                    name="project_value"
                                                                    autofocus
                                                                    pattern="^\d+(,\d{3})*(\.\d{0,2})?$"
                                                                    oninput="formatDecimalInput(this)"
                                                                    id="project_value"
                                                                    class="form-control"
                                                                    placeholder="Project value in RM"
                                                                    required
                                                                    /> -->
                                                                    <input type="text" name="project_value" value="<?php echo $rowproject['project_value']; ?>" id="project_value" class="form-control"
                                                                    placeholder="Project value in RM" required onblur="formatCurrency(this)"/>

                                                                </div>
                                                            </div>
                                                        </div>
                                                       
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Code </label>
                                                                <div class="col-lg-12">
                                                                    <input type="text" value="<?php echo $rowproject['project_code']; ?>" name="project_code" id="project_code" class="form-control"
                                                                        placeholder="To be filled by Services Delivery Team"/>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                            
                                                                <div class="col-lg-12" style="padding-right: 0px !important; padding-left: 0px !important">
                                                                    <div class="col-lg-4">
                                                                    <label style="float:left;padding-left:0px">Contract Number </label>
                                                                        <input type="text" name="contact_number" value="<?php echo $rowproject['contact_number']; ?>" id="contact_number" class="form-control"
                                                                            placeholder="Contract Number"/>
                                                                    </div>
                                                                    <div class="col-lg-4">
                                                                    <label style="float:left;padding-left:0px">Start Date </label>
                                                                        <input type="date" name="start_date" value="<?php echo $rowproject['start_date']; ?>" id="start_date" class="form-control"
                                                                            placeholder="Start Date"/>
                                                                    </div>
                                                                    <div class="col-lg-4">
                                                                    <label style="float:left;padding-left:0px">End Date </label>
                                                                        <input type="date" name="end_date" value="<?php echo $rowproject['end_date']; ?>" id="end_date" class="form-control"
                                                                            placeholder="End Date"/>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Status <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                    <?php
                                                                        if($rowproject['statusP'] == "1"){
                                                                            $statusproject = "New Project";
                                                                        }else if($rowproject['statusP'] == "4"){
                                                                            $statusproject = "In Progress";
                                                                        }else if($rowproject['statusP'] == "5"){
                                                                            $statusproject = "Completed";
                                                                        }else if($rowproject['statusP'] == "0"){
                                                                            $statusproject = "Rejected";
                                                                        }else if($rowproject['statusP'] == "7"){
                                                                            $statusproject = "On Hold";
                                                                        }else if($rowproject['statusP'] == "2"){
                                                                            $statusproject = "Approved";
                                                                        }else if($rowproject['statusP'] == "3"){
                                                                            $statusproject = "Acknowledged";
                                                                        }else if($rowproject['statusP'] == "6"){
                                                                            $statusproject = "Invoiced";
                                                                        }
                                                                    ?>
                                                                    <input type="hidden" value="<?php echo $rowproject['statusP']; ?>" name="project_status" id="project_status" class="form-control"
                                                                        placeholder="Project Name" readonly/>
                                                                <input type="text" value="<?php echo $statusproject; ?>" name="project_status_name" id="project_status_name" class="form-control"
                                                                        placeholder="Project Name" readonly/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Company Name <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                <select name="company" style="width: 100% !important;" id="company_set" class="form-select">
                                                                                    
                                                                <?php
                                                                    $company = "SELECT * FROM tbl_company";
                                                                    $rescompany = mysqli_query($link, $company);  

                                                                    ?>
                                                                    <?php foreach($rescompany as $rows):?>
                                                                    <option value="<?php echo $rows['c_id']; ?>"<?php if($rows['c_id'] == $rowprojectc['company']) echo 'selected="selected"'; ?>>
                                                                    <?php echo $rows['c_name']; ?></option>
                                                                    <?php endforeach;?>

                                                                </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Partner <span class="required">*</span></label>
                                                                <a style="float: right; font-size: 12px;" href="#" data-toggle="modal" data-target="#addPartner">[+ Add Partner]</a>
                                                                <div class="col-lg-12">
                                                                    <!-- <input type="text" value="<?php echo $rowproject['partner'] ?>" name="partner" id="partner" class="form-control"
                                                                        placeholder="'NILL' for Direct Customer" required/> -->
                                                                        <select name="partner" style="width: 100% !important;" id="partner_set" class="form-select">
                                                                                    
                                                                <?php
                                                                   $end_user = "SELECT * FROM tbl_end_user";
                                                                    $resultenduser = mysqli_query($link, $end_user);

                                                                    ?>
                                                                    <?php foreach($resultenduser as $rows):?>
                                                                    <option value="<?php echo $rows['end_user_id']; ?>"<?php if($rows['end_user_id'] == $rowprojectc['partner']) echo 'selected="selected"'; ?>>
                                                                    [<?php echo $rows['customer_code']; ?>] <?php echo $rows['company_name']; ?></option>
                                                                    <?php endforeach;?>

                                                                </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">End User <span class="required">*</span></label>
                                                                <a style="float: right; font-size: 12px;" href="#" data-toggle="modal" data-target="#addEndUser">[+ Add End User]</a>
                                                                <div class="col-lg-12">
                                                                    <!-- <input type="text" value="<?php echo $rowproject['end_user'] ?>" name="end_user" id="end_user" class="form-control"
                                                                        placeholder="End User" required/> -->
                                                                        <select name="end_user" style="width: 100% !important;" id="end_user_set" class="form-select">
                                                                                    
                                                                <?php
                                                                    $end_user = "SELECT * FROM tbl_end_user";
                                                                    $resultenduser = mysqli_query($link, $end_user);

                                                                    ?>
                                                                    <?php foreach($resultenduser as $rows):?>
                                                                    <option value="<?php echo $rows['end_user_id']; ?>"<?php if($rows['end_user_id'] == $rowprojectc['end_user']) echo 'selected="selected"'; ?>>
                                                                    [<?php echo $rows['customer_code']; ?>] <?php echo $rows['company_name']; ?></option>
                                                                    <?php endforeach;?>

                                                                </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">End User Contact </label>
                                                                <div class="col-lg-12">
                                                                    <input type="text" name="end_user_contact" value="<?php echo $rowproject['end_user_contact']; ?>" id="end_user_contact" class="form-control"
                                                                        placeholder="PIC Name, Contact Num, Email"/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Category <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                <select name="categoryId" style="width: 100% !important;" id="categoryId_set" class="form-select" required>
                                                                    <option selected disabled value="">Choose..</option>
                                                                    <?php
                                                                        $query = "SELECT * FROM tbl_category";
                                                                        $result = mysqli_query($link, $query);
                                                                    ?>

                                                                    <?php foreach($result as $rows):?>
                                                                    <option value="<?php echo $rows['cId']; ?>"<?php if($rows['cId'] == $rowproject['categoryId']) echo 'selected="selected"'; ?>>
                                                                    <?php echo $rows['category_name']; ?></option>
                                                                    <?php endforeach;?>

                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    
                                                       
                                                        
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Job Scope</label>
                                                                <div class="col-lg-12">
                                                                    <textarea class="form-control" name="job_scope" rows="4" cols="10" id="job_scope" placeholder="ex. job scope."><?php echo $rowproject['job_scope'] ?></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">POC (optional) </label>
                                                                <div class="col-lg-12" style="text-align: left !important;">
                                                                    <?php
                                                                        if($rowproject['poc'] == "1"){
                                                                            $style = "checked='checked'";
                                                                        }else{
                                                                            $style = "";
                                                                        }
                                                                    ?>
                                                                    <input <?php echo $style; ?> name="poc" type="hidden" id="poc" value="0">
                                                                    <input <?php echo $style; ?> type="checkbox" name="poc" id="poc" value="1"/>
                                                                </div>
                                                            </div>
                                                        </div> -->

                                                       

                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-12">
                                                                    <div class="btn-group project-list-ad">
                                                                    <button type="submit" id="update-project" style="margin-right: 10px;" name="update-project" class="btn btn-primary"> Edit Detail</button>
                                                                    <!-- <button type="submit" id="update-status-project" style="margin-right: 10px;" name="update-status-project" class="btn btn-secondary"> Change Status</button> -->


                                                                    <?php
                                                                         $selectuserproject = "SELECT * FROM tbl_project JOIN tbl_user ON tbl_project.userIdPJ=tbl_user.idm WHERE pId='$projectid'";
                                                                         $sql_userproject = mysqli_query($link, $selectuserproject);
                                                                         $row_user_project = mysqli_fetch_assoc($sql_userproject);

                                                                        if($rowproject['statusP'] == "0" && $row_user_project['userIdPJ'] == $idm){
                                                                            ?>
                                                                            <button type="submit" id="resubmit-project" style="margin-right: 10px;" style="margin-right: 10px;" name="resubmit-project" class="btn btn-secondary"> Resubmit</button>
                                                                    
                                                                            <?php
                                                                        }
                                                                    ?>
                                                                    
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                    <!-- model popup edit role -->
                                            <!-- The Modal -->
                                            <div class="modal fade" id="addPartner" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        
                                                        <div class="modal-header">
                                                        <h4 class="modal-title">Create New Partner</h4>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                        </div>

                                                        <form id="userForm" method="post">
                                                    
                                                           
                                                            <div class="modal-body">
                                                                
                                                            <input type="hidden" name="user_type" id="user_type" class="form-control" value="2">

                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label">Customer Code</span></label>
                                                                    <div class="col-sm-10">
                                                                    <input type="text" name="customer_code" id="customer_code" class="form-control" placeholder="Customer code">
                                                                    </div>
                                                                </div>
                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label">Company Name <span class="required">*</span></label>
                                                                    <div class="col-sm-10">
                                                                    <input type="text" name="company_name" id="company_name" class="form-control" placeholder="Company name" required/>
                                                                    </div>
                                                                </div>
                                                                

                                                            </div>
                                                            
                                                           
                                                            <div class="modal-footer">
                                                            
                                                                <button type="submit" name="add-partner" class="btn btn-primary"><i
                                                                                    class="fa fa-paper-plane"></i> Submit</button>
                                                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                            </div>

                                                        </form>

                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end model popup -->

                                            <!-- model popup edit role -->
                                            <!-- The Modal -->
                                            <div class="modal fade" id="addEndUser" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        
                                                        <div class="modal-header">
                                                        <h4 class="modal-title">Create New End User</h4>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                        </div>

                                                        <form id="userFormuser" method="post">
                                                    
                                                           
                                                            <div class="modal-body">
                                                                
                                                            <input type="hidden" name="user_type" id="user_type" class="form-control" value="1">

                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label">Customer Code</span></label>
                                                                    <div class="col-sm-10">
                                                                    <input type="text" name="customer_code" id="customer_code" class="form-control" placeholder="Customer code">
                                                                    </div>
                                                                </div>
                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label">Company Name <span class="required">*</span></label>
                                                                    <div class="col-sm-10">
                                                                    <input type="text" name="company_name" id="company_name" class="form-control" placeholder="Company name" required/>
                                                                    </div>
                                                                </div>
                                                                

                                                            </div>
                                                            
                                                           
                                                            <div class="modal-footer">
                                                            
                                                                <button type="submit" name="add-partner" class="btn btn-primary"><i
                                                                                    class="fa fa-paper-plane"></i> Submit</button>
                                                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                            </div>

                                                        </form>

                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end model popup -->
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                            </div>
                                        
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Static Table End -->
            <?php


        }else if($role == "1"){
            ?>
             <!-- Static Table Start -->
            <div class="data-table-area mg-b-15">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="sparkline13-list shadow-reset">
                                <div class="sparkline13-hd">
                                    <div class="main-sparkline13-hd">
                                        <h1><i class="fa big-icon fa-folder"></i> Project Details</h1>
                                    </div>
                                </div>
                                <div class="sparkline13-graph">
                                    <div class="datatable-dashv1-list custom-datatable-overright">

                                        <div class="row">
                                            <div class="col-lg-3">
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="basic-login-inner"><br><br>
                                                    <h3>Edit Detail Project</h3><br>

                                                    <?php echo $edit_project; ?>

                                                    <?php
                                                        ##___________________ table so_project ___________________##
                                                        $tproject ="SELECT * FROM tbl_project WHERE pId='$projectid'";
                                                        $sqlproject = mysqli_query($link, $tproject);
                                                        $rowproject = mysqli_fetch_assoc($sqlproject);
                                                    ?>

                                                    <form action="" method="post">

                                                        <input name="pId" type="hidden" class="form-control" id="pId" value="<?php echo $projectid; ?>">
                                                        <input name="userIdPJ" type="hidden" class="form-control" id="userIdPJ" value="<?php echo $idm; ?>">
                                                        <input name="userIdPO" type="hidden" class="form-control" id="userIdPO" value="<?php echo $rowproject['userIdPJ']; ?>">
                                                        <input name="updated_status" type="hidden" class="form-control" id="updated_status" value="<?php echo $rowproject['updated_status']; ?>">
                                                                                           
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Type <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                <input type="radio" id="other" name="poc" value="0" <?php if ($rowproject['poc'] == "0") echo "checked"; ?>>
                                                                <label for="css">With Professional Services</label><br>
                                                                <input type="radio" id="without_service" name="poc" value="2" <?php if ($rowproject['poc'] == "2") echo "checked"; ?>>
                                                                <label for="css">Without Professional Services</label><br>
                                                                <input type="radio" id="poc" name="poc" value="1" <?php if ($rowproject['poc'] == "1") echo "checked"; ?>>
                                                                <label for="html">Proof Of Concept (POC)</label><br>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Date & Time</label>
                                                                <div class="col-lg-12">
                                                                    <input type="text" value="<?php echo $rowproject['date_project']; ?>" name="date_project" id="date_project" class="form-control"
                                                                        placeholder="Date" readonly/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Name <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                    <input type="text" value="<?php echo $rowproject['project_name']; ?>" name="project_name" id="project_name" class="form-control"
                                                                        placeholder="Project Name" required/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Owner <span class="required">*</span> </label>
                                                                <div class="col-lg-12">
                                                                <select name="userIdPJ" style="width: 100% !important;" id="userIdPJ_set" class="form-select" required>
                                                                 
                                                                    <?php
                                                                   
                                                                    $tprojectuser ="SELECT * FROM tbl_user WHERE idm != '0' AND status ='1'";
                                                                    $sqlprojectuser = mysqli_query($link, $tprojectuser);
                                                                    $rowprojectuser = mysqli_fetch_assoc($sqlprojectuser);
                                                            
                                                                    $firstnameuser = $rowprojectuser['firstname'];
                                                                    $lastnameuser = $rowprojectuser['lastname'];
                                                                    $fullnameuser = $firstnameuser . ' ' . $lastnameuser;
                                                                    ?>

                                                                    <?php foreach($sqlprojectuser as $rowsm):?>
                                                                    <option value="<?php echo $rowsm['idm']; ?>"<?php if($rowsm['idm'] == $rowproject['userIdPJ']) echo 'selected="selected"'; ?>>
                                                                    <?php echo $rowsm['firstname']; ?> <?php echo $rowsm['lastname']; ?></option>
                                                                    <?php endforeach;?>

                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Value (RM) <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                   
                                                                        <!-- <input
                                                                    type="text" value="<?php echo $rowproject['project_value']; ?>"
                                                                    name="project_value"
                                                                    autofocus
                                                                    pattern="^\d+(,\d{3})*(\.\d{0,2})?$"
                                                                    oninput="formatDecimalInput(this)"
                                                                    id="project_value"
                                                                    class="form-control"
                                                                    placeholder="Project value in RM"
                                                                    required
                                                                    /> -->
                                                                    <input type="text" name="project_value" value="<?php echo $rowproject['project_value']; ?>" id="project_value" class="form-control"
                                                                    placeholder="Project value in RM" required onblur="formatCurrency(this)"/>

                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Code </label>
                                                                <div class="col-lg-12">
                                                                    <input type="text" value="<?php echo $rowproject['project_code']; ?>" name="project_code" id="project_code" class="form-control"
                                                                        placeholder="To be filled by Services Delivery Team"/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                            
                                                                <div class="col-lg-12" style="padding-right: 0px !important; padding-left: 0px !important">
                                                                    <div class="col-lg-4">
                                                                    <label style="float:left;padding-left:0px">Contract Number </label>
                                                                        <input type="text" name="contact_number" value="<?php echo $rowproject['contact_number']; ?>" id="contact_number" class="form-control"
                                                                            placeholder="Contract Number"/>
                                                                    </div>
                                                                    <div class="col-lg-4">
                                                                    <label style="float:left;padding-left:0px">Start Date </label>
                                                                        <input type="date" name="start_date" value="<?php echo $rowproject['start_date']; ?>" id="start_date" class="form-control"
                                                                            placeholder="Start Date"/>
                                                                    </div>
                                                                    <div class="col-lg-4">
                                                                    <label style="float:left;padding-left:0px">End Date </label>
                                                                        <input type="date" name="end_date" value="<?php echo $rowproject['end_date']; ?>" id="end_date" class="form-control"
                                                                            placeholder="End Date"/>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Status <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                    <select id="project_status_set" style="width: 100% !important;" name="project_status" class="form-select">
                                                                    <?php 
                                                                        if($rowproject['statusP'] == "1" && $rowproject['poc'] == "0"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">New Project</option>
                                                                        
                                                                        <?php
                                                                        }else if($rowproject['statusP'] == "1" && $rowproject['poc'] == "1"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">New Project</option>
                                                                        <option value="4">In Progress</option>
                                                                        <option value="5">Completed</option>
                                                                        <option value="7">On Hold</option>
                                                                        
                                                                        <?php
                                                                        } else if($rowproject['statusP'] == "2" && $rowproject['poc'] == "0"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">Approved</option>
                                                                        <option value="0">Rejected</option>

                                                                        <?php
                                                                        } else if($rowproject['statusP'] == "2" && $rowproject['poc'] == "2"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">Approved</option>
                                                                        <option value="5">Completed</option>
                                                                        <option value="4">In Progress</option>
                                                                        <option value="7">On Hold</option>
                                                                        
                                                                        <?php
                                                                        } else if($rowproject['statusP'] == "3"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">Acknowledged</option>
                                                                        <option value="5">Completed</option>
                                                                        <option value="4">In Progress</option>
                                                                        <option value="7">On Hold</option>
                                                                        
                                                                        <?php
                                                                        }else if($rowproject['statusP'] == "4"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">In Progress</option>
                                                                        <option value="5">Completed</option>
                                                                        <option value="7">On Hold</option>
                                                                        <option value="6">Invoiced</option>
                                                                        
                                                                        <?php
                                                                        }else if($rowproject['statusP'] == "5"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">Completed</option>
                                                                        <option value="4">In Progress</option>
                                                                        <option value="7">On Hold</option>
                                                                        <option value="6">Invoiced</option>
                                                                        
                                                                        <?php
                                                                        }else if($rowproject['statusP'] == "0"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">Rejected</option>
                                                                        
                                                                        <?php
                                                                        }else if($rowproject['statusP'] == "6"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">Invoiced</option>
                                                                        
                                                                        <?php
                                                                        }else if($rowproject['statusP'] == "7"){
                                                                            ?>
                                                                            <option selected value="<?php echo $rowproject['statusP'] ?>">On Hold</option>
                                                                            <option value="5">Completed</option>
                                                                            <option value="4">In Progress</option>
                                                                            <option value="6">Invoiced</option>
                                                                            
                                                                            <?php
                                                                            }
                                                                    ?>
                                                                    </select>   
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Company Name <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                <select name="company" style="width: 100% !important;" id="company_set" class="form-select">
                                                                                    
                                                                <?php
                                                                    $company = "SELECT * FROM tbl_company";
                                                                    $rescompany = mysqli_query($link, $company);  

                                                                    ?>
                                                                    <?php foreach($rescompany as $rows):?>
                                                                    <option value="<?php echo $rows['c_id']; ?>"<?php if($rows['c_id'] == $rowprojectc['company']) echo 'selected="selected"'; ?>>
                                                                    <?php echo $rows['c_name']; ?></option>
                                                                    <?php endforeach;?>

                                                                </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Partner <span class="required">*</span></label>
                                                                <a style="float: right; font-size: 12px;" href="#" data-toggle="modal" data-target="#addPartner">[+ Add Partner]</a>
                                                                <div class="col-lg-12">
                                                                   
                                                                        <select name="partner" style="width: 100% !important;" id="partner_set" class="form-select">
                                                                                    
                                                                <?php
                                                                    $end_user = "SELECT * FROM tbl_end_user";
                                                                    $resultenduser = mysqli_query($link, $end_user);

                                                                    ?>
                                                                    <?php foreach($resultenduser as $rows):?>
                                                                    <option value="<?php echo $rows['end_user_id']; ?>"<?php if($rows['end_user_id'] == $rowprojectc['partner']) echo 'selected="selected"'; ?>>
                                                                    [<?php echo $rows['customer_code']; ?>] <?php echo $rows['company_name']; ?></option>
                                                                    <?php endforeach;?>

                                                                </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">End User <span class="required">*</span></label>
                                                                <a style="float: right; font-size: 12px;" href="#" data-toggle="modal" data-target="#addEndUser">[+ Add End User]</a>
                                                                <div class="col-lg-12">
                                                                   
                                                                        <select name="end_user" style="width: 100% !important;" id="end_user_set" class="form-select">
                                                                                    
                                                                <?php
                                                                    $end_user = "SELECT * FROM tbl_end_user";
                                                                    $resultenduser = mysqli_query($link, $end_user);

                                                                    ?>
                                                                    <?php foreach($resultenduser as $rows):?>
                                                                    <option value="<?php echo $rows['end_user_id']; ?>"<?php if($rows['end_user_id'] == $rowprojectc['end_user']) echo 'selected="selected"'; ?>>
                                                                    [<?php echo $rows['customer_code']; ?>] <?php echo $rows['company_name']; ?></option>
                                                                    <?php endforeach;?>

                                                                </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">End User Contact </label>
                                                                <div class="col-lg-12">
                                                                    <input type="text" name="end_user_contact" value="<?php echo $rowproject['end_user_contact']; ?>" id="end_user_contact" class="form-control"
                                                                        placeholder="PIC Name, Contact Num, Email"/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Category <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                               <select name="categoryId" style="width: 100% !important;" id="categoryId_set" class="form-select" required>
                                                                    <option selected disabled value="">Choose..</option>
                                                                    <?php
                                                                        $query = "SELECT * FROM tbl_category";
                                                                        $result = mysqli_query($link, $query);
                                                                    ?>

                                                                    <?php foreach($result as $rows):?>
                                                                    <option value="<?php echo $rows['cId']; ?>"<?php if($rows['cId'] == $rowproject['categoryId']) echo 'selected="selected"'; ?>>
                                                                    <?php echo $rows['category_name']; ?></option>
                                                                    <?php endforeach;?>

                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Job Scope</label>
                                                                <div class="col-lg-12">
                                                                    <textarea rows="4" class="form-control" cols="10" name="job_scope" id="job_scope" placeholder="ex. job scope."><?php echo $rowproject['job_scope'] ?></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">POC (optional) </label>
                                                                <div class="col-lg-12" style="text-align: left !important;">
                                                                    <?php
                                                                        if($rowproject['poc'] == "1"){
                                                                            $style = "checked='checked'";
                                                                        }else{
                                                                            $style = "";
                                                                        }
                                                                    ?>
                                                                    <input <?php echo $style; ?> name="poc" type="hidden" id="poc" value="0">
                                                                    <input <?php echo $style; ?> type="checkbox" name="poc" id="poc" value="1"/>
                                                                </div>
                                                            </div>
                                                        </div> -->

                                                       


                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-12">
                                                                    <div class="btn-group project-list-ad">
                                                                    <button type="submit" id="update-project" style="margin-right: 10px;" name="update-project" class="btn btn-primary"> Edit Detail</button>
                                                                    <?php
                                                                     
                                                                     if($rowproject['statusP'] != "0"){
                                                                         ?>
                                                                         <button type="submit" id="update-status-project" style="margin-right: 10px;" name="update-status-project" class="btn btn-secondary"> Change Status</button>


                                                                         <?php
                                                                     }

                                                                    ?>
                                                                    <?php
                                                                         $selectuserproject = "SELECT * FROM tbl_project JOIN tbl_user ON tbl_project.userIdPJ=tbl_user.idm WHERE pId='$projectid'";
                                                                         $sql_userproject = mysqli_query($link, $selectuserproject);
                                                                         $row_user_project = mysqli_fetch_assoc($sql_userproject);

                                                                        if($rowproject['statusP'] == "0" && $row_user_project['userIdPJ'] == $idm){
                                                                            ?>
                                                                            <button type="submit" id="resubmit-project" style="margin-right: 10px;" style="margin-right: 10px;" name="resubmit-project" class="btn btn-secondary"> Resubmit</button>
                                                                    
                                                                            <?php
                                                                        }
                                                                    ?>
                                                                    
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                    <!-- model popup edit role -->
                                                    <!-- The Modal -->
                                                    <div class="modal fade" id="addPartner" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                
                                                                <div class="modal-header">
                                                                <h4 class="modal-title">Create New Partner</h4>
                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                </div>

                                                                <form id="userForm" method="post">
                                                            
                                                                
                                                                    <div class="modal-body">
                                                                    <input type="hidden" name="user_type" id="user_type" class="form-control" value="2">


                                                                        <div class="row mb-3">
                                                                            <label for="username" class="col-sm-2 col-form-label">Customer Code</span></label>
                                                                            <div class="col-sm-10">
                                                                            <input type="text" name="customer_code" id="customer_code" class="form-control" placeholder="Customer code">
                                                                            </div>
                                                                        </div>
                                                                        <div class="row mb-3">
                                                                            <label for="username" class="col-sm-2 col-form-label">Company Name <span class="required">*</span></label>
                                                                            <div class="col-sm-10">
                                                                            <input type="text" name="company_name" id="company_name" class="form-control" placeholder="Company name" required/>
                                                                            </div>
                                                                        </div>
                                                                        

                                                                    </div>
                                                                    
                                                                
                                                                    <div class="modal-footer">
                                                                    
                                                                        <button type="submit" name="add-partner" class="btn btn-primary"><i
                                                                                            class="fa fa-paper-plane"></i> Submit</button>
                                                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                                    </div>

                                                                </form>

                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- end model popup -->

                                                    <!-- model popup edit role -->
                                                    <!-- The Modal -->
                                                    <div class="modal fade" id="addEndUser" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                
                                                                <div class="modal-header">
                                                                <h4 class="modal-title">Create New End User</h4>
                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                </div>

                                                                <form id="userFormuser" method="post">
                                                            
                                                                
                                                                    <div class="modal-body">
                                                                        
                                                                        <input type="hidden" name="user_type" id="user_type" class="form-control" value="1">

                                                                        <div class="row mb-3">
                                                                            <label for="username" class="col-sm-2 col-form-label">Customer Code</span></label>
                                                                            <div class="col-sm-10">
                                                                            <input type="text" name="customer_code" id="customer_code" class="form-control" placeholder="Customer code">
                                                                            </div>
                                                                        </div>
                                                                        <div class="row mb-3">
                                                                            <label for="username" class="col-sm-2 col-form-label">Company Name <span class="required">*</span></label>
                                                                            <div class="col-sm-10">
                                                                            <input type="text" name="company_name" id="company_name" class="form-control" placeholder="Company name" required/>
                                                                            </div>
                                                                        </div>
                                                                        

                                                                    </div>
                                                                    
                                                                
                                                                    <div class="modal-footer">
                                                                    
                                                                        <button type="submit" name="add-partner" class="btn btn-primary"><i
                                                                                            class="fa fa-paper-plane"></i> Submit</button>
                                                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                                    </div>

                                                                </form>

                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- end model popup -->
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                            </div>
                                        
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Static Table End -->
            <?php

        }else if($role == "3" || $role == "4"){
            ?>
             <!-- Static Table Start -->
            <div class="data-table-area mg-b-15">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="sparkline13-list shadow-reset">
                                <div class="sparkline13-hd">
                                    <div class="main-sparkline13-hd">
                                        <h1><i class="fa big-icon fa-folder"></i> Project Details</h1>
                                    </div>
                                </div>
                                <div class="sparkline13-graph">
                                    <div class="datatable-dashv1-list custom-datatable-overright">

                                        <div class="row">
                                            <div class="col-lg-3">
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="basic-login-inner"><br><br>
                                                    <h3>Edit Detail Project</h3><br>

                                                    <?php echo $edit_project; ?>

                                                    <?php
                                                        ##___________________ table so_project ___________________##
                                                        $tproject ="SELECT * FROM tbl_project WHERE pId='$projectid'";
                                                        $sqlproject = mysqli_query($link, $tproject);
                                                        $rowproject = mysqli_fetch_assoc($sqlproject);
                                                    ?>

                                                    <form action="" method="post">

                                                        <input name="pId" type="hidden" class="form-control" id="pId" value="<?php echo $projectid; ?>">
                                                        <input name="userIdPJ" type="hidden" class="form-control" id="userIdPJ" value="<?php echo $idm; ?>">
                                                        <input name="userIdPO" type="hidden" class="form-control" id="userIdPO" value="<?php echo $rowproject['userIdPJ']; ?>">
                                                        <input name="updated_status" type="hidden" class="form-control" id="updated_status" value="<?php echo $rowproject['updated_status']; ?>">
                                                                                                                    

                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Type <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                <input type="radio" id="other" name="poc" value="0" <?php if ($rowproject['poc'] == "0") echo "checked"; ?>>
                                                                <label for="css">With Professional Services</label><br>
                                                                <input type="radio" id="without_service" name="poc" value="2" <?php if ($rowproject['poc'] == "2") echo "checked"; ?>>
                                                                <label for="css">Without Professional Services</label><br>
                                                                <input type="radio" id="poc" name="poc" value="1" <?php if ($rowproject['poc'] == "1") echo "checked"; ?>>
                                                                <label for="html">Proof Of Concept (POC)</label><br>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Date & Time</label>
                                                                <div class="col-lg-12">
                                                                    <input type="text" value="<?php echo $rowproject['date_project']; ?>" name="date_project" id="date_project" class="form-control"
                                                                        placeholder="Date" readonly/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Name <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                    <input type="text" value="<?php echo $rowproject['project_name']; ?>" name="project_name" id="project_name" class="form-control"
                                                                        placeholder="Project Name" required/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Owner <span class="required">*</span> </label>
                                                                <div class="col-lg-12">
                                                                <select name="userIdPJ" style="width: 100% !important;" id="userIdPJ_set" class="form-select" required>
                                                                    <!-- <option selected value="0">Choose..</option> -->
                                                                    <?php
                                                                    // $querymmo = "SELECT * FROM tbl_user WHERE idm != '0' AND status ='1'";
                                                                    // $resultmmo = mysqli_query($link, $querymmo);  

                                                                    $tprojectuser ="SELECT * FROM tbl_user WHERE idm != '0' AND status ='1'";
                                                                    $sqlprojectuser = mysqli_query($link, $tprojectuser);
                                                                    $rowprojectuser = mysqli_fetch_assoc($sqlprojectuser);
                                                            
                                                                    $firstnameuser = $rowprojectuser['firstname'];
                                                                    $lastnameuser = $rowprojectuser['lastname'];
                                                                    $fullnameuser = $firstnameuser . ' ' . $lastnameuser;
                                                                    ?>

                                                                    <?php foreach($sqlprojectuser as $rowsm):?>
                                                                    <option value="<?php echo $rowsm['idm']; ?>"<?php if($rowsm['idm'] == $rowproject['userIdPJ']) echo 'selected="selected"'; ?>>
                                                                    <?php echo $rowsm['firstname']; ?> <?php echo $rowsm['lastname']; ?></option>
                                                                    <?php endforeach;?>

                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Value (RM) <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                    <!-- <input type="text" value="<?php echo $rowproject['project_value']; ?>" autofocus pattern="^\d+\.{0,1}\d{0,2}$" oninput="isDecimalKey(event,this)" name="project_value" id="project_value" class="form-control"
                                                                        placeholder="Project value in RM" required/> -->
                                                                        <!-- <input
                                                                    type="text" value="<?php echo $rowproject['project_value']; ?>"
                                                                    name="project_value"
                                                                    autofocus
                                                                    pattern="^\d+(,\d{3})*(\.\d{0,2})?$"
                                                                    oninput="formatDecimalInput(this)"
                                                                    id="project_value"
                                                                    class="form-control"
                                                                    placeholder="Project value in RM"
                                                                    required
                                                                    /> -->
                                                                    <input type="text" name="project_value" value="<?php echo $rowproject['project_value']; ?>" id="project_value" class="form-control"
                                                                    placeholder="Project value in RM" required onblur="formatCurrency(this)"/>

                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Code </label>
                                                                <div class="col-lg-12">
                                                                    <input type="text" value="<?php echo $rowproject['project_code']; ?>" name="project_code" id="project_code" class="form-control"
                                                                        placeholder="To be filled by Services Delivery Team"/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                            
                                                                <div class="col-lg-12" style="padding-right: 0px !important; padding-left: 0px !important">
                                                                    <div class="col-lg-4">
                                                                    <label style="float:left;padding-left:0px">Contract Number </label>
                                                                        <input type="text" name="contact_number" value="<?php echo $rowproject['contact_number']; ?>" id="contact_number" class="form-control"
                                                                            placeholder="Contract Number"/>
                                                                    </div>
                                                                    <div class="col-lg-4">
                                                                    <label style="float:left;padding-left:0px">Start Date </label>
                                                                        <input type="date" name="start_date" value="<?php echo $rowproject['start_date']; ?>" id="start_date" class="form-control"
                                                                            placeholder="Start Date"/>
                                                                    </div>
                                                                    <div class="col-lg-4">
                                                                    <label style="float:left;padding-left:0px">End Date </label>
                                                                        <input type="date" name="end_date" value="<?php echo $rowproject['end_date']; ?>" id="end_date" class="form-control"
                                                                            placeholder="End Date"/>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Status <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                   <select id="project_status_set" style="width: 100% !important;" name="project_status" class="form-select">
                                                                    <?php 
                                                                        if($rowproject['statusP'] == "1" && $rowproject['poc'] == "0"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">New Project</option>
                                                                        
                                                                        <?php
                                                                        }else if($rowproject['statusP'] == "1" && $rowproject['poc'] == "1"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">New Project</option>
                                                                        <option value="4">In Progress</option>
                                                                        <option value="5">Completed</option>
                                                                        <option value="0">Rejected</option>
                                                                        <option value="7">On Hold</option>
                                                                        
                                                                        <?php
                                                                        } else if($rowproject['statusP'] == "2" && $rowproject['poc'] == "0"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">Approved</option>
                                                                        <option value="0">Rejected</option>

                                                                        <?php
                                                                        } else if($rowproject['statusP'] == "2" && $rowproject['poc'] == "2"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">Approved</option>
                                                                        <option value="5">Completed</option>
                                                                        <option value="4">In Progress</option>
                                                                        <option value="7">On Hold</option>
                                                                        
                                                                        <?php
                                                                        } else if($rowproject['statusP'] == "3"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">Acknowledged</option>
                                                                        <option value="4">In Progress</option>
                                                                        <option value="7">On Hold</option>
                                                                        <option value="5">Completed</option>
                                                                        
                                                                        
                                                                        <?php
                                                                        }else if($rowproject['statusP'] == "4"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">In Progress</option>
                                                                        <option value="7">On Hold</option>
                                                                        <option value="5">Completed</option>
                                                                        <option value="6">Invoiced</option>
                                                                    
                                                                        
                                                                        <?php
                                                                        }else if($rowproject['statusP'] == "5"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">Completed</option>
                                                                        <option value="4">In Progress</option>
                                                                        <option value="7">On Hold</option>
                                                                        <option value="6">Invoiced</option>
                                                                        
                                                                        <?php
                                                                        }else if($rowproject['statusP'] == "0"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">Rejected</option>
                                                                        
                                                                        <?php
                                                                        }else if($rowproject['statusP'] == "6"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">Invoiced</option>
                                                                        
                                                                        <?php
                                                                        }else if($rowproject['statusP'] == "7"){
                                                                            ?>
                                                                            <option selected value="<?php echo $rowproject['statusP'] ?>">On Hold</option>
                                                                            <option value="4">In Progress</option>
                                                                            <option value="5">Completed</option>
                                                                            <option value="6">Invoiced</option>
                                                                            
                                                                            <?php
                                                                            }
                                                                    ?>
                                                                    </select>   
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Company Name <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                <select name="company" style="width: 100% !important;" id="company_set" class="form-select">
                                                                                    
                                                                <?php
                                                                    $company = "SELECT * FROM tbl_company";
                                                                    $rescompany = mysqli_query($link, $company);  

                                                                    ?>
                                                                    <?php foreach($rescompany as $rows):?>
                                                                    <option value="<?php echo $rows['c_id']; ?>"<?php if($rows['c_id'] == $rowprojectc['company']) echo 'selected="selected"'; ?>>
                                                                    <?php echo $rows['c_name']; ?></option>
                                                                    <?php endforeach;?>

                                                                </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Partner <span class="required">*</span></label>
                                                                <a style="float: right; font-size: 12px;" href="#" data-toggle="modal" data-target="#addPartner">[+ Add Partner]</a>
                                                                <div class="col-lg-12">
                                                                    <!-- <input type="text" value="<?php echo $rowproject['partner'] ?>" name="partner" id="partner" class="form-control"
                                                                        placeholder="'NILL' for Direct Customer" required/> -->
                                                                        <select name="partner" style="width: 100% !important;" id="partner_set" class="form-select">
                                                                                    
                                                                <?php
                                                                   $end_user = "SELECT * FROM tbl_end_user";
                                                                    $resultenduser = mysqli_query($link, $end_user);

                                                                    ?>
                                                                    <?php foreach($resultenduser as $rows):?>
                                                                    <option value="<?php echo $rows['end_user_id']; ?>"<?php if($rows['end_user_id'] == $rowprojectc['partner']) echo 'selected="selected"'; ?>>
                                                                    [<?php echo $rows['customer_code']; ?>] <?php echo $rows['company_name']; ?></option>
                                                                    <?php endforeach;?>

                                                                </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">End User <span class="required">*</span></label>
                                                                <a style="float: right; font-size: 12px;" href="#" data-toggle="modal" data-target="#addEndUser">[+ Add End User]</a>
                                                                <div class="col-lg-12">
                                                                    <!-- <input type="text" value="<?php echo $rowproject['end_user'] ?>" name="end_user" id="end_user" class="form-control"
                                                                        placeholder="End User" required/> -->
                                                                        <select name="end_user" style="width: 100% !important;" id="end_user_set" class="form-select">
                                                                                    
                                                                <?php
                                                                    $end_user = "SELECT * FROM tbl_end_user";
                                                                    $resultenduser = mysqli_query($link, $end_user);

                                                                    ?>
                                                                    <?php foreach($resultenduser as $rows):?>
                                                                    <option value="<?php echo $rows['end_user_id']; ?>"<?php if($rows['end_user_id'] == $rowprojectc['end_user']) echo 'selected="selected"'; ?>>
                                                                    [<?php echo $rows['customer_code']; ?>] <?php echo $rows['company_name']; ?></option>
                                                                    <?php endforeach;?>

                                                                </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">End User Contact </label>
                                                                <div class="col-lg-12">
                                                                    <input type="text" name="end_user_contact" value="<?php echo $rowproject['end_user_contact']; ?>" id="end_user_contact" class="form-control"
                                                                        placeholder="PIC Name, Contact Num, Email"/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Category <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                               <select name="categoryId" style="width: 100% !important;" id="categoryId_set" class="form-select" required>
                                                                    <option selected disabled value="">Choose..</option>
                                                                    <?php
                                                                        $query = "SELECT * FROM tbl_category";
                                                                        $result = mysqli_query($link, $query);
                                                                    ?>

                                                                    <?php foreach($result as $rows):?>
                                                                    <option value="<?php echo $rows['cId']; ?>"<?php if($rows['cId'] == $rowproject['categoryId']) echo 'selected="selected"'; ?>>
                                                                    <?php echo $rows['category_name']; ?></option>
                                                                    <?php endforeach;?>

                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    
                                                       
                                                       
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Job Scope</label>
                                                                <div class="col-lg-12">
                                                                    <textarea class="form-control" rows="4" cols="10" name="job_scope" id="job_scope" placeholder="ex. job scope."><?php echo $rowproject['job_scope'] ?></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">POC (optional) </label>
                                                                <div class="col-lg-12" style="text-align: left !important;">
                                                                    <?php
                                                                        if($rowproject['poc'] == "1"){
                                                                            $style = "checked='checked'";
                                                                        }else{
                                                                            $style = "";
                                                                        }
                                                                    ?>
                                                                    <input <?php echo $style; ?> name="poc" type="hidden" id="poc" value="0">
                                                                    <input <?php echo $style; ?> type="checkbox" name="poc" id="poc" value="1"/>
                                                                </div>
                                                            </div>
                                                        </div> -->

                                                        

                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-12">
                                                                    <div class="btn-group project-list-ad">
                                                                    <button type="submit" id="update-project" style="margin-right: 10px;" name="update-project" class="btn btn-primary"> Edit Detail</button>

                                                                    <?php
                                                                     
                                                                        if($rowproject['statusP'] != "0"){
                                                                            ?>
                                                                            <button type="submit" id="update-status-project" style="margin-right: 10px;" name="update-status-project" class="btn btn-secondary"> Change Status</button>


                                                                            <?php
                                                                        }

                                                                    ?>
                                                                   

                                                                    <?php
                                                                         $selectuserproject = "SELECT * FROM tbl_project JOIN tbl_user ON tbl_project.userIdPJ=tbl_user.idm WHERE pId='$projectid'";
                                                                         $sql_userproject = mysqli_query($link, $selectuserproject);
                                                                         $row_user_project = mysqli_fetch_assoc($sql_userproject);

                                                                        if($rowproject['statusP'] == "0" && $row_user_project['userIdPJ'] == $idm){
                                                                            ?>
                                                                            <button type="submit" id="resubmit-project" style="margin-right: 10px;" style="margin-right: 10px;" name="resubmit-project" class="btn btn-secondary"> Resubmit</button>
                                                                    
                                                                            <?php
                                                                        }
                                                                    ?>
                                                                    
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                    <!-- model popup edit role -->
                                            <!-- The Modal -->
                                            <div class="modal fade" id="addPartner" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        
                                                        <div class="modal-header">
                                                        <h4 class="modal-title">Create New Partner</h4>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                        </div>

                                                        <form id="userForm" method="post">
                                                    
                                                           
                                                            <div class="modal-body">
                                                            <input type="hidden" name="user_type" id="user_type" class="form-control" value="2">


                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label">Customer Code</span></label>
                                                                    <div class="col-sm-10">
                                                                    <input type="text" name="customer_code" id="customer_code" class="form-control" placeholder="Customer code">
                                                                    </div>
                                                                </div>
                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label">Company Name <span class="required">*</span></label>
                                                                    <div class="col-sm-10">
                                                                    <input type="text" name="company_name" id="company_name" class="form-control" placeholder="Company name" required/>
                                                                    </div>
                                                                </div>
                                                                

                                                            </div>
                                                            
                                                           
                                                            <div class="modal-footer">
                                                            
                                                                <button type="submit" name="add-partner" class="btn btn-primary"><i
                                                                                    class="fa fa-paper-plane"></i> Submit</button>
                                                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                            </div>

                                                        </form>

                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end model popup -->

                                            <!-- model popup edit role -->
                                            <!-- The Modal -->
                                            <div class="modal fade" id="addEndUser" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        
                                                        <div class="modal-header">
                                                        <h4 class="modal-title">Create New End User</h4>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                        </div>

                                                        <form id="userFormuser" method="post">
                                                    
                                                           
                                                            <div class="modal-body">
                                                                
                                                            <input type="hidden" name="user_type" id="user_type" class="form-control" value="1">

                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label">Customer Code</span></label>
                                                                    <div class="col-sm-10">
                                                                    <input type="text" name="customer_code" id="customer_code" class="form-control" placeholder="Customer code">
                                                                    </div>
                                                                </div>
                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label">Company Name <span class="required">*</span></label>
                                                                    <div class="col-sm-10">
                                                                    <input type="text" name="company_name" id="company_name" class="form-control" placeholder="Company name" required/>
                                                                    </div>
                                                                </div>
                                                                

                                                            </div>
                                                            
                                                           
                                                            <div class="modal-footer">
                                                            
                                                                <button type="submit" name="add-partner" class="btn btn-primary"><i
                                                                                    class="fa fa-paper-plane"></i> Submit</button>
                                                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                            </div>

                                                        </form>

                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end model popup -->
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                            </div>
                                        
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Static Table End -->
            <?php

        }else if($role == "5"){
            ?>
             <!-- Static Table Start -->
            <div class="data-table-area mg-b-15">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="sparkline13-list shadow-reset">
                                <div class="sparkline13-hd">
                                    <div class="main-sparkline13-hd">
                                        <h1><i class="fa big-icon fa-folder"></i> Project Details</h1>
                                    </div>
                                </div>
                                <div class="sparkline13-graph">
                                    <div class="datatable-dashv1-list custom-datatable-overright">

                                        <div class="row">
                                            <div class="col-lg-3">
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="basic-login-inner"><br><br>
                                                    <h3>Edit Detail Project</h3><br>

                                                    <?php echo $edit_project; ?>

                                                    <?php
                                                        ##___________________ table so_project ___________________##
                                                        $tproject ="SELECT * FROM tbl_project WHERE pId='$projectid'";
                                                        $sqlproject = mysqli_query($link, $tproject);
                                                        $rowproject = mysqli_fetch_assoc($sqlproject);
                                                    ?>

                                                    <form action="" method="post">

                                                        <input name="pId" type="hidden" class="form-control" id="pId" value="<?php echo $projectid; ?>">
                                                        <input name="userIdPJ" type="hidden" class="form-control" id="userIdPJ" value="<?php echo $idm; ?>">
                                                        <input name="userIdPO" type="hidden" class="form-control" id="userIdPO" value="<?php echo $rowproject['userIdPJ']; ?>">
                                                        <input name="updated_status" type="hidden" class="form-control" id="updated_status" value="<?php echo $rowproject['updated_status']; ?>">
                                                                      
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Type <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                <input type="radio" id="other" name="poc" value="0" <?php if ($rowproject['poc'] == "0") echo "checked"; ?>>
                                                                <label for="css">With Professional Services</label><br>
                                                                <input type="radio" id="without_service" name="poc" value="2" <?php if ($rowproject['poc'] == "2") echo "checked"; ?>>
                                                                <label for="css">Without Professional Services</label><br>
                                                                <input type="radio" id="poc" name="poc" value="1" <?php if ($rowproject['poc'] == "1") echo "checked"; ?>>
                                                                <label for="html">Proof Of Concept (POC)</label><br>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Date & Time</label>
                                                                <div class="col-lg-12">
                                                                    <input type="text" value="<?php echo $rowproject['date_project']; ?>" name="date_project" id="date_project" class="form-control"
                                                                        placeholder="Date" readonly/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Name <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                    <input type="text" value="<?php echo $rowproject['project_name']; ?>" name="project_name" id="project_name" class="form-control"
                                                                        placeholder="Project Name" required/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Owner <span class="required">*</span> </label>
                                                                <div class="col-lg-12">
                                                                <select name="userIdPJ" style="width: 100% !important;" id="userIdPJ_set" class="form-select" required>
                                                                    <!-- <option selected value="0">Choose..</option> -->
                                                                    <?php
                                                                    // $querymmo = "SELECT * FROM tbl_user WHERE idm != '0' AND status ='1'";
                                                                    // $resultmmo = mysqli_query($link, $querymmo);  

                                                                    $tprojectuser ="SELECT * FROM tbl_user WHERE idm != '0' AND status ='1' ORDER BY staffid_user ASC";
                                                                    $sqlprojectuser = mysqli_query($link, $tprojectuser);
                                                                    $rowprojectuser = mysqli_fetch_assoc($sqlprojectuser);
                                                            
                                                                    $firstnameuser = $rowprojectuser['firstname'];
                                                                    $lastnameuser = $rowprojectuser['lastname'];
                                                                    $fullnameuser = $firstnameuser . ' ' . $lastnameuser;
                                                                    ?>

                                                                    <?php foreach($sqlprojectuser as $rowsm):?>
                                                                    <option value="<?php echo $rowsm['idm']; ?>"<?php if($rowsm['idm'] == $rowproject['userIdPJ']) echo 'selected="selected"'; ?>>
                                                                    <?php echo $rowsm['firstname']; ?> <?php echo $rowsm['lastname']; ?></option>
                                                                    <?php endforeach;?>

                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Value (RM) <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                    <!-- <input type="text" value="<?php echo $rowproject['project_value']; ?>" autofocus pattern="^\d+\.{0,1}\d{0,2}$" oninput="isDecimalKey(event,this)" name="project_value" id="project_value" class="form-control"
                                                                        placeholder="Project value in RM" required/> -->
                                                                        <!-- <input
                                                                    type="text" value="<?php echo $rowproject['project_value']; ?>"
                                                                    name="project_value"
                                                                    autofocus
                                                                    pattern="^\d+(,\d{3})*(\.\d{0,2})?$"
                                                                    oninput="formatDecimalInput(this)"
                                                                    id="project_value"
                                                                    class="form-control"
                                                                    placeholder="Project value in RM"
                                                                    required
                                                                    /> -->
                                                                    <input type="text" name="project_value" value="<?php echo $rowproject['project_value']; ?>" id="project_value" class="form-control"
                                                                    placeholder="Project value in RM" required onblur="formatCurrency(this)"/>

                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Code </label>
                                                                <div class="col-lg-12">
                                                                    <input type="text" value="<?php echo $rowproject['project_code']; ?>" name="project_code" id="project_code" class="form-control"
                                                                        placeholder="To be filled by Services Delivery Team"/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                            
                                                                <div class="col-lg-12" style="padding-right: 0px !important; padding-left: 0px !important">
                                                                    <div class="col-lg-4">
                                                                    <label style="float:left;padding-left:0px">Contract Number </label>
                                                                        <input type="text" name="contact_number" value="<?php echo $rowproject['contact_number']; ?>" id="contact_number" class="form-control"
                                                                            placeholder="Contract Number"/>
                                                                    </div>
                                                                    <div class="col-lg-4">
                                                                    <label style="float:left;padding-left:0px">Start Date </label>
                                                                        <input type="date" name="start_date" value="<?php echo $rowproject['start_date']; ?>" id="start_date" class="form-control"
                                                                            placeholder="Start Date"/>
                                                                    </div>
                                                                    <div class="col-lg-4">
                                                                    <label style="float:left;padding-left:0px">End Date </label>
                                                                        <input type="date" name="end_date" value="<?php echo $rowproject['end_date']; ?>" id="end_date" class="form-control"
                                                                            placeholder="End Date"/>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Status <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                   <select id="project_status_set" style="width: 100% !important;" name="project_status" class="form-select">
                                                                    <?php 
                                                                        if($rowproject['statusP'] == "1" && $rowproject['poc'] == "0"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">New Project</option>
                                                                        
                                                                        <?php
                                                                        }else if($rowproject['statusP'] == "1" && $rowproject['poc'] == "1"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">New Project</option>
                                                                        <option value="4">In Progress</option>
                                                                        <option value="5">Completed</option>
                                                                        <option value="7">On Hold</option>
                                                                        
                                                                        <?php
                                                                        } else if($rowproject['statusP'] == "2" && $rowproject['poc'] == "0"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">Approved</option>
                                                                        <option value="0">Rejected</option>

                                                                        <?php
                                                                        } else if($rowproject['statusP'] == "2" && $rowproject['poc'] == "2"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">Approved</option>
                                                                        <option value="5">Completed</option>
                                                                        <option value="4">In Progress</option>
                                                                        <option value="7">On Hold</option>
                                                                        
                                                                        <?php
                                                                        } else if($rowproject['statusP'] == "3"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">Acknowledged</option>
                                                                        <option value="4">In Progress</option>
                                                                        <option value="7">On Hold</option>
                                                                        <option value="5">Completed</option>
                                                                        
                                                                        <?php
                                                                        }else if($rowproject['statusP'] == "4"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">In Progress</option>
                                                                        <option value="7">On Hold</option>
                                                                        <option value="5">Completed</option>
                                                                        <option value="6">Invoiced</option>
                                                                        
                                                                        <?php
                                                                        }else if($rowproject['statusP'] == "5"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">Completed</option>
                                                                        <option value="4">In Progress</option>
                                                                        <option value="7">On Hold</option>
                                                                        <option value="6">Invoiced</option>

                                                                        
                                                                        <?php
                                                                        }else if($rowproject['statusP'] == "0"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">Rejected</option>
                                                                        
                                                                        <?php
                                                                        }else if($rowproject['statusP'] == "6"){
                                                                        ?>
                                                                        <option selected value="<?php echo $rowproject['statusP'] ?>">Invoiced</option>
                                                                        
                                                                        <?php
                                                                        }else if($rowproject['statusP'] == "7"){
                                                                            ?>
                                                                            <option selected value="<?php echo $rowproject['statusP'] ?>">On Hold</option>
                                                                            <option value="4">In Progress</option>
                                                                            <option value="5">Completed</option>
                                                                            <option value="6">Invoiced</option>
                                                                            
                                                                            <?php
                                                                            }
                                                                    ?>
                                                                    </select>   
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Company Name <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                <select name="company" style="width: 100% !important;" id="company_set" class="form-select">
                                                                                    
                                                                <?php
                                                                    $company = "SELECT * FROM tbl_company";
                                                                    $rescompany = mysqli_query($link, $company);  

                                                                    ?>
                                                                    <?php foreach($rescompany as $rows):?>
                                                                    <option value="<?php echo $rows['c_id']; ?>"<?php if($rows['c_id'] == $rowprojectc['company']) echo 'selected="selected"'; ?>>
                                                                    <?php echo $rows['c_name']; ?></option>
                                                                    <?php endforeach;?>

                                                                </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Partner <span class="required">*</span></label>
                                                                <a style="float: right; font-size: 12px;" href="#" data-toggle="modal" data-target="#addPartner">[+ Add Partner]</a>
                                                                <div class="col-lg-12">
                                                                    <!-- <input type="text" value="<?php echo $rowproject['partner'] ?>" name="partner" id="partner" class="form-control"
                                                                        placeholder="'NILL' for Direct Customer" required/> -->
                                                                        <select name="partner" style="width: 100% !important;" id="partner_set" class="form-select">
                                                                                    
                                                                <?php
                                                                    $end_user = "SELECT * FROM tbl_end_user";
                                                                    $resultenduser = mysqli_query($link, $end_user);

                                                                    ?>
                                                                    <?php foreach($resultenduser as $rows):?>
                                                                    <option value="<?php echo $rows['end_user_id']; ?>"<?php if($rows['end_user_id'] == $rowprojectc['partner']) echo 'selected="selected"'; ?>>
                                                                    [<?php echo $rows['customer_code']; ?>] <?php echo $rows['company_name']; ?></option>
                                                                    <?php endforeach;?>

                                                                </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">End User <span class="required">*</span></label>
                                                                <a style="float: right; font-size: 12px;" href="#" data-toggle="modal" data-target="#addEndUser">[+ Add End User]</a>
                                                                <div class="col-lg-12">
                                                                    <!-- <input type="text" value="<?php echo $rowproject['end_user'] ?>" name="end_user" id="end_user" class="form-control"
                                                                        placeholder="End User" required/> -->
                                                                        <select name="end_user" style="width: 100% !important;" id="end_user_set" class="form-select">
                                                                                    
                                                                <?php
                                                                    $end_user = "SELECT * FROM tbl_end_user";
                                                                    $resultenduser = mysqli_query($link, $end_user);

                                                                    ?>
                                                                    <?php foreach($resultenduser as $rows):?>
                                                                    <option value="<?php echo $rows['end_user_id']; ?>"<?php if($rows['end_user_id'] == $rowprojectc['end_user']) echo 'selected="selected"'; ?>>
                                                                    [<?php echo $rows['customer_code']; ?>] <?php echo $rows['company_name']; ?></option>
                                                                    <?php endforeach;?>

                                                                </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">End User Contact </label>
                                                                <div class="col-lg-12">
                                                                    <input type="text" name="end_user_contact" value="<?php echo $rowproject['end_user_contact']; ?>" id="end_user_contact" class="form-control"
                                                                        placeholder="PIC Name, Contact Num, Email"/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Category <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                               <select name="categoryId" style="width: 100% !important;" id="categoryId_set" class="form-select" required>
                                                                    <option selected disabled value="">Choose..</option>
                                                                    <?php
                                                                        $query = "SELECT * FROM tbl_category";
                                                                        $result = mysqli_query($link, $query);
                                                                    ?>

                                                                    <?php foreach($result as $rows):?>
                                                                    <option value="<?php echo $rows['cId']; ?>"<?php if($rows['cId'] == $rowproject['categoryId']) echo 'selected="selected"'; ?>>
                                                                    <?php echo $rows['category_name']; ?></option>
                                                                    <?php endforeach;?>

                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                      
                                                       
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Job Scope</label>
                                                                <div class="col-lg-12">
                                                                    <textarea class="form-control" rows="4" cols="10" name="job_scope" id="job_scope" placeholder="ex. job scope."><?php echo $rowproject['job_scope'] ?></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">POC (optional) </label>
                                                                <div class="col-lg-12" style="text-align: left !important;">
                                                                    <?php
                                                                        if($rowproject['poc'] == "1"){
                                                                            $style = "checked='checked'";
                                                                        }else{
                                                                            $style = "";
                                                                        }
                                                                    ?>
                                                                    <input <?php echo $style; ?> name="poc" type="hidden" id="poc" value="0">
                                                                    <input <?php echo $style; ?> type="checkbox" name="poc" id="poc" value="1"/>
                                                                </div>
                                                            </div>
                                                        </div> -->

                                                       

                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-12">
                                                                    <div class="btn-group project-list-ad">
                                                                    <button type="submit" id="update-project" name="update-project" style="margin-right: 10px;" class="btn btn-primary"> Edit Detail</button>
                                                                    <?php
                                                                     
                                                                     if($rowproject['statusP'] != "0"){
                                                                         ?>
                                                                         <button type="submit" id="update-status-project" style="margin-right: 10px;" name="update-status-project" class="btn btn-secondary"> Change Status</button>


                                                                         <?php
                                                                     }

                                                                 ?>

                                                                    <?php
                                                                         $selectuserproject = "SELECT * FROM tbl_project JOIN tbl_user ON tbl_project.userIdPJ=tbl_user.idm WHERE pId='$projectid'";
                                                                         $sql_userproject = mysqli_query($link, $selectuserproject);
                                                                         $row_user_project = mysqli_fetch_assoc($sql_userproject);

                                                                        if($rowproject['statusP'] == "0" && $row_user_project['userIdPJ'] == $idm){
                                                                            ?>
                                                                            <button type="submit" id="resubmit-project" style="margin-right: 10px;" style="margin-right: 10px;" name="resubmit-project" class="btn btn-secondary"> Resubmit</button>
                                                                    
                                                                            <?php
                                                                        }
                                                                    ?>
                                                                    
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                    <!-- model popup edit role -->
                                            <!-- The Modal -->
                                            <div class="modal fade" id="addPartner" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        
                                                        <div class="modal-header">
                                                        <h4 class="modal-title">Create New Partner</h4>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                        </div>

                                                        <form id="userForm" method="post">
                                                    
                                                           
                                                            <div class="modal-body">
                                                                <input type="hidden" name="user_type" id="user_type" class="form-control" value="2">

                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label">Customer Code</span></label>
                                                                    <div class="col-sm-10">
                                                                    <input type="text" name="customer_code" id="customer_code" class="form-control" placeholder="Customer code">
                                                                    </div>
                                                                </div>
                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label">Company Name <span class="required">*</span></label>
                                                                    <div class="col-sm-10">
                                                                    <input type="text" name="company_name" id="company_name" class="form-control" placeholder="Company name" required/>
                                                                    </div>
                                                                </div>
                                                                

                                                            </div>
                                                            
                                                           
                                                            <div class="modal-footer">
                                                            
                                                                <button type="submit" name="add-partner" class="btn btn-primary"><i
                                                                                    class="fa fa-paper-plane"></i> Submit</button>
                                                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                            </div>

                                                        </form>

                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end model popup -->

                                            <!-- model popup edit role -->
                                            <!-- The Modal -->
                                            <div class="modal fade" id="addEndUser" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        
                                                        <div class="modal-header">
                                                        <h4 class="modal-title">Create New End User</h4>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                        </div>

                                                        <form id="userFormuser" method="post">
                                                    
                                                           
                                                            <div class="modal-body">
                                                                
                                                            <input type="hidden" name="user_type" id="user_type" class="form-control" value="1">

                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label">Customer Code</span></label>
                                                                    <div class="col-sm-10">
                                                                    <input type="text" name="customer_code" id="customer_code" class="form-control" placeholder="Customer code">
                                                                    </div>
                                                                </div>
                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label">Company Name <span class="required">*</span></label>
                                                                    <div class="col-sm-10">
                                                                    <input type="text" name="company_name" id="company_name" class="form-control" placeholder="Company name" required/>
                                                                    </div>
                                                                </div>
                                                                

                                                            </div>
                                                            
                                                           
                                                            <div class="modal-footer">
                                                            
                                                                <button type="submit" name="add-partner" class="btn btn-primary"><i
                                                                                    class="fa fa-paper-plane"></i> Submit</button>
                                                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                            </div>

                                                        </form>

                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end model popup -->
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                            </div>
                                        
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Static Table End -->
            

            <?php
        }else{
            ?>
            <!-- Static Table Start -->
            <div class="data-table-area mg-b-15">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="sparkline13-list shadow-reset">
                                <div class="sparkline13-hd">
                                    <div class="main-sparkline13-hd">
                                        <h1><i class="fa big-icon fa-folder"></i> Project Details</h1>
                                    </div>
                                </div>
                                <div class="sparkline13-graph">
                                    <div class="datatable-dashv1-list custom-datatable-overright">

                                        <div class="row">
                                            <div class="col-lg-3">
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="basic-login-inner"><br><br>
                                                    <h3>Edit Detail Project</h3><br>

                                                    <?php echo $edit_project; ?>

                                                    <?php
                                                        ##___________________ table so_project ___________________##
                                                        $tproject ="SELECT * FROM tbl_project WHERE pId='$projectid'";
                                                        $sqlproject = mysqli_query($link, $tproject);
                                                        $rowproject = mysqli_fetch_assoc($sqlproject);
                                                    ?>

                                                    <form action="" method="post">

                                                        <input name="pId" type="hidden" class="form-control" id="pId" value="<?php echo $projectid; ?>">
                                                        <input name="userIdPJ" type="hidden" class="form-control" id="userIdPJ" value="<?php echo $idm; ?>">
                                                        <input name="userIdPO" type="hidden" class="form-control" id="userIdPO" value="<?php echo $rowproject['userIdPJ']; ?>">
                                                        <input name="updated_status" type="hidden" class="form-control" id="updated_status" value="<?php echo $rowproject['updated_status']; ?>">
                                                                                                                    

                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Type <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                <input type="radio" id="other" name="poc" value="0" <?php if ($rowproject['poc'] == "0") echo "checked"; ?>>
                                                                <label for="css">With Professional Services</label><br>
                                                                <input type="radio" id="without_service" name="poc" value="2" <?php if ($rowproject['poc'] == "2") echo "checked"; ?>>
                                                                <label for="css">Without Professional Services</label><br>
                                                                <input type="radio" id="poc" name="poc" value="1" <?php if ($rowproject['poc'] == "1") echo "checked"; ?>>
                                                                <label for="html">Proof Of Concept (POC)</label><br>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Date & Time</label>
                                                                <div class="col-lg-12">
                                                                    <input type="text" value="<?php echo $rowproject['date_project']; ?>" name="date_project" id="date_project" class="form-control"
                                                                        placeholder="Date" readonly/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Name <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                    <input type="text" value="<?php echo $rowproject['project_name']; ?>" name="project_name" id="project_name" class="form-control"
                                                                        placeholder="Project Name" required/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                      
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Value (RM) <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                    <!-- <input type="text" value="<?php echo $rowproject['project_value']; ?>" autofocus pattern="^\d+\.{0,1}\d{0,2}$" oninput="isDecimalKey(event,this)" name="project_value" id="project_value" class="form-control"
                                                                        placeholder="Project value in RM" required/> -->
                                                                        <!-- <input
                                                                    type="text" value="<?php echo $rowproject['project_value']; ?>"
                                                                    name="project_value"
                                                                    autofocus
                                                                    pattern="^\d+(,\d{3})*(\.\d{0,2})?$"
                                                                    oninput="formatDecimalInput(this)"
                                                                    id="project_value"
                                                                    class="form-control"
                                                                    placeholder="Project value in RM"
                                                                    required
                                                                    /> -->
                                                                    <input type="text" name="project_value" value="<?php echo $rowproject['project_value']; ?>" id="project_value" class="form-control"
                                                                    placeholder="Project value in RM" required onblur="formatCurrency(this)"/>

                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Code </label>
                                                                <div class="col-lg-12">
                                                                    <input type="text" value="<?php echo $rowproject['project_code']; ?>" name="project_code" id="project_code" class="form-control"
                                                                        placeholder="To be filled by Services Delivery Team"/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                            
                                                                <div class="col-lg-12" style="padding-right: 0px !important; padding-left: 0px !important">
                                                                    <div class="col-lg-4">
                                                                    <label style="float:left;padding-left:0px">Contract Number </label>
                                                                        <input type="text" name="contact_number" value="<?php echo $rowproject['contact_number']; ?>" id="contact_number" class="form-control"
                                                                            placeholder="Contract Number"/>
                                                                    </div>
                                                                    <div class="col-lg-4">
                                                                    <label style="float:left;padding-left:0px">Start Date </label>
                                                                        <input type="date" name="start_date" value="<?php echo $rowproject['start_date']; ?>" id="start_date" class="form-control"
                                                                            placeholder="Start Date"/>
                                                                    </div>
                                                                    <div class="col-lg-4">
                                                                    <label style="float:left;padding-left:0px">End Date </label>
                                                                        <input type="date" name="end_date" value="<?php echo $rowproject['end_date']; ?>" id="end_date" class="form-control"
                                                                            placeholder="End Date"/>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Project Status <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                    <?php
                                                                        if($rowproject['statusP'] == "1"){
                                                                            $statusproject = "New Project";
                                                                        }else if($rowproject['statusP'] == "4"){
                                                                            $statusproject = "In Progress";
                                                                        }else if($rowproject['statusP'] == "5"){
                                                                            $statusproject = "Completed";
                                                                        }else if($rowproject['statusP'] == "0"){
                                                                            $statusproject = "Rejected";
                                                                        }else if($rowproject['statusP'] == "7"){
                                                                            $statusproject = "On Hold";
                                                                        }else if($rowproject['statusP'] == "2"){
                                                                            $statusproject = "Approved";
                                                                        }else if($rowproject['statusP'] == "3"){
                                                                            $statusproject = "Acknowledged";
                                                                        }else if($rowproject['statusP'] == "6"){
                                                                            $statusproject = "Invoiced";
                                                                        }
                                                                    ?>
                                                                    <input type="hidden" value="<?php echo $rowproject['statusP']; ?>" name="project_status" id="project_status" class="form-control"
                                                                        placeholder="Project Name" readonly/>
                                                                <input type="text" value="<?php echo $statusproject; ?>" name="project_status_name" id="project_status_name" class="form-control"
                                                                        placeholder="Project Name" readonly/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Company Name <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                                <select name="company" style="width: 100% !important;" id="company_set" class="form-select">
                                                                                    
                                                                <?php
                                                                    $company = "SELECT * FROM tbl_company";
                                                                    $rescompany = mysqli_query($link, $company);  

                                                                    ?>
                                                                    <?php foreach($rescompany as $rows):?>
                                                                    <option value="<?php echo $rows['c_id']; ?>"<?php if($rows['c_id'] == $rowprojectc['company']) echo 'selected="selected"'; ?>>
                                                                    <?php echo $rows['c_name']; ?></option>
                                                                    <?php endforeach;?>

                                                                </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Partner <span class="required">*</span></label>
                                                                <a style="float: right; font-size: 12px;" href="#" data-toggle="modal" data-target="#addPartner">[+ Add Partner]</a>
                                                                <div class="col-lg-12">
                                                                    <!-- <input type="text" value="<?php echo $rowproject['partner'] ?>" name="partner" id="partner" class="form-control"
                                                                        placeholder="'NILL' for Direct Customer" required/> -->
                                                                        <select name="partner" style="width: 100% !important;" id="partner_set" class="form-select">
                                                                                    
                                                                <?php
                                                                   $end_user = "SELECT * FROM tbl_end_user";
                                                                    $resultenduser = mysqli_query($link, $end_user);

                                                                    ?>
                                                                    <?php foreach($resultenduser as $rows):?>
                                                                    <option value="<?php echo $rows['end_user_id']; ?>"<?php if($rows['end_user_id'] == $rowprojectc['partner']) echo 'selected="selected"'; ?>>
                                                                    [<?php echo $rows['customer_code']; ?>] <?php echo $rows['company_name']; ?></option>
                                                                    <?php endforeach;?>

                                                                </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">End User <span class="required">*</span></label>
                                                                <a style="float: right; font-size: 12px;" href="#" data-toggle="modal" data-target="#addEndUser">[+ Add End User]</a>
                                                                <div class="col-lg-12">
                                                                    <!-- <input type="text" value="<?php echo $rowproject['end_user'] ?>" name="end_user" id="end_user" class="form-control"
                                                                        placeholder="End User" required/> -->
                                                                        <select name="end_user" style="width: 100% !important;" id="end_user_set" class="form-select">
                                                                                    
                                                                <?php
                                                                   $end_user = "SELECT * FROM tbl_end_user";
                                                                    $resultenduser = mysqli_query($link, $end_user);

                                                                    ?>
                                                                    <?php foreach($resultenduser as $rows):?>
                                                                    <option value="<?php echo $rows['end_user_id']; ?>"<?php if($rows['end_user_id'] == $rowprojectc['end_user']) echo 'selected="selected"'; ?>>
                                                                    [<?php echo $rows['customer_code']; ?>] <?php echo $rows['company_name']; ?></option>
                                                                    <?php endforeach;?>

                                                                </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">End User Contact </label>
                                                                <div class="col-lg-12">
                                                                    <input type="text" name="end_user_contact" value="<?php echo $rowproject['end_user_contact']; ?>" id="end_user_contact" class="form-control"
                                                                        placeholder="PIC Name, Contact Num, Email"/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Category <span class="required">*</span></label>
                                                                <div class="col-lg-12">
                                                               <select name="categoryId" style="width: 100% !important;" id="categoryId_set" class="form-select" required>
                                                                    <option selected disabled value="">Choose..</option>
                                                                    <?php
                                                                        $query = "SELECT * FROM tbl_category";
                                                                        $result = mysqli_query($link, $query);
                                                                    ?>

                                                                    <?php foreach($result as $rows):?>
                                                                    <option value="<?php echo $rows['cId']; ?>"<?php if($rows['cId'] == $rowproject['categoryId']) echo 'selected="selected"'; ?>>
                                                                    <?php echo $rows['category_name']; ?></option>
                                                                    <?php endforeach;?>

                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    
                                                        
                                                        
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">Job Scope</label>
                                                                <div class="col-lg-12">
                                                                    <textarea class="form-control" name="job_scope" rows="4" cols="10" id="job_scope" placeholder="ex. job scope."><?php echo $rowproject['job_scope'] ?></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- <div class="form-group-inner">
                                                            <div class="row">
                                                                <label style="float:left;padding-left:15px">POC (optional) </label>
                                                                <div class="col-lg-12" style="text-align: left !important;">
                                                                    <?php
                                                                        if($rowproject['poc'] == "1"){
                                                                            $style = "checked='checked'";
                                                                        }else{
                                                                            $style = "";
                                                                        }
                                                                    ?>
                                                                    <input <?php echo $style; ?> name="poc" type="hidden" id="poc" value="0">
                                                                    <input <?php echo $style; ?> type="checkbox" name="poc" id="poc" value="1"/>
                                                                </div>
                                                            </div>
                                                        </div> -->

                                                       

                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-12">
                                                                    <div class="btn-group project-list-ad">
                                                                    <button type="submit" id="update-project" style="margin-right: 10px;" name="update-project" class="btn btn-primary"> Edit Detail</button>
                                                                    <!-- <button type="submit" id="update-status-project" style="margin-right: 10px;" name="update-status-project" class="btn btn-secondary"> Change Status</button> -->


                                                                    <?php
                                                                         $selectuserproject = "SELECT * FROM tbl_project JOIN tbl_user ON tbl_project.userIdPJ=tbl_user.idm WHERE pId='$projectid'";
                                                                         $sql_userproject = mysqli_query($link, $selectuserproject);
                                                                         $row_user_project = mysqli_fetch_assoc($sql_userproject);

                                                                        if($rowproject['statusP'] == "0" && $row_user_project['userIdPJ'] == $idm){
                                                                            ?>
                                                                            <button type="submit" id="resubmit-project" style="margin-right: 10px;" style="margin-right: 10px;" name="resubmit-project" class="btn btn-secondary"> Resubmit</button>
                                                                    
                                                                            <?php
                                                                        }
                                                                    ?>
                                                                    
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                    <!-- model popup edit role -->
                                            <!-- The Modal -->
                                            <div class="modal fade" id="addPartner" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        
                                                        <div class="modal-header">
                                                        <h4 class="modal-title">Create New Partner</h4>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                        </div>

                                                        <form id="userForm" method="post">
                                                    
                                                           
                                                            <div class="modal-body">
                                                            <input type="hidden" name="user_type" id="user_type" class="form-control" value="2">


                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label">Customer Code</span></label>
                                                                    <div class="col-sm-10">
                                                                    <input type="text" name="customer_code" id="customer_code" class="form-control" placeholder="Customer code">
                                                                    </div>
                                                                </div>
                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label">Company Name <span class="required">*</span></label>
                                                                    <div class="col-sm-10">
                                                                    <input type="text" name="company_name" id="company_name" class="form-control" placeholder="Company name" required/>
                                                                    </div>
                                                                </div>
                                                                

                                                            </div>
                                                            
                                                           
                                                            <div class="modal-footer">
                                                            
                                                                <button type="submit" name="add-partner" class="btn btn-primary"><i
                                                                                    class="fa fa-paper-plane"></i> Submit</button>
                                                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                            </div>

                                                        </form>

                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end model popup -->

                                            <!-- model popup edit role -->
                                            <!-- The Modal -->
                                            <div class="modal fade" id="addEndUser" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        
                                                        <div class="modal-header">
                                                        <h4 class="modal-title">Create New End User</h4>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                        </div>

                                                        <form id="userFormuser" method="post">
                                                    
                                                           
                                                            <div class="modal-body">
                                                                
                                                            <input type="hidden" name="user_type" id="user_type" class="form-control" value="1">

                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label">Customer Code</span></label>
                                                                    <div class="col-sm-10">
                                                                    <input type="text" name="customer_code" id="customer_code" class="form-control" placeholder="Customer code">
                                                                    </div>
                                                                </div>
                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label">Company Name <span class="required">*</span></label>
                                                                    <div class="col-sm-10">
                                                                    <input type="text" name="company_name" id="company_name" class="form-control" placeholder="Company name" required/>
                                                                    </div>
                                                                </div>
                                                                

                                                            </div>
                                                            
                                                           
                                                            <div class="modal-footer">
                                                            
                                                                <button type="submit" name="add-partner" class="btn btn-primary"><i
                                                                                    class="fa fa-paper-plane"></i> Submit</button>
                                                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                            </div>

                                                        </form>

                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end model popup -->
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                            </div>
                                        
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Static Table End -->
            <?php


        }
    ?>
     
    
    </div>
    </div>


    <?php include 'includes/footer.php' ?>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.js-example-basic-multiple').select2();
        });
    </script>

    <!-- input type number (RM) -->
    <script>
        const isDecimalKey = (event,element)=>{
            event.target.setCustomValidity('');
            const patt = /^\d+\.{0,1}\d{0,2}$/;
            let value = event.target.value;
            if(!patt.test(value)){
                event.target.reportValidity();
                element.setAttribute("maxlength",value.length);
            }
            else
            {
                element.removeAttribute("maxlength")
            }
            if(value.length === 0){
                element.removeAttribute("maxlength");
            }
        }
    </script>



</body>

    <script>
        localStorage.clear();
    </script>

   

    <!-- Include Selectize.js -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.13.3/css/selectize.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.13.3/js/standalone/selectize.min.js"></script>


    <script>
        $(document).ready(function () {
            $('#userIdPJ_set').selectize({
                create: false, // Set this to true if you want to allow creating new options
                sortField: 'text'
            });
            
        });

        $(document).ready(function () {
            $('#partner_set').selectize({
                create: false, // Set this to true if you want to allow creating new options
                sortField: 'text'
            });
            
        });

        $(document).ready(function () {
            $('#end_user_set').selectize({
                create: false, // Set this to true if you want to allow creating new options
                sortField: 'text'
            });
            
        });

        $(document).ready(function () {
            $('#categoryId_set').selectize({
                create: false, // Set this to true if you want to allow creating new options
                sortField: 'text'
            });
            
        });

        $(document).ready(function () {
            $('#company_set').selectize({
                create: false, // Set this to true if you want to allow creating new options
                sortField: 'text'
            });
            
        });

        $(document).ready(function () {
            $('#project_status_set').selectize({
                create: false, // Set this to true if you want to allow creating new options
                sortField: 'text'
            });
            
        });
        
    </script>

    <!-- create new partner -->
    <script>
        $(document).on('submit','#userForm',function(e){
            e.preventDefault();
            
            $.ajax({
                method:"POST",
                url: "action_tbl_end_user.php",
                data:$(this).serialize(),
                success: function(data){
                    if(data.trim() === "exists"){
                        swal("Error!", "Customer Code already exists!", "error");
                    } else {
                        swal("Successfully add new Partner!", {
                            icon: "success",
                        }).then((result) => {
                            window.location='detail-edit.php?project=<?php echo $projectid; ?>';
                        });
                    }
                },
                error: function(){
                    swal("Error!", "An error occurred, please try again later!", "error");
                }
            });
        });
    </script>

    <!-- create new end user -->
    <script>
        $(document).on('submit','#userFormuser',function(e){
        e.preventDefault();
        
            $.ajax({
                method:"POST",
                url: "action_tbl_end_user.php",
                data:$(this).serialize(),
                success: function(data){
                    if(data.trim() === "exists"){
                        swal("Error!", "Customer Code already exists!", "error");
                    } else {
                        swal("Successfully add new end user!", {
                            icon: "success",
                        }).then((result) => {
                            window.location='detail-edit.php?project=<?php echo $projectid; ?>';
                        });
                    }
                },
                error: function(){
                    swal("Error!", "An error occurred, please try again later!", "error");
                }
            });
        });
    </script>



    <script>
        function formatCurrency(inputElement) {
            // Get the user input value
            var inputValue = inputElement.value;

            // Remove any existing commas
            var cleanedValue = inputValue.replace(/,/g, '');

            // Check if the cleaned value contains a dot
            if (cleanedValue.includes('.')) {
                // Split the value into dollars and cents
                var [dollars, cents] = cleanedValue.split('.');

                // Format dollars with commas
                dollars = parseFloat(dollars).toLocaleString();

                // Combine dollars and cents with a dot
                var formattedValue = dollars + '.' + cents;
            } else {
                // Format the value with commas and append .00 for cents
                var formattedValue = parseFloat(cleanedValue).toLocaleString() + '.00';
            }

            // Update the input field with the formatted value
            inputElement.value = formattedValue;
        }
    </script>

</html>