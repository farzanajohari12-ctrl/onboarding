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

        $select_company = "SELECT * FROM tbl_project JOIN tbl_company ON tbl_project.company=tbl_company.c_id WHERE pId='$project_id'";
        $sql1 = mysqli_query($link, $select_company);
        $rowcompanyproject = mysqli_fetch_assoc($sql1);

        $sql = "SELECT * FROM tbl_notification JOIN tbl_user ON tbl_notification.ntyemail=tbl_user.idm WHERE ntypid='$project_id' AND ntytitle='1' AND status='1' AND send_email_status='1'";
        $res=mysqli_query($link, $sql);

        if(mysqli_num_rows($res)>0){
            while($x=mysqli_fetch_assoc($res)){
                $email = $x['email'];
                // $role = $x['role'];

                $mail->addAddress($x['email']);

                $temailnty = "INSERT INTO tbl_email_notification (email, statusproject, statusemail, pid_email) VALUES ('$email', '1', '1', '$project_id')";
                $query_emailnty = mysqli_query($link, $temailnty);
            }

            if ($rowcompanyproject['company'] == "2") {
                //Content
                $mail->isHTML(true);                                  // Set email format to HTML
                $mail->Subject = "NEW PROJECT";
                
               $job_scope = str_replace("\\r\\n", "<br>", $job_scope);

                $mail->Body = '<!DOCTYPE html>
                    <html lang="en">
                        <head>
                            <title></title>
                            <meta charset="utf-8">
                            <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
                            <style>
                                body {
                                    background: #fff;
                                    font-family: Helvetica, Arial, sans-serif;
                                    padding-top: 30px;
                                }
            
                                .container {
                                    display: block;
                                    max-width: 500px;
                                    width: calc(100% - 30px);
                                    margin-left: auto;
                                    margin-right: auto;
                                    margin-top: 20px;
                                    margin-bottom: 20px;
                                    background: #fff;
                                    padding: 10px 20px;
                                    text-align: left;
                                }
            
                                img.logo {
                                    width: 180px !important;
                                    height: 180px !important;
                                    display: block;
                                    margin-left: auto;
                                    margin-right: auto;
                                    margin-bottom: 20px;
                                }
            
                                .project-details {
                                    list-style-type: square;
                                    padding-left: 20px;
                                }
            
                                .button {
                                    background-color: #4CAF50; /* Green */
                                    border: none;
                                    color: white;
                                    padding: 10px 30px;
                                    text-align: center;
                                    text-decoration: none;
                                    display: inline-block;
                                    font-size: 12px;
                                    margin-top: 10px;
                                }
            
                                .footer {
                                    display: block;
                                    max-width: 500px;
                                    width: calc(100% - 30px);
                                    margin-left: auto;
                                    margin-right: auto;
                                    margin-top: 10px;
                                    margin-bottom: 20px;
                                    background: #ddd;
                                    padding: 10px 20px;
                                    text-align: center;
                                    color: #000;
                                }
                            </style>
                        </head>
                        <body>
                            <div class="container">
                                <img class="logo" src="' . $domainURL . 'img/company/intralogyc_logo.png">
                                <br><br>
                                <b>NEW PROJECT</b><br>
                                <hr>
                                <br>
                                <ul class="project-details">
                                    <li>Project Name: ' . $project_name . '</li>
                                    <li>Job Scope:</li>
                                </ul>
                                <div style="font-family: Helvetica, Arial, sans-serif; white-space: pre-wrap; margin-bottom: 10px;">' . $job_scope . '</div>
                                <hr>

                                <a class="button" href="' . $domainURL . 'web.php?project=' . $project_id . '&link=1">View More Details</a><br><br>
                            </div>
                            <div class="footer">INTRA LOGYC SDN BHD</div>
                        </body>
                    </html>';
            
                $mail->send();
            }
            else if($rowcompanyproject['company'] == "1"){
                //Content
                $mail->isHTML(true);                                  // Set email format to HTML
                $mail->Subject =  "NEW PROJECT";

               $job_scope = str_replace("\\r\\n", "<br>", $job_scope);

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
                        
                        <b>NEW PROJECT</b><br>
                        <hr>
                        <br>
                        <ul class="project-details">
                            <li>Project Name: ' . $project_name . '</li>
                            <li>Job Scope:</li>
                        </ul>
                        <div style="font-family: Helvetica, Arial, sans-serif; white-space: pre-wrap; margin-bottom: 10px;">' . $job_scope . '</div>
                        <hr>
                     
                        
                        <a style="background-color: #4CAF50; /* Green */
                        border: none;
                        color: white;
                        padding: 10px 30px;
                        text-align: center;
                        text-decoration: none;
                        display: inline-block;
                        font-size: 12px;" href="'.$domainURL.'web.php?project='.$project_id.'&link=1">View More Details</a><br><br>

                        
                       
                        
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
