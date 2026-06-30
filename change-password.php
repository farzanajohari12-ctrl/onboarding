<?php
   require_once 'database/db.php';
   include("database/define.php");

    ##___________________ send email ___________________##
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\OAuth;

    //Include PHPMailer library files
    require 'PHPMailer/src/Exception.php';
    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/SMTP.php';
    require 'PHPMailer/src/OAuth.php';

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


if(isset($_POST['update-password'])){

    $verifytoken = $_POST['verify_token'];
    $password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    $new_password = password_hash($password, PASSWORD_DEFAULT);

    $token=md5(rand());

    $temail ="SELECT * FROM tbl_user WHERE verify_token='$verifytoken'";
    $sqlemail = mysqli_query($link, $temail);
    $rowe = mysqli_fetch_assoc($sqlemail);
    $email = $rowe['email'];

    $check_token = "SELECT verify_token FROM tbl_user WHERE verify_token='$verifytoken' LIMIT 1";
    $check_token_run = mysqli_query($link, $check_token);

    if(mysqli_num_rows($check_token_run) > 0){

        if($password == $confirm_password){
            $update_pass = "UPDATE tbl_user SET password='$new_password', verify_token='$token' WHERE verify_token='$verifytoken' LIMIT 1";
            $update_pass_run = mysqli_query($link, $update_pass);

            if($update_pass_run){
                //send email
                try {
                    //Server settings
                    $mail->SMTPDebug = 0;                                 // Enable verbose debug output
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
                    $mail->Subject =  "Reset Password";
                    $mail->Body    = '<!DOCTYPE html>
                        <html lang="en">
                            <head>
                            <title></title>
                            <meta charset="utf-8">
                            <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
                            </head>
                            <body style="background:#F7F3F3;font-family: Helvetica,Arial,sans-serif;padding-top:30px;">
                                <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:20px;margin-bottom:20px;background:#fff;padding:10px 20px;text-align:left;">
                                
                                You are receiving this email because we received a password reset request for your account
                                <br><br>
                                You can reset your password by clicking the link below:
                                <br>
                                
                                <a href="'.$domainURL.'change-password.php?token='.$token.'"> Reset your password </a>
                                <br><br>
                                Thank You for receiving us.
                                
                                
                                </div>
                                <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:10px;margin-bottom:20px;background:#ddd;padding:10px 20px;text-align:center;color:#684c8c;">
            
                                &copy; All Rights Reserved <script>document.write(new Date().getFullYear())</script> | Intra Logyc Sdn Bhd
                        
                                
                                </div>
                            
                            </body>
                        </html>';
             
                    $mail->send();
             
                } catch (Exception $e) {
                ?>
                    <?php echo $mail->ErrorInfo; ?>
                    <?php
                }
                
                $msg = "<div style='color: #28a745' class='alert alert-success alert-dismissible fade show' role='alert'> Your password successfully change.</div>";
            }else{
                $msg = "<div style='color: #dc3545' class='alert alert-danger alert-dismissible fade show' role='alert'> Failed change password !</div>";
            }
        }else{
            $msg = "<div style='color: #dc3545' class='alert alert-danger'>Please enter same password !</div>";
        }
        
    }else{
        $msg = "<div style='color: #dc3545' class='alert alert-danger'>Invalid token. Please make another request reset password !</div>";
    }

}
			
?>

<html>
    <head>
      <title>onboarding</title>
      <!-- site icon -->
      <link rel="icon" href="img/logo.png" type="image/png" />
      <link rel="stylesheet" href="css/login.css" />
    </head>

    <body style="overflow: hidden; !important">
        <div class="body" style="background-image: url('img/bg.jpg'); !important"></div>
            <div class="grad"></div>
            <div class="header" style="overflow: hidden; !important">
                <div>
                <img width="185" src="img/logo.png" alt="#" />
                </div>
            </div>
            <br>
            <div class="login">
                <form action="" method="post">
                <?php echo $msg; ?>
                
                <br>
                <input type="hidden" id="verify_token" name="verify_token" value="<?php echo $_GET['token'] ?>">

                <input type="password" placeholder="new password" name="new_password" id="new_password" required><br>
                <input type="password" placeholder="confirm password" name="confirm_password" id="confirm_password" required><br>
               
               
                <input type="submit" name="update-password" id="update-password" value="Update password">
                </form>

                <br>
                <p>
                    <span><a href="index.php">Go to login !</a></span>
                </p>
            </div>
        </div>
    </body>
</html>