<!doctype html>
<html class="no-js" lang="en">

<?php include 'includes/header.php' ?>

<body class="materialdesign">

    <?php include 'includes/sidebar.php' ?>
    <?php include 'includes/topbar.php' ?>
    <?php include '../database/define.php' ?>
    <?php include 'includes/mobile-menu.php' ?>
    
    <?php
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
        $select_smtp_email = "SELECT * FROM tbl_email_setting WHERE email_id='1'";
        $sql1 = mysqli_query($link, $select_smtp_email);
        $row = mysqli_fetch_assoc($sql1);

        $smtp_server = $row['smtp_server'];
        $smtp_username = $row['smtp_username'];
        $smtp_password = $row['smtp_password'];
        $smtp_secure = $row['smtp_secure'];
        $port = $row['port'];

    ?>

    <?php
    // update email setting
    if(isset($_POST['edit_email'])){
	
        $smtp_server = $_POST['smtp_server'];
        $smtp_username = $_POST['smtp_username'];
        $smtp_password = $_POST['smtp_password'];
        $smtp_secure = $_POST['smtp_secure'];
        $port = $_POST['port'];
        
        $update1 = "UPDATE tbl_email_setting SET smtp_server='$smtp_server', smtp_username='$smtp_username', smtp_password='$smtp_password', smtp_secure='$smtp_secure', port='$port', statusemailset='0' where email_id='1'";
        $sql1 = mysqli_query($link, $update1);
        

        if($sql1){
            $msg_email_setting = "<div class='alert alert-success alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button>Saved Successfully !</div>";

        }else{
            $msg_email_setting = "<div class='alert alert-danger alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button>Failed Saved !</div>";
        }

    }

    //test connection
    if(isset($_POST['verify_email'])){

        $email = $_POST['smtp_username'];
        $token=md5(rand());

        $updateToken="UPDATE tbl_email_setting SET last_updated='$date_time', token='$token' WHERE smtp_username='$email' LIMIT 1";
        $update_run=mysqli_query($link, $updateToken);

        if($update_run){

            // echo "Please wait ...." ;

            //send email
            try {
                //Server settings
                $mail->SMTPDebug = 0;                                 // Enable verbose debug output //0
                $mail->isSMTP();                                      // Set mailer to use SMTP
                $mail->Host = $smtp_server;      // Specify main and backup SMTP servers
                $mail->SMTPAuth = true;                               // Enable SMTP authentication
                $mail->Username = $smtp_username;                 // SMTP username
                $mail->Password = $smtp_password;                           // SMTP password
                $mail->SMTPSecure = $smtp_secure;                            // Enable TLS encryption, `ssl` also accepted
                $mail->Port = $port;                                            // TCP port to connect to
            
                //Recipients
                $mail->setFrom($smtp_username,$smtp_username);
                $mail->addAddress($email);
                // $mail->addReplyTo($email, $name);
        
                //Content
                $mail->isHTML(true);                                  // Set email format to HTML
                $mail->Subject =  "Activate Email Setting";
                $mail->Body    = '<!DOCTYPE html>
                    <html lang="en">
                    <head>
                    <title></title>
                    <meta charset="utf-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
                    </head>
                    <body style="background:#fff;font-family: Helvetica,Arial,sans-serif;padding-top:30px;">
                    <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:20px;margin-bottom:20px;background:#fff;padding:10px 20px;text-align:left;">
                    
                    <center>
                    <img src="'.$domainURL.'img/tick.jpg" style="width:180px !important;height:180px !important;display:block;margin-left:auto;margin-right:auto;margin-bottom:20px;">
                                
                    <h3 style="padding: 0; margin: 0;">Success</h3>
                    <p style="padding: 0; margin: 0;">Activation email successfully.</p>
                    <br><br><br>
                    </center>
                    
                    </div>

                    <div style="display:block;max-width:800px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-bottom:20px;background:#ddd;padding:10px 20px;text-align:center;color:#684c8c;">
            
                 
                
                </div>
                   
                    </body>
                    </html>';
        
                $mail->send();

                $updatestatus="UPDATE tbl_email_setting SET statusemailset='1' WHERE smtp_username='$email' LIMIT 1";
                $update_run_status=mysqli_query($link, $updatestatus);

                $msg = "<div class='alert alert-success alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button>Email setting is valid!</div>";
                // $msg = "<div style='color: #28a745' class='alert alert-success'> Email setting is valid!</div>";
        
            
            } catch (Exception $e) {
                $msg_error = $mail->ErrorInfo;

                $updatestatus="UPDATE tbl_email_setting SET statusemailset='0' WHERE smtp_username='$email' LIMIT 1";
                $update_run_status=mysqli_query($link, $updatestatus);

                // $msg = "<div style='color: #d82c2c' class='alert alert-danger'> $msg_error</div>";
                $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button>Invalid email setting !</div>";
    
            ?>
                
                <?php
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
                                    <li><a href="#">Home</a> <span class="bread-slash">/</span>
                                    </li>
                                    <li><span class="bread-blod"> Settings</span>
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
                                    <li><span class="bread-blod"> Settings</span>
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

    <!-- Static Table Start -->
    <div class="data-table-area mg-b-15">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="sparkline13-list shadow-reset">
                        <div class="sparkline13-hd">
                            <div class="main-sparkline13-hd">
                                <h1><i class="fa big-icon fa-cog"></i> Settings</h1>
                            </div>
                        </div>
                        <div class="sparkline13-graph">
                            <div class="datatable-dashv1-list custom-datatable-overright">

                                <div class="row">
                                    <div class="col-lg-4 col-lg-offset-4">
                                        <div class="basic-login-inner"><br><br>
                                            <h3>Email Settings</h3><br>
                                            <?php echo $msg_email_setting; ?>
                                            <?php echo $msg; ?>
                                            <form action="#" method="post">

                                                <?php
                                                    $select1 ="SELECT * FROM tbl_email_setting WHERE email_id='1'";
                                                    $sql1 = mysqli_query($link, $select1);
                                                    $row = mysqli_fetch_assoc($sql1);
                                                    
                                                ?>
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">Email Status </label>
                                                        <?php
                                                            if($row['statusemailset'] == "1"){
                                                                $statusemail = "Active";
                                                            }else if($row['statusemailset'] == "0"){
                                                                $statusemail = "Inactive";
                                                            }
                                                        ?>
                                                        <div class="col-lg-12">
                                                            <input name="statusemailset" type="text" class="form-control" id="statusemailset" value="<?php echo $statusemail; ?>" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">SMTP Servers <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                            <input name="smtp_server" type="text" class="form-control" id="smtp_server" value="<?php echo $row['smtp_server']; ?>" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">SMTP Username <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                            <input name="smtp_username" type="text" class="form-control" id="smtp_username" value="<?php echo $row['smtp_username']; ?>" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">SMTP Password <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                            <input name="smtp_password" type="password" class="form-control" id="smtp_password" value="<?php echo $row['smtp_password']; ?>" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">SMTP Secure <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                            <select class="form-control" id="smtp_secure" name="smtp_secure" required>
                                                                <?php
                                                                    if($row['smtp_secure'] == 'ssl'){
                                                                        ?>
                                                                        
                                                                        <option value="none" disabled>None</option>
                                                                        <option value="ssl" selected>SSL</option>
                                                                        <option value="tls">TLS</option>
                                                                        <option value="starttls">STARTTLS</option>

                                                                        <?php
                                                                    }else if($row['smtp_secure'] == 'tls'){
                                                                        ?>
                                                                        
                                                                        <option value="none" disabled>None</option>
                                                                        <option value="tls" selected>TLS</option>
                                                                        <option value="ssl">SSL</option>
                                                                        <option value="starttls">STARTTLS</option>

                                                                        <?php
                                                                    }else if($row['smtp_secure'] == 'starttls'){
                                                                        ?>
                                                                        
                                                                        <option value="None" disabled>None</option>
                                                                        <option value="starttls" selected>STARTTLS</option>
                                                                        <option value="tls">TLS</option>
                                                                        <option value="ssl">SSL</option>

                                                                        <?php
                                                                    }else{
                                                                        ?>
                                                                        <option value="None" selected disabled>None</option>
                                                                        <option value="tls">TLS</option>
                                                                        <option value="ssl">SSL</option>
                                                                        <option value="starttls">STARTTLS</option>
                                                                        <?php
                                                                    }
                                                                ?>
                                                                
                                                            </select>
                                                            
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">Port <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                            <input name="port" type="text" class="form-control" id="port" value="<?php echo $row['port']; ?>" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div class="btn-group project-list-ad">
                                                            <button type="submit" name="edit_email" class="btn btn-primary" style="margin-right: 10px;">Save Changes</button> 
					                                        <!-- <a type="submit" name="verify_email" class="btn btn-primary" href="emailsyncconnect.php" target="_new" style="margin-right: 10px;">Test Connection</a> -->
                                                            <button type="submit" name="verify_email" class="btn btn-primary" style="margin-right: 10px;">Test Connection</button> 
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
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
    </div>
    </div>


    <?php include 'includes/footer.php' ?>
</body>

<script>
            localStorage.clear();
        </script>

</html>