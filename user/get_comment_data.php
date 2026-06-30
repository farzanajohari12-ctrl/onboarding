<?php
// get_comment_data.php

include '../database/db.php';

// Get the comment ID from the AJAX request
if (isset($_POST['cmt_id'])) {
    $cmt_id = $_POST['cmt_id'];

    // Prepare the SQL statement with a parameter placeholder (?)
    $sql = "SELECT msg_comment FROM tbl_comments WHERE id_comment = ?";
    $stmt = $link->prepare($sql);

    // Bind the comment ID to the parameter placeholder
    $stmt->bind_param('i', $cmt_id);

    // Execute the prepared statement
    $stmt->execute();

    // Get the result
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Fetch the comment data
        $row = $result->fetch_assoc();
        echo json_encode($row);
    } else {
        // Comment not found
        echo json_encode(['error' => 'Comment not found']);
    }

    // Close the statement
    $stmt->close();
} else {
    // Invalid request
    echo json_encode(['error' => 'Invalid request']);
}

// Close the database connection
$link->close();
?>
