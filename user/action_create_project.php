<?php
   require_once '../database/db.php';

   $idm = $_SESSION["idm"];
   $msg_project = "";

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

   // Function to safely escape user inputs
   function escape_input($link, $input)
   {
      return mysqli_real_escape_string($link, $input);
   }

   if($_SERVER['REQUEST_METHOD'] === 'POST'){
      $userIdPO = $_POST['userIdPO'];
      $date_project =$_POST['date_project'];
      $project_name = $link -> real_escape_string($_POST['project_namess']);
      $job_scope = $link -> real_escape_string($_POST['job_scope']);
      $categoryId = $_POST['categoryId'];
      $company = $_POST['company'];
      $partner = $_POST['partner'];
      $end_user = $_POST['end_user'];
      $project_manager = $_POST['project_manager'];
      $pic = $_POST['native_select'];
      $poc = $_POST['poc'];
      $project_code = $_POST['project_code'];
      $project_value = $_POST['project_value'];
      $end_user_contact = $_POST['end_user_contact'];
      $contact_number = $_POST['contact_number'];
      $start_date = $_POST['start_date'];
      $end_date = $_POST['end_date'];
      $customer_code = $link -> real_escape_string($_POST['customer_code_partner']);
      $company_name = $link -> real_escape_string($_POST['company_name_partner']);
      $customer_code_e = $link -> real_escape_string($_POST['customer_code_end_user']);
      $company_name_e = $link -> real_escape_string($_POST['company_name_end_user']);
      date_default_timezone_set('Asia/Kuala_Lumpur');
      $formatted_commented_on = date('Y-m-d H:i:s');

      //check if email setting active or inactive
      $checkemail = "SELECT * FROM tbl_email_setting WHERE email_id='1'";
      $sql_check_email = mysqli_query($link, $checkemail);
      $row_check_email = mysqli_fetch_assoc($sql_check_email);

      // Check email settings
      if($row_check_email['statusemailset'] == "1"){

         // Check if partner already exists
         $partnerExistsQuery = "SELECT end_user_id FROM tbl_end_user WHERE end_user_id = '$partner'";
         $partnerExistsResult = mysqli_query($link, $partnerExistsQuery);

         if (mysqli_num_rows($partnerExistsResult) > 0) {
            // Partner exists
            $partnerRow = mysqli_fetch_assoc($partnerExistsResult);
            $partnerId = $partnerRow['end_user_id'];

            $projectQuery = "INSERT INTO tbl_project (userIdPJ, date_project, project_name, categoryId, job_scope, company, partner, end_user, project_manager, statusP, poc, project_code, project_value, end_user_contact, contact_number, start_date, end_date, task, formatted_commented_on) VALUES ('$userIdPO', '$date_project', '$project_name', '$categoryId', '$job_scope', '$company', '$partnerId', '$end_user', '0', '1', '$poc', '$project_code', '$project_value', '$end_user_contact', '$contact_number', '$start_date', '$end_date', '0', '$formatted_commented_on')";
            $projectResult = mysqli_query($link, $projectQuery);
         
            if($projectResult){
         
               $project_id = mysqli_insert_id($link);

               ############################# Insert into Table Approval #############################
               $tbapproval = "INSERT INTO tbl_approval (pIdP, userIdP, app1, date_approval1, app2, date_approval2) VALUES ('$project_id', '$userIdPO', NULL, NULL, NULL, NULL)";
               $query_app = mysqli_query($link, $tbapproval);

               // if ($query_app) {
               //    echo "Data inserted successfully!";
               // } else {
               //       echo "Error: " . mysqli_error($link);


               //       exit;
               // }


               ##################################### Check if end user already exists ###################################################
               $enduserExistsQuery = "SELECT end_user_id FROM tbl_end_user WHERE end_user_id = '$end_user'";
               $enduserExistsResult = mysqli_query($link, $enduserExistsQuery);
               
               if ($enduserExistsResult) {
                  if (mysqli_num_rows($enduserExistsResult) > 0) {
                     // end_user exists
                     $enduserRow = mysqli_fetch_assoc($enduserExistsResult);
                     $enduserId = $enduserRow['end_user_id'];
            
                     $projectUpdateQuery = "UPDATE tbl_project SET end_user = '$enduserId' WHERE pId = '$project_id'"; // Make sure to set $existingProjectId to the ID of the project you want to update
            
                     $projectResult_update = mysqli_query($link, $projectUpdateQuery);
                  } else {
                     // end user does not exist, insert new end user
                     $user_type = 1;
                     $insertenduserQuery = "INSERT INTO tbl_end_user (customer_code, company_name, company_user, user_type) VALUES (?, ?, ?, ?)";
                     $insertenduserStatement = mysqli_prepare($link, $insertenduserQuery);
                     mysqli_stmt_bind_param($insertenduserStatement, "sssi", $customer_code_e, $company_name_e, $company, $user_type);
            
                     $insertenduserResult = mysqli_stmt_execute($insertenduserStatement);
            
                     if ($insertenduserResult) {
                        $enduserId = mysqli_insert_id($link); // Get the ID of the newly inserted end user
            
                        $projectUpdateQuery = "UPDATE tbl_project SET end_user = '$enduserId' WHERE pId = '$project_id'";
            
                        $projectResult = mysqli_query($link, $projectUpdateQuery);
                     } else {
                        // Handle insertion error
                        die("Error: " . $insertenduserQuery . "<br>" . mysqli_error($link));
                     }
                  }
               } else {
                   // Handle query error
                   die("Error: " . $enduserExistsQuery . "<br>" . mysqli_error($link));
               }
            
               //receive notification
               $noty = mysqli_query($link, "SELECT * FROM tbl_user WHERE idm != '0' AND status='1' AND role != '2' AND role <= '6'");
               while($rowem = mysqli_fetch_array($noty))
               {
                  $idmuser = $rowem['idm'];
                  $email = $rowem['email'];
                  
                  $tnotification = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$project_id', '1', '$idmuser', '0', '1', '$email')";
                  $query_nty = mysqli_query($link, $tnotification);

               }

               ############################# Check role exits #############################
               $sql ="SELECT * FROM tbl_user WHERE idm='".$idm."'";
               $res = mysqli_query($link, $sql);
               $row=mysqli_fetch_array($res);
               $roleuser = $row["role"];

               if($roleuser == "2"){
                  $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$project_id', '1', '$idm', '0', '1', 'sales user')";
                  $query_nty_user = mysqli_query($link, $tnotificationuser);
               
               }else if($roleuser == "1" || $roleuser == "3" || $roleuser == "4" || $roleuser == "5" || $roleuser == "6"){
                  $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('0', '$project_id', '0', '0', '0', '0', 'user')";
                  $query_nty_user = mysqli_query($link, $tnotificationuser);

               }else{
                  $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$project_id', '1', '$idm', '0', '1', 'other role')";
                  $query_nty_user = mysqli_query($link, $tnotificationuser);
               }

               // $msg_project = "<div class='alert alert-success alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button>New Project created successfully !</div>";
               // echo json_encode("ok"); //msg alert

               // Simulate a server response as JSON
               $response = [
                  'status' => 'success', // or 'error' in case of failure
                  'message' => 'Project successfully created!'];
                  echo json_encode($response);

               //send email
               include_once ('../send_email/new_project.php');
         
            }else{
               // $msg_project = "<div class='alert alert-danger alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button>Failed Saved !</div>";
                  $_SESSION['status'] = "Data Failed!";
                  $_SESSION['status_code'] = "error";
            }

            
         } else {
               // Partner does not exist, insert new partner
               $partner_type = 2;
               $insertPartnerQuery = "INSERT INTO tbl_end_user (customer_code, company_name, company_user, user_type) VALUES (?, ?, ?, ?)";
               $insertPartnerStatement = mysqli_prepare($link, $insertPartnerQuery);
               mysqli_stmt_bind_param($insertPartnerStatement, "sssi", $customer_code, $company_name, $company, $partner_type);               
               
               $insertPartnerResult = mysqli_stmt_execute($insertPartnerStatement);
               
               if ($insertPartnerResult) {
                  $partnerId = mysqli_insert_id($link);

                  $projectQuery = "INSERT INTO tbl_project (userIdPJ, date_project, project_name, categoryId, job_scope, company, partner, end_user, project_manager, statusP, poc, project_code, project_value, end_user_contact, contact_number, start_date, end_date, task) VALUES ('$userIdPO', '$date_project', '$project_name', '$categoryId', '$job_scope', '$company', '$partnerId', '$end_user', '0', '1', '$poc', '$project_code', '$project_value', '$end_user_contact', '$contact_number', '$start_date', '$end_date', '0')";
                  $projectResult = mysqli_query($link, $projectQuery);
               
                  if($projectResult){
               
                     $project_id = mysqli_insert_id($link);

                     ############################# Insert into Table Approval #############################
                     $tbapproval = "INSERT INTO tbl_approval (pIdP, userIdP, app1, date_approval1, app2, date_approval2) VALUES ('$project_id', '$userIdPO', NULL, NULL, NULL, NULL)";
                     $query_app = mysqli_query($link, $tbapproval);

                     // if ($query_app) {
                     //    echo "Data inserted successfully!";
                     // } else {
                     //       echo "Error: " . mysqli_error($link);


                     //       exit;
                     // }

                     ############################# Check if end user already exists #############################
                     $enduserExistsQuery = "SELECT end_user_id FROM tbl_end_user WHERE end_user_id = '$end_user'";
                     $enduserExistsResult = mysqli_query($link, $enduserExistsQuery);
                     
                     if ($enduserExistsResult) {
                        if (mysqli_num_rows($enduserExistsResult) > 0) {
                           // end_user exists
                           $enduserRow = mysqli_fetch_assoc($enduserExistsResult);
                           $enduserId = $enduserRow['end_user_id'];
                  
                           $projectUpdateQuery = "UPDATE tbl_project SET end_user = '$enduserId' WHERE pId = '$project_id'"; // Make sure to set $existingProjectId to the ID of the project you want to update
                  
                           $projectResult_update = mysqli_query($link, $projectUpdateQuery);
                        } else {
                           // end user does not exist, insert new end user
                           $user_type = 1;
                           $insertenduserQuery = "INSERT INTO tbl_end_user (customer_code, company_name, company_user, user_type) VALUES (?, ?, ?, ?)";
                           $insertenduserStatement = mysqli_prepare($link, $insertenduserQuery);
                           mysqli_stmt_bind_param($insertenduserStatement, "sssi", $customer_code_e, $company_name_e, $company, $user_type);
                  
                           $insertenduserResult = mysqli_stmt_execute($insertenduserStatement);
                  
                           if ($insertenduserResult) {
                              $enduserId = mysqli_insert_id($link); // Get the ID of the newly inserted end user
                  
                              $projectUpdateQuery = "UPDATE tbl_project SET end_user = '$enduserId' WHERE pId = '$project_id'";
                  
                              $projectResult = mysqli_query($link, $projectUpdateQuery);
                           } else {
                              // Handle insertion error
                              die("Error: " . $insertenduserQuery . "<br>" . mysqli_error($link));
                           }
                        }
                     } else {
                         // Handle query error
                         die("Error: " . $enduserExistsQuery . "<br>" . mysqli_error($link));
                     }
                     

                     

                     //receive notification
                     $noty = mysqli_query($link, "SELECT * FROM tbl_user WHERE idm != '0' AND status='1' AND role != '2' AND role <= '6'");
                     while($rowem = mysqli_fetch_array($noty))
                     {
                        $idmuser = $rowem['idm'];
                        $email = $rowem['email'];
                        
                        $tnotification = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$project_id', '1', '$idmuser', '0', '1', '$email')";
                        $query_nty = mysqli_query($link, $tnotification);

                     }

                     ############################# Check role exits #############################
                     $sql ="SELECT * FROM tbl_user WHERE idm='".$idm."'";
                     $res = mysqli_query($link, $sql);
                     $row=mysqli_fetch_array($res);
                     $roleuser = $row["role"];

                     if($roleuser == "2"){
                        $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$project_id', '1', '$idm', '0', '1', 'sales user')";
                        $query_nty_user = mysqli_query($link, $tnotificationuser);
                     
                     }else if($roleuser == "1" || $roleuser == "3" || $roleuser == "4" || $roleuser == "5" || $roleuser == "6"){
                        $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('0', '$project_id', '0', '0', '0', '0', 'user')";
                        $query_nty_user = mysqli_query($link, $tnotificationuser);

                     }else{
                        $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$project_id', '1', '$idm', '0', '1', 'other role')";
                        $query_nty_user = mysqli_query($link, $tnotificationuser);

                     }

                     // $msg_project = "<div class='alert alert-success alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button>New Project created successfully !</div>";
                     // echo json_encode("ok"); //msg alert

                     // Simulate a server response as JSON
                  $response = [
                  'status' => 'success', // or 'error' in case of failure
                  'message' => 'Project successfully created!'];
                  echo json_encode($response);

                     //send email
                     include_once ('../send_email/new_project.php');
                     
                  }else{
                     $msg_project = "<div class='alert alert-danger alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button>Failed Saved !</div>";
                  }
               } else {
                  die("Error: " . $insertPartnerQuery . "<br>" . mysqli_error($link));
               }
         }
      
      }else if($row_check_email['statusemailset'] == "0"){

         // Check if partner already exists
         $partnerExistsQuery = "SELECT end_user_id FROM tbl_end_user WHERE end_user_id = '$partner'";
         $partnerExistsResult = mysqli_query($link, $partnerExistsQuery);

         if (mysqli_num_rows($partnerExistsResult) > 0) {
            // Partner exists
            $partnerRow = mysqli_fetch_assoc($partnerExistsResult);
            $partnerId = $partnerRow['end_user_id'];

            $projectQuery = "INSERT INTO tbl_project (userIdPJ, date_project, project_name, categoryId, job_scope, company, partner, end_user, project_manager, statusP, poc, project_code, project_value, end_user_contact, contact_number, start_date, end_date, task, formatted_commented_on) VALUES ('$userIdPO', '$date_project', '$project_name', '$categoryId', '$job_scope', '$company', '$partnerId', '$end_user', '0', '1', '$poc', '$project_code', '$project_value', '$end_user_contact', '$contact_number', '$start_date', '$end_date', '0', '$formatted_commented_on')";
            $projectResult = mysqli_query($link, $projectQuery);
         
            if($projectResult){
         
               $project_id = mysqli_insert_id($link);

               ############################# Insert into Table Approval #############################
               $tbapproval = "INSERT INTO tbl_approval (pIdP, userIdP, app1, date_approval1, app2, date_approval2) VALUES ('$project_id', '$userIdPO', NULL, NULL, NULL, NULL)";
               $query_app = mysqli_query($link, $tbapproval);

               // if ($query_app) {
               //    echo "Data inserted successfully!";
               // } else {
               //       echo "Error: " . mysqli_error($link);


               //       exit;
               // }


               ##################################### Check if end user already exists ###################################################
               $enduserExistsQuery = "SELECT end_user_id FROM tbl_end_user WHERE end_user_id = '$end_user'";
               $enduserExistsResult = mysqli_query($link, $enduserExistsQuery);
               
               if ($enduserExistsResult) {
                   if (mysqli_num_rows($enduserExistsResult) > 0) {
                       // end_user exists
                       $enduserRow = mysqli_fetch_assoc($enduserExistsResult);
                       $enduserId = $enduserRow['end_user_id'];
               
                       $projectUpdateQuery = "UPDATE tbl_project SET end_user = '$enduserId' WHERE pId = '$project_id'"; // Make sure to set $existingProjectId to the ID of the project you want to update
               
                       $projectResult_update = mysqli_query($link, $projectUpdateQuery);
                   } else {
                       // end user does not exist, insert new end user
                       $user_type = 1;
                       $insertenduserQuery = "INSERT INTO tbl_end_user (customer_code, company_name, company_user, user_type) VALUES (?, ?, ?, ?)";
                       $insertenduserStatement = mysqli_prepare($link, $insertenduserQuery);
                       mysqli_stmt_bind_param($insertenduserStatement, "sssi", $customer_code_e, $company_name_e, $company, $user_type);
               
                       $insertenduserResult = mysqli_stmt_execute($insertenduserStatement);
               
                       if ($insertenduserResult) {
                           $enduserId = mysqli_insert_id($link); // Get the ID of the newly inserted end user
               
                           $projectUpdateQuery = "UPDATE tbl_project SET end_user = '$enduserId' WHERE pId = '$project_id'";
               
                           $projectResult = mysqli_query($link, $projectUpdateQuery);
                       } else {
                           // Handle insertion error
                           die("Error: " . $insertenduserQuery . "<br>" . mysqli_error($link));
                       }
                   }
               } else {
                   // Handle query error
                   die("Error: " . $enduserExistsQuery . "<br>" . mysqli_error($link));
               }
               

            

               //receive notification
               $noty = mysqli_query($link, "SELECT * FROM tbl_user WHERE idm != '0' AND status='1' AND role != '2' AND role <= '6'");
               while($rowem = mysqli_fetch_array($noty))
               {
                  $idmuser = $rowem['idm'];
                  $email = $rowem['email'];
                  
                  $tnotification = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$project_id', '1', '$idmuser', '0', '2', '$email')";
                  $query_nty = mysqli_query($link, $tnotification);

               }

               ############################# Check role exits #############################
               $sql ="SELECT * FROM tbl_user WHERE idm='".$idm."'";
               $res = mysqli_query($link, $sql);
               $row=mysqli_fetch_array($res);
               $roleuser = $row["role"];

               if($roleuser == "2"){
                  $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$project_id', '1', '$idm', '0', '2', 'sales user')";
                  $query_nty_user = mysqli_query($link, $tnotificationuser);
               
               }else if($roleuser == "1" || $roleuser == "3" || $roleuser == "4" || $roleuser == "5" || $roleuser == "6"){
                  $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('0', '$project_id', '0', '0', '0', '2', 'user')";
                  $query_nty_user = mysqli_query($link, $tnotificationuser);

               }else{
                  $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$project_id', '1', '$idm', '0', '2', 'other role')";
                  $query_nty_user = mysqli_query($link, $tnotificationuser);
               }

               // $msg_project = "<div class='alert alert-success alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button>New Project created successfully !</div>";
               // echo json_encode("ok"); //msg alert

               // Simulate a server response as JSON
               $response = [
                  'status' => 'success', // or 'error' in case of failure
                  'message' => 'Project successfully created!'];
                  echo json_encode($response);

               //send email
               // include_once ('../send_email/new_project.php');
         
            }else{
               // $msg_project = "<div class='alert alert-danger alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button>Failed Saved !</div>";
                  $_SESSION['status'] = "Data Failed!";
                  $_SESSION['status_code'] = "error";
            }

            
         } else {
               // Partner does not exist, insert new partner
               $partner_type = 2;
               $insertPartnerQuery = "INSERT INTO tbl_end_user (customer_code, company_name, company_user, user_type) VALUES (?, ?, ?, ?)";
               $insertPartnerStatement = mysqli_prepare($link, $insertPartnerQuery);
               mysqli_stmt_bind_param($insertPartnerStatement, "sssi", $customer_code, $company_name, $company, $partner_type);
               
               
               $insertPartnerResult = mysqli_stmt_execute($insertPartnerStatement);
               
               if ($insertPartnerResult) {
                  $partnerId = mysqli_insert_id($link);

                  $projectQuery = "INSERT INTO tbl_project (userIdPJ, date_project, project_name, categoryId, job_scope, company, partner, end_user, project_manager, statusP, poc, project_code, project_value, end_user_contact, contact_number, start_date, end_date, task) VALUES ('$userIdPO', '$date_project', '$project_name', '$categoryId', '$job_scope', '$company', '$partnerId', '$end_user', '0', '1', '$poc', '$project_code', '$project_value', '$end_user_contact', '$contact_number', '$start_date', '$end_date', '0')";
                  $projectResult = mysqli_query($link, $projectQuery);
               
                  if($projectResult){
               
                     $project_id = mysqli_insert_id($link);

                     ############################# Insert into Table Approval #############################
                     $tbapproval = "INSERT INTO tbl_approval (pIdP, userIdP, app1, date_approval1, app2, date_approval2) VALUES ('$project_id', '$userIdPO', NULL, NULL, NULL, NULL)";
                     $query_app = mysqli_query($link, $tbapproval);

                     // if ($query_app) {
                     //    echo "Data inserted successfully!";
                     // } else {
                     //       echo "Error: " . mysqli_error($link);


                     //       exit;
                     // }

                     ############################# Check if end user already exists #############################
                     $enduserExistsQuery = "SELECT end_user_id FROM tbl_end_user WHERE end_user_id = '$end_user'";
                     $enduserExistsResult = mysqli_query($link, $enduserExistsQuery);
                     
                     if ($enduserExistsResult) {
                         if (mysqli_num_rows($enduserExistsResult) > 0) {
                             // end_user exists
                             $enduserRow = mysqli_fetch_assoc($enduserExistsResult);
                             $enduserId = $enduserRow['end_user_id'];
                     
                             $projectUpdateQuery = "UPDATE tbl_project SET end_user = '$enduserId' WHERE pId = '$project_id'"; // Make sure to set $existingProjectId to the ID of the project you want to update
                     
                             $projectResult_update = mysqli_query($link, $projectUpdateQuery);
                         } else {
                             // end user does not exist, insert new end user
                             $user_type = 1;
                             $insertenduserQuery = "INSERT INTO tbl_end_user (customer_code, company_name, company_user, user_type) VALUES (?, ?, ?, ?)";
                             $insertenduserStatement = mysqli_prepare($link, $insertenduserQuery);
                             mysqli_stmt_bind_param($insertenduserStatement, "sssi", $customer_code_e, $company_name_e, $company, $user_type);
                     
                             $insertenduserResult = mysqli_stmt_execute($insertenduserStatement);
                     
                             if ($insertenduserResult) {
                                 $enduserId = mysqli_insert_id($link); // Get the ID of the newly inserted end user
                     
                                 $projectUpdateQuery = "UPDATE tbl_project SET end_user = '$enduserId' WHERE pId = '$project_id'";
                     
                                 $projectResult = mysqli_query($link, $projectUpdateQuery);
                             } else {
                                 // Handle insertion error
                                 die("Error: " . $insertenduserQuery . "<br>" . mysqli_error($link));
                             }
                         }
                     } else {
                         // Handle query error
                         die("Error: " . $enduserExistsQuery . "<br>" . mysqli_error($link));
                     }
                     

                     

                     //receive notification
                     $noty = mysqli_query($link, "SELECT * FROM tbl_user WHERE idm != '0' AND status='1' AND role != '2' AND role <= '6'");
                     while($rowem = mysqli_fetch_array($noty))
                     {
                        $idmuser = $rowem['idm'];
                        $email = $rowem['email'];
                        
                        $tnotification = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$project_id', '1', '$idmuser', '0', '2', '$email')";
                        $query_nty = mysqli_query($link, $tnotification);

                     }

                     ############################# Check role exits #############################
                     $sql ="SELECT * FROM tbl_user WHERE idm='".$idm."'";
                     $res = mysqli_query($link, $sql);
                     $row=mysqli_fetch_array($res);
                     $roleuser = $row["role"];

                     if($roleuser == "2"){
                        $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$project_id', '1', '$idm', '0', '2', 'sales user')";
                        $query_nty_user = mysqli_query($link, $tnotificationuser);
                     
                     }else if($roleuser == "1" || $roleuser == "3" || $roleuser == "4" || $roleuser == "5" || $roleuser == "6"){
                        $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('0', '$project_id', '0', '0', '0', '2', 'user')";
                        $query_nty_user = mysqli_query($link, $tnotificationuser);

                     }else{
                        $tnotificationuser = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty) VALUES ('$userIdPO', '$project_id', '1', '$idm', '0', '2', 'other role')";
                        $query_nty_user = mysqli_query($link, $tnotificationuser);

                     }

                     // $msg_project = "<div class='alert alert-success alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button>New Project created successfully !</div>";
                     // echo json_encode("ok"); //msg alert

                     // Simulate a server response as JSON
                  $response = [
                  'status' => 'success', // or 'error' in case of failure
                  'message' => 'Project successfully created!'];
                  echo json_encode($response);

                     //send email
                     // include_once ('../send_email/new_project.php');
                     
                  }else{
                     $msg_project = "<div class='alert alert-danger alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button>Failed Saved !</div>";
                  }
               } else {
                  die("Error: " . $insertPartnerQuery . "<br>" . mysqli_error($link));
               }
         }
      
      }

   }else {
      echo 'Invalid request';
   }

  
   
    
    

   
?>