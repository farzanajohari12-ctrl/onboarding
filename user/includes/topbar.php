

<?php

    include_once '../database/db.php';
    include '../database/define.php';

    // Query the notifications where status is 0 (unread) and the notification email matches the user's ID
    $sql_nty = mysqli_query($link, "SELECT * FROM tbl_notification WHERE ntystatus='0' AND ntyemail='$idm'");
    $countnty = mysqli_num_rows($sql_nty);

    ##___________________ update status notification ___________________##
    // Check if there are parameters in the URL for updating notification status
    if(isset($_GET['projectid']) && isset($_GET['userid']) && isset($_GET['nid']) && isset($_GET['title'])){
        // Extract parameters from the URL
        $main_id = $_GET['projectid'];
        $idm = $_GET['userid'];
        $nid = $_GET['nid'];
        $title = $_GET['title'];

        // Update the status of the notification to '1' (read) based on specific conditions
        $sql_update = mysqli_query($link, "UPDATE tbl_notification SET ntystatus='1' WHERE ntypid='$main_id' AND ntyemail='$idm' AND ntytitle='$title'");
        
        
    }

?>       

        <!-- Header top area start-->
        <div class="content-inner-all">
            <div class="header-top-area">
                <div class="fixed-header-top">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-lg-1 col-md-6 col-sm-6 col-xs-12">
                                <button type="button" id="sidebarCollapse" class="btn bar-button-pro header-drl-controller-btn btn-info navbar-btn">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <div class="admin-logo logo-wrap-pro">
                                    <a href="#"><img src="img/logo/log.png" alt="" />
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-1 col-sm-1 col-xs-12">
                                <div class="header-top-menu tabl-d-n">
                                </div>
                            </div>

                            <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12">
                                <div class="header-right-info">
                                    <ul class="nav navbar-nav mai-top-nav header-right-menu">
                                       
                                        <li class="nav-item">
                                            <a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle">
                                                <span class="fa fa-user"></span>
                                                <span class="admin-name"><?php echo $firstname; ?></span>
                                                <span class="fa fa-caret-down"></span>
                                            </a>
                                            <ul role="menu" class="dropdown-header-top author-log dropdown-menu">
                                                <li><a href="profile.php"><span class="fa fa-user"></span> My Profile</a>
                                                </li>
                                                <li><a href="../logout.php"><span class="fa fa-sign-out"></span> Log Out</a>
                                                </li>
                                            </ul>
                                        </li>

                                        

                                    </ul>
                                    <ul class="nav navbar-nav mai-top-nav header-right-menu">
                                       
                                       <li class="nav-item">
                                           <a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle">
                                               <span class="fa fa-bell"> <span class="badge"><?php echo $countnty; ?></span></span>
                                           </a>
                                           <ul role="menu" class="dropdown-header-top author-log dropdown-menu">
                                                <h6 style="color: white !important; padding: 10px 10px 10px 10px"><center>You have <?php echo $countnty; ?> new notification</center></h6>
                                                <div class="dropdown-divider"></div>
                                                <?php
                                                    $sql_get1 = mysqli_query($link, "SELECT * FROM tbl_notification WHERE ntystatus='0' && ntyemail='$idm' ORDER BY ntyid DESC LIMIT 2");
                                                    if(mysqli_num_rows($sql_get1) > 0){
                                                    while($resss = mysqli_fetch_assoc($sql_get1)){
                                                        $ntyid = $resss['ntyid'];
                                                        $piddd = $resss['ntypid'];
                                                        $activityid = $resss['activityid'];
                                                        $signoff_form_id = $resss['signoff_form_id'];
                                                        $id_comment = $resss['id_tbl_comment'];
                                                        $id_tbl_comment_replies = $resss['id_tbl_comment_replies'];
                                                        $id_tbl_comment = $resss['id_tbl_comment'];
                                                        $task_iddd = $resss['task_id'];

                                                        ############################# Notification #############################
                                                        // Get the commented on time as a string (e.g., '2023-08-15 12:34:56')
                                                        $commentedOnTimeStringos = $resss['formatted_commented_on'];

                                                        // Convert the string to a DateTime object
                                                        $commentedOnTimeos = new DateTime($commentedOnTimeStringos);

                                                        // Get the current time as a DateTime object
                                                        $currentTimeos = new DateTime();

                                                        // Calculate the time difference in seconds
                                                        $timeDifferenceos = $currentTimeos->getTimestamp() - $commentedOnTimeos->getTimestamp();

                                                        // Format the display message
                                                        if ($timeDifferenceos < 60) {
                                                            $timeAgoos = $timeDifferenceos . ' seconds ago';
                                                        } elseif ($timeDifferenceos < 120) {
                                                            $timeAgoos = 'one minute ago';
                                                        } elseif ($timeDifferenceos < 3600) {
                                                            $timeAgoos = floor($timeDifferenceos / 60) . ' minutes ago';
                                                        } elseif ($timeDifferenceos < 7200) {
                                                            $timeAgoos = 'one hour ago';
                                                        } elseif ($timeDifferenceos < 86400) {
                                                            $timeAgoos = floor($timeDifferenceos / 3600) . ' hours ago';
                                                        } else {
                                                            $timeAgoos = $commentedOnTimeos->format('Y-m-d H:i:s'); // Fallback to the full date-time if the difference is too large
                                                        }

                                                        ############################# 1 #############################
                                                        $tproject = "SELECT * FROM tbl_project JOIN tbl_user ON tbl_project.userIdPJ=tbl_user.idm WHERE pId='$piddd'";
                                                        $sqlproject = mysqli_query($link, $tproject);

                                                        if (!$sqlproject) {
                                                            die("Database query error: " . mysqli_error($link));
                                                        }

                                                        $rowproject = mysqli_fetch_assoc($sqlproject);

                                                        $firstname = $rowproject['firstname'];
                                                        $lastname = $rowproject['lastname'];
                                                        $fullnamesss = $firstname . ' ' . $lastname;

                                                        $dateproject = $rowproject['date_project'];

                                                        ############################# task #############################
                                                        $ttask = "SELECT * FROM tbl_task WHERE task_id ='$task_iddd'";
                                                        $sqltask = mysqli_query($link, $ttask);
                                                        
                                                        if (!$sqltask) {
                                                            die("Database query error: " . mysqli_error($link));
                                                        }
                                                        
                                                        // Check if any rows were returned from the query
                                                        if (mysqli_num_rows($sqltask) > 0) {
                                                            // Task exists, so fetch its data
                                                            $rowtask = mysqli_fetch_assoc($sqltask);
                                                            $title_task = $rowtask['title_task'];
                                                        } else {
                                                            // Task does not exist
                                                            $title_task = "Task does not exist.";
                                                        }
                                                        
                                                        // Now $title_task contains either the task title or "Task does not exist."
                                                        
                                                      

                                                        ############################# Project Notification #############################
                                                        // Get the commented on time as a string (e.g., '2023-08-15 12:34:56')
                                                        $commentedOnTimeStringp = $rowproject['formatted_commented_on'];

                                                        // Convert the string to a DateTime object
                                                        $commentedOnTimep = new DateTime($commentedOnTimeStringp);

                                                        // Get the current time as a DateTime object
                                                        $currentTimep = new DateTime();

                                                        // Calculate the time difference in seconds
                                                        $timeDifferencep = $currentTimep->getTimestamp() - $commentedOnTimep->getTimestamp();

                                                        // Format the display message
                                                        if ($timeDifferencep < 60) {
                                                            $timeAgop = $timeDifferencep . ' seconds ago';
                                                        } elseif ($timeDifferencep < 120) {
                                                            $timeAgop = 'one minute ago';
                                                        } elseif ($timeDifferencep < 3600) {
                                                            $timeAgop = floor($timeDifferencep / 60) . ' minutes ago';
                                                        } elseif ($timeDifferencep < 7200) {
                                                            $timeAgop = 'one hour ago';
                                                        } elseif ($timeDifferencep < 86400) {
                                                            $timeAgop = floor($timeDifferencep / 3600) . ' hours ago';
                                                        } else {
                                                            $timeAgop = $commentedOnTimep->format('Y-m-d H:i:s'); // Fallback to the full date-time if the difference is too large
                                                        }

                                                        ############################# Rejected Notification #############################
                                                        // Get the commented on time as a string (e.g., '2023-08-15 12:34:56')
                                                        $commentedOnTimeStringr = $rowproject['formatted_commented_on_rejected'];

                                                        // Convert the string to a DateTime object
                                                        $commentedOnTimer = new DateTime($commentedOnTimeStringr);

                                                        // Get the current time as a DateTime object
                                                        $currentTimer = new DateTime();

                                                        // Calculate the time difference in seconds
                                                        $timeDifferencer = $currentTimer->getTimestamp() - $commentedOnTimer->getTimestamp();

                                                        // Format the display message
                                                        if ($timeDifferencer < 60) {
                                                            $timeAgor = $timeDifferencer . ' seconds ago';
                                                        } elseif ($timeDifferencer < 120) {
                                                            $timeAgor = 'one minute ago';
                                                        } elseif ($timeDifferencer < 3600) {
                                                            $timeAgor = floor($timeDifferencer / 60) . ' minutes ago';
                                                        } elseif ($timeDifferencer < 7200) {
                                                            $timeAgor = 'one hour ago';
                                                        } elseif ($timeDifferencer < 86400) {
                                                            $timeAgor = floor($timeDifferencer / 3600) . ' hours ago';
                                                        } else {
                                                            $timeAgor = $commentedOnTimer->format('Y-m-d H:i:s'); // Fallback to the full date-time if the difference is too large
                                                        }

                                                        ############################# Resubmit Notification #############################
                                                        // Get the commented on time as a string (e.g., '2023-08-15 12:34:56')
                                                        $commentedOnTimeStringrs = $rowproject['formatted_commented_on_resubmit'];

                                                        // Convert the string to a DateTime object
                                                        $commentedOnTimers = new DateTime($commentedOnTimeStringrs);

                                                        // Get the current time as a DateTime object
                                                        $currentTimers = new DateTime();

                                                        // Calculate the time difference in seconds
                                                        $timeDifferencers = $currentTimers->getTimestamp() - $commentedOnTimers->getTimestamp();

                                                        // Format the display message
                                                        if ($timeDifferencers < 60) {
                                                            $timeAgors = $timeDifferencers . ' seconds ago';
                                                        } elseif ($timeDifferencers < 120) {
                                                            $timeAgors = 'one minute ago';
                                                        } elseif ($timeDifferencers < 3600) {
                                                            $timeAgors = floor($timeDifferencers / 60) . ' minutes ago';
                                                        } elseif ($timeDifferencers < 7200) {
                                                            $timeAgors = 'one hour ago';
                                                        } elseif ($timeDifferencers < 86400) {
                                                            $timeAgors = floor($timeDifferencers / 3600) . ' hours ago';
                                                        } else {
                                                            $timeAgors = $commentedOnTimers->format('Y-m-d H:i:s'); // Fallback to the full date-time if the difference is too large
                                                        }

                                                        ############################# Approval Notification #############################
                                                        $tapp ="SELECT * FROM tbl_approval JOIN tbl_project ON tbl_approval.pIdP=tbl_project.pId WHERE pId='$piddd'";
                                                        $sqlapp = mysqli_query($link, $tapp);
                                                        $rowapps = mysqli_fetch_assoc($sqlapp);

                                                        ######### Approval 1
                                                        // Get the commented on time as a string (e.g., '2023-08-15 12:34:56')
                                                        $commentedOnTimeStringapp1 = $rowapps['formatted_commented_on_app1'];

                                                        // Convert the string to a DateTime object
                                                        $commentedOnTimeapp1 = new DateTime($commentedOnTimeStringapp1);

                                                        // Get the current time as a DateTime object
                                                        $currentTimeapp1 = new DateTime();

                                                        // Calculate the time difference in seconds
                                                        $timeDifferenceapp1 = $currentTimeapp1->getTimestamp() - $commentedOnTimeapp1->getTimestamp();

                                                        // Format the display message
                                                        if ($timeDifferenceapp1 < 60) {
                                                            $timeAgoapp1 = $timeDifferenceapp1 . ' seconds ago';
                                                        } elseif ($timeDifferenceapp1 < 120) {
                                                            $timeAgoapp1 = 'one minute ago';
                                                        } elseif ($timeDifferenceapp1 < 3600) {
                                                            $timeAgoapp1 = floor($timeDifferenceapp1 / 60) . ' minutes ago';
                                                        } elseif ($timeDifferenceapp1 < 7200) {
                                                            $timeAgoapp1 = 'one hour ago';
                                                        } elseif ($timeDifferenceapp1 < 86400) {
                                                            $timeAgoapp1 = floor($timeDifferenceapp1 / 3600) . ' hours ago';
                                                        } else {
                                                            $timeAgoapp1 = $commentedOnTimeapp1->format('Y-m-d H:i:s'); // Fallback to the full date-time if the difference is too large
                                                        }
 
                                                        ######### Acknowledge
                                                        // Get the commented on time as a string (e.g., '2023-08-15 12:34:56')
                                                        $commentedOnTimeStringack = $rowapps['formatted_commented_on_ack'];

                                                        // Convert the string to a DateTime object
                                                        $commentedOnTimeack = new DateTime($commentedOnTimeStringack);

                                                        // Get the current time as a DateTime object
                                                        $currentTimeack = new DateTime();

                                                        // Calculate the time difference in seconds
                                                        $timeDifferenceack = $currentTimeack->getTimestamp() - $commentedOnTimeack->getTimestamp();

                                                        // Format the display message
                                                        if ($timeDifferenceack < 60) {
                                                            $timeAgoack = $timeDifferenceack . ' seconds ago';
                                                        } elseif ($timeDifferenceack < 120) {
                                                            $timeAgoack = 'one minute ago';
                                                        } elseif ($timeDifferenceack < 3600) {
                                                            $timeAgoack = floor($timeDifferenceack / 60) . ' minutes ago';
                                                        } elseif ($timeDifferenceack < 7200) {
                                                            $timeAgoack = 'one hour ago';
                                                        } elseif ($timeDifferenceack < 86400) {
                                                            $timeAgoack = floor($timeDifferenceack / 3600) . ' hours ago';
                                                        } else {
                                                            $timeAgoack = $commentedOnTimeack->format('Y-m-d H:i:s'); // Fallback to the full date-time if the difference is too large
                                                        }

                                                        ######### Approval 2
                                                        // Get the commented on time as a string (e.g., '2023-08-15 12:34:56')
                                                        $commentedOnTimeStringapp2 = $rowapps['formatted_commented_on_app2'];

                                                        // Convert the string to a DateTime object
                                                        $commentedOnTimeapp2 = new DateTime($commentedOnTimeStringapp2);

                                                        // Get the current time as a DateTime object
                                                        $currentTimeapp2 = new DateTime();

                                                        // Calculate the time difference in seconds
                                                        $timeDifferenceapp2 = $currentTimeapp2->getTimestamp() - $commentedOnTimeapp2->getTimestamp();

                                                        // Format the display message
                                                        if ($timeDifferenceapp2 < 60) {
                                                            $timeAgoapp2 = $timeDifferenceapp2 . ' seconds ago';
                                                        } elseif ($timeDifferenceapp2 < 120) {
                                                            $timeAgoapp2 = 'one minute ago';
                                                        } elseif ($timeDifferenceapp2 < 3600) {
                                                            $timeAgoapp2 = floor($timeDifferenceapp2 / 60) . ' minutes ago';
                                                        } elseif ($timeDifferenceapp2 < 7200) {
                                                            $timeAgoapp2 = 'one hour ago';
                                                        } elseif ($timeDifferenceapp2 < 86400) {
                                                            $timeAgoapp2 = floor($timeDifferenceapp2 / 3600) . ' hours ago';
                                                        } else {
                                                            $timeAgoapp2 = $commentedOnTimeapp2->format('Y-m-d H:i:s'); // Fallback to the full date-time if the difference is too large
                                                        }

                                                        ############################# 2 #############################
                                                        $tactivity ="SELECT * FROM tbl_activity_status_2 WHERE idas_2='$activityid'";
                                                        $sqlactivity = mysqli_query($link, $tactivity);
                                                        $rowactivity = mysqli_fetch_assoc($sqlactivity);

                                                        $tsignoff ="SELECT * FROM tbl_form_file WHERE idff='$signoff_form_id'";
                                                        $sqlsignoff = mysqli_query($link, $tsignoff);
                                                        $rowsignoffform = mysqli_fetch_assoc($sqlsignoff);

                                                        $tcomment ="SELECT * FROM tbl_comments JOIN tbl_user ON tbl_comments.user_id_comment=tbl_user.idm WHERE id_comment='$id_comment'";
                                                        $sqlcomment = mysqli_query($link, $tcomment);
                                                        $rowcomment = mysqli_fetch_assoc($sqlcomment);

                                                        $firstname_comment = $rowcomment['firstname'];
                                                        $lastname_comment = $rowcomment['lastname'];
                                                        $fullnamesss_comment = $firstname_comment . ' ' . $lastname_comment;

                                                        ############################# New Project Notification #############################
                                                        // Get the commented on time as a string (e.g., '2023-08-15 12:34:56')
                                                        $commentedOnTimeString = $rowcomment['formatted_commented_on'];

                                                        // Convert the string to a DateTime object
                                                        $commentedOnTime = new DateTime($commentedOnTimeString);

                                                        // Get the current time as a DateTime object
                                                        $currentTime = new DateTime();

                                                        // Calculate the time difference in seconds
                                                        $timeDifference = $currentTime->getTimestamp() - $commentedOnTime->getTimestamp();

                                                        // Format the display message
                                                        if ($timeDifference < 60) {
                                                            $timeAgo = $timeDifference . ' seconds ago';
                                                        } elseif ($timeDifference < 120) {
                                                            $timeAgo = 'one minute ago';
                                                        } elseif ($timeDifference < 3600) {
                                                            $timeAgo = floor($timeDifference / 60) . ' minutes ago';
                                                        } elseif ($timeDifference < 7200) {
                                                            $timeAgo = 'one hour ago';
                                                        } elseif ($timeDifference < 86400) {
                                                            $timeAgo = floor($timeDifference / 3600) . ' hours ago';
                                                        } else {
                                                            $timeAgo = $commentedOnTime->format('Y-m-d H:i:s'); // Fallback to the full date-time if the difference is too large
                                                        }


                                                        ############################# Replies Notification #############################
                                                        $tcomment_replies ="SELECT * FROM tbl_comments_replies JOIN tbl_user ON  tbl_comments_replies.user_id_comment_reply=tbl_user.idm WHERE id='$id_tbl_comment_replies'";
                                                        $sqlcomment_replies = mysqli_query($link, $tcomment_replies);
                                                        $rowcomment_replies = mysqli_fetch_assoc($sqlcomment_replies);

                                                        $firstname_replies = $rowcomment_replies['firstname'];
                                                        $lastname_replies = $rowcomment_replies['lastname'];
                                                        $fullnamesss_replies = $firstname_replies . ' ' . $lastname_replies;

                                                        // Get the commented on time as a string (e.g., '2023-08-15 12:34:56')
                                                        $commentedOnTimeString1 = $rowcomment_replies['formatted_commented_on'];

                                                        // Convert the string to a DateTime object
                                                        $commentedOnTime1 = new DateTime($commentedOnTimeString1);

                                                        // Get the current time as a DateTime object
                                                        $currentTime = new DateTime();

                                                        // Calculate the time difference in seconds
                                                        $timeDifference1 = $currentTime->getTimestamp() - $commentedOnTime1->getTimestamp();

                                                        // Format the display message
                                                        if ($timeDifference1 < 60) {
                                                            $timeAgo1 = $timeDifference1 . ' seconds ago';
                                                        } elseif ($timeDifference1 < 120) {
                                                            $timeAgo1 = 'one minute ago';
                                                        } elseif ($timeDifference1 < 3600) {
                                                            $timeAgo1 = floor($timeDifference1 / 60) . ' minutes ago';
                                                        } elseif ($timeDifference1 < 7200) {
                                                            $timeAgo1 = 'one hour ago';
                                                        } elseif ($timeDifference1 < 86400) {
                                                            $timeAgo1 = floor($timeDifference1 / 3600) . ' hours ago';
                                                        } else {
                                                            $timeAgo1 = $commentedOnTime1->format('Y-m-d H:i:s'); // Fallback to the full date-time if the difference is too large
                                                        }

                                                        ############################# Comment Notification #############################
                                                        $tcomment_replies3 ="SELECT * FROM tbl_comments JOIN tbl_comments_replies ON  tbl_comments.id_comment=tbl_comments_replies.comment_id JOIN tbl_activity_status_2 ON tbl_comments.projectid_comment=tbl_activity_status_2.idas_2 WHERE id_comment='$id_tbl_comment'";
                                                        $sqlcomment_replies3 = mysqli_query($link, $tcomment_replies3);
                                                        $rowcomment_replies3 = mysqli_fetch_assoc($sqlcomment_replies3);

                                                        $activtiyname = $rowcomment_replies3['comment_activity_2'];
                                                        $activityid1 = $rowcomment_replies3['idas_2'];

                                                    
                                                        if($resss['ntytitle'] == "1"){
                                                            ############################# New Project Notification #############################
                                                            echo '<li><a class="dropdown-item" style="color: white !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><div class="wrap"><i class="fa fa-file"></i> New Project<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Created By</b>: '.$fullnamesss.'<br><b>Date Created </b>: '.$dateproject.'<br><br><p style="font-size: 12px;">'.$timeAgop.'</p></p></p></a></li>';
                                                            echo '<div class="dropdown-divider"></div>';

                                                        }else if($resss['ntytitle'] == "8"){
                                                            ############################# Approval 1 Notification #############################
                                                            echo '<li><a class="dropdown-item" style="color: white !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><div class="wrap"><i class="fa fa-check"></i> Approved Project<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Approved</b>: '.$rowapps['app1_name'].'<br><br><p style="font-size: 12px;">'.$timeAgoapp1.'</p></p></p></a></li>';
                                                            echo '<div class="dropdown-divider"></div>';

                                                        }else if($resss['ntytitle'] == "2"){
                                                            ############################# Approval 2 Notification #############################
                                                            echo '<li><a class="dropdown-item" style="color: white !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><div class="wrap"><i class="fa fa-check"></i> Approved Project<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Approved</b>: '.$rowapps['app2_name'].'<br><br><p style="font-size: 12px;">'.$timeAgoapp2.'</p></p></p></a></li>';
                                                            echo '<div class="dropdown-divider"></div>';

                                                        }else if($resss['ntytitle'] == "3"){
                                                            ############################# Acknowledge Notification #############################
                                                            echo '<li><a class="dropdown-item" style="color: white !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><div class="wrap"><i class="fa fa-thumbs-up"></i> Acknowledged Project<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Acknowledged</b>: '.$rowapps['ack_name'].'<br><br><p style="font-size: 12px;">'.$timeAgoack.'</p></p></p></a></li>';
                                                            echo '<div class="dropdown-divider"></div>';

                                                        }else if($resss['ntytitle'] == "0"){
                                                            ############################# Rejected Notification #############################
                                                            echo '<li><a class="dropdown-item" style="color: white !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><div class="wrap"><i class="fa fa-times"></i> Rejected Project<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><br><p style="font-size: 12px;">'.$timeAgor.'</p></p></p></a></li>';
                                                            echo '<div class="dropdown-divider"></div>';

                                                        }else if($resss['ntytitle'] == "4"){
                                                            ############################# In Progress Notification #############################
                                                            echo '<li><a class="dropdown-item" style="color: white !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><div class="wrap"><i class="fa fa-spinner"></i> Project In Progress<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Created By</b>: '.$fullnamesss.'<br><br><p style="font-size: 12px;">'.$timeAgoos.'</p></p></p></a></li>';
                                                            echo '<div class="dropdown-divider"></div>';

                                                        }else if($resss['ntytitle'] == "5"){
                                                            ############################# Completed Notification #############################
                                                            echo '<li><a class="dropdown-item" style="color: white !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><div class="wrap"><i class="fa fa-check-circle-o"></i> Completed Project<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Created By</b>: '.$fullnamesss.'<br><br><p style="font-size: 12px;">'.$timeAgoos.'</p></p></p></a></li>';
                                                            echo '<div class="dropdown-divider"></div>';

                                                        }else if($resss['ntytitle'] == "7"){
                                                            ############################# On Hold Notification #############################
                                                            echo '<li><a class="dropdown-item" style="color: white !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><div class="wrap"><i class="fa fa-hand-paper-o"></i> Project On Hold<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Created By</b>: '.$fullnamesss.'<br><br><p style="font-size: 12px;">'.$timeAgoos.'</p></p></p></a></li>';
                                                            echo '<div class="dropdown-divider"></div>';

                                                        }else if($resss['ntytitle'] == "6"){
                                                            ############################# Invoiced Notification #############################
                                                            echo '<li><a class="dropdown-item" style="color: white !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><div class="wrap"><i class="fa fa-list"></i> Invoiced<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Created By</b>: '.$fullnamesss.'<br><br><p style="font-size: 12px;">'.$timeAgoos.'</p></p></p></a></li>';
                                                            echo '<div class="dropdown-divider"></div>';
                                                            
                                                        }else if($resss['ntytitle'] == "9"){
                                                            ############################# Resubmit Notification #############################
                                                            echo '<li><a class="dropdown-item" style="color: white !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><div class="wrap"><i class="fa fa-refresh"></i> Resubmit<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Created By</b>: '.$fullnamesss.'<br><br><p style="font-size: 12px;">'.$timeAgors.'</p></p></p></a></li>';
                                                            echo '<div class="dropdown-divider"></div>';
                                                            
                                                        }else if($resss['ntytitle'] == "13"){
                                                            ############################# Assigned Activity to User Notification #############################
                                                            echo '<li><a class="dropdown-item" style="color: white !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><div class="wrap"><i class="fa fa-tasks"></i> Assigned Activity <br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Activity Name:</b> '.$rowactivity['comment_activity_2'].'<br><b>Date Received </b>: '.$rowactivity['date_activity_2'].'<br><br><p style="font-size: 12px;">'.$timeAgoos.'</p></p></p></a></li>';
                                                            echo '<div class="dropdown-divider"></div>';
                                                            
                                                        }else if($resss['ntytitle'] == "14"){
                                                            ############################# Assigned Project to User Notification #############################
                                                            echo '<li><a class="dropdown-item" style="color: white !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><div class="wrap"><i class="fa fa-file"></i> Assigned Project<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Created By</b>: '.$fullnamesss.'<br><b>Date Created </b>: '.$rowproject['date_project'].'<br><br><p style="font-size: 12px;">'.$timeAgoos.'</p></p></p></a></li>';
                                                            echo '<div class="dropdown-divider"></div>';
                                                            
                                                        }else if($resss['ntytitle'] == "15"){
                                                            ############################# Sign Off Form Notification #############################
                                                            echo '<li><a class="dropdown-item" style="color: white !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><div class="wrap"><i class="fa fa-list-ol"></i> Signoff Form<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>File Name</b>: '.$rowsignoffform['form_file'].'<br><b>Form Type </b>: '.$rowsignoffform['form_type'].'<br><br><p style="font-size: 12px;">'.$timeAgoos.'</p></p></p></a></li>';
                                                            echo '<div class="dropdown-divider"></div>';
                                                            
                                                        }else if($resss['ntytitle'] == "17"){
                                                            ############################# Comment Notification #############################
                                                            echo '<li><a class="dropdown-item" style="color: white !important; font-size: 13px; " href="notification-comment-replies.php?ntyid='.$ntyid.'&activtiyid='.$activityid.'"><div class="wrap"><i class="fa fa-comment"></i> New Comment<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Activtiy Name</b>: '.$rowactivity['comment_activity_2'].'<br><br><b>'.$fullnamesss_comment.' added a comment </b> <br>'.$rowcomment['msg_comment'].'<br><br><p style="font-size: 12px;">'.$timeAgo.'</p></p></p></a></li>';
                                                            echo '<div class="dropdown-divider"></div>';

                                                        }else if($resss['ntytitle'] == "18"){
                                                            ############################# Replies Comment Notification #############################
                                                            echo '<li><a class="dropdown-item" style="color: white !important; font-size: 13px;" href="notification-comment-replies.php?ntyid='.$ntyid.'&activtiyid='.$activityid.'"><div class="wrap"><i class="fa fa-comment"></i> New Comment<br><b>Activity Name: </b>'.$activtiyname.'<p><br><b>'.$fullnamesss_replies.' replied</b><br> '.$rowcomment_replies['reply_msg'].'<br><br><p style="font-size: 12px;">'.$timeAgo1.'</p></p></a></li>';
                                                            echo '<div class="dropdown-divider"></div>';

                                                        }else if($resss['ntytitle'] == "88"){
                                                            ############################# Approval Without Services Notification #############################
                                                            echo '<li><a class="dropdown-item" style="color: white !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><div class="wrap"><i class="fa fa-check"></i> Approved Project<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Approved</b>: '.$rowapps['app1_name'].'<br><br><p style="font-size: 12px;">'.$timeAgoos.'</p></p></p></a></li>';
                                                            echo '<div class="dropdown-divider"></div>';
                                                            
                                                            
                                                        }else if($resss['ntytitle'] == "21"){
                                                            ############################# New task #############################
                                                            echo '<li><a class="dropdown-item" style="color: white !important; font-size: 13px; " href="notification_update.php?ntyid='.$resss['ntyid'].'"><div class="wrap"><i class="fa fa-check"></i> New Task<br><p style="font-size: 13px !important;"><b>'.$title_task.'</b><br><br><p style="font-size: 12px;">'.$timeAgoos.'</p></p></p></a></li>';
                                                            echo '<div class="dropdown-divider"></div>';
                                                            
                                                            
                                                            
                                                        }else if($resss['ntytitle'] == "20"){
                                                            ############################# assigned task #############################
                                                            echo '<li><a class="dropdown-item" style="color: white !important; font-size: 13px; " href="notification_update.php?ntyid='.$resss['ntyid'].'"><div class="wrap"><i class="fa fa-check"></i> Assigned Task<br><p style="font-size: 13px !important;"><b>'.$title_task.'</b><br><br><p style="font-size: 12px;">'.$timeAgoos.'</p></p></p></a></li>';
                                                            echo '<div class="dropdown-divider"></div>';
                                                            
                                                            
                                                        }else if($resss['ntytitle'] == "19"){
                                                            ############################# task from #############################
                                                            echo '<li><a class="dropdown-item" style="color: white !important; font-size: 13px; " href="notification_update.php?ntyid='.$resss['ntyid'].'"><div class="wrap"><i class="fa fa-check"></i> Assigned Task<br><p style="font-size: 13px !important;"><b>'.$title_task.'</b><br><br><p style="font-size: 12px;">'.$timeAgoos.'</p></p></p></a></li>';
                                                            echo '<div class="dropdown-divider"></div>';
                                                            
                                                            
                                                        }
                                                    }
                                                }
                                                ?>
                                                
                                               <a href="#" data-toggle="modal" data-target="#myModal"><h6 style="color: white !important; padding: 10px 10px 10px 10px"><center>View all</center></h6></a>
                                           </ul>    
                                       </li>
                                    </ul>
                                </div>
                            </div>

                            
                        </div>
                    </div>
                </div>
            </div>
            <!-- Header top area end-->
            
            <!-- view all notification -->
            <!-- model popup notification -->
            <!-- The Modal -->
            <div class="modal fade" id="myModal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <!-- Modal Header -->
                        <div class="modal-header">
                            <h6 class="modal-title"><b>You have <?php echo $countnty; ?> new notification</b>
                            <a href='notification-clear.php?idm=<?php echo $idm; ?>' type="button" style="float: right;
                            font-size: 14px;
                            font-weight: 500;
                            line-height: 1;
                            color: #000;
                            text-shadow: 0 1px 0 #fff;
                            filter: alpha(opacity=20);">Clear All</a></h6>

                            
                        </div>
                        <!-- Modal body -->
                        <div class="modal-body">
                            <!-- <input type="checkbox"> Select All<br><br> -->

                            <?php
                                $sql_get1 = mysqli_query($link, "SELECT * FROM tbl_notification WHERE ntystatus='0' && ntyemail='$idm' ORDER BY ntyid DESC");
                                if(mysqli_num_rows($sql_get1) > 0){
                                while($resss = mysqli_fetch_assoc($sql_get1)){
                                    $ntyid = $resss['ntyid'];
                                    $piddd = $resss['ntypid'];
                                    $activityid = $resss['activityid'];
                                    $signoff_form_id = $resss['signoff_form_id'];
                                    
                                    $id_comment = $resss['id_tbl_comment'];
                                    $id_tbl_comment_replies = $resss['id_tbl_comment_replies'];
                                    $id_tbl_comment = $resss['id_tbl_comment'];
                                    $task_iddd = $resss['task_id'];

                                    ############################# Notification #############################
                                    // Get the commented on time as a string (e.g., '2023-08-15 12:34:56')
                                    $commentedOnTimeStringos = $resss['formatted_commented_on'];

                                    // Convert the string to a DateTime object
                                    $commentedOnTimeos = new DateTime($commentedOnTimeStringos);

                                    // Get the current time as a DateTime object
                                    $currentTimeos = new DateTime();

                                    // Calculate the time difference in seconds
                                    $timeDifferenceos = $currentTimeos->getTimestamp() - $commentedOnTimeos->getTimestamp();

                                    // Format the display message
                                    if ($timeDifferenceos < 60) {
                                        $timeAgoos = $timeDifferenceos . ' seconds ago';
                                    } elseif ($timeDifferenceos < 120) {
                                        $timeAgoos = 'one minute ago';
                                    } elseif ($timeDifferenceos < 3600) {
                                        $timeAgoos = floor($timeDifferenceos / 60) . ' minutes ago';
                                    } elseif ($timeDifferenceos < 7200) {
                                        $timeAgoos = 'one hour ago';
                                    } elseif ($timeDifferenceos < 86400) {
                                        $timeAgoos = floor($timeDifferenceos / 3600) . ' hours ago';
                                    } else {
                                        $timeAgoos = $commentedOnTimeos->format('Y-m-d H:i:s'); // Fallback to the full date-time if the difference is too large
                                    }

                                     ############################# 1 #############################
                                    $tproject ="SELECT * FROM tbl_project JOIN tbl_user ON tbl_project.userIdPJ=tbl_user.idm WHERE pId='$piddd'";
                                    $sqlproject = mysqli_query($link, $tproject);
                                    $rowproject = mysqli_fetch_assoc($sqlproject);

                                    $firstname = $rowproject['firstname'];
                                    $lastname = $rowproject['lastname'];
                                    $fullnamesss = $firstname . ' ' . $lastname;

                                    $dateproject = $rowproject['date_project'];
                                    // $formatted_commented_on_project = $rowproject['formatted_commented_on'];

                                    ############################# task #############################
                                    $ttask = "SELECT * FROM tbl_task WHERE task_id ='$task_iddd'";
                                    $sqltask = mysqli_query($link, $ttask);
                                    
                                    if (!$sqltask) {
                                        die("Database query error: " . mysqli_error($link));
                                    }
                                    
                                    // Check if any rows were returned from the query
                                    if (mysqli_num_rows($sqltask) > 0) {
                                        // Task exists, so fetch its data
                                        $rowtask = mysqli_fetch_assoc($sqltask);
                                        $title_task = $rowtask['title_task'];
                                    } else {
                                        // Task does not exist
                                        $title_task = "Task does not exist.";
                                    }
                                    
                                    // Now $title_task contains either the task title or "Task does not exist."
                                    


                                    ############################# Project Notification #############################
                                    // Get the commented on time as a string (e.g., '2023-08-15 12:34:56')
                                    $commentedOnTimeStringp = $rowproject['formatted_commented_on'];

                                    // Convert the string to a DateTime object
                                    $commentedOnTimep = new DateTime($commentedOnTimeStringp);

                                    // Get the current time as a DateTime object
                                    $currentTimep = new DateTime();

                                    // Calculate the time difference in seconds
                                    $timeDifferencep = $currentTimep->getTimestamp() - $commentedOnTimep->getTimestamp();

                                    // Format the display message
                                    if ($timeDifferencep < 60) {
                                        $timeAgop = $timeDifferencep . ' seconds ago';
                                    } elseif ($timeDifferencep < 120) {
                                        $timeAgop = 'one minute ago';
                                    } elseif ($timeDifferencep < 3600) {
                                        $timeAgop = floor($timeDifferencep / 60) . ' minutes ago';
                                    } elseif ($timeDifferencep < 7200) {
                                        $timeAgop = 'one hour ago';
                                    } elseif ($timeDifferencep < 86400) {
                                        $timeAgop = floor($timeDifferencep / 3600) . ' hours ago';
                                    } else {
                                        $timeAgop = $commentedOnTimep->format('Y-m-d H:i:s'); // Fallback to the full date-time if the difference is too large
                                    }

                                    ############################# Rejected Notification #############################
                                    // Get the commented on time as a string (e.g., '2023-08-15 12:34:56')
                                    $commentedOnTimeStringr = $rowproject['formatted_commented_on_rejected'];

                                    // Convert the string to a DateTime object
                                    $commentedOnTimer = new DateTime($commentedOnTimeStringr);

                                    // Get the current time as a DateTime object
                                    $currentTimer = new DateTime();

                                    // Calculate the time difference in seconds
                                    $timeDifferencer = $currentTimer->getTimestamp() - $commentedOnTimer->getTimestamp();

                                    // Format the display message
                                    if ($timeDifferencer < 60) {
                                        $timeAgor = $timeDifferencer . ' seconds ago';
                                    } elseif ($timeDifferencer < 120) {
                                        $timeAgor = 'one minute ago';
                                    } elseif ($timeDifferencer < 3600) {
                                        $timeAgor = floor($timeDifferencer / 60) . ' minutes ago';
                                    } elseif ($timeDifferencer < 7200) {
                                        $timeAgor = 'one hour ago';
                                    } elseif ($timeDifferencer < 86400) {
                                        $timeAgor = floor($timeDifferencer / 3600) . ' hours ago';
                                    } else {
                                        $timeAgor = $commentedOnTimer->format('Y-m-d H:i:s'); // Fallback to the full date-time if the difference is too large
                                    }

                                    ############################# Resubmit Notification #############################
                                    // Get the commented on time as a string (e.g., '2023-08-15 12:34:56')
                                    $commentedOnTimeStringrs = $rowproject['formatted_commented_on_resubmit'];

                                    // Convert the string to a DateTime object
                                    $commentedOnTimers = new DateTime($commentedOnTimeStringrs);

                                    // Get the current time as a DateTime object
                                    $currentTimers = new DateTime();

                                    // Calculate the time difference in seconds
                                    $timeDifferencers = $currentTimers->getTimestamp() - $commentedOnTimers->getTimestamp();

                                    // Format the display message
                                    if ($timeDifferencers < 60) {
                                        $timeAgors = $timeDifferencers . ' seconds ago';
                                    } elseif ($timeDifferencers < 120) {
                                        $timeAgors = 'one minute ago';
                                    } elseif ($timeDifferencers < 3600) {
                                        $timeAgors = floor($timeDifferencers / 60) . ' minutes ago';
                                    } elseif ($timeDifferencers < 7200) {
                                        $timeAgors = 'one hour ago';
                                    } elseif ($timeDifferencers < 86400) {
                                        $timeAgors = floor($timeDifferencers / 3600) . ' hours ago';
                                    } else {
                                        $timeAgors = $commentedOnTimers->format('Y-m-d H:i:s'); // Fallback to the full date-time if the difference is too large
                                    }

                                    ############################# Approval Notification #############################
                                    $tapp ="SELECT * FROM tbl_approval JOIN tbl_project ON tbl_approval.pIdP=tbl_project.pId WHERE pId='$piddd'";
                                    $sqlapp = mysqli_query($link, $tapp);
                                    $rowapps = mysqli_fetch_assoc($sqlapp);

                                    ######### Approval 1
                                    // Get the commented on time as a string (e.g., '2023-08-15 12:34:56')
                                    $commentedOnTimeStringapp1 = $rowapps['formatted_commented_on_app1'];

                                    // Convert the string to a DateTime object
                                    $commentedOnTimeapp1 = new DateTime($commentedOnTimeStringapp1);

                                    // Get the current time as a DateTime object
                                    $currentTimeapp1 = new DateTime();

                                    // Calculate the time difference in seconds
                                    $timeDifferenceapp1 = $currentTimeapp1->getTimestamp() - $commentedOnTimeapp1->getTimestamp();

                                    // Format the display message
                                    if ($timeDifferenceapp1 < 60) {
                                        $timeAgoapp1 = $timeDifferenceapp1 . ' seconds ago';
                                    } elseif ($timeDifferenceapp1 < 120) {
                                        $timeAgoapp1 = 'one minute ago';
                                    } elseif ($timeDifferenceapp1 < 3600) {
                                        $timeAgoapp1 = floor($timeDifferenceapp1 / 60) . ' minutes ago';
                                    } elseif ($timeDifferenceapp1 < 7200) {
                                        $timeAgoapp1 = 'one hour ago';
                                    } elseif ($timeDifferenceapp1 < 86400) {
                                        $timeAgoapp1 = floor($timeDifferenceapp1 / 3600) . ' hours ago';
                                    } else {
                                        $timeAgoapp1 = $commentedOnTimeapp1->format('Y-m-d H:i:s'); // Fallback to the full date-time if the difference is too large
                                    }

                                    ######### Approval 2
                                    // Get the commented on time as a string (e.g., '2023-08-15 12:34:56')
                                    $commentedOnTimeStringapp2 = $rowapps['formatted_commented_on_app2'];

                                    // Convert the string to a DateTime object
                                    $commentedOnTimeapp2 = new DateTime($commentedOnTimeStringapp2);

                                    // Get the current time as a DateTime object
                                    $currentTimeapp2 = new DateTime();

                                    // Calculate the time difference in seconds
                                    $timeDifferenceapp2 = $currentTimeapp2->getTimestamp() - $commentedOnTimeapp2->getTimestamp();

                                    // Format the display message
                                    if ($timeDifferenceapp2 < 60) {
                                        $timeAgoapp2 = $timeDifferenceapp2 . ' seconds ago';
                                    } elseif ($timeDifferenceapp2 < 120) {
                                        $timeAgoapp2 = 'one minute ago';
                                    } elseif ($timeDifferenceapp2 < 3600) {
                                        $timeAgoapp2 = floor($timeDifferenceapp2 / 60) . ' minutes ago';
                                    } elseif ($timeDifferenceapp2 < 7200) {
                                        $timeAgoapp2 = 'one hour ago';
                                    } elseif ($timeDifferenceapp2 < 86400) {
                                        $timeAgoapp2 = floor($timeDifferenceapp2 / 3600) . ' hours ago';
                                    } else {
                                        $timeAgoapp2 = $commentedOnTimeapp2->format('Y-m-d H:i:s'); // Fallback to the full date-time if the difference is too large
                                    }

                                    ######### Acknowledge
                                    // Get the commented on time as a string (e.g., '2023-08-15 12:34:56')
                                    $commentedOnTimeStringack = $rowapps['formatted_commented_on_ack'];

                                    // Convert the string to a DateTime object
                                    $commentedOnTimeack = new DateTime($commentedOnTimeStringack);

                                    // Get the current time as a DateTime object
                                    $currentTimeack = new DateTime();

                                    // Calculate the time difference in seconds
                                    $timeDifferenceack = $currentTimeack->getTimestamp() - $commentedOnTimeack->getTimestamp();

                                    // Format the display message
                                    if ($timeDifferenceack < 60) {
                                        $timeAgoack = $timeDifferenceack . ' seconds ago';
                                    } elseif ($timeDifferenceack < 120) {
                                        $timeAgoack = 'one minute ago';
                                    } elseif ($timeDifferenceack < 3600) {
                                        $timeAgoack = floor($timeDifferenceack / 60) . ' minutes ago';
                                    } elseif ($timeDifferenceack < 7200) {
                                        $timeAgoack = 'one hour ago';
                                    } elseif ($timeDifferenceack < 86400) {
                                        $timeAgoack = floor($timeDifferenceack / 3600) . ' hours ago';
                                    } else {
                                        $timeAgoack = $commentedOnTimeack->format('Y-m-d H:i:s'); // Fallback to the full date-time if the difference is too large
                                    }

                                    ############################# 2 #############################
                                    $tactivity ="SELECT * FROM tbl_activity_status_2 WHERE idas_2='$activityid'";
                                    $sqlactivity = mysqli_query($link, $tactivity);
                                    $rowactivity = mysqli_fetch_assoc($sqlactivity);

                                    $tsignoff ="SELECT * FROM tbl_form_file WHERE idff='$signoff_form_id'";
                                    $sqlsignoff = mysqli_query($link, $tsignoff);
                                    $rowsignoffform = mysqli_fetch_assoc($sqlsignoff);

                                    $tcomment ="SELECT * FROM tbl_comments JOIN tbl_user ON tbl_comments.user_id_comment=tbl_user.idm WHERE id_comment='$id_comment'";
                                    $sqlcomment = mysqli_query($link, $tcomment);
                                    $rowcomment = mysqli_fetch_assoc($sqlcomment);

                                    $firstname_comment = $rowcomment['firstname'];
                                    $lastname_comment = $rowcomment['lastname'];
                                    $fullnamesss_comment = $firstname_comment . ' ' . $lastname_comment;

                                    ############################# New Project Notification #############################
                                    // Get the commented on time as a string (e.g., '2023-08-15 12:34:56')
                                    $commentedOnTimeString = $rowcomment['formatted_commented_on'];

                                    // Convert the string to a DateTime object
                                    $commentedOnTime = new DateTime($commentedOnTimeString);

                                    // Get the current time as a DateTime object
                                    $currentTime = new DateTime();

                                    // Calculate the time difference in seconds
                                    $timeDifference = $currentTime->getTimestamp() - $commentedOnTime->getTimestamp();

                                    // Format the display message
                                    if ($timeDifference < 60) {
                                        $timeAgo = $timeDifference . ' seconds ago';
                                    } elseif ($timeDifference < 120) {
                                        $timeAgo = 'one minute ago';
                                    } elseif ($timeDifference < 3600) {
                                        $timeAgo = floor($timeDifference / 60) . ' minutes ago';
                                    } elseif ($timeDifference < 7200) {
                                        $timeAgo = 'one hour ago';
                                    } elseif ($timeDifference < 86400) {
                                        $timeAgo = floor($timeDifference / 3600) . ' hours ago';
                                    } else {
                                        $timeAgo = $commentedOnTime->format('Y-m-d H:i:s'); // Fallback to the full date-time if the difference is too large
                                    }

                                    ############################# Replies Notification #############################
                                    $tcomment_replies ="SELECT * FROM tbl_comments_replies JOIN tbl_user ON  tbl_comments_replies.user_id_comment_reply=tbl_user.idm WHERE id='$id_tbl_comment_replies'";
                                    $sqlcomment_replies = mysqli_query($link, $tcomment_replies);
                                    $rowcomment_replies = mysqli_fetch_assoc($sqlcomment_replies);

                                    $firstname_replies = $rowcomment_replies['firstname'];
                                    $lastname_replies = $rowcomment_replies['lastname'];
                                    $fullnamesss_replies = $firstname_replies . ' ' . $lastname_replies;

                                    // Get the commented on time as a string (e.g., '2023-08-15 12:34:56')
                                    $commentedOnTimeString1 = $rowcomment_replies['formatted_commented_on'];

                                    // Convert the string to a DateTime object
                                    $commentedOnTime1 = new DateTime($commentedOnTimeString1);

                                    // Get the current time as a DateTime object
                                    $currentTime = new DateTime();

                                    // Calculate the time difference in seconds
                                    $timeDifference1 = $currentTime->getTimestamp() - $commentedOnTime1->getTimestamp();

                                    // Format the display message
                                    if ($timeDifference1 < 60) {
                                        $timeAgo1 = $timeDifference1 . ' seconds ago';
                                    } elseif ($timeDifference1 < 120) {
                                        $timeAgo1 = 'one minute ago';
                                    } elseif ($timeDifference1 < 3600) {
                                        $timeAgo1 = floor($timeDifference1 / 60) . ' minutes ago';
                                    } elseif ($timeDifference1 < 7200) {
                                        $timeAgo1 = 'one hour ago';
                                    } elseif ($timeDifference1 < 86400) {
                                        $timeAgo1 = floor($timeDifference1 / 3600) . ' hours ago';
                                    } else {
                                        $timeAgo1 = $commentedOnTime1->format('Y-m-d H:i:s'); // Fallback to the full date-time if the difference is too large
                                    }

                                    ############################# Comment Notification #############################
                                    $tcomment_replies3 ="SELECT * FROM tbl_comments JOIN tbl_comments_replies ON  tbl_comments.id_comment=tbl_comments_replies.comment_id JOIN tbl_activity_status_2 ON tbl_comments.projectid_comment=tbl_activity_status_2.idas_2 WHERE id_comment='$id_tbl_comment'";
                                    $sqlcomment_replies3 = mysqli_query($link, $tcomment_replies3);
                                    $rowcomment_replies3 = mysqli_fetch_assoc($sqlcomment_replies3);

                                    $activtiyname = $rowcomment_replies3['comment_activity_2'];
                                    $activityid1 = $rowcomment_replies3['idas_2'];

                                    if($resss['ntytitle'] == "1"){
                                        ############################# New Project Notification #############################
                                        echo '<a class="dropdown-item" style="color: #000 !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><i class="fa fa-file"></i> New Project<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Created By</b>: '.$fullnamesss.'<br><b>Date Created </b>: '.$rowproject['date_project'].'<br><br><p style="font-size: 12px;">'.$timeAgop.'</p></p></p></a>';
                                        echo '<div class="dropdown-divider"></div>';

                                    }else if($resss['ntytitle'] == "8"){
                                        ############################# Approval 1 Notification #############################
                                        echo '<a class="dropdown-item" style="color: #000 !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><i class="fa fa-check"></i> Approved Project<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Approved</b>: '.$rowapps['app1_name'].'<br><br><p style="font-size: 12px;">'.$timeAgoapp1.'</p></p></p></a>';
                                        echo '<div class="dropdown-divider"></div>';

                                    }else if($resss['ntytitle'] == "2"){
                                        ############################# Approval 2 Notification #############################
                                        echo '<a class="dropdown-item" style="color: #000 !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><i class="fa fa-check"></i> Approved Project<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Approved</b>: '.$rowapps['app2_name'].'<br><br><p style="font-size: 12px;">'.$timeAgoapp2.'</p></p></p></a>';
                                        echo '<div class="dropdown-divider"></div>';

                                    }else if($resss['ntytitle'] == "3"){
                                        ############################# Acknowledge Notification #############################
                                        echo '<a class="dropdown-item" style="color: #000 !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><i class="fa fa-thumbs-up"></i> Acknowledged Project<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Acknowledged</b>: '.$rowapps['ack_name'].'<br><br><p style="font-size: 12px;">'.$timeAgoack.'</p></p></p></a>';
                                        echo '<div class="dropdown-divider"></div>';

                                    }else if($resss['ntytitle'] == "0"){
                                        ############################# Rejected Notification #############################
                                        echo '<a class="dropdown-item" style="color: #000 !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><i class="fa fa-times"></i> Rejected Project<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><br><p style="font-size: 12px;">'.$timeAgor.'</p></p></p></a>';
                                        echo '<div class="dropdown-divider"></div>';

                                    }else if($resss['ntytitle'] == "4"){
                                        ############################# In Progress Notification #############################
                                        echo '<a class="dropdown-item" style="color: #000 !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><i class="fa fa-spinner"></i> Project In Progress<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Created By</b>: '.$fullnamesss.'<br><br><p style="font-size: 12px;">'.$timeAgoos.'</p></p></p></a>';
                                        echo '<div class="dropdown-divider"></div>';

                                    }else if($resss['ntytitle'] == "5"){
                                        ############################# Completed Notification #############################
                                        echo '<a class="dropdown-item" style="color: #000 !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><i class="fa fa-check-circle-o"></i> Completed Project<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Created By</b>: '.$fullnamesss.'<br><br><p style="font-size: 12px;">'.$timeAgoos.'</p></p></p></a>';
                                        echo '<div class="dropdown-divider"></div>';

                                    }else if($resss['ntytitle'] == "7"){
                                        ############################# On Hold Notification #############################
                                        echo '<a class="dropdown-item" style="color: #000 !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><i class="fa fa-hand-paper-o"></i> Project On Hold<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Created By</b>: '.$fullnamesss.'<br><br><p style="font-size: 12px;">'.$timeAgoos.'</p></p></p></a>';
                                        echo '<div class="dropdown-divider"></div>';

                                    }else if($resss['ntytitle'] == "6"){
                                        ############################# Invoiced Notification #############################
                                        echo '<a class="dropdown-item" style="color: #000 !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><i class="fa fa-list"></i> Invoiced<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Created By</b>: '.$fullnamesss.'<br><br><p style="font-size: 12px;">'.$timeAgoos.'</p></p></p></a>';
                                        echo '<div class="dropdown-divider"></div>';

                                    }else if($resss['ntytitle'] == "9"){
                                        ############################# Resubmit Notification #############################
                                        echo '<a class="dropdown-item" style="color: #000 !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><i class="fa fa-refresh"></i> Resubmit<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Created By</b>: '.$fullnamesss.'<br><br><p style="font-size: 12px;">'.$timeAgors.'</p></p></p></a>';
                                        echo '<div class="dropdown-divider"></div>';

                                    }else if($resss['ntytitle'] == "13"){
                                        ############################# Assigned Activity to User Notification #############################
                                        echo '<a class="dropdown-item" style="color: #000 !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><i class="fa fa-tasks"></i> Assigned Activity <br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Activity Name:</b> '.$rowactivity['comment_activity_2'].'<br><b>Date Received </b>: '.$rowactivity['date_activity_2'].'<br><br><p style="font-size: 12px;">'.$timeAgoos.'</p></p></p></a>';
                                        echo '<div class="dropdown-divider"></div>';

                                    }else if($resss['ntytitle'] == "14"){
                                        ############################# Assigned Project to User Notification #############################
                                        echo '<a class="dropdown-item" style="color: #000 !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><i class="fa fa-file"></i>Assigned Project<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Created By</b>: '.$fullnamesss.'<br><b>Date Created </b>: '.$rowproject['date_project'].'<br><br><p style="font-size: 12px;">'.$timeAgoos.'</p></p></p></a>';
                                        echo '<div class="dropdown-divider"></div>';
                                    
                                    }else if($resss['ntytitle'] == "15"){
                                        ############################# Sign Off Form Notification #############################
                                        echo '<a class="dropdown-item" style="color: #000 !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><i class="fa fa-list-ol"></i> SignOff Form<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>File Name</b>: '.$rowsignoffform['form_file'].'<br><b>Form Type </b>: '.$rowsignoffform['form_type'].'<br><br><p style="font-size: 12px;">'.$timeAgoos.'</p></p></p></a>';
                                        echo '<div class="dropdown-divider"></div>';

                                    }else if($resss['ntytitle'] == "17"){
                                        ############################# Comment Notification #############################
                                        echo '<a class="dropdown-item" style="color: #000 !important; font-size: 13px; " href="notification-comment-replies.php?ntyid='.$ntyid.'&activtiyid='.$activityid.'"><i class="fa fa-comment"></i> New Comment<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Activity Name</b>: '.$rowactivity['comment_activity_2'].'<br><br><b>'.$fullnamesss_comment.' added a comment </b><br> '.$rowcomment['msg_comment'].'<br><br><p style="font-size: 12px;">'.$timeAgo.'</p></p></p></a>';
                                        echo '<div class="dropdown-divider"></div>';

                                    }else if($resss['ntytitle'] == "18"){
                                        ############################# Replies Comment Notification #############################
                                        echo '<a class="dropdown-item" style="color: #000 !important; font-size: 13px; " href="notification-comment-replies.php?ntyid='.$ntyid.'&activtiyid='.$activityid.'"><i class="fa fa-comment"></i> New Comment<br><b>Activtiy Name: </b>'.$activtiyname.'<p><br><b>'.$fullnamesss_replies.' replied </b><br>'.$rowcomment_replies['reply_msg'].'<br><br><p style="font-size: 12px;">'.$timeAgo1.'</p></p></a>';
                                        echo '<div class="dropdown-divider"></div>';

                                    }else if($resss['ntytitle'] == "88"){
                                        ############################# Approval Without Services Notification #############################
                                        echo '<a class="dropdown-item" style="color: #000 !important; font-size: 13px; " href="notification.php?title='.$resss['ntytitle'].'&nid='.$resss['ntyid'].'&projectid='.$resss['ntypid'].'&userid='.$resss['ntyemail'].'"><i class="fa fa-check"></i> Approved Project<br><p style="font-size: 13px !important;"><b>Project Name:</b> '.$rowproject['project_name'].'<br><b>Approved</b>: '.$rowapps['app1_name'].'<br><br><p style="font-size: 12px;">'.$timeAgoos.'</p></p></p></a>';
                                        echo '<div class="dropdown-divider"></div>';
                                        
                                    }else if($resss['ntytitle'] == "21"){
                                        ############################# new task #############################
                                        echo '<a class="dropdown-item" style="color: #000 !important; font-size: 13px; " href="notification_update.php?ntyid='.$resss['ntyid'].'"><i class="fa fa-check"></i> New Task<br><p style="font-size: 13px !important;"><b>'.$title_task.'</b><br><br><p style="font-size: 12px;">'.$timeAgoos.'</p></p></p></a>';
                                        echo '<div class="dropdown-divider"></div>';

                                        
                                        
                                    }else if($resss['ntytitle'] == "20"){
                                        ############################# assigned task #############################
                                        echo '<a class="dropdown-item" style="color: #000 !important; font-size: 13px; " href="notification_update.php?ntyid='.$resss['ntyid'].'"><i class="fa fa-check"></i> Assigned Task<br><p style="font-size: 13px !important;"><b>'.$title_task.'</b><br><br><p style="font-size: 12px;">'.$timeAgoos.'</p></p></p></a>';
                                        echo '<div class="dropdown-divider"></div>';
                                        
                                    }else if($resss['ntytitle'] == "19"){
                                        ############################# from to #############################
                                        echo '<a class="dropdown-item" style="color: #000 !important; font-size: 13px; " href="notification_update.php?ntyid='.$resss['ntyid'].'"><i class="fa fa-check"></i> Assigned Task<br><p style="font-size: 13px !important;"><b>'.$title_task.'</b><br><br><p style="font-size: 12px;">'.$timeAgoos.'</p></p></p></a>';
                                        echo '<div class="dropdown-divider"></div>';
                                        
                                    }
                                
                                
                                
                                }

                            }
                            ?>

                            
                        </div>
                        
                    </div>
                </div>
            </div>
            <!-- end model popup -->


            