<?php
    require_once '../database/db.php';
    

    $idm = $_SESSION["idm"];
    

    ##___________________ send email ___________________##
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\OAuth;

    // Include PHPMailer library files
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


    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        // Retrieve data from the POST request
        $pId = $_POST['pId'];
        $projectid = $_POST['pId'];         //for email - project id
        $userid = $_POST['userid'];
        $desc = $link -> real_escape_string($_POST['desc']);
        $reason = $link -> real_escape_string($_POST['reason']);
        $userIdPO = $_POST['userIdPO'];
        date_default_timezone_set('Asia/Kuala_Lumpur');
        $formatted_commented_on = date('Y-m-d H:i:s');
        $date_time = date("d/m/Y, h:iA");

        // Retrieve user information
        $tuser ="SELECT * FROM tbl_user WHERE idm='$userid'";
        $sqluser = mysqli_query($link, $tuser);
        $rowuser = mysqli_fetch_assoc($sqluser);

        // Extract user details
        $firstnameuser = $rowuser['firstname'];
        $lastnameuser = $rowuser['lastname'];
        $fullnameuser = $firstnameuser . ' ' . $lastnameuser;

        // Similar code retrieves project information from the database.
        $tprojectn ="SELECT * FROM tbl_project WHERE pId ='$pId'";
        $sqlprojectname = mysqli_query($link, $tprojectn);
        $rowprojectname = mysqli_fetch_assoc($sqlprojectname);

        $projectname = $rowprojectname['project_name'];
        $job_scope = $rowprojectname['job_scope'];

        $checkemail = "SELECT * FROM tbl_email_setting WHERE email_id='1'";
        $sql_check_email = mysqli_query($link, $checkemail);
        $row_check_email = mysqli_fetch_assoc($sql_check_email);

        // Check email settings
        if($row_check_email['statusemailset'] == "1"){

            // Insert approval request and send notifications
            $tinsert = "INSERT INTO tbl_approval_request (pid_ar, date_ar, userid_ar, desc_ar) VALUES ('$pId', '$date_time', '$userid', '$desc')";
            $query = mysqli_query($link, $tinsert);

            // Receive notification
            // Role-specific notifications are being sent based on various conditions.
            $noty = mysqli_query($link, "SELECT * FROM tbl_user WHERE idm != '0' AND status='1' AND role != '2' AND role <= '6'");
            while($rowem = mysqli_fetch_array($noty))
            {
                $idms = $rowem['idm'];
                
                $tnotification = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status) VALUES ('$userIdPO', '$pId', '$desc', '$idms', '0', '1')";
                $query_nty = mysqli_query($link, $tnotification);
            }

            ## _________role user _______________##
            $sql ="SELECT * FROM tbl_user WHERE idm='".$idm."'";
            $res = mysqli_query($link, $sql);
            $row=mysqli_fetch_array($res);
            $roleuser = $row["role"];

            if($roleuser == "2"){

                $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$pId', '$desc', '$idm', '0', '1', 'sales user')";
                $query_nty_user = mysqli_query($link, $tnotificationuser);
             
            }else if($roleuser == "1" && $row['idm'] != $userIdPO){
                $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$pId', '$desc', '$userIdPO', '0', '1', 'user approval project')";
                $query_nty_user = mysqli_query($link, $tnotificationuser);
            }else if($roleuser == "1" && $row['idm'] == $userIdPO){
                $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('0', '$pId', '$desc', '0', '0', '1', 'other user approval project')";
                $query_nty_user = mysqli_query($link, $tnotificationuser);
            }else{
             $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$pId', '$desc', '$idm', '0', '1', 'other user')";
                $query_nty_user = mysqli_query($link, $tnotificationuser);
            }

            // If the description selected, update project status and send approval email.
            if($desc == '8'){
                $select = "SELECT * FROM tbl_approval WHERE pIdP='$pId'";
                $sql = mysqli_query($link, $select);
                $row = mysqli_fetch_assoc($sql);

                if ($row > 0) {
                    // Row exists, perform updates
                    $updateProject = mysqli_query($link, "UPDATE `tbl_project` SET `statusP` = '1', `rejected_name` = NULL, `rejected_date` = NULL, `reason` = NULL WHERE `pId` = '$pId'") or die(mysqli_error());
                    $updateApproval = mysqli_query($link, "UPDATE `tbl_approval` SET `app1` = '1', `app1_name` = '$fullnameuser', `date_approval1` = '$date_time', `formatted_commented_on_app1` = '$formatted_commented_on' WHERE `pIdP` = '$pId'") or die(mysqli_error());

                    if ($updateProject && $updateApproval) {
                        // Both updates were successful, commit changes
                        mysqli_commit($link);
                    } else {
                        // At least one update failed, rollback changes
                        mysqli_rollback($link);
                    }
                } else {
                    $updateProject = mysqli_query($link, "UPDATE `tbl_project` SET `statusP` = '1', `rejected_name` = NULL, `rejected_date` = NULL, `reason` = NULL WHERE `pId` = '$pId'") or die(mysqli_error());
                    // Row doesn't exist, insert into tbl_approval
                    $approvalInsertQuery = mysqli_query($link, "INSERT INTO `tbl_approval` (`pIdP`, `userIdP`, `app1`, `app1_name`, `date_approval1`, `formatted_commented_on_app1`) VALUES ('$pId', '$userIdPO', '1', '$fullnameuser', '$date_time', '$formatted_commented_on')") or die(mysqli_error());
                }
                
                // $_SESSION['status'] = "Project successfully approved!";
                // $_SESSION['status_code'] = "success";
               
                //send email
                include_once ('../send_email/approval_1.php');

                 // Simulate a server response as JSON
                 $response = [
                    'status' => 'success', // or 'error' in case of failure
                    'message' => 'Project successfully approved!'];
                    echo json_encode($response);
                            

            }else if($desc == '2'){
                $project = mysqli_query($link, "UPDATE `tbl_project` SET `statusP` = '2', `rejected_name` = NULL, `rejected_date` = NULL, `reason` = NULL WHERE `pId` = '$pId'") or die(mysqli_error());
                $approval = mysqli_query($link, "UPDATE `tbl_approval` SET `app2` = '1', `app2_name` = '$fullnameuser', `date_approval2` = '$date_time', `formatted_commented_on_app2` = '$formatted_commented_on' WHERE `pIdP` = '$pId'") or die(mysqli_error());

                // $_SESSION['status'] = "Project successfully approved!";
                // $_SESSION['status_code'] = "success";
               
                //send email
                include_once ('../send_email/approval_2.php');

                 // Simulate a server response as JSON
                 $response = [
                    'status' => 'success', // or 'error' in case of failure
                    'message' => 'Project successfully approved!'];
                    echo json_encode($response);
                

            }else if($desc == '3'){
                $project = mysqli_query($link, "UPDATE `tbl_project` SET `statusP` = '3', `rejected_name` = NULL, `rejected_date` = NULL, `reason` = NULL WHERE `pId` = '$pId'") or die(mysqli_error());
                $approval = mysqli_query($link, "UPDATE `tbl_approval` SET `acknowledge` = '1', `ack_name` = '$fullnameuser', `ack_date` = '$date_time', `formatted_commented_on_ack` = '$formatted_commented_on' WHERE `pIdP` = '$pId'") or die(mysqli_error());
        
                // $_SESSION['status'] = "Project successfully acknowledged!";
                // $_SESSION['status_code'] = "success";
               
                //send email
                include_once ('../send_email/acknowledged.php');

                 // Simulate a server response as JSON
                 $response = [
                    'status' => 'success', // or 'error' in case of failure
                    'message' => 'Project successfully acknowledged!'];
                    echo json_encode($response);
                

            }else if($desc == '0'){
                $project = mysqli_query($link, "UPDATE `tbl_project` SET `statusP` = '0', `rejected_name` = '$fullnameuser', `rejected_date` = '$date_time', `formatted_commented_on_rejected` = '$formatted_commented_on', `reason` = '$reason' WHERE `pId` = '$pId'") or die(mysqli_error());
                $approval = mysqli_query($link, "UPDATE `tbl_approval` SET `app1` = NULL, `app1_name` = NULL, `date_approval1` = NULL, `app2` = NULL, `app2_name` = NULL, `date_approval2`= NULL, `acknowledge` = NULL, `ack_name` = NULL, `ack_date` = NULL WHERE `pIdP` = '$pId'") or die(mysqli_error());
                $deletenty = mysqli_query($link, "DELETE FROM `tbl_notification` WHERE `ntypid` = '$pId' AND (`ntytitle` = '8' OR `ntytitle` = '2')") or die(mysqli_error());

                // $_SESSION['status'] = "Project successfully rejected!";
                // $_SESSION['status_code'] = "success";
                
                //send email
                include_once ('../send_email/rejected.php');

                 // Simulate a server response as JSON
                 $response = [
                    'status' => 'success', // or 'error' in case of failure
                    'message' => 'Project successfully rejected!'];
                    echo json_encode($response);
                

            }else{
                $_SESSION['status'] = "Data Failed!";
                $_SESSION['status_code'] = "error";
               

            }


        }else if($row_check_email['statusemailset'] == "0"){
            // This section handles the case when email notifications are disabled.
            // Similar logic as above, without sending email notifications.
            // Insert approval request and send notifications

            $tinsert = "INSERT INTO tbl_approval_request (pid_ar, date_ar, userid_ar, desc_ar) VALUES ('$pId', '$date_time', '$userid', '$desc')";
            $query = mysqli_query($link, $tinsert);

            //receive notification
            $noty = mysqli_query($link, "SELECT * FROM tbl_user WHERE idm != '0' AND status='1' AND role != '2' AND role <= '6'");
            while($rowem = mysqli_fetch_array($noty))
            {
                $idms = $rowem['idm'];
                
                $tnotification = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status) VALUES ('$userIdPO', '$pId', '$desc', '$idms', '0', '1')";
                $query_nty = mysqli_query($link, $tnotification);
            }

            ## _________role user _______________##
            $sql ="SELECT * FROM tbl_user WHERE idm='".$idm."'";
            $res = mysqli_query($link, $sql);
            $row=mysqli_fetch_array($res);
            $roleuser = $row["role"];

            if($roleuser == "2"){

                $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$pId', '$desc', '$idm', '0', '1', 'sales user')";
                $query_nty_user = mysqli_query($link, $tnotificationuser);
             
            }else if($roleuser == "1" && $row['idm'] != $userIdPO){
                $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$pId', '$desc', '$userIdPO', '0', '1', 'user approval project')";
                $query_nty_user = mysqli_query($link, $tnotificationuser);
            }else if($roleuser == "1" && $row['idm'] == $userIdPO){
                $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('0', '$pId', '$desc', '0', '0', '1', 'other user approval project')";
                $query_nty_user = mysqli_query($link, $tnotificationuser);
            }else{
             $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$pId', '$desc', '$idm', '0', '1', 'other user')";
                $query_nty_user = mysqli_query($link, $tnotificationuser);
            }

            if($desc == '8'){
                $select = "SELECT * FROM tbl_approval WHERE pIdP='$pId'";
                $sql = mysqli_query($link, $select);
                $row = mysqli_fetch_assoc($sql);

                if ($row > 0) {
                    // Row exists, perform updates
                    $updateProject = mysqli_query($link, "UPDATE `tbl_project` SET `statusP` = '1', `rejected_name` = NULL, `rejected_date` = NULL, `reason` = NULL WHERE `pId` = '$pId'") or die(mysqli_error());
                    $updateApproval = mysqli_query($link, "UPDATE `tbl_approval` SET `app1` = '1', `app1_name` = '$fullnameuser', `date_approval1` = '$date_time', `formatted_commented_on_app1` = '$formatted_commented_on' WHERE `pIdP` = '$pId'") or die(mysqli_error());

                    if ($updateProject && $updateApproval) {
                        // Both updates were successful, commit changes
                        mysqli_commit($link);
                    } else {
                        // At least one update failed, rollback changes
                        mysqli_rollback($link);
                    }
                } else {
                    $updateProject = mysqli_query($link, "UPDATE `tbl_project` SET `statusP` = '1', `rejected_name` = NULL, `rejected_date` = NULL, `reason` = NULL WHERE `pId` = '$pId'") or die(mysqli_error());
                    // Row doesn't exist, insert into tbl_approval
                    $approvalInsertQuery = mysqli_query($link, "INSERT INTO `tbl_approval` (`pIdP`, `userIdP`, `app1`, `app1_name`, `date_approval1`, `formatted_commented_on_app1`) VALUES ('$pId', '$userIdPO', '1', '$fullnameuser', '$date_time', '$formatted_commented_on')") or die(mysqli_error());
                }
                
                // $_SESSION['status'] = "Project successfully approved!";
                // $_SESSION['status_code'] = "success";
             
                 // Simulate a server response as JSON
                 $response = [
                    'status' => 'success', // or 'error' in case of failure
                    'message' => 'Project successfully approved!'];
                    echo json_encode($response);
                            

            }else if($desc == '2'){
                $project = mysqli_query($link, "UPDATE `tbl_project` SET `statusP` = '2', `rejected_name` = NULL, `rejected_date` = NULL, `reason` = NULL WHERE `pId` = '$pId'") or die(mysqli_error());
                $approval = mysqli_query($link, "UPDATE `tbl_approval` SET `app2` = '1', `app2_name` = '$fullnameuser', `date_approval2` = '$date_time', `formatted_commented_on_app2` = '$formatted_commented_on' WHERE `pIdP` = '$pId'") or die(mysqli_error());

                // $_SESSION['status'] = "Project successfully approved!";
                // $_SESSION['status_code'] = "success";

                 // Simulate a server response as JSON
                 $response = [
                    'status' => 'success', // or 'error' in case of failure
                    'message' => 'Project successfully approved!'];
                    echo json_encode($response);
                
                

            }else if($desc == '3'){
                $project = mysqli_query($link, "UPDATE `tbl_project` SET `statusP` = '3', `rejected_name` = NULL, `rejected_date` = NULL, `reason` = NULL WHERE `pId` = '$pId'") or die(mysqli_error());
                $approval = mysqli_query($link, "UPDATE `tbl_approval` SET `acknowledge` = '1', `ack_name` = '$fullnameuser', `ack_date` = '$date_time', `formatted_commented_on_ack` = '$formatted_commented_on' WHERE `pIdP` = '$pId'") or die(mysqli_error());
        
                // $_SESSION['status'] = "Project successfully acknowledged!";
                // $_SESSION['status_code'] = "success";

                 // Simulate a server response as JSON
                 $response = [
                    'status' => 'success', // or 'error' in case of failure
                    'message' => 'Project successfully acknowledged!'];
                    echo json_encode($response);
               
                

            }else if($desc == '0'){
                $project = mysqli_query($link, "UPDATE `tbl_project` SET `statusP` = '0', `rejected_name` = '$fullnameuser', `rejected_date` = '$date_time', `formatted_commented_on_rejected` = '$formatted_commented_on', `reason` = '$reason' WHERE `pId` = '$pId'") or die(mysqli_error());
                $approval = mysqli_query($link, "UPDATE `tbl_approval` SET `app1` = NULL, `app1_name` = NULL, `date_approval1` = NULL, `app2` = NULL, `app2_name` = NULL, `date_approval2`= NULL, `acknowledge` = NULL, `ack_name` = NULL, `ack_date` = NULL WHERE `pIdP` = '$pId'") or die(mysqli_error());
                $deletenty = mysqli_query($link, "DELETE FROM `tbl_notification` WHERE `ntypid` = '$pId' AND (`ntytitle` = '8' OR `ntytitle` = '2')") or die(mysqli_error());

                // $_SESSION['status'] = "Project successfully rejected!";
                // $_SESSION['status_code'] = "success";

                 // Simulate a server response as JSON
                 $response = [
                    'status' => 'success', // or 'error' in case of failure
                    'message' => 'Project successfully rejected!'];
                    echo json_encode($response);
                
                

            }else{
                $_SESSION['status'] = "Data Failed!";
                $_SESSION['status_code'] = "error";
                

            }


        }
        
    }else {
        echo 'Invalid request';
    }

?>