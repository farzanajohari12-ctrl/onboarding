<?php
// Include your database connection code here (e.g., using mysqli or PDO)
include_once '../database/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['ntyid'])) {
    // Sanitize and get the values from the URL
    $nid = $_GET['ntyid'];
    // Assuming you have a database connection, update the table
    $sql = "UPDATE tbl_notification SET ntystatus = '1' WHERE ntyid = $nid";
    
    // Execute the query (you should use prepared statements for security)
    if (mysqli_query($link, $sql)) {
        // Redirect to the success page
        header("Location: my-task.php");
        exit; // Ensure no more output is sent to the browser
    } else {
        echo "Error updating record: " . mysqli_error($link);
    }
} else {
    echo "Invalid request";
}

// Close the database connection if you opened one
// mysqli_close($connection);
?>
