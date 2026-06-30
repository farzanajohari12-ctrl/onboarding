<!doctype html>
<html class="no-js" lang="en">

<?php include 'includes/header.php' ?>

<body class="materialdesign">


    <?php include 'includes/sidebar.php' ?>
    <?php include 'includes/topbar.php' ?>
    <?php include '../database/define.php' ?>
    <?php include 'includes/mobile-menu.php' ?>

    <!-- CSS datatable -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css" />

    <style>
        /* Default CSS for non-mobile devices */
        .element {
        /* Your regular styles here */
        }

        /* Media query for screens with a maximum width of, for example, 768px (typical mobile width) */
        @media (max-width: 768px) {
        .element {
            overflow: scroll;
            /* Additional styles for mobile devices here */
        }
        }

        @media (max-width: 1024px) {
            .element {
            overflow: scroll;
            /* Additional styles for mobile devices here */
        }
        }

    </style>
    

    <?php $idm = $_SESSION["idm"];?>
    
    
    <?php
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
        // Query to select SMTP email settings from the database
        $select_smtp_email = "SELECT * FROM tbl_email_setting WHERE email_id='1' AND statusemailset='1'";
        $sql1 = mysqli_query($link, $select_smtp_email);
        $row = mysqli_fetch_assoc($sql1);

        // Extracting SMTP email settings
        $smtp_server = $row['smtp_server'];
        $smtp_username = $row['smtp_username'];
        $smtp_password = $row['smtp_password'];
        $smtp_secure = $row['smtp_secure'];
        $port = $row['port'];
        
        ## ___________________save task___________________ ##
        if (isset($_POST['save-task'])) {
            $idm = $_POST['idm'];
            $date_task = $_POST['date_task'];
            $title_task = $link -> real_escape_string($_POST['title_task']);
            $task_name = $link -> real_escape_string($_POST['task_name']);
            $task_job_scope = $link -> real_escape_string($_POST['task_job_scope']);
            $due_date_task = $_POST['due_date_task'];
            $close_date_task = $_POST['close_date_task'];
            $task_status = $_POST['task_status'];
            $remarks_task = $link -> real_escape_string($_POST['remarks_task']);
            $currentDateTime = date('Y-m-d H:i:s');

            // Retrieve selected values from the 'From' select element
            // $from_as_2 = $_POST['from_as_2'];

            // Retrieve selected values from the 'Assigned To' select element (multiple values)
            // $assigned_to = $_POST['assigned_to'];

            // Convert the array of selected 'Assigned To' values to a comma-separated string
            // $assigned_to_str = implode(',', $assigned_to);

            $insert_query = "INSERT INTO tbl_task (date_task, idm_task, title_task, task_name, task_job_scope, due_date_task, close_date_task, task_status, remarks_task, from_as_task, assigned_to_task)
            VALUES ('$date_task', '$idm', '$title_task', '$task_name', '$task_job_scope', '$due_date_task', '$close_date_task', '$task_status', '$remarks_task', NULL, NULL)";

            if (mysqli_query($link, $insert_query)) {
                // Insertion successful
                 
                $_SESSION['status'] = "Saved successfully!";
                $_SESSION['status_code'] = "success";

                // Now, insert notifications for each user in both 'from_as_2' and 'assigned_to'

                $last_inserted_task_id = mysqli_insert_id($link); // Get the ID of the last inserted task

                // Prepare the insert query
                $insert_query_task_assigned = "INSERT INTO tbl_task_assigned (task_id_tbl, userid_task_created) VALUES (?, ?)";

                // Create a prepared statement
                $stmt = mysqli_prepare($link, $insert_query_task_assigned);

                if ($stmt) {
                    // Bind the parameters
                    mysqli_stmt_bind_param($stmt, "ii", $last_inserted_task_id, $idm);

                    // Execute the statement
                    if (mysqli_stmt_execute($stmt)) {
                        // Insertion into tbl_task_assigned successful
                        // Additional code here if needed
                    } else {
                        // Insertion into tbl_task_assigned failed
                        echo "Error: " . mysqli_stmt_error($stmt);
                    }

                    // Close the statement
                    mysqli_stmt_close($stmt);
                } else {
                    // Error in preparing the statement
                    echo "Error: " . mysqli_error($link);
                }


                // Insert a notification for the 'from_as_2' user
                // $insert_notification_from_as = "INSERT INTO tbl_notification (task_id, ntytitle, ntyemail, ntystatus, send_email_status, formatted_commented_on, message)
                //                                 VALUES ('$last_inserted_task_id', '21', '$from_as_2', '0', '1', '$currentDateTime', 'You have a new task from')";
                // mysqli_query($link, $insert_notification_from_as);

                // Insert notifications for each 'assigned_to' user
                // $assigned_to_users = explode(',', $assigned_to_str); // Split the string back into an array
                // foreach ($assigned_to_users as $assigned_user_id) {
                //     $insert_notification_assigned = "INSERT INTO tbl_notification (task_id, ntytitle, ntyemail, ntystatus, send_email_status, formatted_commented_on, message)
                //                                     VALUES ('$last_inserted_task_id', '21', '$assigned_user_id', '0', '1', '$currentDateTime', 'You have been assigned a new task')";
                //     mysqli_query($link, $insert_notification_assigned);
                // }

                // $insert_notification_query = "INSERT INTO tbl_notification (task_id, ntytitle, ntyemail, ntystatus, send_email_status, formatted_commented_on, message)
                //         VALUES ('$last_inserted_task_id', '21', '$idm', '0', '1', '$currentDateTime', 'new task created')";
                //     mysqli_query($link, $insert_notification_query);
        
                $sql = "SELECT * FROM tbl_user";
                $stmt = mysqli_prepare($link, $sql);
                
                if ($stmt) {
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                
                    while ($row = mysqli_fetch_array($result)) {
                        // Assuming $last_inserted_task_id, $idmuser, and $currentDateTime are defined elsewhere in your code.
                        $roleuser = $row["role"];
                        $idmuser = $row['idm'];
                
                        // Debugging line to check the value of $roleuser for each user
                        // echo "Role User: " . $roleuser;

                        if ($roleuser == "1" || $roleuser == "4" || $roleuser == "5") {
                            // Assuming you have valid values for $last_inserted_task_id and $currentDateTime.
                            $ntytitle = '21';
                            $ntystatus = '0';
                            $send_email_status = '1';
                            $message = 'new task created';
                    
                            $insert_notification_query = "INSERT INTO tbl_notification (task_id, ntytitle, ntyemail, ntystatus, send_email_status, formatted_commented_on, message)
                                VALUES (?, ?, ?, ?, ?, ?, ?)";
                            
                            $stmt = mysqli_prepare($link, $insert_notification_query);
                    
                            if ($stmt) {
                                mysqli_stmt_bind_param($stmt, "sssssss", $last_inserted_task_id, $ntytitle, $idmuser, $ntystatus, $send_email_status, $currentDateTime, $message);
                    
                                if (mysqli_stmt_execute($stmt)) {
                                    // Notification inserted successfully
                                    // echo "Notification inserted successfully.";
                                } else {
                                    // Handle the execution error
                                    echo "Error executing the INSERT query: " . mysqli_error($link);
                                }
                            } else {
                                // Handle the prepared statement error
                                echo "Error preparing the INSERT statement: " . mysqli_error($link);
                            }
                        } else {
                            // echo "Role does not match the criteria for notification.";
                        }

                    }
                } else {
                    // Handle the SQL error
                    echo "Error in SQL statement: " . mysqli_error($link);
                }
                
               
                
                //send email
                include_once ('../send_email/new-task.php');


            } else {
                // Insertion failed
                echo "Error: " . mysqli_error($link);
            }

             // Close the database connection
            // mysqli_close($link);
        
        }

        ## ___________________edit task___________________ ##
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["edit-task"])) {
            // Extract form data
            $task_id = $_POST["task_id"];
            $date_task = $_POST["date_task"];
            $title_task = $_POST["title_task"];
            $task_name = $_POST["task_name"];
            $task_job_scope = $_POST["task_job_scope"];
            $due_date_task = $_POST["due_date_task"];
            $close_date_task = $_POST["close_date_task"];
            $task_status = $_POST["task_status"];
            $from_as_2 = $_POST["from_as_2"];
            $assigned_to = implode(',', $_POST["assigned_to"]); // Convert array to comma-separated string
            $remarks_task = $_POST["remarks_task"];
            $currentDateTime = date('Y-m-d H:i:s');
        
            // Perform database update query
            $update_query = "UPDATE tbl_task SET
                date_task = '$date_task',
                title_task = '$title_task',
                task_name = '$task_name',
                task_job_scope = '$task_job_scope',
                due_date_task = '$due_date_task',
                close_date_task = '$close_date_task',
                task_status = '$task_status',
                from_as_task = '$from_as_2',
                assigned_to_task = '$assigned_to',
                remarks_task = '$remarks_task'
                WHERE task_id = '$task_id'";
        
            if (mysqli_query($link, $update_query)) {
                // Update successful, you can redirect the user or show a success message
                $_SESSION['status'] = "Task updated successfully!";
                $_SESSION['status_code'] = "success";

                // Now, insert notifications for each user in both 'from_as_2' and 'assigned_to'

                // Check if data already exists for the 'from_as_2' user
                $check_notification_query = "SELECT * FROM tbl_notification WHERE task_id = '$task_id' AND ntytitle = '19' AND ntyemail = '$from_as_2'";

                $result = mysqli_query($link, $check_notification_query);

                if (mysqli_num_rows($result) > 0) {
                    // Data already exists, update the existing record
                    $update_notification_query = "UPDATE tbl_notification SET message = 'You have a new task from - update' WHERE task_id = '$task_id' AND ntytitle = '19' AND ntyemail = '$from_as_2'";
                    mysqli_query($link, $update_notification_query);

                
                } else {

                    // Data already exists, delete the old record
                    $delete_notification_query = "DELETE FROM tbl_notification WHERE task_id = '$task_id' AND ntytitle = '19' AND send_email_status = '1'";
                    mysqli_query($link, $delete_notification_query);

                    // Data doesn't exist, insert a new record
                    $insert_notification_query = "INSERT INTO tbl_notification (task_id, ntytitle, ntyemail, ntystatus, send_email_status, formatted_commented_on, message)
                        VALUES ('$task_id', '19', '$from_as_2', '0', '1', '$currentDateTime', 'You have a new task from')";
                    mysqli_query($link, $insert_notification_query);

                    $delete_from_to = "DELETE FROM tbl_task_assigned WHERE task_id_tbl = '$task_id' AND title_task = '19'";
                    mysqli_query($link, $delete_from_to);

                    $insert_from_to = "INSERT INTO tbl_task_assigned (task_id_tbl, userid_task_created, title_task) VALUES ('$task_id', '$from_as_2', '19')";
                    if (mysqli_query($link, $insert_from_to)) {
                        // Query executed successfully.
                    } else {
                        // Query failed, handle the error.
                        echo "Error: " . mysqli_error($link);
                    }


                    
                }

            
                ##########################################################################################################
                //delete before insert new
                $delete_assigned_to = "DELETE FROM tbl_task_assigned WHERE task_id_tbl = '$task_id' AND title_task = '20'";
                    mysqli_query($link, $delete_assigned_to);

                // Insert notifications for each 'assigned_to' user
                $assigned_to_users = explode(',', $assigned_to); // Split the string back into an array

                foreach ($assigned_to_users as $assigned_user_id) {
                    $insert_notification_assigned = "INSERT IGNORE INTO tbl_notification (task_id, ntytitle, ntyemail, ntystatus, send_email_status, formatted_commented_on, message)
                                                    VALUES ('$task_id', '20', '$assigned_user_id', '0', '1', '$currentDateTime', 'You have been assigned a new task')";
                    mysqli_query($link, $insert_notification_assigned);

                    $insert_assigned = "INSERT IGNORE INTO tbl_task_assigned (task_id_tbl, userid_task_created, title_task)
                                                    VALUES ('$task_id', '$assigned_user_id', '20')";
                    mysqli_query($link, $insert_assigned);
                }

                //send email
                include_once ('../send_email/assigned-task.php');



            } else {
                // Update failed, handle the error
                echo "Error updating task: " . mysqli_error($link);
            }
        
            
        }
       
        
        
        

        ## ___________________delete task___________________ ##
        if(isset($_POST['delete_btn_set_task'])){
            $del_id = $_POST['delete_id_task'];

            // Construct the multi-table DELETE query
            $sql = "
            DELETE tbl_task, tbl_task_assigned
            FROM tbl_task
            LEFT JOIN tbl_task_assigned ON tbl_task.task_id = tbl_task_assigned.task_id_tbl
            WHERE tbl_task.task_id ='$del_id';";
            
            $res=mysqli_multi_query($link, $sql);
            header("location: my-task.php");

            
        }

         ## ___________________get data from_as/assigned to___________________ ##
        function getUsersAsList($idm_values, $link) {
            $user_list = '<ul>';
            
            foreach ($idm_values as $idm) {
                // Fetch user data based on $idm from the database
                $query = "SELECT staffid_user, firstname, lastname FROM tbl_user WHERE idm = '$idm'";
                $result = mysqli_query($link, $query);
                $user_data = mysqli_fetch_assoc($result);
        
                if ($user_data) {
                    // Format and add user data to the list
                    $user_list .= '<li>[' . $user_data['staffid_user'] . '] ' . $user_data['firstname'] . ' ' . $user_data['lastname'] . '</li>';
                }
            }
        
            $user_list .= '</ul>';
        
            return $user_list;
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
                                    <li><span class="bread-blod">Task</span>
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
                                    <li><span class="bread-blod">Task</span>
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
                                <h1><i class="fa big-icon fa-folder-open"></i> My Task</h1>
                                <div style="text-align: right;">
                                    <a href="#" type="button" title="create new task" class="btn btn-green font-button" data-toggle="modal" data-target="#newtask"><i class="fa fa-plus"></i> Add Task</a> 
                                </div>   
                            </div>
                        </div>
                        <div class="sparkline13-graph">
                            <div class="datatable-dashv1-list custom-datatable-overright element">

                                <div class="row">
                                    <div class="col-lg-12">
                                            <!-- Create the drop down filter -->
                                        <div class="category-filter">
                                            <select id="categoryFilter" class="form-control" style=" display: inline;
                                            width: 200px;
                                            margin-left: 25px;">
                                                <?php
                                                    $activity_status = "SELECT * FROM tbl_status";
                                                    $res_activity_status = mysqli_query($link, $activity_status); 
                                                ?>
                                                <option value="">Show All</option>
                                                <?php while($rowss = mysqli_fetch_array($res_activity_status)):;?>
                                                <option value="<?php echo $rowss['status_name'];?>"><?php echo $rowss['status_name']; ?></option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                        <br>

                                        <table id="filterTable" data-toggle="table" data-pagination="true" data-search="true"
                                            data-show-export="true" data-toolbar="#toolbar">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Received Date</th>
                                                    <th>Created By</th>
                                                    <th>Title</th>
                                                    <th>Task</th>
                                                    <th>Job Scope</th>
                                                    <th>Due Date</th>
                                                    <th>Close Date</th>
                                                    <th>From</th>
                                                    <th>Assigned To</th>
                                                    <th>Status</th>
                                                    <th>Remarks</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php

                                                $resultp = mysqli_query($link, "SELECT * FROM tbl_task_assigned JOIN tbl_task ON tbl_task_assigned.task_id_tbl=tbl_task.task_id WHERE userid_task_created='$idm'");
                                                
                                                $count = 0;

                                                if(mysqli_num_rows($resultp) > 0){

                                                while($rowu = mysqli_fetch_array($resultp)){
                                                    
                                                    $count++;
                                                    $useridd = $rowu['idm_task'];

                                                    $select ="SELECT * FROM tbl_user 
                                                    WHERE idm='$useridd'";
                                                    $sql = mysqli_query($link, $select);
                                                    $row = mysqli_fetch_assoc($sql);

                                                    $fullname = $row['firstname'] . ' ' . $row['lastname'];
                                                    
                                                    
                                                ?>
                                                <tr>
                                                    <td><?php echo $count; ?></td>
                                                    <td><?php echo $rowu['date_task']; ?></td>
                                                    <td><?php echo $fullname; ?></td>
                                                    <td><pre><?php echo $rowu['title_task']; ?></pre></td>
                                                    <td><pre><?php echo $rowu['task_name']; ?></pre></td>
                                                    <td><pre><?php echo $rowu['task_job_scope']; ?></pre></td>
                                                    <td><?php echo $rowu['due_date_task']; ?></td>
                                                    <td><?php echo $rowu['close_date_task']; ?></td>
                                                    <td><?php echo getUsersAsList(explode(',', $rowu['from_as_task']), $link); ?></td>
                                                    <td><?php echo getUsersAsList(explode(',', $rowu['assigned_to_task']), $link); ?></td>
                                                    <td>
                                                        <?php 
                                                            if($rowu['task_status'] == "1"){
                                                                echo '<p class="badge rounded-pill bg-in-progress"><a style="color: white;" href="#">In Progress</a></p>';
                                                            }else if($rowu['task_status'] == "3"){
                                                                echo '<p class="badge rounded-pill bg-completed"><a style="color: white;" href="#">Completed</a></p>';
                                                            }else if($rowu['task_status'] == "2"){
                                                                echo '<p class="badge rounded-pill bg-rejected"><a style="color: white;" href="#">No Started</a></p>';
                                                            }else if($rowu['task_status'] == "4"){
                                                                echo '<p class="badge rounded-pill bg-on-hold"><a style="color: white;" href="#">On Hold</a></p>';
                                                            }
                                                        ?>
                                                    </td>
                                                    <td><pre><?php echo $rowu['remarks_task']; ?></pre></td>
                                                    <td>
                                                        <button type="button" title="edit" class="btn btn-primary font-button" data-toggle="modal" data-target="#myModaltask<?php echo $rowu['task_id'] ?>"><i class="fa fa-edit"></i></button> 
                                                
                                                        <input type="hidden" class="delete_id_task_id" value="<?php echo $rowu['task_id']; ?>">
                                                        <a href="javascript:void(0)" title="delete" onClick="deletetask(<?php echo $rowu['task_id']; ?>)" type="button" class="btn btn-danger delete_btn_ajax_task"><i class="fa fa-trash" style="color: #fff !important"></i></a>

                                                    
                                                    </td>
                            
                                                
                                                    
                                                    
                                                    
                                                </tr>

                                                <!-- model popup edit user -->
                                                <!-- The Modal -->
                                                <div class="modal fade" id="myModaltask<?php echo $rowu['task_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <!-- Modal Header -->
                                                            <div class="modal-header">
                                                            <h4 class="modal-title">Edit Task</h4>
                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                            </div>
                                                            
                                                            <form method="post" action="">
                                                        
                                                                <!-- Modal body -->
                                                                <div class="modal-body">
                                                                    <input name="task_id" type="hidden" class="form-control" id="task_id" value="<?php echo $rowu['task_id']; ?>">

                                                                    <div class="row mb-3">
                                                                        <label for="username" class="col-sm-2 col-form-label">Received Date <span class="required">*</span></label>
                                                                        <div class="col-sm-10">
                                                                        <input type="date" name="date_task" id="date_task" class="form-control" value="<?php echo $rowu['date_task']; ?>" required/>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label for="username" class="col-sm-2 col-form-label">Title <span class="required">*</span></label>
                                                                        <div class="col-sm-10">
                                                                        <textarea required id="title_task" class="form-control" name="title_task" rows="3" cols="50"><?php echo $rowu['title_task'];?></textarea>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label for="username" class="col-sm-2 col-form-label">Task <span class="required">*</span></label>
                                                                        <div class="col-sm-10">
                                                                        <textarea required id="task_name" class="form-control" name="task_name" rows="3" cols="50"><?php echo $rowu['task_name'];?></textarea>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label for="username" class="col-sm-2 col-form-label">Job Scope</label>
                                                                        <div class="col-sm-10">
                                                                        <textarea id="task_job_scope" class="form-control" name="task_job_scope" rows="3" cols="50"><?php echo $rowu['task_job_scope'];?></textarea>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    <div class="row mb-3">
                                                                        <label for="username" class="col-sm-2 col-form-label">Due Date</label>
                                                                        <div class="col-sm-10">
                                                                        <input type="date" name="due_date_task" id="due_date_task" value="<?php echo $rowu['due_date_task']; ?>" class="form-control"/>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label for="username" class="col-sm-2 col-form-label">Close Date</label>
                                                                        <div class="col-sm-10">
                                                                        <input type="date" name="close_date_task" id="close_date_task" value="<?php echo $rowu['close_date_task']; ?>" class="form-control"/>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    <div class="row mb-3">
                                                                        <label for="username" class="col-sm-2 col-form-label">Status <span class="required">*</span></label>
                                                                        <div class="col-sm-10">
                                                                        <select name="task_status" id="task_status" class="form-control">
                                                                            <?php
                                                                            if($rowu['task_status'] == "1")
                                                                            {
                                                                                ?>
                                                                                <option value="<?php echo $rowu['task_status']; ?>">In Progress</option>
                                                                                <option value="2">No Started</option>
                                                                                <option value="4">On Hold</option>
                                                                                <option value="3">Completed</option>
                                                                                
                                                                                
                                                                                <?php
                                                                            }else if($rowu['task_status'] == "2"){
                                                                                ?>
                                                                                <option value="<?php echo $rowu['task_status']; ?>">No Started</option>
                                                                                <option value="1">In Progress</option>
                                                                                <option value="4">On Hold</option>
                                                                                <option value="3">Completed</option>
                                                                                
                                                                                <?php
                                                                            }else if($rowu['task_status'] == "3"){
                                                                                ?>
                                                                                <option value="<?php echo $rowu['task_status']; ?>">Completed</option>
                                                                                <option value="1">In Progress</option>
                                                                                <option value="2">No Started</option>
                                                                                <option value="4">On Hold</option>
                                                                                <?php
                                                                            }else if($rowu['task_status'] == "4"){
                                                                                ?>
                                                                                <option value="<?php echo $rowu['task_status']; ?>">On Hold</option>
                                                                                <option value="1">In Progress</option>
                                                                                <option value="2">No Started</option>
                                                                                <option value="3">Completed</option>
                                                                                <?php
                                                                            }else{
                                                                                ?>
                                                                                <option disabled selected>Choose One..</option>
                                                                                <option value="1">In Progress</option>
                                                                                <option value="2">No Started</option>
                                                                                <option value="4">On Hold</option>
                                                                                <option value="3">Completed</option>
                                                                                
                                                                                <?php
                                                                            }
                                                                            ?>

                                                            

                                                                        </select>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row mb-3">
                                                                        <label for="username" class="col-sm-2 col-form-label">From</label>
                                                                        <div class="col-sm-10">
                                                                        <select name="from_as_2" style="width: 100% !important;" id="from_as_2" class="form-control">
                                                                        <option selected value="0">Choose..</option>
                                                                        <?php
                                                                            
                                                                            $task_id = $rowu['task_id'];
                                                                            $tprojectcmxx ="SELECT * FROM tbl_task WHERE task_id ='$task_id'";
                                                                            $sqlprojectcmxx = mysqli_query($link, $tprojectcmxx);
                                                                            $rowprojectpmmxx = mysqli_fetch_assoc($sqlprojectcmxx);

                                                                            $querymmxx = "SELECT * FROM tbl_user WHERE idm != '0'";
                                                                            $resultmmxx = mysqli_query($link, $querymmxx);  
                                                                        ?>

                                                                        <?php foreach($resultmmxx as $rowsmxx):?>
                                                                            <option value="<?php echo $rowsmxx['idm']; ?>"<?php if($rowsmxx['idm'] == $rowprojectpmmxx['from_as_task']) echo 'selected="selected"'; ?>>
                                                                        [<?php echo $rowsmxx['staffid_user']; ?>] <?php echo $rowsmxx['firstname']; ?> <?php echo $rowsmxx['lastname']; ?></option>
                                                                        <?php endforeach;?>

                                                                        </select>
                                                                        </div>
                                                                    </div>
                                                                
                                                                    <div class="row mb-3">
                                                                        <label for="username" class="col-sm-2 col-form-label">Assigned To </label>
                                                                        <div class="col-sm-10">
                                                                                <?php
                                                                                   
                                                                                   $task_id = $rowu['task_id'];
                                                                                    // Fetch the comma-separated data from the database
                                                                                    $sql = "SELECT assigned_to_task FROM tbl_task WHERE task_id='$task_id'";
                                                                                    $result = mysqli_query($link, $sql);

                                                                                    if (!$result) {
                                                                                        die("Error: " . mysqli_error($link));
                                                                                    }

                                                                                    // Initialize an empty array to store the selected values
                                                                                    $selectedValues = [];

                                                                                    if (mysqli_num_rows($result) > 0) {
                                                                                        while ($row = mysqli_fetch_assoc($result)) {
                                                                                            // Split the comma-separated values and add them to the selectedValues array
                                                                                            $values = explode(',', $row['assigned_to_task']);
                                                                                            $selectedValues = array_merge($selectedValues, $values);
                                                                                        }
                                                                                    }

                                                                                    // Close the database connection
                                                                                    // mysqli_close($link);
                                                                                ?>

                                                                                <select multiple id="assigned_to" style="width: 100% !important;" name="assigned_to[]" class="js-example-basic-multiple form-control" style="width: 100% !important;">
                                                                                    <?php
                                                                                        $querypic = "SELECT * FROM tbl_user WHERE idm != '0'";
                                                                                        $resultpic = mysqli_query($link, $querypic);

                                                                                        if (mysqli_num_rows($resultpic) > 0) {
                                                                                            foreach ($resultpic as $rowhob) {
                                                                                                $selected = in_array($rowhob['idm'], $selectedValues) ? 'selected' : '';
                                                                                                ?>
                                                                                                <option value="<?php echo $rowhob['idm']; ?>" <?php echo $selected; ?>>
                                                                                                    [<?php echo $rowhob['staffid_user']; ?>] <?php echo $rowhob['firstname']; ?> <?php echo $rowhob['lastname']; ?>
                                                                                                </option>
                                                                                                <?php
                                                                                            }
                                                                                        } else {
                                                                                            echo "No Record Found";
                                                                                        }
                                                                                    ?>
                                                                                </select>
                                                                            </div>
                                                                    </div>

                                                                    <div class="row mb-3">
                                                                        <label for="username" class="col-sm-2 col-form-label">Remarks</label>
                                                                        <div class="col-sm-10">
                                                                        <textarea id="remarks_task" class="form-control" name="remarks_task" rows="3" cols="50"><?php echo $rowu['remarks_task'];?></textarea>
                                                                        </div>
                                                                    </div>
                                                                    

                                                                </div>
                    
                                                                
                                                                <!-- Modal footer -->
                                                                <div class="modal-footer">
                                                                <button type="submit" name="edit-task" class="btn btn-primary">Save Changes</button>
                                                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                                </div>

                                                            </form>

                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- end model popup --> 

                                                <?php
                                                    }
                                                }
                                        ?>
                                            </tbody>
                                        </table>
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

   
          

    

    <!-- model popup create new user -->
    <!-- The Modal -->
    <div class="modal fade" id="newtask" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
            <h4 class="modal-title">Create New Task</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <form action="" method="post">
        
                <!-- Modal body -->
                <div class="modal-body">
                    <input name="idm" type="hidden" class="form-control" id="idm" value="<?php echo $idm; ?>">

                    <div class="row mb-3">
                        <label for="username" class="col-sm-2 col-form-label">Received Date <span class="required">*</span></label>
                        <div class="col-sm-10">
                        <input type="date" name="date_task" id="date_task" class="form-control" required/>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="username" class="col-sm-2 col-form-label">Title <span class="required">*</span></label>
                        <div class="col-sm-10">
                        <textarea required id="title_task" class="form-control" name="title_task" rows="3" cols="50"></textarea>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="username" class="col-sm-2 col-form-label">Task <span class="required">*</span></label>
                        <div class="col-sm-10">
                        <textarea required id="task_name" class="form-control" name="task_name" rows="3" cols="50"></textarea>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="username" class="col-sm-2 col-form-label">Job Scope</label>
                        <div class="col-sm-10">
                        <textarea id="task_job_scope" class="form-control" name="task_job_scope" rows="3" cols="50"></textarea>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="username" class="col-sm-2 col-form-label">Due Date</label>
                        <div class="col-sm-10">
                        <input type="date" name="due_date_task" id="due_date_task" class="form-control"/>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="username" class="col-sm-2 col-form-label">Close Date</label>
                        <div class="col-sm-10">
                        <input type="date" name="close_date_task" id="close_date_task" class="form-control"/>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="username" class="col-sm-2 col-form-label">Status <span class="required">*</span></label>
                        <div class="col-sm-10">
                        <select name="task_status" style="width: 100% !important;" id="task_status" class="form-control" required>
                            <option disabled selected value="">Choose One..</option>
                            <option value="1">In Progress</option>
                            <option value="2">No Started</option>
                            <option value="4">On Hold</option>
                            <option value="3">Completed</option>
                            
                        </select>
                        </div>
                    </div>

                    <!-- <div class="row mb-3">
                        <label for="username" class="col-sm-2 col-form-label">From</label>
                        <div class="col-sm-10">
                        <?php
                            $user = "SELECT * FROM tbl_user WHERE idm != '0'";
                            $resultuser = mysqli_query($link, $user);
                        ?>
                        <select id="from_as_2" style="width: 100% !important;" name="from_as_2" class="form-select">
                        <option selected value="0">Choose...</option>
                        <?php while($row = mysqli_fetch_array($resultuser)):;?>
                        <option value="<?php echo $row['idm'];?>">[<?php echo $row['staffid_user']; ?>] <?php echo $row['firstname']; ?> <?php echo $row['lastname']; ?></option>
                        <?php endwhile; ?>
                        </select>
                        </div>
                    </div> -->

                    <!-- <div class="row mb-3">
                        <label for="username" class="col-sm-2 col-form-label">Assigned To </label>
                        <div class="col-sm-10">
                        <select multiple id="assigned_to" style="width: 100% !important;" name="assigned_to[]" class="js-example-basic-multiple form-select" style="width: 100% !important;">
                          
                            <?php
                                $userm = "SELECT * FROM tbl_user WHERE idm != '0'";
                                $resultuserm = mysqli_query($link, $userm);

                                if(mysqli_num_rows($resultuserm) > 0){
                                    foreach($resultuserm as $rowhob){
                                        
                                    ?>
                                    
                                    <option value="<?php echo $rowhob['idm']; ?>">[<?php echo $rowhob['staffid_user']; ?>] <?php echo $rowhob['firstname']; ?> <?php echo $rowhob['lastname']; ?></option>
                                    <?php
                                    
                                    }
                                }else{
                                echo "No Record Found";
                                }

                            ?>

                        
                        </select>
                        </div>
                    </div> -->
                
                    <div class="row mb-3">
                        <label for="username" class="col-sm-2 col-form-label">Remarks</label>
                        <div class="col-sm-10">
                        <textarea id="remarks_task" class="form-control" name="remarks_task" rows="3" cols="50"></textarea>
                        </div>
                    </div>
                    

                </div>
                    
                <!-- Modal footer -->
                <div class="modal-footer">
                
                    <button type="submit" name="save-task" class="btn btn-primary"><i
                                        class="fa fa-paper-plane"></i> Submit</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                </div>

            </form>

        </div>
    </div>
    </div>
    <!-- end model popup -->

           
   

    </div>
    </div>



    <!-- FOOTER -->

    <!-- jquery
		============================================ -->
        <script src="../js/vendor/jquery-1.11.3.min.js"></script>
    <!-- bootstrap JS
		============================================ -->
    <script src="../js/bootstrap.min.js"></script>
    <!-- meanmenu JS
		============================================ -->
    <script src="../js/jquery.meanmenu.js"></script>
    <!-- mCustomScrollbar JS
		============================================ -->
    <script src="../js/jquery.mCustomScrollbar.concat.min.js"></script>
    <!-- sticky JS
		============================================ -->
    <script src="../js/jquery.sticky.js"></script>
    <!-- scrollUp JS
		============================================ -->
    <script src="../js/jquery.scrollUp.min.js"></script>
    <!-- scrollUp JS
		============================================ -->
    <script src="../js/wow/wow.min.js"></script>
    <!-- counterup JS
		============================================ -->
    <script src="../js/counterup/jquery.counterup.min.js"></script>
    <script src="../js/counterup/waypoints.min.js"></script>
    <script src="../js/counterup/counterup-active.js"></script>
    <!-- jvectormap JS
		============================================ -->
    <script src="../js/jvectormap/jquery-jvectormap-2.0.2.min.js"></script>
    <script src="../js/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
    <script src="../js/jvectormap/jvectormap-active.js"></script>
    <!-- peity JS
		============================================ -->
    <script src="../js/peity/jquery.peity.min.js"></script>
    <script src="../js/peity/peity-active.js"></script>
    <!-- sparkline JS
		============================================ -->
    <script src="../js/sparkline/jquery.sparkline.min.js"></script>
    <script src="../js/sparkline/sparkline-active.js"></script>
    <!-- flot JS
		============================================ -->
    <script src="../js/flot/jquery.flot.js"></script>
    <script src="../js/flot/jquery.flot.tooltip.min.js"></script>
    <script src="../js/flot/jquery.flot.spline.js"></script>
    <script src="../js/flot/jquery.flot.resize.js"></script>
    <script src="../js/flot/jquery.flot.pie.js"></script>
    <script src="../js/flot/jquery.flot.symbol.js"></script>
    <script src="../js/flot/jquery.flot.time.js"></script>
    <script src="../js/flot/dashtwo-flot-active.js"></script>
  
    <!-- main JS
		============================================ -->
    <script src="../js/main.js"></script>

    <!-- sweet alert JS
		============================================ -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <!-- sweet alert JS Success Edit
        ============================================ -->
    <?php
    // Check if the 'status' session variable is set and not empty
    if(isset($_SESSION['status']) && $_SESSION['status'] !='')
    {
    ?>
    <script>
    // Display a SweetAlert (JavaScript library) popup
    swal({
    text: "<?php echo $_SESSION['status']; ?>", // Display the message from the session variable
    icon: "<?php echo $_SESSION['status_code']; ?>",  // Display the icon from the session variable
    button: "OK",

    });

    // Reload the page after a delay of 3000 milliseconds (3 seconds)
    window.setTimeout(function(){ 
        location.reload();
    } ,3000);
    </script>

    <?php 
    // Unset (remove) the 'status' session variable to clear the data after it's been used
    unset($_SESSION['status']);
    }
    ?>

    <!-- END FOOTER -->

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    <script>
        $(document).ready(function() {
            $('.js-example-basic-multiple').select2();
        });
    </script>

    <script>
        localStorage.clear();
    </script>

    <!-- search selected option -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

    <script>
    $(document).ready(function () {
    //change selectboxes to selectize mode to be searchable
    $("select").select2();
    });
    </script>

    <!-- delete acitivity status -->
    <script>

    function deletetask(task_id)
        {
        //e.preventDefault();
        var deleteid = task_id;
        console.log(deleteid);
        swal({
            title: "Are you sure to delete?",
            text: "Once deleted, you will not be able to recover this data!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    $.ajax({
                    type: "POST",
                    url: "my-task.php",
                    data: {
                    "delete_btn_set_task": 1,
                    "delete_id_task": deleteid,
                    },
                    success: function (response) {
                    swal("Data Deleted Successfully!", {
                        icon: "success",
                    }).then((result) => {
                        // location.reload();
                        window.location='my-task.php';
                    });
                    }
                    });
                
                }
        });
        }

    </script>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"
    integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>

     <!-- data table JS
    ============================================ -->
  <script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>

   <!-- filter by status -->

    <script>
        $("document").ready(function () {

        $("#filterTable").dataTable({
            "searching": true
        });

        //Get a reference to the new datatable
        var table = $('#filterTable').DataTable();

        //Take the category filter drop down and append it to the datatables_filter div. 
        //You can use this same idea to move the filter anywhere withing the datatable that you want.
        $("#filterTable_filter.dataTables_filter").append($("#categoryFilter"));
        
        //Get the column index for the Category column to be used in the method below ($.fn.dataTable.ext.search.push)
        //This tells datatables what column to filter on when a user selects a value from the dropdown.
        //It's important that the text used here (Category) is the same for used in the header of the column to filter
        var categoryIndex = 0;
        $("#filterTable th").each(function (i) {
            if ($($(this)).html() == "Status") {
            categoryIndex = i; return false;
            }
        });

        //Use the built in datatables API to filter the existing rows by the Category column
        $.fn.dataTable.ext.search.push(
            function (settings, data, dataIndex) {
            var selectedItem = $('#categoryFilter').val()
            console.log("selectedItem:", selectedItem);

            var category = data[categoryIndex];
            console.log("category:", category);

            if (selectedItem === "" || category.includes(selectedItem)) {
                return true;
            }
            return false;
            }
        );

        //Set the change event for the Category Filter dropdown to redraw the datatable each time
        //a user selects a new filter.
        $("#categoryFilter").change(function (e) {
            table.draw();
        });

        table.draw();
        });
    </script>
    



</body>

</html>