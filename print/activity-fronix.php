<?php
require('html2pdf.php');
// require('pdf_mc_table_fronix.php');
include ('../database/db.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);

$projectid = $_GET['pid'];

$tblproject=mysqli_query($link,"SELECT * FROM tbl_project JOIN tbl_category ON tbl_project.categoryId=tbl_category.cId JOIN tbl_company ON tbl_project.company=tbl_company.c_id WHERE pId = '$projectid'");
$dataproject=mysqli_fetch_array($tblproject);

if($dataproject['statusP'] == "1"){
    $statusproject = "New Project";
}else if($dataproject['statusP'] == "2"){
    $statusproject = "Approved";
}else if($dataproject['statusP'] == "3"){
    $statusproject = "Acknowledged";
}else if($dataproject['statusP'] == "4"){
    $statusproject = "In Progress";
}else if($dataproject['statusP'] == "5"){
    $statusproject = "Completed";
}else if($dataproject['statusP'] == "6"){
    $statusproject = "Invoiced";
}else if($dataproject['statusP'] == "0"){
    $statusproject = "Rejected";
}else if($dataproject['statusP'] == "7"){
    $statusproject = "On Hold";
}

//created by
$tprojectuser ="SELECT * FROM tbl_project JOIN tbl_user ON tbl_project.userIdPJ=tbl_user.idm WHERE pId='$projectid'";
$sqlprojectuser = mysqli_query($link, $tprojectuser);
$rowprojectuser = mysqli_fetch_assoc($sqlprojectuser);

$firstnameuser = $rowprojectuser['firstname'];
$lastnameuser = $rowprojectuser['lastname'];
$fullnameuser = $firstnameuser . ' ' . $lastnameuser;

################################################################

// Create the PDF object
$pdf = new PDF_HTML();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 14);

$pdf->Cell(190, 0, 'PROJECT UPDATE', 0, 1, 'C');

$pdf->Cell(189, 10, '', 0, 1);

$pdf->SetFont('Arial', '', 10);

$pdf->Cell(189, 5, '', 0, 1);

$pdf->Cell(60, 7, 'Date & Time:', 1, 0);
$pdf->MultiCell(130, 7, $dataproject['date_project'], 1, 'L');

$pdf->Cell(60, 7, 'Project Status:', 1, 0);
$pdf->MultiCell(130, 7, $statusproject, 1, 'L');

$pdf->Cell(60, 7, 'Project Name:', 1, 0);
$pdf->MultiCell(130, 7, $dataproject['project_name'], 1, 'L');

$pdf->Cell(60, 7, 'Project Code:', 1, 0);
$pdf->MultiCell(130, 7, $dataproject['project_code'], 1, 'L');

$pdf->Cell(60, 7, 'Project Owner:', 1, 0);
$pdf->MultiCell(130, 7, $fullnameuser, 1, 'L');

$pdf->Cell(60, 7, 'Category:', 1, 0);
$pdf->MultiCell(130, 7, $dataproject['category_name'], 1, 'L');

$pdf->Cell(189, 5, '', 0, 1);

$pdf->SetFont('Arial', '', 10);

$pdf->Cell(190, 7, 'Job Scope:', 1, 0, 'L');
$pdf->Cell(189, 7, '', 0, 1);
$pdf->MultiCell(190, 7, $dataproject['job_scope'], 1);

$pdf->Cell(189, 5, '', 0, 1);

// Step 2: Fetch data from the database
$query2 = "SELECT * FROM tbl_activity_status WHERE pidas = '$projectid' ORDER BY idas DESC";
$result2 = $link->query($query2);

// Check if the query was successful
if (!$result2) {
    die("Query failed: " . $link->error);
}

// Create an array to hold the fetched data
$data = array();

while ($row2 = $result2->fetch_assoc()) {
    $data[] = $row2;
}

// Free the result set
$result2->free();

// Close the database connection
// $link->close();

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line


//set width for each column (4 columns)
$pdf->SetWidths(Array(8, 25, 40, 25, 30, 25, 37));

//set line height. This is the height of each line, not rows.
$pdf->SetLineHeight(5);

//add table heading using standard cells
//set font to bold
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(8, 5, "No", 1, 0);
$pdf->Cell(25, 5, "Date", 1, 0);
$pdf->Cell(40, 5, "Activity", 1, 0);
$pdf->Cell(25, 5, "Due Date", 1, 0);
$pdf->Cell(30, 5, "Status", 1, 0);
$pdf->Cell(25, 5, "Close Date", 1, 0);
$pdf->Cell(37, 5, "Remarks", 1, 0);



$pdf->Ln();

//reset font
$pdf->SetFont('Arial', '', 10);
// Initialize a counter
$rowCount = 0;

//loop the data
foreach ($data as $items) {
    $rowCount++;

    if ($items['activity_status'] == "1") {
        $activitystatus = "In Progress";
    } else if ($items['activity_status'] == "2") {
        $activitystatus = "No Started";
    } else if ($items['activity_status'] == "3") {
        $activitystatus = "Completed";
    } else if ($items['activity_status'] == "4") {
        $activitystatus = "On Hold";
    } else {
        $activitystatus = "Unknown Status"; // Handle any other case
    }

    $commentActivity = $items['comment_activity'];

    //write data using Row() method containing array of values.
    $pdf->Row(Array(
        $rowCount,
        $items['date_activity'],
        $commentActivity,
        $items['due_date'],
        $activitystatus,
        $items['close_date'],
        $items['remarks'],
    ));


}

// //make a dummy empty cell as a vertical spacer
// $pdf->Cell(189	,5,'',0,1);//end of line

// //make a dummy empty cell as a vertical spacer
// $pdf->Cell(189	,5,'',0,1);//end of line

// // Fetch data from the database
// $query3 = "SELECT * FROM tbl_activity_status WHERE pidas = '$projectid' ORDER BY idas DESC";
// $result3 = $link->query($query3);


// // Main table HTML
// $mainHtml = '<table border="1">
// <tr>
// <td width="200" height="30"><b>No</b></td>
// <td width="200" height="30"><b>Date</b></td>
// </tr>';

// // Initialize counter
// $count = 1;

// // Populate the main table with data from the database
// while ($row3 = $result3->fetch_assoc()) {
//     $mainHtml .= '<tr>';
//     $mainHtml .= '<td width="200" height="30">' . $count . '</td>';
//     $mainHtml .= '<td width="200" height="30">' . $row3['comment_activity'] . '</td>';
//     $mainHtml .= '</tr>';

//     // Increment counter
//     $count++;
// }

// $mainHtml .= '</table>';

// // Combine header and main table HTML
// $html = $mainHtml;

// // Close MySQLi connection
// // $link->close();

// // Generate PDF with the combined HTML
// // $pdf->WriteHTML($html);

// $pdf->WriteHTML($html,$parsed );
// $pdf->Multicell(30,3.5, $parsed );














//output the pdf
$pdf->Output('Project Update.pdf', 'I');




?>
