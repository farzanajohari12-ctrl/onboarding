<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Load the database configuration file
    include_once '../database/db.php';

    // Filter the excel data
    function filterData(&$str)
    {
        $str = preg_replace("/\t/", "\\t", $str);
        $str = preg_replace("/\r?\n/", "\\n", $str);
        if (strstr($str, '"')) $str = '"' . str_replace('"', '""', $str) . '"';
        $str = strip_tags($str); // Remove HTML tags
    }

    // Excel file name for download
    $fileName = "selected_projects_" . date('Y-m-d') . ".xls";

    // Column names
    $fields = array('No', 'Date & Time', 'Project Name', 'Project Code', 'End User', 'Category', 'Status');

    // Display column names as the first row
    $excelData = implode("\t", array_values($fields)) . "\n";

    // Get the data from the POST request
    if (isset($_POST['data'])) {
        $selectedRows = $_POST['data'];
        $count = 0;

        // Output each row of the selected data
        foreach ($selectedRows as $rowData) {
            $count++;
            array_shift($rowData); // Remove the first element (No)
            array_unshift($rowData, $count); // Add the count at the beginning
            array_walk($rowData, 'filterData');
            $excelData .= implode("\t", array_values($rowData)) . "\n";
        }

        // Headers for download
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=$fileName");
        header("Pragma: no-cache");
        header("Expires: 0");

        // Render excel data
        echo $excelData;
        exit;
    } else {
        echo 'No data received';
        exit;
    }
} else {
    echo 'Invalid request';
    exit;
}
?>
