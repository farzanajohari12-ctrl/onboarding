<?php
// Your database connection configuration
include_once '../database/db.php';

// Check if the request is a POST request and if the commentId is provided
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['commentId'])) {
    // Sanitize the input to prevent SQL injection
    $commentId = mysqli_real_escape_string($link, $_POST['commentId']);

    // Create the DELETE query for sub-replies (replace "tbl_sub_replies" with your actual table name)
    $deleteQuery = "DELETE FROM tbl_comments_replies WHERE id = '$commentId'";

    // Execute the DELETE query
    if (mysqli_query($link, $deleteQuery)) {

        $deleteQuerynty = "DELETE FROM tbl_notification WHERE id_tbl_comment_replies = '$commentId'";
        mysqli_query($link, $deleteQuerynty);
        // The sub-reply is successfully deleted, you can send a success response if needed.
        echo "Sub-reply deleted successfully.";
    } else {
        // Failed to delete the sub-reply, you can send an error response if needed.
        echo "Error deleting sub-reply: " . mysqli_error($link);
    }

    // Close the database connection
    mysqli_close($link);
}
?>
