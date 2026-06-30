<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);


// update_activity.php
include_once '../database/db.php';
// Assuming you have established a database connection
// Include necessary files for database connection or any other required functionality

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Retrieve the data from URL parameters and sanitize them
    $ntyid = filter_input(INPUT_GET, 'ntyid', FILTER_SANITIZE_NUMBER_INT);
    $activtiyid = filter_input(INPUT_GET, 'activtiyid', FILTER_SANITIZE_NUMBER_INT);

    // Prepare the UPDATE query with a placeholder for the parameter
    $update_query = "UPDATE tbl_notification SET ntystatus = '1' WHERE ntyid = ?";

    // Prepare the statement
    $stmt = mysqli_prepare($link, $update_query);

    // Bind the parameter
    mysqli_stmt_bind_param($stmt, 'i', $ntyid);

    // Execute the query
    $result = mysqli_stmt_execute($stmt);

    // Check if the query executed successfully
    if ($result) {
        // Redirect back to the original page or any other location
        header('Location: activity.php?id=' . $activtiyid);
        exit();
    } else {
        // Handle errors if the update query fails
        die('Error updating the database: ' . mysqli_error($link));
    }

} else {
    // Handle other HTTP methods (e.g., POST, PUT, DELETE) if required
    header('HTTP/1.1 405 Method Not Allowed');
    header('Allow: GET');
    echo 'Method Not Allowed';
}
