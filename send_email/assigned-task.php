<?php

    try {
        //Server settings
        $mail->SMTPDebug = 0;                                 // Enable verbose debug output
        $mail->isSMTP();                                      // Set mailer to use SMTP
        $mail->Host = $smtp_server;      // Specify main and backup SMTP servers
        $mail->SMTPAuth = true;                               // Enable SMTP authentication
        $mail->Username = $smtp_username;                 // SMTP username
        $mail->Password = $smtp_password;                           // SMTP password
        $mail->SMTPSecure = $smtp_secure;                            // Enable TLS encryption, `ssl` also accepted
        $mail->Port = $port;                                  // TCP port to connect to

        //Recipients
        $mail->setFrom($smtp_username,$smtp_username);

        //company
        $select_company = "SELECT * FROM tbl_task JOIN tbl_user ON tbl_task.idm_task=tbl_user.idm WHERE task_id='$task_id'";
        $sql1 = mysqli_query($link, $select_company);
        $rowcompanyproject = mysqli_fetch_assoc($sql1);

        $company_name = $rowcompanyproject['company_name'];

        $sql = "SELECT * FROM tbl_notification JOIN tbl_user ON tbl_notification.ntyemail=tbl_user.idm WHERE task_id='$task_id' AND (ntytitle='19' OR ntytitle='20') AND status='1' AND send_email_status='1'";
        $res=mysqli_query($link, $sql);

        
        if(mysqli_num_rows($res)>0){
            while($x=mysqli_fetch_assoc($res)){
                $email = $x['email'];
                // $role = $x['role'];
                

                $mail->addAddress($x['email']);

                $temailnty = "INSERT INTO tbl_email_notification(email, statusproject, statusemail, pid_email) VALUES ('$email', 'task', '1', '$task_id')";
                $query_emailnty = mysqli_query($link, $temailnty);

                if($query_emailnty){
                    $sql = "UPDATE tbl_notification SET send_email_status='0' WHERE task_id='$task_id'";
                    $result = mysqli_query($link, $sql);
                }
            }

            if($company_name == "2"){
                //Content
                $mail->isHTML(true);                                  // Set email format to HTML
                $mail->Subject =  "TASK ASSIGNED";
                $mail->Body    = '<!DOCTYPE html>
                    <html lang="en">
                        <head>
                        <title></title>
                        <meta charset="utf-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
                        </head>
                        <body style="background:#fff;font-family: Helvetica,Arial,sans-serif;padding-top:30px;">
                        <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:20px;margin-bottom:20px;background:#fff;padding:10px 20px;text-align:left;">
                        
                            
                            <img src="'.$domainURL.'img/company/intralogyc_logo.png" style="width:180px !important;height:180px !important;display:block;margin-left:auto;margin-right:auto;margin-bottom:20px;">
                            <br>
                            
                            <b>You have been assigned an task.</b><br>
                            <hr>
                            <br>
                            <ul style="list-style-type: square;">
                                <li>Title: </li>
                                <pre style="font-family: Helvetica,Arial,sans-serif; margin-bottom: -10px;">'.$title_task.'</pre>
                                <li>Task: </li>
                                <pre style="font-family: Helvetica,Arial,sans-serif; margin-bottom: -10px;">'.$task_name.'</pre>
                                <li>Job Scope: </li>
                                <pre style="font-family: Helvetica,Arial,sans-serif; margin-bottom: -10px;">'.$task_job_scope.'</pre>
                            </ul>
                            <hr>
                            
                        
                        
                        </div>

                        <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:10px;margin-bottom:20px;background:#ddd;padding:10px 20px;text-align:center;color:#000;">

                            INTRA LOGYC SDN BHD

                        
                        </div>

                        </body>
                    </html>';

                $mail->send();

            }else if($company_name == "1"){
                //Content
                $mail->isHTML(true);                                  // Set email format to HTML
                $mail->Subject =  "TASK ASSIGNED";
                $mail->Body    = '<!DOCTYPE html>
                    <html lang="en">
                        <head>
                        <title></title>
                        <meta charset="utf-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
                        </head>
                        <body style="background:#fff;font-family: Helvetica,Arial,sans-serif;padding-top:30px;">
                        <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:20px;margin-bottom:20px;background:#fff;padding:10px 20px;text-align:left;">
                        
                            
                        <img src="'.$domainURL.'img/company/fronix_logo.png" style="width:180px !important;height:140px !important;display:block;margin-left:auto;margin-right:auto;margin-bottom:20px;">
                            <br>
                            
                            <b>You have been assigned an task.</b><br>
                            <hr>
                            <br>
                            <ul style="list-style-type: square;">
                                <li>Title: </li>
                                <pre style="font-family: Helvetica,Arial,sans-serif; margin-bottom: -10px;">'.$title_task.'</pre>
                                <li>Task: </li>
                                <pre style="font-family: Helvetica,Arial,sans-serif; margin-bottom: -10px;">'.$task_name.'</pre>
                                <li>Job Scope: </li>
                                <pre style="font-family: Helvetica,Arial,sans-serif; margin-bottom: -10px;">'.$task_job_scope.'</pre>
                            </ul>
                            <hr>
                            
                        
                        
                        </div>

                        <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:10px;margin-bottom:20px;background:#ddd;padding:10px 20px;text-align:center;color:#000;">

                        FRONIX SDN BHD

                    
                    </div>

                        </body>
                    </html>';

                $mail->send();

            }



          
        }else{
            echo "No data found";
        }

    } catch (Exception $e) {
    ?>
        <?php echo $mail->ErrorInfo; ?>
        <?php
    }
       
?>
