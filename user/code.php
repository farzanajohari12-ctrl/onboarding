<?php
include_once '../database/db.php';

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

$activityid = $_GET['id'];
$idm = $_SESSION['idm'];

## _________role user _______________##
$sql ="SELECT * FROM tbl_user WHERE idm='".$idm."'";
$res = mysqli_query($link, $sql);
$row=mysqli_fetch_array($res);
$role = $row["role"];

## _________add sub replies _______________##
if(isset($_POST['add_subreplies'])){
    $cmt_id = mysqli_real_escape_string($link, $_POST['cmt_id']);
    $reply = mysqli_real_escape_string($link, $_POST['reply_msg']);
    $user_id=$_SESSION['idm'];
    date_default_timezone_set('Asia/Kuala_Lumpur');
    $currentDateTimess = date('F j, Y (h:i A)');
    $formatted_commented_on = date('Y-m-d H:i:s');

    $checkcomment= "SELECT * FROM tbl_comments_replies WHERE comment_id='$cmt_id'";
    $sql_comment = mysqli_query($link, $checkcomment);
    $row_comment = mysqli_fetch_assoc($sql_comment);

    $user_comment = $row_comment['user_id_comment_reply'];

    $tbl_user= "SELECT * FROM tbl_user WHERE idm='$user_comment'";
    $sql_user = mysqli_query($link, $tbl_user);
    $row_user = mysqli_fetch_assoc($sql_user);

    $firstname = $row_user['firstname'];
    $lastname = $row_user['lastname'];

    ############################# select comment replies #############################
    $checkcomment= "SELECT * FROM tbl_comments_replies WHERE comment_id='$cmt_id'";
    $sql_comment = mysqli_query($link, $checkcomment);
    $row_comment = mysqli_fetch_assoc($sql_comment);

    $user_comment = $row_comment['user_id_comment_reply'];
    $activityid = $row_comment['projectid_comment'];

    ############################# tbl_activity_status #############################
    $checkcommentprojectid= "SELECT * FROM tbl_activity_status_2 WHERE idas_2='$activityid'";
    $sql_commentprojectid = mysqli_query($link, $checkcommentprojectid);
    $row_commentprojectid = mysqli_fetch_assoc($sql_commentprojectid);

    $projectid = $row_commentprojectid['pidas_2'];

    ############################# insert new replies #############################
    $query = "INSERT INTO tbl_comments_replies (user_id_comment_reply, comment_id, reply_msg, commented_on_reply, formatted_commented_on) VALUES ('$user_id', '$cmt_id', '$reply', '$currentDateTimess', '$formatted_commented_on')";
    $query_run = mysqli_query($link, $query);

    if($query_run){
        $id_comment_replies = mysqli_insert_id($link);

        //reply comment 
        $tcommentnty = "INSERT INTO tbl_notification (ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, activityid, id_tbl_comment, id_tbl_comment_replies) VALUES (NULL, '18', '$user_comment', '0', '1', '$user_comment', '0', '$cmt_id', '$id_comment_replies')";
        $query_commentnty = mysqli_query($link, $tcommentnty);

        echo "Comment Replied";

    }else{
        echo "Something Went Wrong";
    }

    //send email
    include_once ('../send_email/comments-replies.php');



}

## _________edit sub replies _______________##
if(isset($_POST['update_subreplies'])){
    $cmt_idd1 = $_POST['cmt_idd1'];
    $reply_msg = mysqli_real_escape_string($link, $_POST['reply_msg']);
    
    $query = "UPDATE tbl_comments_replies SET reply_msg = '$reply_msg' WHERE id = '$cmt_idd1'";

    $query_run = mysqli_query($link, $query) or die(mysqli_error($link));

    if ($query_run) {
        $response = [
            'status' => 'success',
            'message' => 'Comment Updated'
        ];
        echo json_encode($response);
    } else {
        $response = [
            'status' => 'error',
            'message' => 'Something Went Wrong'
        ];
        echo json_encode($response);
    }



}

## _________view sub replies _______________##
if(isset($_POST['view_comment_data'])){
    $cmt_id = mysqli_real_escape_string($link, $_POST['cmt_id']);

    $query = "SELECT * FROM tbl_comments_replies WHERE comment_id='$cmt_id' ORDER BY id DESC";
    $query_run = mysqli_query($link, $query);

    $result_array = [];

    if(mysqli_num_rows($query_run) > 0){
        foreach($query_run as $row){
            $idssss = $row['id']; //id tbl comments replies
            $user_id_comment_reply = $row['user_id_comment_reply'];
            $user_query = "SELECT * FROM tbl_user WHERE idm='$user_id_comment_reply' LIMIT 1";
            $user_query_run = mysqli_query($link, $user_query);
            $user_result = mysqli_fetch_array($user_query_run);

            // Fetch user information including profile image path from 'image_profile' table
            // $user_id_comment = $row['user_id_comment'];
            $user_queryi = "SELECT * FROM tbl_user u JOIN image_profile p ON u.idm = p.piuserId WHERE u.idm='$user_id_comment_reply' ORDER BY piId DESC LIMIT 1";
            $user_query_runi = mysqli_query($link, $user_queryi);
            $user_resulti = mysqli_fetch_assoc($user_query_runi);

           
            // Append the profile image path to the user_result array
            // $img = "../img/profile/person.jpg"; // Default image path
            if (!empty($user_resulti['profile_img'])) {
                $img = "../img/profile/" . $user_resulti['profile_img'];
            }else{
                $img = "../img/profile/person.jpg"; // Default image path
            }

            $user_queryi2 = "SELECT * FROM tbl_comments_replies WHERE comment_id = '$cmt_id' AND id ='$idssss'";
            $user_query_runi2 = mysqli_query($link, $user_queryi2);
            $user_resulti2 = mysqli_fetch_assoc($user_query_runi2);

            array_push($result_array, ['cmt'=>$row, 'user'=>$user_result, 'useri' => $img, 'userid' => $user_resulti2]);
        }
        header('Content-type: application/json');
        echo json_encode($result_array);
    }else{
        echo "No replied to this user";
    }


}

## _________add replies _______________##
if(isset($_POST['add_reply'])){
    $cmt_id = mysqli_real_escape_string($link, $_POST['comment_id']);
    $reply = mysqli_real_escape_string($link, $_POST['reply_msg']);
    date_default_timezone_set('Asia/Kuala_Lumpur');
    $currentDateTimess = date('F j, Y (h:i A)');
    $formatted_commented_on = date('Y-m-d H:i:s');

    $user_id=$_SESSION['idm'];

    $tbl_user= "SELECT * FROM tbl_user WHERE idm='$user_id'";
    $sql_user = mysqli_query($link, $tbl_user);
    $row_user = mysqli_fetch_assoc($sql_user);

    $firstname = $row_user['firstname'];
    $lastname = $row_user['lastname'];

    ################################# select comment data ##############################################
    $checkcomment= "SELECT * FROM tbl_comments WHERE id_comment='$cmt_id'";
    $sql_comment = mysqli_query($link, $checkcomment);
    $row_comment = mysqli_fetch_assoc($sql_comment);

    $user_comment = $row_comment['user_id_comment'];
    $activityid = $row_comment['projectid_comment'];

    ################################### select activity comment ############################################
    $checkcommentprojectid= "SELECT * FROM tbl_activity_status_2 WHERE idas_2='$activityid'";
    $sql_commentprojectid = mysqli_query($link, $checkcommentprojectid);
    $row_commentprojectid = mysqli_fetch_assoc($sql_commentprojectid);

    $projectid = $row_commentprojectid['pidas_2'];

    ################################### insert new comment by replies ############################################
    $query = "INSERT INTO tbl_comments_replies (user_id_comment_reply, comment_id, reply_msg, commented_on_reply, formatted_commented_on) VALUES ('$user_id', '$cmt_id', '$reply', '$currentDateTimess', '$formatted_commented_on')";
    $query_run = mysqli_query($link, $query);

    if ($query_run) {
        $id_comment_replies = mysqli_insert_id($link);

        //reply comment 
        $tcommentnty = "INSERT INTO tbl_notification (ntypid, ntytitle, ntyemail, ntystatus, send_email_status, emailnty, activityid, id_tbl_comment, id_tbl_comment_replies) VALUES (NULL, '18', '$user_comment', '0', '1', '$user_comment', '$activityid', '$cmt_id', '$id_comment_replies')";
        $query_commentnty = mysqli_query($link, $tcommentnty);

        $response = [
            'status' => 'success',
            'message' => 'Comment Replied'
        ];
        echo json_encode($response);
    } else {
        $response = [
            'status' => 'error',
            'message' => 'Something Went Wrong'
        ];
        echo json_encode($response);
    }


    //send email
    include_once ('../send_email/comments-replies.php');

}

## _________Load all comment data _______________##
if(isset($_POST['comment_load_data'])){
    $activityid = $_POST['activityid'];
    $comments_query = "SELECT * FROM tbl_comments WHERE projectid_comment='$activityid' ORDER BY id_comment DESC";
   
    $comments_query_run = mysqli_query($link, $comments_query);

    $array_result = [];

    if(mysqli_num_rows($comments_query_run) > 0){
        foreach($comments_query_run as $row){
            $comment_id = $row['id_comment'];

            // Query to get the count of replies for the current comment
            $replies_count_query = "SELECT COUNT(*) as reply_count FROM tbl_comments_replies WHERE comment_id='$comment_id'";
            $replies_count_query_run = mysqli_query($link, $replies_count_query);
            $replies_count_result = mysqli_fetch_array($replies_count_query_run);
            $replies_count = $replies_count_result['reply_count'];


            $user_id_comment = $row['user_id_comment'];
            $user_query = "SELECT * FROM tbl_user WHERE idm='$user_id_comment' LIMIT 1";
            $user_query_run = mysqli_query($link, $user_query);
            $user_result = mysqli_fetch_array($user_query_run);

            // Fetch user information including profile image path from 'image_profile' table
            // $user_id_comment = $row['user_id_comment'];
            $user_queryi = "SELECT * FROM tbl_user u JOIN image_profile p ON u.idm = p.piuserId WHERE u.idm='$user_id_comment' ORDER BY piId DESC LIMIT 1";
            $user_query_runi = mysqli_query($link, $user_queryi);
            $user_resulti = mysqli_fetch_assoc($user_query_runi);

           
            // Append the profile image path to the user_result array
            // $img = "../img/profile/person.jpg"; // Default image path
            if (!empty($user_resulti['profile_img'])) {
                $img = "../img/profile/" . $user_resulti['profile_img'];
            }else{
                $img = "../img/profile/person.jpg"; // Default image path
            }


            array_push($array_result, ['cmt' => $row, 'user' => $user_result, 'reply_count' => $replies_count, 'useri' => $img]);
        }
        header('Content-type: application/json');
        echo json_encode($array_result);
    }else{
        echo "Give a comment";
    }
}

## _________Edit comment reply _______________##
if(isset($_POST['edit_reply'])){
    $id_comment = $_POST['id_comment'];
    $msg_comment = mysqli_real_escape_string($link, $_POST['msg_comment']);
    
    $query = "UPDATE tbl_comments SET msg_comment = '$msg_comment' WHERE id_comment  = '$id_comment'";

    $query_run = mysqli_query($link, $query) or die(mysqli_error($link));

    if ($query_run) {
        $response = [
            'status' => 'success',
            'message' => 'Comment Updated'
        ];
        echo json_encode($response);
    } else {
        $response = [
            'status' => 'error',
            'message' => 'Something Went Wrong'
        ];
        echo json_encode($response);
    }


}



?>