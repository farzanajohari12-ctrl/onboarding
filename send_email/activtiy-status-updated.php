<?php

    try {
         // Server settings for sending emails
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

        // Query project company information
        $select_company = "SELECT * FROM tbl_project JOIN tbl_company ON tbl_project.company=tbl_company.c_id WHERE pId='$projectid'";
        $sql1 = mysqli_query($link, $select_company);
        $rowcompanyproject = mysqli_fetch_assoc($sql1);

        $project_name = $rowcompanyproject['project_name'];
        $job_scope = $rowcompanyproject['job_scope'];


        // Query notifications for specific activity status update
        $sql = "SELECT * FROM tbl_notification JOIN tbl_user ON tbl_notification.ntyemail=tbl_user.idm WHERE ntypid='$projectid' AND ntytitle='13' AND status='1' AND send_email_status='1' AND activityid='$idas_2'";
        $res=mysqli_query($link, $sql);

        


        if(mysqli_num_rows($res)>0){
            while($x=mysqli_fetch_assoc($res)){
                $email = $x['email'];
                // $role = $x['role'];
                $actititystatus = $x['activity_status'];

                // Determine status based on activity_status value
                if($actititystatus == "1"){
                    $status = "IN PROGRESS";
                }else if($actititystatus == "2"){
                    $status = "NO STARTED";
                }
                else if($actititystatus == "3"){
                    $status = "COMPLETED";
                }else if($actititystatus == "4"){
                    $status = "ON HOLD";
                }
                

                $mail->addAddress($x['email']); // Add recipient email addresses

                 // Insert a record in the email_notification table
                $temailnty = "INSERT INTO tbl_email_notification(email, statusproject, statusemail, pid_email) VALUES ('$email', '13', '1', '$projectid')";
                $query_emailnty = mysqli_query($link, $temailnty);

                 // Update send_email_status in tbl_notification
                if($query_emailnty){
                    $sql = "UPDATE tbl_notification SET send_email_status='0' WHERE ntypid='$projectid' AND activityid='$idas_2'";
                    $result = mysqli_query($link, $sql);
                }
            }

            // Generate and send emails based on the project company
            if($rowcompanyproject['company'] == "2"){
                // Email content for company with ID 2
                $mail->isHTML(true);                                  // Set email format to HTML
                $mail->Subject =  "ACTIVITY STATUS";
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
                            <br>
                            <b>'.$status.'</b><br>
                            <hr>
                            <br>
                            <ul style="list-style-type: square;">
                                <li>Project Name: '.$project_name.'</li>
                                <li>Activity Name: </li>
                                <pre style="font-family: Helvetica,Arial,sans-serif; margin-bottom: -10px;">'.$comment_activity_2.'</pre>
                               
                            </ul>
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

                $mail->send(); // Send the email
 
            }else if($rowcompanyproject['company'] == "1"){
               // Email content for company with ID 1
                $mail->isHTML(true);                                  // Set email format to HTML
                $mail->Subject =  "ACTIVITY STATUS";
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
                        <br>
                        <b>'.$status.'</b><br>
                            <hr>
                            <br>
                            <ul style="list-style-type: square;">
                                <li>Project Name: '.$project_name.'</li>
                                <li>Activity Name: </li>
                                <pre style="font-family: Helvetica,Arial,sans-serif; margin-bottom: -10px;">'.$comment_activity_2.'</pre>
                               
                            </ul>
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

                $mail->send(); // Email content for company with ID 1

            }

           
            

            

        }else{
            echo "No data found"; // Output message if no notifications are found
        }

    } catch (Exception $e) {
    ?>
        <?php 
        // Handle exceptions (errors) during email sending
        echo $mail->ErrorInfo; ?>
        <?php
    }
       
?>
