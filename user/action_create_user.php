<?php

    require_once '../database/db.php';

    ## ___________________checking validation email___________________ ##
    if(isset($_POST['check_submit_btn'])){
        $email = $_POST['email_id'];

        $return = $_POST['return'];
    
    
        $email_query = "SELECT * FROM tbl_user WHERE email='$email'";
        $email_query_run = mysqli_query($link, $email_query);
        if(mysqli_num_rows($email_query_run) > 0){
            
        echo "Email Already Exits. Please try another !";
        }

    }

    ## ___________________create user process___________________ ##
    if(isset($_POST['add-user'])){

        $email =$_POST['email'];
        $password =$_POST['password'];
        $firstname =$link -> real_escape_string($_POST['firstname']);
        $lastname = $link -> real_escape_string($_POST['lastname']);
        $mobile = $_POST['mobile'];
        $company_name = $_POST['company_name'];
        $role = $_POST['role'];
        $position = $_POST['position'];
        $staffid_user = $_POST['staffid_user'];
        $token=md5(rand());

        $new_password = password_hash($password, PASSWORD_DEFAULT);

        $email_query = "SELECT * FROM tbl_user WHERE email='$email'";
        $email_query_run = mysqli_query($link, $email_query);
        if(mysqli_num_rows($email_query_run) > 0){
            $_SESSION['status'] = "Email Already Taken. Please Try Another One.";
            $_SESSION['status_code'] = "error";
            header("location: user-list.php");
        }else{

            $adduser = "INSERT INTO tbl_user (staffid_user, email, password, firstname, lastname, mobile, position, company_name, role, verify_token, status) VALUES ('$staffid_user', '$email', '$new_password', '$firstname', '$lastname', '$mobile', '$position', '$company_name', '$role', '$token', '1')";
            $qadduser = mysqli_query($link, $adduser);

            if($qadduser){

                $_SESSION['status'] = "Saved Successfully!";
                $_SESSION['status_code'] = "success";
                header("location: user-list.php");

            }else{
                $_SESSION['status'] = "Data Failed!";
                $_SESSION['status_code'] = "error";
                header("location: user-list.php");
                
                echo("Error description: " . $qadduser -> error);
            }

        }
    }

?>