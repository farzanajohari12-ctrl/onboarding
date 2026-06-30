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

        $select_company = "SELECT * FROM tbl_project JOIN tbl_company ON tbl_project.company=tbl_company.c_id WHERE pId='6'";
        $sql1 = mysqli_query($link, $select_company);
        $rowcompanyproject = mysqli_fetch_assoc($sql1);

        $project_name = $rowcompanyproject['project_name'];
        $job_scope = $rowcompanyproject['job_scope'];

        $select_activtiy = "SELECT * FROM tbl_comments_replies JOIN tbl_comments ON tbl_comments_replies.comment_id=tbl_comments.id_comment JOIN tbl_activity_status_2 ON tbl_activity_status_2.idas_2=tbl_comments.projectid_comment WHERE id_comment='$cmt_id'";
        $sql_activity = mysqli_query($link, $select_activtiy);
        $row_activity = mysqli_fetch_assoc($sql_activity);

        $comment_activity_2 = $row_activity['comment_activity_2'];


        $sql = "SELECT * FROM tbl_notification JOIN tbl_user ON tbl_notification.ntyemail=tbl_user.idm WHERE ntytitle='18' AND status='1' AND send_email_status='1' GROUP BY ntyemail";
        $res=mysqli_query($link, $sql);

        if(mysqli_num_rows($res)>0){
            while($x=mysqli_fetch_assoc($res)){
                $email = $x['email'];

                $mail->addAddress($x['email']);

                $temailnty = "INSERT INTO tbl_email_notification(email, statusproject, statusemail, pid_email) VALUES ('$email', '18', '1', '0')";
                $query_emailnty = mysqli_query($link, $temailnty);

                if($query_emailnty){
                    $sql = "UPDATE tbl_notification SET send_email_status='0'";         //wrong updated
                    $result = mysqli_query($link, $sql);
                }
            }

            if($rowcompanyproject['company'] == "2"){
                //Content
                $mail->isHTML(true);                                  // Set email format to HTML
                $mail->Subject =  "Reply on comment";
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
                            <br><br>
                            
                           
                            <hr>
                            <br>
                            <div class="reply_box border p-2 mb-2">
                                    <div class="d-flex align-items-center" style="display: flex!important;">
                                        <div style="padding: 0.5rem !important;">
                                        <ul style="list-style-type: square;">
                                            <li>Project Name: '.$project_name.'</li>
                                            <li>Activity Name: </li><pre style="font-family: Helvetica,Arial,sans-serif; margin-bottom: -10px;">'.$comment_activity_2.'</pre></div>
                                        </ul>
                                        <div class="ml-2">
                                            <h6 class="border-bottom d-inline"><b> ' .$firstname.'  '.$lastname.' : ' .$currentDateTimess. '</b></h6>
                                        </div>
                                    </div>
                                    <p class="para"><pre style="font-family: Helvetica,Arial,sans-serif; margin-bottom: -10px;">'.$reply.'</pre></p>
                                    <br>
                            <hr>
                         
                            <a style="background-color: #4CAF50; /* Green */
                            border: none;
                            color: white;
                            padding: 10px 30px;
                            text-align: center;
                            text-decoration: none;
                            display: inline-block;
                            font-size: 12px;" href="'.$domainURL.'web.php?project='.$projectid.'&link=1">View More Details</a><br><br>

                            
                           
                        
                        </div>

                        <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:10px;margin-bottom:20px;background:#ddd;padding:10px 20px;text-align:center;color:#000;">

                            INTRA LOGYC SDN BHD

                        
                        </div>

                        </body>
                    </html>';

                $mail->send();

            }else if($rowcompanyproject['company'] == "1"){
                //Content
                $mail->isHTML(true);                                  // Set email format to HTML
                $mail->Subject =  "Reply on comment";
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
                        <br><br>
                        
                       
                        <hr>
                        <br>
                        <div class="reply_box border p-2 mb-2">
                                    <div class="d-flex align-items-center" style="display: flex!important;">
                                        <div style="padding: 0.5rem !important;">
                                        <ul style="list-style-type: square;">
                                            <li>Project Name: '.$project_name.'</li>
                                            <li>Activity Name: </li><pre style="font-family: Helvetica,Arial,sans-serif; margin-bottom: -10px;">'.$comment_activity_2.'</pre></div>
                                        </ul>
                                        <div class="ml-2">
                                            <h6 class="border-bottom d-inline"><b> ' .$firstname.'  '.$lastname.' : ' .$currentDateTimess. '</b></h6>
                                        </div>
                                    </div>
                                    <p class="para"><pre style="font-family: Helvetica,Arial,sans-serif; margin-bottom: -10px;">'.$reply.'</pre></p>
                                    <br>
                            <hr>
                     
                        
                        <a style="background-color: #4CAF50; /* Green */
                        border: none;
                        color: white;
                        padding: 10px 30px;
                        text-align: center;
                        text-decoration: none;
                        display: inline-block;
                        font-size: 12px;" href="'.$domainURL.'web.php?project='.$projectid.'&link=1">View More Details</a><br><br>

                        
                       
                        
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
