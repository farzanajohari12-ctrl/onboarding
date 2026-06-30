<?php 
require_once 'database/db.php'; 

session_start();

// $linkss = $_GET['link'];
$projectid = $_GET['project'];

$email = $_SESSION['email'];

$select = "SELECT * FROM tbl_user WHERE email='$email'";
$sql = mysqli_query($link, $select);
$row = mysqli_fetch_assoc($sql);

?>


<?php
    if($row['status_acc'] == "1"){
        
        header("Location: user/detail.php?project=$projectid");

    }else{
        ?>
            <?php
        
                ## ___________________login process___________________ ##
                if($_SERVER["REQUEST_METHOD"] == "POST"){
                
                    $projectiddd = $_POST['project_id'];
                    $today = date("d/m/Y, h:iA");

                    // Check if email is empty
                    if(empty(trim($_POST["email"]))){
                        $email_err = "Please enter email.";
                    } else{
                        $email = trim($_POST["email"]);
                    }
                    
                    // Check if password is empty
                    if(empty(trim($_POST["password"]))){
                        $password_err = "Please enter your password.";
                    } else{
                        $password = trim($_POST["password"]);
                    }
                    
                    // Validate credentials
                    if(empty($email_err) && empty($password_err)){
                        // Prepare a select statement
                        $sql = "SELECT idm, email, password FROM tbl_user WHERE email = ?";
                        
                        if($stmt = mysqli_prepare($link, $sql)){
                            // Bind variables to the prepared statement as parameters
                            mysqli_stmt_bind_param($stmt, "s", $param_email);
                            
                            // Set parameters
                            $param_email = $email;
                            
                            // Attempt to execute the prepared statement
                            if(mysqli_stmt_execute($stmt)){
                                // Store result
                                mysqli_stmt_store_result($stmt);
                                
                                // Check if email exists, if yes then verify password
                                if(mysqli_stmt_num_rows($stmt) == 1){                    
                                    // Bind result variables
                                    mysqli_stmt_bind_result($stmt, $idm, $email, $hashed_password);
                                    if(mysqli_stmt_fetch($stmt)){
                                        if(password_verify($password, $hashed_password)){
                                            // Password is correct, so start a new session
                                            session_start();
                                            
                                            // Store data in session variables
                                            $_SESSION["loggedin"] = true;
                                            $_SESSION["idm"] = $idm;  
                                            $_SESSION["email"] = $email; 
                                            $_SESSION['Active_time'] = time();
                
                                            $email=$_POST["email"];
                                            $sql ="SELECT * FROM tbl_user WHERE email='".$email."'";
                                            $res = mysqli_query($link, $sql);
                                            $row=mysqli_fetch_array($res);
                
                                            if($row["role"] == '6' && $row['status'] == "1"){
                                                // Redirect user to welcome page
                                                $upLastLogin = $link->query("UPDATE tbl_user SET last_login='$today', status_acc='1' WHERE email='$email'");
                                                header("Location: user/detail.php?project=$projectiddd");
                
                                            }else if($row["role"] == '6' && $row['status'] == "0"){
                
                                                $login_err = "sorry, invalid account !";
                
                                            }else if($row["role"] == '1' && $row['status'] == "1"){
                                                // Redirect admin to welcome page
                                                $upLastLogin = $link->query("UPDATE tbl_user SET last_login='$today', status_acc='1' WHERE email='$email'");
                                                header("Location: user/detail.php?project=$projectiddd");
                
                                            }else if($row["role"] == '1' && $row['status'] == "0"){
                
                                                $login_err = "sorry, invalid account !";
                
                                            }else if($row["role"] == '2' && $row['status'] == "1"){
                                                // Redirect sales user to welcome page
                                                $upLastLogin = $link->query("UPDATE tbl_user SET last_login='$today', status_acc='1' WHERE email='$email'");
                                                header("Location: user/detail.php?project=$projectiddd");
                
                                            }else if($row["role"] == '2' && $row['status'] == "0"){
                
                                                $login_err = "sorry, invalid account !";
                
                                            }else if($row["role"] == '3' && $row['status'] == "1"){
                                                // Redirect approval 1 to welcome page
                                                $upLastLogin = $link->query("UPDATE tbl_user SET last_login='$today', status_acc='1' WHERE email='$email'");
                                                header("Location: user/detail.php?project=$projectiddd");
                
                                            }else if($row["role"] == '3' && $row['status'] == "0"){
                
                                                $login_err = "sorry, invalid account !";
                
                                            }else if($row["role"] == '4' && $row['status'] == "1"){
                                                // Redirect user to welcome page
                                                $upLastLogin = $link->query("UPDATE tbl_user SET last_login='$today', status_acc='1' WHERE email='$email'");
                                                header("Location: user/detail.php?project=$projectiddd");
                
                                            }else if($row["role"] == '4' && $row['status'] == "0"){
                
                                                $login_err = "sorry, invalid account !";
                
                                            }else if($row["role"] == '5' && $row['status'] == "1"){
                                                // Redirect user to welcome page
                                                $upLastLogin = $link->query("UPDATE tbl_user SET last_login='$today', status_acc='1' WHERE email='$email'");
                                                header("Location: user/detail.php?project=$projectiddd");
                
                                            }else if($row["role"] == '5' && $row['status'] == "0"){
                
                                                $login_err = "sorry, invalid account !";
                
                                            }else if($row['status'] == "1"){
                                                // Redirect user to welcome page
                                                $upLastLogin = $link->query("UPDATE tbl_user SET last_login='$today', status_acc='1' WHERE email='$email'");
                                                header("Location: user/detail.php?project=$projectiddd");
                
                                            }else if($row['status'] == "0"){
                
                                                $login_err = "sorry, invalid account !";
                
                                            }
                                            
                                            
                                        } else{
                                            
                                            $login_err = "Invalid email or password!";
                        
                                        }
                                    }
                                } else{
                                    
                                    $login_err = "Invalid email or password!";
                    
                                }
                            } else{
                                
                                echo "<script>
                                    alert('Oops! Something went wrong. Please try again later.');
                                    window.location.href='login_nosaml.php'
                                    </script>";
                            }
                
                            // Close statement
                            mysqli_stmt_close($stmt);
                        }
                    }
                
                    // Close connection
                    mysqli_close($link);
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
                            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                            <?php 
                            if(!empty($login_err)){
                                echo '<div style="color: red;" class="alert alert-danger">' . $login_err . '</div>';
                            }        
                            ?>
                             <input type="hidden" name="project_id" id="project_id" value="<?php echo $_GET['project']; ?>" readonly><br>
                            <br>
                            <input type="email" placeholder="email" name="email" required><br>
                            <input type="password" placeholder="password" name="password" required><br>
                            <p>
                                <span><a href="reset-password.php">Forgot password ?</a></span>
                            </p>
                        
                            <input type="submit" name="go" id="go" value="Log in">
                            </form>
                        </div>
                    </div>
                </body>
            </html>

        <?php

    }
?>

<script>
    localStorage.clear();
</script>