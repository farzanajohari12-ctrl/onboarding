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

        $user_profile ="SELECT * FROM tbl_user WHERE idm='$idm'";
        $quser = mysqli_query($link, $user_profile);
        $row_user = mysqli_fetch_assoc($quser);

        ##___________________ update user ___________________##
        if(isset($_POST['edit-user'])){

            $idm = $_POST['userid'];
            $firstname = $link -> real_escape_string($_POST['firstname']);
            $lastname = $link -> real_escape_string($_POST['lastname']);
            $mobile = $_POST['mobile'];
           
            $query_run = mysqli_query($link, "UPDATE `tbl_user` SET `firstname` = '$firstname', `lastname` = '$lastname', `mobile` = '$mobile' WHERE `idm` = '$idm'") or die(mysqli_error());
        
            if($query_run){
                $_SESSION['status'] = "User profile updated successfully!";
                $_SESSION['status_code'] = "success";
                header("location: profile.php");
                // $msg_user_edit = "<div class='alert alert-success alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button> User update successfully ! </div>";
   
            }else{
                $_SESSION['status'] = "Data Failed!";
                $_SESSION['status_code'] = "error";
                header("location: profile.php");
                exit(0);
                // $msg_user_edit = "<div class='alert alert-danger alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button> User failed update !</div>";
            }


           
        
        }

        ##___________________ upload profile img ___________________##
        if(isset($_POST['upload-profile'])) {
        
            $filename = $_FILES["imgupload"]["name"];
            $tempname = $_FILES["imgupload"]["tmp_name"];
            $folder = "../img/profile/" . $filename;
            

            // get the image extension
            $extension = substr($filename,strlen($filename)-4,strlen($filename));

            // allowed extensions
            $allowed_extensions = array(".jpg","jpeg",".png",".gif");

            // Validation for allowed extensions .in_array() function searches an array for a specific value.
            if(!in_array($extension,$allowed_extensions))
            {
            // echo "<script>alert('Invalid format. Only jpg / jpeg/ png /gif format allowed');</script>";
            $_SESSION['status'] = "Invalid format. Only jpg / jpeg/ png /gif format allowed !";
            $_SESSION['status_code'] = "error";
            header("location: profile.php");
            // $msg_img_profile = "<div class='alert alert-danger alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button> Invalid format. Only jpg / jpeg/ png /gif format allowed !</div>";
            
            }else if(($_FILES["imgupload"]["size"] > 2000000)) {
                $_SESSION['status'] = "Image size exceeds 2MB !";
                $_SESSION['status_code'] = "error";
                header("location: profile.php");
            // $msg_img_profile = "<div class='alert alert-danger alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button> Image size exceeds 2MB !</div>";
            
            }else{

                $sql = "INSERT INTO image_profile (profile_img, piuserId, date_upload_img) VALUES ('$filename', '$idm', '$today')";
        
        
                // Execute query
                mysqli_query($link, $sql);
                
                // Now let's move the uploaded image into the folder: image
                if (move_uploaded_file($tempname, $folder)) {
                    
                    // $msg_img_profile = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Image uploaded successfully!</div>";
                    // echo "<meta http-equiv='refresh' content='0'>";    //refresh all page
                    $_SESSION['status'] = "Profile image saved successfully !";
                $_SESSION['status_code'] = "success";
                header("location: profile.php");
                    
                }else {
                    $_SESSION['status'] = "Failed to upload profile image !";
                    $_SESSION['status_code'] = "error";
                    header("location: profile.php");
                    // $msg_img_profile = "<div class='alert alert-danger alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button> Failed to upload profile image !</div>";
                    
                }

            }
        }

         ##___________________ update password user ___________________##
         if(isset($_POST['update-password'])){
            
            $password = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];
            $new_password = password_hash($password, PASSWORD_DEFAULT);
            $token=md5(rand());

            
            if($password != $confirm_password){
                $_SESSION['status'] = "Please enter same password !";
                        $_SESSION['status_code'] = "error";
                        header("location: profile.php");
            // $msg_password = "<div class='alert alert-danger alert-dismissible fade show' role='alert'> Please enter same password !</div>";
            }else{

                // Plaintext password entered by the user
                $plaintext_password = $_POST['current_password'];
                
                $ph ="SELECT * FROM tbl_user WHERE idm='$idm'";
                $qph = mysqli_query($link, $ph);
                $row_ph = mysqli_fetch_assoc($qph);

                // The hashed password retrieved from database
                $hash = $row_ph['password'];
                
                // Verify the hash against the password entered
                $verify = password_verify($plaintext_password, $hash);
                
                // Print the result depending if they match
                if ($verify) {
                    // echo 'Password Verified!';
                    $sql = mysqli_query($link, "UPDATE tbl_user SET password = '$new_password', verify_token='$token' WHERE idm = $idm") or die(mysqli_error());

                    if($sql){

                        //send email notification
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
                     
                        $_SESSION['status'] = "Your password successfully change!";
                        $_SESSION['status_code'] = "success";
                        header("location: profile.php");
                        // $msg_password = "<div class='alert alert-success alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button> Your password successfully change.</div>";
                    
                    }else{
                        $_SESSION['status'] = "password failed change !";
                        $_SESSION['status_code'] = "error";
                        header("location: profile.php");
                        // $msg_password = "<div class='alert alert-danger alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button> password failed change !</div>";
                    }
                    
                } else {
                    $_SESSION['status'] = "Incorrect Password!";
                        $_SESSION['status_code'] = "error";
                        header("location: profile.php");
                    // $msg_password = "<div class='alert alert-danger alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button> Incorrect Password! !</div>";
                    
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
                                    <li><span class="bread-blod"> Profile</span>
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
                                    <li><span class="bread-blod"> My Profile</span>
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
                        
                        <div class="sparkline13-graph">
                            <div class="datatable-dashv1-list custom-datatable-overright">

                                <div class="row">
                                    <div class="col-lg-4 col-lg-offset-4">
                                        <div class="basic-login-inner"><br><br>
                                            <div class="col-lg-12">
                                            <div class="full dis_flex center_text">
                                                <form method="post" action="" enctype="multipart/form-data">
                                                    <?php echo $msg_img_profile; ?>
                                                    <div class="profile_img">
                                                    <?php

                                                        $select = "SELECT * FROM image_profile WHERE piuserId='$idm' ORDER BY piId DESC LIMIT 1";
                                                        $sql1 = mysqli_query($link, $select);
                                                        $rowImg = mysqli_fetch_assoc($sql1);

                                                        if(!empty($rowImg['profile_img'])){
                                                        $img = "../img/profile/" . $rowImg['profile_img'];
                                                        }else{
                                                        $img = "../img/profile/person.jpg";
                                                        }

                                                    ?>
                                                    
                                                    <center><img width="170" height= "170px;" style="border-style: solid;
                                                    border-width: 5px; border-radius:50%;" class="rounded-circle" src="<?php echo $img ?>" alt="#" /></center>

                                                   
                                                    <center>
                                                        <div style="margin-bottom: 5px;">
                                                            <br>
                                                            <input type="file" name="imgupload" id="imgupload" class="form-control-img">
                                                        </div>
                                                        <div style="margin-bottom: 25px;">
                                                            <button type="submit" name="upload-profile" style="font-size: 11px; " class="btn btn-primary">Upload Image</button>
                                                        </div>
                                                    </center>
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
        </div>
    </div>
    <!-- Static Table End -->

    <!-- Static Table Start -->
    <div class="data-table-area mg-b-15">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="sparkline13-list shadow-reset">
                        <div class="sparkline13-hd">
                            <div class="main-sparkline13-hd">
                                <h1><i class="fa big-icon fa-user"></i> My Profile</h1>
                            </div>
                        </div>
                        <div class="sparkline13-graph">
                            <div class="datatable-dashv1-list custom-datatable-overright">

                                <div class="row">
                                    <div class="col-lg-4 col-lg-offset-4">
                                        <div class="basic-login-inner"><br><br>
                                            <div class="col-lg-12">
                                            
                                            <form action="" method="post">
                                            <?php echo $msg_user_edit; ?>
                                                
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px"><i class="fa big-icon fa-user"></i> User Information</label>
                                                    </div>
                                                </div>

                                                <input type="hidden" id="userid" name="userid" class="form-control"
                                                                value="<?php echo $idm; ?>" required/>

                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">First
                                                            Name <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                            <input type="text" id="firstname" name="firstname" class="form-control"
                                                                placeholder="ex. John" value="<?php echo $row_user['firstname']; ?>" required/>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">Last
                                                            Name <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                            <input type="text" id="lastname" name="lastname" class="form-control"
                                                                placeholder="ex. Doe" value="<?php echo $row_user['lastname']; ?>" required/>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">Designation <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                            <input type="text" id="position" name="position" class="form-control"
                                                                placeholder="ex. Designation" value="<?php echo $row_user['position']; ?>" readonly/>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">Phone Number <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                            <input type="text" id="mobile" name="mobile" pattern="^(\+?6?01)[0-46-9]-*[0-9]{7,8}$" class="form-control"
                                                                placeholder="ex. 0199999999" value="<?php echo $row_user['mobile']; ?>" required/>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">Company <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                        <?php
                                                            $sqlc ="SELECT * FROM tbl_company JOIN tbl_user ON tbl_company.c_id=tbl_user.company_name WHERE idm='".$idm."'";
                                                            $resc = mysqli_query($link, $sqlc);
                                                            $rowc=mysqli_fetch_array($resc);
                                                            $cname = $rowc["c_name"];
                                                        ?>

                                                        <input type="text" id="company_name" name="company_name" class="form-control"
                                                                placeholder="ex. company name" value="<?php echo $cname; ?>" readonly/>
                                                       
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">Role <span class="required">*</span></label>
                                                        <div class="col-lg-12">

                                                        <?php
                                                            $sql ="SELECT * FROM tbl_role JOIN tbl_user ON tbl_role.id_role=tbl_user.role WHERE idm='".$idm."'";
                                                            $res = mysqli_query($link, $sql);
                                                            $row=mysqli_fetch_array($res);
                                                            $role = $row["rolename"];
                                                        ?>

                                                         <input type="text" id="role" name="role" class="form-control"
                                                                placeholder="ex. role" value="<?php echo $role; ?>" readonly/>

                                                        
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px"><i class="fa big-icon fa-lock"></i> Account Information</label>
                                                    </div>
                                                </div>
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">Email </label>
                                                        <div class="col-lg-12">
                                                            <input type="email" name="email" id="email" class="form-control" value="<?php echo $row_user['email']; ?>" placeholder="example@gmail.com" readonly/>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">Account Status </label>
                                                        <div class="col-lg-12">
                                                        <?php
                                                                if($row_user['status'] == "1")
                                                                {
                                                                    ?>
                                                                <input type="text" name="status" id="status" class="form-control" value="Active" readonly/>
                                                        <?php
                                                                }else{
                                                                    ?>
                                                                    <input type="text" name="status" id="status" class="form-control" value="Inactive" readonly/>
                                                                    <?php
                                                                }
                                                                ?>
                                                        
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div class="btn-group project-list-ad">
                                                                <button type="submit" name="edit-user" class="btn btn-primary"><i
                                                                        class="fa fa-paper-plane"></i> Save Changes</button>
                                                               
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
    <br>
     <!-- Static Table Start -->
     <div class="data-table-area mg-b-15">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="sparkline13-list shadow-reset">
                        <div class="sparkline13-hd">
                            <div class="main-sparkline13-hd">
                                <h1><i class="fa big-icon fa-lock"></i> Password Setting</h1>
                            </div>
                        </div>
                        <div class="sparkline13-graph">
                            <div class="datatable-dashv1-list custom-datatable-overright">

                                <div class="row">
                                    <div class="col-lg-4 col-lg-offset-4">
                                        <div class="basic-login-inner"><br><br>
                                            <div class="col-lg-12">
                                            
                                            <form action="" name="chngpwd" onSubmit="return valid();" method="post">
                                            <?php echo $msg_password; ?>

                                                <input type="hidden" id="userid" name="userid" class="form-control"
                                                                value="<?php echo $idm; ?>" required/>

                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">Current Password <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                        <input name="current_password" type="password" class="form-control" id="current_password" required>
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">New Password <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                        <input name="new_password" type="password" class="form-control" id="new_password" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">Re-enter New Password <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                        <input name="confirm_password" type="password" class="form-control" id="confirm_password" required>
                                                        </div>
                                                    </div>
                                                </div>
                                               
                                               
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div class="btn-group project-list-ad">
                                                                <button type="submit" name="update-password" class="btn btn-primary"><i
                                                                        class="fa fa-paper-plane"></i> Save Changes</button>
                                                               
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

    <script>
            localStorage.clear();
        </script>
</body>

</html>