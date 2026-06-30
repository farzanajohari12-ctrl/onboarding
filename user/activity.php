<!doctype html>
<html class="no-js" lang="en">

<?php include 'includes/header.php' ?>

<body class="materialdesign">

    <?php include 'includes/sidebar.php' ?>
    <?php include 'includes/topbar.php' ?>
    <?php include '../database/define.php' ?>
    <?php include 'includes/mobile-menu.php' ?>

    <?php
        $projectid = $_GET['project'];
        $idm = $_SESSION["idm"];

        $project_id = $_GET['project'];
        $activityid = $_GET['id'];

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
        $select_smtp_email = "SELECT * FROM tbl_email_setting WHERE email_id='1' AND statusemailset='1'";
        $sql1 = mysqli_query($link, $select_smtp_email);
        $row = mysqli_fetch_assoc($sql1);

        $smtp_server = $row['smtp_server'];
        $smtp_username = $row['smtp_username'];
        $smtp_password = $row['smtp_password'];
        $smtp_secure = $row['smtp_secure'];
        $port = $row['port'];

        ##___________________ table so_project ___________________##
        $tproject ="SELECT * FROM tbl_project WHERE pId='$projectid'";
        $sqlproject = mysqli_query($link, $tproject);
        $rowproject = mysqli_fetch_assoc($sqlproject);

        $poc = $rowproject['poc'];

        if($rowproject['company'] == "1"){
            $companyname= "Fronix Sdn Bhd";
        }else if($rowproject['company'] == "2"){
            $companyname= "Intra Logyc Sdn Bhd";
        }

        ##___________________ Activity Project ___________________##
        $tprojectactivity ="SELECT * FROM tbl_project JOIN tbl_activity_status_2 ON tbl_project.pId=tbl_activity_status_2.pidas_2 WHERE idas_2='$activityid'";
        $sqlprojectactivity = mysqli_query($link, $tprojectactivity);
        $rowprojectactivity = mysqli_fetch_assoc($sqlprojectactivity);

        ##___________________ table activity ___________________##
        $tactivity ="SELECT * FROM tbl_activity_status_2 WHERE idas_2='$activityid'";
        $sqlactivity = mysqli_query($link, $tactivity);
        $rowactivity = mysqli_fetch_assoc($sqlactivity);

        $statusactivtiy = $rowactivity['activity_status_2'];

        if($statusactivtiy == 4){
            $statusactivtiyss = '<h5 class="badge rounded-pill bg-on-hold"><a style="color: white;" href="#">On Hold</a></h5>';
        }else if($statusactivtiy == 3){
            $statusactivtiyss = '<h5 class="badge rounded-pill bg-completed"><a style="color: white;" href="#">Completed</a></h5>';
        }else if($statusactivtiy == 2){
            $statusactivtiyss = '<h5 class="badge rounded-pill bg-rejected"><a style="color: white;" href="#">No Started</a></h5>';
        }else if($statusactivtiy== 1){
            $statusactivtiyss = '<h5 class="badge rounded-pill bg-in-progress"><a style="color: white;" href="#">In Progress</a></h5>';
        }

        ##___________________  partner ___________________##
        $tprojectp ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.partner=tbl_end_user.end_user_id WHERE pId='$projectid'";
        $sqlprojectp = mysqli_query($link, $tprojectp);
        $rowprojectpartner = mysqli_fetch_assoc($sqlprojectp);

        ##___________________  end user ___________________##
        $tprojecteu ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id WHERE pId='$projectid'";
        $sqlprojecteu = mysqli_query($link, $tprojecteu);
        $rowprojectEndUser = mysqli_fetch_assoc($sqlprojecteu);

        ##___________________ Project Maneger ___________________##
        $tprojectpm ="SELECT * FROM tbl_project JOIN tbl_user ON tbl_project.project_manager=tbl_user.idm WHERE pId='$projectid'";
        $sqlprojectpm = mysqli_query($link, $tprojectpm);
        $rowprojectpm = mysqli_fetch_assoc($sqlprojectpm);

        ##___________________ User ___________________##
        $tprojectuser ="SELECT * FROM tbl_project JOIN tbl_user ON tbl_project.userIdPJ=tbl_user.idm WHERE pId='$projectid'";
        $sqlprojectuser = mysqli_query($link, $tprojectuser);
        $rowprojectuser = mysqli_fetch_assoc($sqlprojectuser);

        $firstnameuser = $rowprojectuser['firstname'];
        $lastnameuser = $rowprojectuser['lastname'];
        $fullnameuser = $firstnameuser . ' ' . $lastnameuser;

        ##___________________ Status Project ___________________##
        $tproject ="SELECT * FROM tbl_project JOIN tbl_category ON tbl_category.cId=tbl_project.categoryId JOIN tbl_user ON tbl_user.idm=tbl_project.project_manager WHERE pId='$projectid'";
        $sqlproject = mysqli_query($link, $tproject);
        $rowproject = mysqli_fetch_assoc($sqlproject);

        $statusprojectss = $rowproject['statusP'];

        if($statusprojectss == 4){
            $statusproject = '<h5 class="badge rounded-pill bg-in-progress"><a style="color: white;" href="#">In Progress</a></h5>';
        }else if($statusprojectss == 5){
            $statusproject = '<h5 class="badge rounded-pill bg-completed"><a style="color: white;" href="#">Completed</a></h5>';
        }else if($statusprojectss == 0){
            $statusproject = '<h5 class="badge rounded-pill bg-rejected"><a style="color: white;" href="#">Rejected</a></h5>';
        }else if($statusprojectss == 1){
            $statusproject = '<h5 class="badge rounded-pill bg-new-project"><a style="color: white;" href="#">New Project</a></h5>';
        }else if($statusprojectss == 6){
            $statusproject = '<h5 class="badge rounded-pill bg-invoice"><a style="color: white;" href="#">Invoice</a></h5>';
        }else if($statusprojectss == 7){
            $statusproject = '<h5 class="badge rounded-pill bg-on-hold"><a style="color: white;" href="#">On Hold</a></h5>';
        }else if($statusprojectss == 2){
            $statusproject = '<h5 class="badge rounded-pill bg-approved"><a style="color: white;" href="#">Approved</a></h5>';
        }else if($statusprojectss == 3){
            $statusproject = '<h5 class="badge rounded-pill bg-acknowledge"><a style="color: white;" href="#">Acknowledge</a></h5>';
        }

        ##___________________ Post Comment ___________________##
        if(isset($_POST['post-comment'])){
            $user_id_comment = $_POST['user_id_comment'];
            $projectid_comment = $_POST['projectid_comment'];
            $msg_comment = $link -> real_escape_string($_POST['msg_comment']);
            date_default_timezone_set('Asia/Kuala_Lumpur');
            $currentDateTime = date('F j, Y (h:i A)');
            $formatted_commented_on = date('Y-m-d H:i:s');
            $pic = $_POST['assigned_to'];
            $projectid = $_POST['projectid'];
            $activityid = $_POST['activityid'];

            $select_activtiy_name ="SELECT * FROM tbl_activity_status_2 
            WHERE idas_2='$activityid'";
            $sql_activity_name = mysqli_query($link, $select_activtiy_name);
            $row_activity_name = mysqli_fetch_assoc($sql_activity_name);
             
            $comment_activity_2 = $row_activity_name['comment_activity_2'];

            $tcomment = "INSERT INTO tbl_comments (user_id_comment, msg_comment, commented_on, formatted_commented_on, projectid_comment) VALUES ('$user_id_comment', '$msg_comment', '$currentDateTime', '$formatted_commented_on', '$projectid_comment')";
            $query_comment = mysqli_query($link, $tcomment);

            if($query_comment){

                $id_comment = mysqli_insert_id($link);

                //who created new comment
                if($role == "4" || $role == "5" || $role == "1"){
                    $tcommentnty = "INSERT INTO tbl_notification (ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, activityid, id_tbl_comment) VALUES ('0', '17', '0', '0', '0', '0', '$activityid', '$id_comment')";
                    $query_commentnty = mysqli_query($link, $tcommentnty);

                }else{
                    $tcommentnty = "INSERT INTO tbl_notification (ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, activityid, id_tbl_comment) VALUES ('$projectid', '17', '$user_id_comment', '0', '1', '$user_id_comment', '$activityid', '$id_comment')";
                    $query_commentnty = mysqli_query($link, $tcommentnty);
                }

                //receive notification user with role 4, 5, 1
                $noty = mysqli_query($link, "SELECT * FROM tbl_user WHERE idm != '0' AND status = '1' AND (role = '4' OR role = '5' OR role = '1')");
                while($rowem = mysqli_fetch_array($noty))
                {
                    $idmuser = $rowem['idm'];
                    $email = $rowem['email'];
                    
                    $tcommentnty1 = "INSERT INTO tbl_notification (ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, activityid, id_tbl_comment) VALUES ('$projectid', '17', '$idmuser', '0', '1', '$idmuser', '$activityid', '$id_comment')";
                    $query_commentnty1 = mysqli_query($link, $tcommentnty1);

                }

                //from
                $checkfrom_activity = "SELECT * FROM tbl_activity_status_2 
                JOIN tbl_user ON tbl_activity_status_2.from_as_2 = tbl_user.idm 
                WHERE idas_2 = '$projectid_comment' AND role NOT IN ('4', '5', '1')";

                $sql_from_activity = mysqli_query($link, $checkfrom_activity);

                if ($sql_from_activity) {
                    $row = mysqli_fetch_assoc($sql_from_activity); // Fetch the row from the result set

                    if ($row) {
                        $userid_from = $row['from_as_2'];

                        $tcommentnty2 = "INSERT INTO tbl_notification (ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, activityid, from_as_yes, id_tbl_comment) VALUES ('$projectid', '17', '$userid_from', '0', '1', '$userid_from', '$activityid', '1', '$id_comment')";
                        $query_commentnty2 = mysqli_query($link, $tcommentnty2);

                            // Check if the INSERT query was successful
                            if ($query_commentnty2) {
                                // Insertion was successful
                                $_SESSION['status'] = "Notification inserted successfully!";
                                $_SESSION['status_code'] = "success";
                            } else {
                                // Error executing the INSERT query
                                $_SESSION['status'] = "Failed to insert notification!";
                                $_SESSION['status_code'] = "error";
                            }
                    }
                } else {
                    // Error executing the SQL query
                    $_SESSION['status'] = "Failed!";
                    $_SESSION['status_code'] = "error";
                }


                //assign to
                // Use prepared statement to avoid SQL injection
                $query_pica = "SELECT * FROM tbl_activity_status_2_assigned 
               JOIN tbl_user ON tbl_activity_status_2_assigned.assigned_to = tbl_user.idm 
               WHERE idas_id = '$projectid_comment' AND role IN ('4', '5', '1')";


                // Prepare the statement
                $stmt = mysqli_prepare($link, $query_pica);

                // Assuming $projectid_comment is an integer, use "i" as the parameter type
                mysqli_stmt_bind_param($stmt, "i", $projectid_comment);

                // Execute the query
                mysqli_stmt_execute($stmt);

                // Get the result set
                $query_run_pica = mysqli_stmt_get_result($stmt);

                // Check for errors in the query execution
                if (!$query_run_pica) {
                    die("Error in tbl_activity_status_2_assigned select query: " . mysqli_error($link));
                }

                $pic_valuesa = [];
                while ($pic_dataa = mysqli_fetch_assoc($query_run_pica)) {
                    $pic_valuesa[] = $pic_dataa['assigned_to'];
                }

                // After the while loop that fetches the data
                // Insert new data
                foreach ($pic as $input_val) {

                    // Check if the user has role '4' or '5'
                    if (!in_array($input_val, $pic_valuesa)) {

                        // Inside the foreach loop, before executing the INSERT query
                        $tcommentnty3 = "INSERT INTO tbl_notification (ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, activityid, from_as_yes, id_tbl_comment) VALUES ('$projectid', '17', '$input_val', '0', '1', '$input_val', '$activityid', '2', '$id_comment')";
                        $query_commentnty3 = mysqli_query($link, $tcommentnty3);

                        // Check for errors in the insert query
                        if (!$query_commentnty3) {
                            die("Error in tbl_notification insert query: " . mysqli_error($link));
                        }
                    }
                }

                //send email
                include_once ('../send_email/comments.php');

                $_SESSION['status'] = "Comment Added Successfully!";
                $_SESSION['status_code'] = "success";

            }else{
                $_SESSION['status'] = "Failed!";
                $_SESSION['status_code'] = "error";

            }

        }

        ##___________________ Assign Activtiy to User ___________________##
        if(isset($_POST['assign-user-activity'])){

            $idas_2 = $_POST['activtiyid'];
            // $from_as_2 = $_POST['from_as_2'];
            $projectid = $_POST['project_id'];
            $pic = $_POST['assigned_to'];
            date_default_timezone_set('Asia/Kuala_Lumpur');
            $formatted_commented_on = date('Y-m-d H:i:s');

            $from_as_2_values = $_POST['from_as_2']; // Assuming this is an array from the multiple select dropdown

            // Implode the array values into a comma-separated string
            $from_as_values_string = implode(',', $from_as_2_values);

            $checkpm= "SELECT * FROM tbl_activity_status_2 WHERE idas_2='$idas_2'";
            $sql_pm = mysqli_query($link, $checkpm);
            $row_pm = mysqli_fetch_assoc($sql_pm);

            if($row_pm > 0){
                $uactivity = mysqli_query($link, "UPDATE `tbl_activity_status_2` SET `from_as_2` = '$from_as_values_string' WHERE `idas_2` = '$idas_2'") or die(mysqli_error());

                // Loop through each value in the array
                foreach ($from_as_2_values as $from_as_value) {
                    $checkpmnty= "SELECT * FROM tbl_notification WHERE ntypid='$projectid' AND ntyemail='$from_as_value' AND activityid='$idas_2' AND from_as_yes='1'";
                    $sql_pmnty = mysqli_query($link, $checkpmnty);
                    $row_pmnty = mysqli_fetch_assoc($sql_pmnty);

                    if($row_pmnty > 0){
                        // if email exits
                        $query_runpm = mysqli_query($link, "UPDATE `tbl_notification` SET `ntyemail` = '$from_as_value', `ntystatus` = '0', `date_clear` = NULL, `send_email_status` = '0',  `emailnty` = '$from_as_value', formatted_commented_on = '$formatted_commented_on' WHERE `activityid` = '$idas_2' AND `from_as_yes` = '1'") or die(mysqli_error($link));
                    }else{
                        $query_runpmnty11 = mysqli_query($link, "DELETE FROM `tbl_notification` WHERE `ntypid` = '$projectid' AND `ntytitle` = '13' AND `send_email_status` = '0' AND `activityid` = '$idas_2' AND `from_as_yes` = '1'") or die(mysqli_error());

                        $query_runpmnty = mysqli_query($link, "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, activityid, from_as_yes, formatted_commented_on) VALUES ('0', '$projectid', '13', '$from_as_value', '0', '1', '$from_as_value', '$idas_2', '1', '$formatted_commented_on')") or die(mysqli_error($link));

                        
            
                    }
                }

                
            }

           
            $query_pic = "SELECT * FROM tbl_activity_status_2_assigned WHERE idas_id='$idas_2'";
            $query_run_pic = mysqli_query($link, $query_pic);
            
            $pic_values = []; //to store database 
            foreach($query_run_pic as $pic_data){
                $pic_values[] = $pic_data['assigned_to'];
            }

            // insert new data
            foreach($pic as $input_val){
                if(!in_array($input_val, $pic_values)){
                    
                    $insert_query = "INSERT INTO tbl_activity_status_2_assigned (idas_id,assigned_to) VALUES ('$idas_2', '$input_val')";
                    $insert_query_run = mysqli_query($link, $insert_query);

                    $tnotificabew = "INSERT INTO tbl_notification (ntyuserid, ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, activityid, from_as_yes, formatted_commented_on) VALUES ('0', '$projectid', '13', '$input_val', '0', '1', '$input_val', '$idas_2', '2', '$formatted_commented_on')";
                    $query_ntynew = mysqli_query($link, $tnotificabew);

                    // Check for errors in the insert query
                    if (!$query_ntynew) {
                        die("Error in tbl_notification insert query: " . mysqli_error($link));
                    }

                }

                
                
                    
            }

            //delete old data
            foreach($pic_values as $pic_row){
                if(!in_array($pic_row, $pic)){
                    // echo ." Delete this one <br>";
                    $delete_query = "DELETE FROM tbl_activity_status_2_assigned WHERE idas_id='$idas_2' AND assigned_to='$pic_row'";
                    $delete_query_run = mysqli_query($link, $delete_query);

                    $delete_querynty = "DELETE FROM tbl_notification WHERE activityid='$idas_2' AND ntyemail='$pic_row' AND from_as_yes='2'";
                    $delete_query_runnty = mysqli_query($link, $delete_querynty);


                }
            }

            //send email
            include_once ('../send_email/assigned-activity.php');

            $_SESSION['status'] = "Saved successfully!";
            $_SESSION['status_code'] = "success";
            
           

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
                                    <li><a href="detail.php?project=<?php echo $rowactivity['pidas_2']; ?>">Project</a> <span class="bread-slash">/</span>
                                    </li>
                                    <li><span class="bread-blod">Activity</span>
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
                                    <li><a href="detail.php?project=<?php echo $rowactivity['pidas_2']; ?>">Project</a> <span class="bread-slash">/</span>
                                    </li>
                                    <li><span class="bread-blod">Activity</span>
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
                                <h1><i class="fa big-icon fa-comment"></i> Activity
                               </h1>
                            </div>
                        </div>
                        <div class="sparkline13-graph">
                            <div class="datatable-dashv1-list custom-datatable-overright">

                                
                                <div class="container" style="width: 100% !important">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="tab" role="tabpanel">
                                               
                                                <!-- Tab panes -->
                                                <div class="tab-content tabs">
                                                    <div role="tabpanel" class="tab-pane fade in active" id="Section1">
                                                        <br>

                                                        <div class="col-lg-12" style="text-align: left !important;">
                                                       
                                                            <div class="col-lg-7" style="text-align: left !important;">
                                                                <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                                                    <div class="income-title">
                                                                       
                                                                    </div>
                                                                    <div class="income-dashone-pro">
                                                                        <div class="income-rate-total">
                                                                            <div class="price-adminpro-rate">
                                                                            
                                                                                <p><strong>Activity: </strong><pre><?php echo $rowactivity['comment_activity_2'] ?></pre></p>
                                                                                <p><strong>Received Date: </strong><?php echo $rowactivity['date_activity_2'] ?></p>
                                                                                <p><strong>Due Date: </strong><?php echo $rowactivity['due_date_2'] ?></p>
                                                                                <p><strong>Close Date: </strong><?php echo $rowactivity['close_date_2'] ?></p>
                                                                                <p><strong>Job Scope: </strong><pre><?php echo $rowactivity['job_scope_2'] ?></pre></p>
                                                                            
                                                                            </div>
                                                                            
                                                                        </div>
                                                                        
                                                                    
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <?php
                                                                if($role == "1" || $role == "4" || $role == "5"){
                                                                    ?>
                                                                    <div class="col-lg-5" style="text-align: left !important;">
                                                                        <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                                                        
                                                                            <div class="income-dashone-pro">
                                                                                <div class="income-rate-total">
                                                                                    <div class="price-adminpro-rate">
                                                                                        <input type="hidden" value="<?php echo $rowactivity['pidas']; ?>">
                                                                                    <p><strong>Status: </strong><?php echo $statusactivtiyss; ?></p>

                                                                                    <br>
                                                                                    <a href="#" type="button" title="add" class="btn btn-green font-button" data-toggle="modal" data-target="#assignuseractivity<?php echo $_GET['id']; ?>"><i class="fa fa-plus"></i> Add</a> 

                                                                                    <!-- model popup edit assign project to user -->
                                                                                    <!-- The Modal -->
                                                                                    <div class="modal fade" id="assignuseractivity<?php echo $_GET['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                                                        <div class="modal-dialog">
                                                                                            <div class="modal-content">
                                                                                                <!-- Modal Header -->
                                                                                                <div class="modal-header">
                                                                                                <h4 class="modal-title">Assign User To Activity</h4>
                                                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                                                </div>
                                                                                                
                                                                                                <form method="post" action="">
                                                                                            
                                                                                                    <!-- Modal body -->
                                                                                                    <div class="modal-body">
                                                                                                        
                                                                                                        <input name="activtiyid" type="hidden" class="form-control" id="activtiyid" value="<?php echo $_GET['id']; ?>">
                                                                                                        <input name="project_id" type="hidden" class="form-control" id="project_id" value="<?php echo $rowactivity['pidas_2']; ?>">

                                                                                                        <div class="row mb-3">
                                                                                                            <label for="username" class="col-sm-2 col-form-label">From</label>
                                                                                                            <div class="col-sm-10">
                                                                                                            <select multiple name="from_as_2[]" style="width: 100% !important;" id="from_as_2" class="js-example-basic-multiple form-select">
                                                                                                            
                                                                                                            <?php
                                                                                                                $idasss = $_GET['id'];
                                                                                                                $tprojectcmxx ="SELECT * FROM tbl_activity_status_2 WHERE idas_2='$idasss'";
                                                                                                                $sqlprojectcmxx = mysqli_query($link, $tprojectcmxx);
                                                                                                                $rowprojectpmmxx = mysqli_fetch_assoc($sqlprojectcmxx);

                                                                                                                $querymmxx = "SELECT * FROM tbl_user WHERE idm != '0'";
                                                                                                                $resultmmxx = mysqli_query($link, $querymmxx);  
                                                                                                            ?>

                                                                                                            <?php
                                                                                                                // Explode the comma-separated string into an array
                                                                                                                $selectedValues = explode(',', $rowprojectpmmxx['from_as_2']);
                                                                                                                
                                                                                                                // Loop through the options and preselect if the value exists in the $selectedValues array
                                                                                                                foreach ($resultmmxx as $rowsmxx) {
                                                                                                                    $optionValue = $rowsmxx['idm'];
                                                                                                                    $selected = (in_array($optionValue, $selectedValues)) ? 'selected="selected"' : '';
                                                                                                            ?>
                                                                                                                    <option value="<?php echo $optionValue; ?>" <?php echo $selected; ?>>
                                                                                                                        [<?php echo $rowsmxx['staffid_user']; ?>] <?php echo $rowsmxx['firstname'] . ' ' . $rowsmxx['lastname']; ?>
                                                                                                                    </option>
                                                                                                            <?php
                                                                                                                }
                                                                                                            ?>

                                                                                                            </select>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    
                                                                                                        <div class="row mb-3">
                                                                                                            <label for="username" class="col-sm-2 col-form-label">Assigned To </label>
                                                                                                            <div class="col-sm-10">
                                                                                                                <?php
                                                                                                                    $idassst = $_GET['id'];
                                                                                                                    if($idassst){
                                                                                                                    $projectidpic = $_GET['id'];
                                                                                                                    $project_pic = "SELECT * FROM tbl_activity_status_2_assigned WHERE idas_id='$projectidpic'";
                                                                                                                    $project_pic_result = mysqli_query($link, $project_pic);

                                                                                                                    $uh_array = [];
                                                                                                                    foreach($project_pic_result as $rowppic){
                                                                                                                        $uh_array[] = $rowppic['assigned_to'];
                                                                                                                    }
                                                                                                                    }
                                                                                                                ?>

                                                                                                                <select multiple id="assigned_to" style="width: 100% !important;" name="assigned_to[]" class="js-example-basic-multiple form-select" style="width: 100% !important;">
                                                                                                                    
                                                                                                                    <?php
                                                                                                                        $querypic = "SELECT * FROM tbl_user WHERE idm != '0'";
                                                                                                                        $resultpic = mysqli_query($link, $querypic);

                                                                                                                        if(mysqli_num_rows($resultpic) > 0){
                                                                                                                        foreach($resultpic as $rowhob){
                                                                                                                            ?>
                                                                                                                                <option value="<?php echo $rowhob['idm']; ?>"
                                                                                                                                    <?php echo in_array($rowhob['idm'], $uh_array) ? 'selected':'' ?>
                                                                                                                                >
                                                                                                                                [<?php echo $rowhob['staffid_user']; ?>] <?php echo $rowhob['firstname']; ?> <?php echo $rowhob['lastname']; ?>
                                                                                                                            </option>
                                                                                                                            <?php
                                                                                                                        
                                                                                                                        }
                                                                                                                        }else{
                                                                                                                        echo "No Record Found";
                                                                                                                        }
                                                                                                                    ?>

                                                                                                                    
                                                                                                                </select>
                                                                                                            </div>
                                                                                                        </div>

                                                                                                    </div>
                                                                                                    
                                                                                                    <!-- Modal footer -->
                                                                                                    <div class="modal-footer">
                                                                                                    <button type="submit" name="assign-user-activity" class="btn btn-primary">Save Changes</button>
                                                                                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                                                                    </div>

                                                                                                </form>

                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <!-- end model popup --> 
                                                                                    
                                                                                    <?php
                                                                                    $tactivityuser ="SELECT * FROM tbl_user JOIN tbl_activity_status_2 ON tbl_user.idm=tbl_activity_status_2.from_as_2 WHERE idas_2='$activityid'";
                                                                                    $sqlactivityuser = mysqli_query($link, $tactivityuser);
                                                                                    $rowactivityuser = mysqli_fetch_assoc($sqlactivityuser);

                                                                                    // Assuming 'staffid_user' contains comma-separated values like '1,4'
                                                                                    $staffIds = explode(',', $rowactivityuser['from_as_2']);

                                                                                    // Fetch names for each staff ID
                                                                                    $staffNames = array();
                                                                                    foreach ($staffIds as $staffId) {
                                                                                        $query = "SELECT staffid_user, firstname, lastname FROM tbl_user WHERE idm = '$staffId'";
                                                                                        $result = mysqli_query($link, $query);
                                                                                        $staffData = mysqli_fetch_assoc($result);

                                                                                        // Store names in an array using staff ID as key
                                                                                        $staffNames[$staffId] = $staffData;
                                                                                    }
                                                                                ?>

                                                                                <p><strong>From:</strong>
                                                                                <ul>
                                                                                    <?php
                                                                                    // Sort the staffIds array in ascending order
                                                                                    sort($staffIds);

                                                                                    $count = 1; // Initialize counter
                                                                                    foreach ($staffIds as $staffId): ?>
                                                                                        <?php if (isset($staffNames[$staffId])): ?>
                                                                                            <li><?php echo $count; ?>. [<?php echo $staffNames[$staffId]['staffid_user']; ?>] <?php echo $staffNames[$staffId]['firstname']; ?> <?php echo $staffNames[$staffId]['lastname']; ?></li>
                                                                                            <?php $count++; // Increment counter ?>
                                                                                        <?php endif; ?>
                                                                                    <?php endforeach; ?>
                                                                                </ul>
                                                                                </p>


                                                                                <p><strong>Assigned To: </strong><br>
                                                                                <?php

                                                                                    $result = mysqli_query($link, "SELECT * FROM  tbl_activity_status_2_assigned JOIN tbl_user ON  tbl_activity_status_2_assigned.assigned_to=tbl_user.idm WHERE idas_id='$activityid' ORDER BY staffid_user ASC");
                                                                                    $count = 0;

                                                                                    if(mysqli_num_rows($result) > 0){

                                                                                    while($rowu = mysqli_fetch_array($result)){
                                                                                        $count++;
                                                                                    ?>
                                                                                    <?php echo $count; ?>. [<?php echo $rowu['staffid_user'] ?>] <?php echo $rowu['firstname'] ?> <?php echo $rowu['lastname'] ?><br>

                                                                                <?php
                                                                                }
                                                                                }
                                                                                ?>
                                                                                </p>
                                                                                    </div>
                                                                                    
                                                                                </div>
                                                                                
                                                                            
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <?php
                                                                }else{
                                                                    ?>
                                                                    <div class="col-lg-5" style="text-align: left !important;">
                                                                        <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                                                        
                                                                            <div class="income-dashone-pro">
                                                                                <div class="income-rate-total">
                                                                                    <div class="price-adminpro-rate">
                                                                                        <input type="hidden" value="<?php echo $rowactivity['pidas']; ?>">
                                                                                    <p><strong>Status: </strong><?php echo $statusactivtiyss; ?></p>

                                                                                   
                                                                                <?php
                                                                                    $tactivityuser ="SELECT * FROM tbl_user JOIN tbl_activity_status_2 ON tbl_user.idm=tbl_activity_status_2.from_as_2 WHERE idas_2='$activityid'";
                                                                                    $sqlactivityuser = mysqli_query($link, $tactivityuser);
                                                                                    $rowactivityuser = mysqli_fetch_assoc($sqlactivityuser);
                                                                                ?>
                                                                                <p><strong>From: </strong>[<?php echo $rowactivityuser['staffid_user']; ?>] <?php echo $rowactivityuser['firstname']; ?> <?php echo $rowactivityuser['lastname']; ?></p>
                                                                                <p><strong>Assigned To: </strong><br>
                                                                                <?php

                                                                                    $result = mysqli_query($link, "SELECT * FROM  tbl_activity_status_2_assigned JOIN tbl_user ON  tbl_activity_status_2_assigned.assigned_to=tbl_user.idm WHERE idas_id='$activityid' ORDER BY staffid_user ASC");
                                                                                    $count = 0;

                                                                                    if(mysqli_num_rows($result) > 0){

                                                                                    while($rowu = mysqli_fetch_array($result)){
                                                                                        $count++;
                                                                                    ?>
                                                                                    <?php echo $count; ?>. [<?php echo $rowu['staffid_user'] ?>] <?php echo $rowu['firstname'] ?> <?php echo $rowu['lastname'] ?><br>

                                                                                    <?php
                                                                                    }
                                                                                    }
                                                                                    ?>
                                                                                </p>
                                                                                    </div>
                                                                                    
                                                                                </div>
                                                                                
                                                                            
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <?php
                                                                }
                                                            ?>
                                                            
                                                       
                                                        </div>

                                                       
                                                        <!-- Static Table Start -->
                                                        <div class="data-table-area mg-b-15">
                                                            <div class="container-fluid">
                                                                <div class="row">
                                                                    <div class="col-lg-12">
                                                                        <div class="sparkline13-list shadow-reset">
                                                                           
                                                                            <div class="sparkline13-graph">
                                                                                <div class="datatable-dashv1-list custom-datatable-overright">

                                                                                    <div class="row">
                                                                                        <div class="col-lg-2">
                                                                                        </div>

                                                                                       

                                                                                        <div class="col-lg-12">
                                                                                            <div class="basic-login-inner"><br><br>
                                                                                               
                                                                                                <div id="error_status"></div>
                                                                                                <form action="#" method="post">

                                                                                                    <input name="projectid_comment" type="hidden" class="form-control" id="projectid_comment" value="<?php echo $_GET['id']; ?>">
                                                                                                    <input name="user_id_comment" type="hidden" class="form-control" id="user_id_comment" value="<?php echo $idm; ?>" >
                                                                                                    <input name="projectid" type="hidden" class="form-control" id="projectid" value="<?php echo $rowprojectactivity['pidas_2']; ?>">
                                                                                                    <input name="activityid" type="hidden" class="form-control" id="activityid" value="<?php echo $rowprojectactivity['idas_2']; ?>">

                                                                                                    <div class="row mb-3" style="display: none;">
                                                                                                       
                                                                                                        <div class="col-sm-10">
                                                                                                            <?php
                                                                                                                $idassst = $_GET['id'];
                                                                                                                if($idassst){
                                                                                                                $projectidpic = $_GET['id'];
                                                                                                                $project_pic = "SELECT * FROM tbl_activity_status_2_assigned WHERE idas_id='$projectidpic'";
                                                                                                                $project_pic_result = mysqli_query($link, $project_pic);

                                                                                                                $uh_array = [];
                                                                                                                foreach($project_pic_result as $rowppic){
                                                                                                                    $uh_array[] = $rowppic['assigned_to'];
                                                                                                                }
                                                                                                                }
                                                                                                            ?>

                                                                                                            <select multiple id="assigned_to" style="width: 100% !important;" name="assigned_to[]" class="js-example-basic-multiple form-control" style="width: 100% !important;">
                                                                                                                
                                                                                                                <?php
                                                                                                                    $querypic = "SELECT * FROM tbl_user WHERE idm != '0'";
                                                                                                                    $resultpic = mysqli_query($link, $querypic);

                                                                                                                    if(mysqli_num_rows($resultpic) > 0){
                                                                                                                    foreach($resultpic as $rowhob){
                                                                                                                        ?>
                                                                                                                            <option value="<?php echo $rowhob['idm']; ?>"
                                                                                                                                <?php echo in_array($rowhob['idm'], $uh_array) ? 'selected':'' ?>
                                                                                                                            >
                                                                                                                            [<?php echo $rowhob['staffid_user']; ?>] <?php echo $rowhob['firstname']; ?> <?php echo $rowhob['lastname']; ?>
                                                                                                                        </option>
                                                                                                                        <?php
                                                                                                                    
                                                                                                                    }
                                                                                                                    }else{
                                                                                                                    echo "No Record Found";
                                                                                                                    }
                                                                                                                ?>

                                                                                                                
                                                                                                            </select>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                   
                                                                                                    <!-- Comment Section -->
                                                                                                    <h4>New Comment</h4>
                                                                                                    <div class="form-group-inner">
                                                                                                        <div class="row">
                                                                                                            
                                                                                                            <div class="col-lg-12">
                                                                                                            <textarea required class="form-control comment_textbox" id="msg_comment" name="msg_comment" rows="4" placeholder="Describe here..."></textarea>
                                                                                                           
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                   
                                                                                                    <div class="form-group-inner">
                                                                                                        <div class="row">
                                                                                                            <div class="col-lg-12">
                                                                                                                <div class="btn-group project-list-ad">
                                                                                                                <button type="submit" name="post-comment" class="btn btn-primary"><i
                                                                                                                            class="fa fa-paper-plane add_comment_btn"></i> Comment</button>
                                                                                                                
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </form>
                                                                                                <hr>

                                                                                                <?php
                                                                                                    $avtivityid = $_GET['id'];

                                                                                                    ############################# Select from tbl_comments #############################
                                                                                                    $select1c ="SELECT * FROM tbl_comments WHERE projectid_comment='$avtivityid;'";
                                                                                                    $sql1c = mysqli_query($link, $select1c);
                                                                                                    $row_count = mysqli_num_rows($sql1c);

                                                                                                ?>
                                                                                                <h4><?php echo $row_count; ?> Comments</h4>
                                                                                                <div class="comment-container">            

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
    </div>
    <!-- Static Table End -->
   
    

    
   

    </div>
    </div>


    <?php include 'includes/footer.php' ?>

    <!-- search selected option -->
    <!-- Include jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Include Selectize.js -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.13.3/css/selectize.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.13.3/js/standalone/selectize.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#from_as_2').selectize({
                create: false, // Set this to true if you want to allow creating new options
                sortField: 'text'
            });
            
            $('#assigned_to').selectize({
                create: false, // Set this to true if you want to allow creating new options
                sortField: 'text'
            });
        });
    </script>
   
    <script>
        $(document).ready(function () {

            load_comment(<?php echo $activityid; ?>);

            // <!-- ############################## edit/delete show and hide button ############################################# -->
            <?php
                if($role == "1"){
                    ?>
                   

                    // Load All comment
                    function load_comment(activityid){
                        $.ajax({
                            type: "POST",
                            url: "code.php",
                            data: {
                                'activityid': activityid,
                                'comment_load_data': true
                            },
                            success: function (response){
                                console.log(response);
                                    $('.comment-container').html("");

                                    $.each(response, function (key, value){

                                        // Calculate the time difference
                                        var commentedOnTime = new Date(value.cmt['formatted_commented_on']);
                                        var currentTime = new Date();
                                        var timeDifference = Math.floor((currentTime - commentedOnTime) / 1000); // Difference in seconds

                                        // Format the display message
                                        var timeAgo;
                                        if (timeDifference < 60) {
                                            timeAgo = timeDifference + ' seconds ago';
                                        } else if (timeDifference < 120) {
                                            timeAgo = 'one minute ago';
                                        } else if (timeDifference < 3600) {
                                            timeAgo = Math.floor(timeDifference / 60) + ' minutes ago';
                                        } else if (timeDifference < 7200) {
                                            timeAgo = 'one hour ago';
                                        } else if (timeDifference < 86400) {
                                            timeAgo = Math.floor(timeDifference / 3600) + ' hours ago';
                                        } else {
                                            timeAgo = commentedOnTime.toLocaleString(); // Fallback to the full date-time if the difference is too large
                                        }
                                                    
                                        var replies_count = value.reply_count;
                                        var profile_image = value.useri;
                                        // var userid = <?php echo json_encode($idm); ?>;
                                        var userid = <?php echo $idm; ?>;
                                        var userid2 = parseInt(value.user['idm'], 10); // Parse as integer with base 10
                                        // alert(userid2);

                                        // Function to show the hidden buttons
                                        function showButtons() {
                                        console.log('showButtons() function called');
                                        var editButton = document.querySelector('.reply_btn_edit');
                                        var deleteButton = document.querySelector('.delete_btn_comment');

                                        editButton.style.display = 'inline-block';
                                        deleteButton.style.display = 'inline-block';
                                        }

                                        console.log(value.user['idm']);

                                    
                                        $('.comment-container').append('<div class="reply_box border p-2 mb-2">\
                                            <div class="d-flex align-items-center" style="display: flex!important;">\
                                                <div style="padding: 0.5rem !important;"><img width="45px" height="20px" style="border: 1px solid; border-radius: 50%;" class="rounded-circle" src="' + profile_image + '" alt="#" /></div>\
                                                <div class="ml-2">\
                                                    <h5 class="border-bottom d-inline"><b> ' + value.user['firstname'] + ' ' + value.user['lastname'] + ' : ' + value.cmt['commented_on'] + '</b></h5>\
                                                    <h6 class="border-bottom">' + timeAgo + '</h6>\
                                                </div>\
                                            </div>\
                                            <p class="para"><pre>' + value.cmt['msg_comment'] + '</pre></p>\
                                            <button value="' + value.cmt['id_comment'] + '" class="badge btn-warning reply_btn">Reply</button>\
                                            <button value="' + value.cmt['id_comment'] + '" class="badge btn-success replies_btn">View Replies (' + replies_count + ')</button>\
                                            <button data-cmt-id="' + value.cmt['id_comment'] + '" class="badge btn-secondary reply_btn_edit">Edit</button>\
                                            <button value="' + value.cmt['id_comment'] + '" class="badge btn-danger delete_btn_comment">Delete</button>\
                                            <div class="ml-4 reply_section">\
                                            </div>\
                                        </div>');

                                });


                            }
                        });
                    }

           <?php
                }else{
                    ?>
                        // Load All comment
                        function load_comment(activityid){
                            $.ajax({
                                type: "POST",
                                url: "code.php",
                                data: {
                                    'activityid': activityid,
                                    'comment_load_data': true
                                },
                                success: function (response){
                                    console.log(response);
                                        $('.comment-container').html("");

                                        $.each(response, function (key, value){

                                            // Calculate the time difference
                                            var commentedOnTime = new Date(value.cmt['formatted_commented_on']);
                                            var currentTime = new Date();
                                            var timeDifference = Math.floor((currentTime - commentedOnTime) / 1000); // Difference in seconds

                                            // Format the display message
                                            var timeAgo;
                                            if (timeDifference < 60) {
                                                timeAgo = timeDifference + ' seconds ago';
                                            } else if (timeDifference < 120) {
                                                timeAgo = 'one minute ago';
                                            } else if (timeDifference < 3600) {
                                                timeAgo = Math.floor(timeDifference / 60) + ' minutes ago';
                                            } else if (timeDifference < 7200) {
                                                timeAgo = 'one hour ago';
                                            } else if (timeDifference < 86400) {
                                                timeAgo = Math.floor(timeDifference / 3600) + ' hours ago';
                                            } else {
                                                timeAgo = commentedOnTime.toLocaleString(); // Fallback to the full date-time if the difference is too large
                                            }
                                                        
                                            var replies_count = value.reply_count;
                                            var profile_image = value.useri;
                                            // var userid = <?php echo json_encode($idm); ?>;
                                            var userid = <?php echo $idm; ?>;
                                            var userid2 = parseInt(value.user['idm'], 10); // Parse as integer with base 10
                                            // alert(userid2);

                                            // Function to show the hidden buttons
                                            function showButtons() {
                                            console.log('showButtons() function called');
                                            var editButton = document.querySelector('.reply_btn_edit');
                                            var deleteButton = document.querySelector('.delete_btn_comment');

                                            editButton.style.display = 'inline-block';
                                            deleteButton.style.display = 'inline-block';
                                            }

                                            console.log(value.user['idm']);

                                        
                                            $('.comment-container').append('<div class="reply_box border p-2 mb-2">\
                                                <div class="d-flex align-items-center" style="display: flex!important;">\
                                                    <div style="padding: 0.5rem !important;"><img width="45px" height="20px" style="border: 1px solid; border-radius: 50%;" class="rounded-circle" src="' + profile_image + '" alt="#" /></div>\
                                                    <div class="ml-2">\
                                                        <h5 class="border-bottom d-inline"><b> ' + value.user['firstname'] + ' ' + value.user['lastname'] + ' : ' + value.cmt['commented_on'] + '</b></h5>\
                                                        <h6 class="border-bottom">' + timeAgo + '</h6>\
                                                    </div>\
                                                </div>\
                                                <p class="para"><pre>' + value.cmt['msg_comment'] + '</pre></p>\
                                                <button value="' + value.cmt['id_comment'] + '" class="badge btn-warning reply_btn">Reply</button>\
                                                <button value="' + value.cmt['id_comment'] + '" class="badge btn-success replies_btn">View Replies (' + replies_count + ')</button>\
                                                <button data-cmt-id="' + value.cmt['id_comment'] + '" class="badge btn-secondary reply_btn_edit" ' + (userid === userid2 ? '' : 'style="display: none;"') + '>Edit</button>\
                                                <button value="' + value.cmt['id_comment'] + '" class="badge btn-danger delete_btn_comment" ' + (userid === userid2 ? '' : 'style="display: none;"') + '>Delete</button>\
                                                <div class="ml-4 reply_section">\
                                                </div>\
                                            </div>');

                                    });


                                }
                            });
                        }
                    <?php
                }
            ?>

            // <!-- ############################## end edit/delete show and hide button ############################################# -->

           //reply comments user
           $(document).on('click', '.reply_btn', function () {

                var thisClicked = $(this);
                var cmt_id = thisClicked;

                $('.reply_section').html("");
                thisClicked.closest('.reply_box').find('.reply_section').
                html('<textarea style="margin-top: 8px; margin-bottom: 8px" class="reply_msg form-control my-2" placeholder="Reply" required></textarea>\
                    <div class="text-end">\
                    <button class="btn btn-sm btn-primary reply_add_btn">Reply</button>\
                    <button class="btn btn-sm btn-danger reply_cancel_btn">Cancel</button>\
                    </div>');


           });

            // edit reply
            $(document).ready(function () {
                $(document).on('click', '.reply_btn_edit', function () {
                    var $editButton = $(this);
                    var cmt_id = $editButton.data('cmt-id');

                    // Send AJAX request to fetch the comment data
                    $.ajax({
                        type: 'POST',
                        url: 'get_comment_data.php',
                        data: { cmt_id: cmt_id },
                        dataType: 'json',
                        success: function (response) {
                            if (response.error) {
                                console.log(response.error);
                            } else {
                                var commentMessage = response.msg_comment;
                                console.log(commentMessage);

                                $editButton.closest('.reply_box').find('.reply_section').html(`
                                <textarea style="margin-top: 8px; margin-bottom: 8px" class="reply_msg form-control my-2">${commentMessage}</textarea>
                                <div class="text-end">
                                    <button class="btn btn-sm btn-primary reply_add_btn_save">Save</button>
                                    <button class="btn btn-sm btn-danger reply_cancel_btn_edit">Cancel</button>
                                </div>
                            `);

                            }
                        },
                        error: function (xhr, status, error) {
                            console.log('Error:', error);
                        }
                    });
                });
            });

            // Event delegation for "Cancel" button click
            $(document).on('click', '.reply_cancel_btn_edit', function () {
                var $cancelButton = $(this);
                var $replySection = $cancelButton.closest('.reply_section');
                $replySection.empty(); // Remove the form elements
            });

            // Event delegation for "Cancel" button click
            $(document).on('click', '.reply_cancel_btn', function () {
                var $cancelButton = $(this);
                var $replySection = $cancelButton.closest('.reply_section');
                $replySection.empty(); // Remove the form elements
            });

            // edit reply update
            $(document).on('click', '.reply_add_btn_save', function(e) {
                e.preventDefault();

                var thisClicked = $(this);
                var id_comment = thisClicked.closest('.reply_box').find('.reply_btn').val();
                var msg_comment = thisClicked.closest('.reply_box').find('.reply_msg').val();

                console.log(id_comment);
                console.log(msg_comment);

                $.ajax({
                    type: "POST",
                    url: "code.php",
                    data: {
                        'id_comment': id_comment,
                        'msg_comment': msg_comment,
                        'edit_reply': true
                    },
                    success: function(response) {
                        swal("Success!", 'Comment Updated', "success").then(function() {
                            // Reload the page after the user clicks "OK" in the SweetAlert
                            location.reload();
                        });
                    },
                    error: function() {
                        // If there's an error in the AJAX request
                        swal("Error!", "An error occurred while processing the request.", "error");
                    }
                });
            });



           $(document).on('click', '.reply_add_btn', function(e){
            e.preventDefault();

            var thisClicked = $(this);
            var cmt_id = thisClicked.closest('.reply_box').find('.reply_btn').val();
            var reply = thisClicked.closest('.reply_box').find('.reply_msg').val();

            console.log(reply);

            var data = {
                'comment_id': cmt_id,
                'reply_msg': reply,
                'add_reply': true
            };
            $.ajax({
                type: "POST",
                url: "code.php",
                data: data,
                success: function (response){
                    swal("Success!", 'Comment Replied', "success");

                },
                error: function() {
                    // If there's an error in the AJAX request
                    swal("Error!", "An error occurred while processing the request.", "error");
                }
            });
           });

            //    ########################### hide/ show button for delete & edit #####################################
           <?php
            if($role == "1"){
                ?>
                $(document).on('click', '.replies_btn', function(e){
                    e.preventDefault();

                    var thisClicked = $(this);
                    var cmt_id = thisClicked.val();

                    $.ajax({
                        type: "POST",
                        url: "code.php",
                        data: {
                            'cmt_id': cmt_id,
                            'view_comment_data': true
                        },
                        success: function (response) {
                            // console.log(response);
                            $('.reply_section').html("");

                        
                            $.each(response, function (key, value){
                                    // Calculate the time difference
                                    var commentedOnTime = new Date(value.cmt['formatted_commented_on']);
                                    var currentTime = new Date();
                                    var timeDifference = Math.floor((currentTime - commentedOnTime) / 1000); // Difference in seconds

                                    // Format the display message
                                    var timeAgo;
                                    if (timeDifference < 60) {
                                        timeAgo = timeDifference + ' seconds ago';
                                    } else if (timeDifference < 120) {
                                        timeAgo = 'one minute ago';
                                    } else if (timeDifference < 3600) {
                                        timeAgo = Math.floor(timeDifference / 60) + ' minutes ago';
                                    } else if (timeDifference < 7200) {
                                        timeAgo = 'one hour ago';
                                    } else if (timeDifference < 86400) {
                                        timeAgo = Math.floor(timeDifference / 3600) + ' hours ago';
                                    } else {
                                        timeAgo = commentedOnTime.toLocaleString(); // Fallback to the full date-time if the difference is too large
                                    }
                                
                                    var profile_image11 = value.useri;
                                    var userid4 = <?php echo json_encode($idm); ?>;
                                    // var userid5 = value['userid']['user_id_comment_reply'];
                                    var userid5 = parseInt(value.user['idm'], 10); // Parse as integer with base 10

                                    // alert(userid);

                                    // Function to show the hidden buttons
                                    function showButtons2() {
                                        console.log('showButtons2() function called');
                                        var editButton2 = document.querySelector('.reply_cancel_btn_dark');
                                        var deleteButton2 = document.querySelector('.delete_btn');

                                        editButton2.style.display = 'inline-block';
                                        deleteButton2.style.display = 'inline-block';
                                    }

                                    // Comment Section
                                    thisClicked.closest('.reply_box').find('.reply_section').append('<div style="padding: 15px 40px;" class="sub_reply_box border-bottom p-2 mb-2">\
                                        <div class="d-flex align-items-center" style="display: flex!important;">\
                                            <div style="padding: 0.5rem !important;"><img width="45px" height="20px" style="border: 1px solid; border-radius: 50%;" class="rounded-circle" src="' + profile_image11 + '" alt="#" /></div>\
                                            <div class="ml-2">\
                                                <input type="hidden" value="'+value['userid']['id']+'" />\
                                                <input type="hidden" value="'+value['cmt']['user_id_comment_reply']+'" />\
                                                <input type="hidden" class="get_username" value="'+value['user']['firstname'] + ' ' +value['user']['lastname']+'" />\
                                                <h5 class="border-bottom d-inline"><b> '+value.user['firstname'] + ' ' +value.user['lastname']+' : ' + value.cmt['commented_on_reply'] + '</b></h5>\
                                                <h6 class="border-bottom d-inline"> '+timeAgo+' </h6>\
                                            </div>\
                                        </div>\
                                        <p class="para"><pre> '+value.cmt['reply_msg']+'  </pre></p>\
                                        <button value="'+value.cmt['comment_id']+'" class="badge btn-warning sub_reply_btn">Reply</button>\
                                        <button data-cmt-id="' + value.cmt['id'] + '" class="badge btn-secondary reply_cancel_btn_dark">Edit</button>\
                                        <button value="' + value.cmt['id'] + '" class="badge btn-danger delete_btn">Delete</button>\
                                        <button value="' + value.cmt['id'] + '" class="badge btn-dark reply_btn">Cancel</button>\
                                        <div class="ms-4 sub_reply_section">\
                                        </div>\
                                    </div>');

                                    console.log('userid:', userid4);
                                    console.log('value.userid:', parseInt(userid5));
                                    console.log('Condition:', userid4 === parseInt(userid5));

                                    // Call showButtons() function if needed
                                    if (userid4 === parseInt(userid5)) {
                                        showButtons2();
                                    }

                                    console.debug()


                                



                                

                            });
                        }
                    });

                

                
                });
                <?php
            }else{
                ?>
                $(document).on('click', '.replies_btn', function(e){
                    e.preventDefault();

                    var thisClicked = $(this);
                    var cmt_id = thisClicked.val();

                    $.ajax({
                        type: "POST",
                        url: "code.php",
                        data: {
                            'cmt_id': cmt_id,
                            'view_comment_data': true
                        },
                        success: function (response) {
                            // console.log(response);
                            $('.reply_section').html("");

                        
                            $.each(response, function (key, value){
                                    // Calculate the time difference
                                    var commentedOnTime = new Date(value.cmt['formatted_commented_on']);
                                    var currentTime = new Date();
                                    var timeDifference = Math.floor((currentTime - commentedOnTime) / 1000); // Difference in seconds

                                    // Format the display message
                                    var timeAgo;
                                    if (timeDifference < 60) {
                                        timeAgo = timeDifference + ' seconds ago';
                                    } else if (timeDifference < 120) {
                                        timeAgo = 'one minute ago';
                                    } else if (timeDifference < 3600) {
                                        timeAgo = Math.floor(timeDifference / 60) + ' minutes ago';
                                    } else if (timeDifference < 7200) {
                                        timeAgo = 'one hour ago';
                                    } else if (timeDifference < 86400) {
                                        timeAgo = Math.floor(timeDifference / 3600) + ' hours ago';
                                    } else {
                                        timeAgo = commentedOnTime.toLocaleString(); // Fallback to the full date-time if the difference is too large
                                    }
                                
                                    var profile_image11 = value.useri;
                                    var userid4 = <?php echo json_encode($idm); ?>;
                                    // var userid5 = value['userid']['user_id_comment_reply'];
                                    var userid5 = parseInt(value.user['idm'], 10); // Parse as integer with base 10

                                    // alert(userid);

                                    // Function to show the hidden buttons
                                    function showButtons2() {
                                        console.log('showButtons2() function called');
                                        var editButton2 = document.querySelector('.reply_cancel_btn_dark');
                                        var deleteButton2 = document.querySelector('.delete_btn');

                                        editButton2.style.display = 'inline-block';
                                        deleteButton2.style.display = 'inline-block';
                                    }

                                    // Comment Section
                                    thisClicked.closest('.reply_box').find('.reply_section').append('<div style="padding: 15px 40px;" class="sub_reply_box border-bottom p-2 mb-2">\
                                        <div class="d-flex align-items-center" style="display: flex!important;">\
                                            <div style="padding: 0.5rem !important;"><img width="45px" height="20px" style="border: 1px solid; border-radius: 50%;" class="rounded-circle" src="' + profile_image11 + '" alt="#" /></div>\
                                            <div class="ml-2">\
                                                <input type="hidden" value="'+value['userid']['id']+'" />\
                                                <input type="hidden" value="'+value['cmt']['user_id_comment_reply']+'" />\
                                                <input type="hidden" class="get_username" value="'+value['user']['firstname'] + ' ' +value['user']['lastname']+'" />\
                                                <h5 class="border-bottom d-inline"><b> '+value.user['firstname'] + ' ' +value.user['lastname']+' : ' + value.cmt['commented_on_reply'] + '</b></h5>\
                                                <h6 class="border-bottom d-inline"> '+timeAgo+' </h6>\
                                            </div>\
                                        </div>\
                                        <p class="para"><pre> '+value.cmt['reply_msg']+'  </pre></p>\
                                        <button value="'+value.cmt['comment_id']+'" class="badge btn-warning sub_reply_btn">Reply</button>\
                                        <button data-cmt-id="' + value.cmt['id'] + '" class="badge btn-secondary reply_cancel_btn_dark" ' + (userid4 === userid5 ? '' : 'style="display: none !important;"') + '>Edit</button>\
                                        <button value="' + value.cmt['id'] + '" class="badge btn-danger delete_btn" ' + (userid4 === userid5 ? '' : 'style="display: none !important;"') + '>Delete</button>\
                                        <button value="' + value.cmt['id'] + '" class="badge btn-dark reply_btn">Cancel</button>\
                                        <div class="ms-4 sub_reply_section">\
                                        </div>\
                                    </div>');

                                    console.log('userid:', userid4);
                                    console.log('value.userid:', parseInt(userid5));
                                    console.log('Condition:', userid4 === parseInt(userid5));

                                    // Call showButtons() function if needed
                                    if (userid4 === parseInt(userid5)) {
                                        showButtons2();
                                    }

                                    console.debug()


                                



                                

                            });
                        }
                    });

                

                
                });
                <?php
            }
           ?>
            //    ########################end hide/ show button for delete & edit########################################

           //sub Reply Comment
           $(document).on('click', '.sub_reply_btn', function(e){
            e.preventDefault();

            var thisClicked = $(this);
            var cmt_id = thisClicked.val();
            var username = thisClicked.closest('.sub_reply_box').find('.get_username').val();

            $('.sub_reply_section').html("");
            thisClicked.closest('.sub_reply_box').find('.sub_reply_section')
                .append('<div>\
                            <textarea style="margin-top: 8px; margin-bottom: 8px;" class="sub_reply_msg form-control" placeholder="Your Reply">@'+username+' </textarea>\
                        </div>\
                        <div class="text-end">\
                            <button class="btn btn-sm btn-primary text-dark sub_reply_add_btn">Reply</button>\
                            <button class="btn btn-sm btn-danger text-dark sub_reply_cancel_btn">Cancel</button>\
                        </div>\
                ');


           });

           //Sub Add Reply Comment
           $(document).on('click', '.sub_reply_add_btn', function(e){
            e.preventDefault();

            var thisClicked = $(this);
            var cmt_id = thisClicked.closest('.sub_reply_box').find('.sub_reply_btn').val();
            var reply = thisClicked.closest('.sub_reply_box').find('.sub_reply_msg').val();

            var data = {
                'cmt_id': cmt_id,
                'reply_msg': reply,
                'add_subreplies': true
            }

            $.ajax({
                type: "POST",
                url: "code.php",
                data: data,
                success: function(response){
                    $('.reply_section').html("");
                    // alert(response);
                    swal("Success!", 'Comment Replied', "success");

                    },
                    error: function() {
                        // If there's an error in the AJAX request
                        swal("Error!", "An error occurred while processing the request.", "error");
                    }

                
            })

           });

           //cancel button for replies
           $(document).on('click', '.sub_reply_cancel_btn', function(e){
            e.preventDefault();

                $('.sub_reply_section').html("");

           });

            //edit sub-reply
            $(document).ready(function () {
                $(document).on('click', '.reply_cancel_btn_dark', function () {
                    var $editButton = $(this);
                    var cmt_idd = $editButton.data('cmt-id');

                    // alert(cmt_idd); //success

                    // Send AJAX request to fetch the comment data
                    $.ajax({
                        type: 'POST',
                        url: 'get_comment_data_sub.php',
                        data: { cmt_idd: cmt_idd },
                        dataType: 'json',
                        success: function (response) {
                            if (response.error) {
                                console.log(response.error);
                            } else {
                                var commentMessage = response.reply_msg;
                                // var cmt_idd = response.cmt_idd;

                                console.log(commentMessage);

                                $editButton.closest('.sub_reply_box').find('.sub_reply_section').html(`
                                    <input type="hidden" style="margin-top: 8px; margin-bottom: 8px" class="cmt_idd_id form-control my-2" value="${cmt_idd}">
                                    <textarea style="margin-top: 8px; margin-bottom: 8px" class="reply_msgg form-control my-2">${commentMessage}</textarea>
                                    <div class="text-end">
                                        <button class="btn btn-sm btn-primary reply_add_btn_save_sub">Save</button>
                                        <button class="btn btn-sm btn-danger reply_cancel_btn_edit_sub">Cancel</button>
                                    </div>
                                `);

                            }
                        },
                        error: function (xhr, status, error) {
                            console.log('Error:', error);
                        }
                    });
                });
            });

            //cancel button for sub replies
            $(document).on('click', '.reply_cancel_btn_edit_sub', function(e){
                e.preventDefault();

                $('.sub_reply_section').html("");

            });

            //update comment
            $(document).on('click', '.reply_add_btn_save_sub', function (e) {
                e.preventDefault();

                var thisClicked = $(this);
                var cmt_idd1 = thisClicked.closest('.sub_reply_box').find('.cmt_idd_id').val(); // Corrected class selector
                var reply = thisClicked.closest('.sub_reply_box').find('.reply_msgg').val(); // Corrected class selector

                var data = {
                    'cmt_idd1': cmt_idd1,
                    'reply_msg': reply,
                    'update_subreplies': true
                }

                $.ajax({
                    type: "POST",
                    url: "code.php",
                    data: data,
                    success: function (response) {
                        $('.reply_section').html("");
                        swal("Success!", 'Comment Updated', "success");
                    },
                    error: function () {
                        // If there's an error in the AJAX request
                        swal("Error!", "An error occurred while processing the request.", "error");
                    }
                });
            });

        });
    </script>

    <script>
        // Function to handle the "Delete" button click
        $('.comment-container').on('click', '.delete_btn_comment', function() {
            var commentId = $(this).val();

            // Show SweetAlert confirmation
            swal({
                title: 'Are you sure?',
                text: 'You are about to delete this comment.',
                icon: 'warning',
                buttons: ['Cancel', 'Delete'],
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    // User confirmed the deletion, make an AJAX request to the server to delete the comment
                    $.ajax({
                        url: 'delete_comment.php',
                        method: 'POST',
                        data: { commentId: commentId },
                        success: function(response) {
                            // Handle the response from the server (if needed)
                            // For example, you can display a success message using SweetAlert.
                            swal('Deleted!', 'The comment has been deleted successfully.', 'success');

                            // Reload the entire page after a short delay (optional, for visual feedback)
                            setTimeout(function() {
                                location.reload();
                            }, 1500);
                        },
                        error: function(xhr, status, error) {
                            // Handle errors if any
                            console.error(error);
                        }
                    });

                    // Remove the comment box from the page immediately (optional, for visual feedback)
                    $(this).closest('.reply_box').remove();
                } else {
                    // User clicked "Cancel," do nothing or handle any additional logic here.
                }
            });
        });
    </script>

    <script>
        // Function to handle the "Delete" button click for sub-replies
        $('.comment-container').on('click', '.delete_btn', function() {
            var commentId = $(this).val();

            // Show SweetAlert confirmation
            swal({
                title: 'Are you sure?',
                text: 'You are about to delete this comment.',
                icon: 'warning',
                buttons: ['Cancel', 'Delete'],
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    // User confirmed the deletion, make an AJAX request to the server to delete the comment
                    $.ajax({
                        url: 'delete_sub_reply.php', // Replace with the PHP script to delete sub-replies
                        method: 'POST',
                        data: { commentId: commentId },
                        success: function(response) {
                            // Handle the response from the server (if needed)
                            // For example, you can display a success message using SweetAlert.
                            swal('Deleted!', 'The sub-reply has been deleted successfully.', 'success');

                            // Reload the entire page after a short delay (optional, for visual feedback)
                            setTimeout(function() {
                                location.reload();
                            }, 1500);
                        },
                        error: function(xhr, status, error) {
                            // Handle errors if any
                            console.error(error);
                        }
                    });
                } else {
                    // User clicked "Cancel," do nothing or handle any additional logic here.
                }
            });
        });
    </script>

     


        

</body>

</html>