<?php
include_once '../database/db.php';

// Check if the request is a POST request and if the commentId is provided
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['commentId'])) {
    // Sanitize the input to prevent SQL injection
    $commentId = mysqli_real_escape_string($link, $_POST['commentId']);

    // Create the DELETE query for tbl_comments
    $deleteCommentsQuery = "DELETE FROM tbl_comments WHERE id_comment = '$commentId'";

    // Create the DELETE query for tbl_replies
    $deleteRepliesQuery = "DELETE FROM tbl_comments_replies WHERE comment_id = '$commentId'";

    // Create the DELETE query for tbl_replies
    $deletentyQuery = "DELETE FROM tbl_notification WHERE id_tbl_comment = '$commentId'";

    // Execute the DELETE queries
    mysqli_query($link, $deleteCommentsQuery);
    mysqli_query($link, $deleteRepliesQuery);
    mysqli_query($link, $deletentyQuery);

    // Check if any rows were affected in both DELETE queries
    if (mysqli_affected_rows($link) > 0) {
        // Deletion was successful, you can send a success response if needed.
        echo "Comment and related replies deleted successfully.";
    } else {
        // No rows were affected, which means the comment might not exist in the tables.
        echo "No matching comment found for deletion.";
    }

    // Close the database connection
    mysqli_close($link);
}
?>
