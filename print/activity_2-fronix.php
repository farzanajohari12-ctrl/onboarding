<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

//include pdf_mc_table.php, not fpdf17/fpdf.php
include('pdf_mc_table_fronix.php');
include('../database/db.php');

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


// Step 2: Fetch data from the database
$query = "SELECT * FROM tbl_activity_status_2 WHERE pidas_2 = '$projectid' ORDER BY idas_2 DESC";
$result = $link->query($query);

// Check if the query was successful
if (!$result) {
    die("Query failed: " . $link->error);
}

// Create an array to hold the fetched data
$data = array();

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// Free the result set
$result->free();

// Close the database connection
$link->close();


//make new object
$pdf = new PDF_MC_Table();


//add page, set font
$pdf->AddPage();
$pdf->SetFont('Arial', '', 14);

$pdf->Cell(190	,0,'ACTIVITY',0,1,'C');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

$pdf->SetFont('Arial','',10);

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line


//Numbers are right-aligned so we give 'R' after new line parameter

$pdf->Cell(60, 7, 'Date & Time:', 1, 0);
$pdf->MultiCell(130, 7, $dataproject['date_project'], 1, 'L');//end of line

$pdf->Cell(60, 7, 'Project Status:', 1, 0);
$pdf->MultiCell(130, 7, $statusproject, 1, 'L');//end of line

$pdf->Cell(60, 7, 'Project Name:', 1, 0);
$pdf->MultiCell(130, 7, $dataproject['project_name'], 1, 'L');//end of line

$pdf->Cell(60, 7, 'Project Code:', 1, 0);
$pdf->MultiCell(130, 7, $dataproject['project_code'], 1, 'L');//end of line

$pdf->Cell(60, 7, 'Project Owner:', 1, 0);
$pdf->MultiCell(130, 7, $fullnameuser, 1, 'L');//end of line

$pdf->Cell(60	,7,'Category:',1,0);
$pdf->MultiCell(130	,7,$dataproject['category_name'], 1, 'L');//end of line

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

$pdf->SetFont('Arial','',10);

$pdf->Cell(190	,7,'Job Scope:',1,0,'L');
$pdf->Cell(189	,7,'',0,1);//end of line
$pdf->MultiCell(190	,7,$dataproject['job_scope'],1);//end of line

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

    if ($items['activity_status_2'] == "1") {
        $activitystatus = "In Progress";
    } else if ($items['activity_status_2'] == "2") {
        $activitystatus = "Not Started";
    } else if ($items['activity_status_2'] == "3") {
        $activitystatus = "Completed";
    } else if ($items['activity_status_2'] == "4") {
        $activitystatus = "On Hold";
    } else {
        $activitystatus = "Unknown Status"; // Handle any other case
    }

    // Format the comment content for preformatted display
    $commentContent = strip_tags($items['comment_activity_2']);
    $commentContent = preg_replace("/\n/", "\n", $commentContent); // Ensure consistent line breaks
    $commentContent = trim($commentContent);

    //write data using Row() method containing array of values.
    $pdf->Row(Array(
        $rowCount,
        $items['date_activity_2'],
        $commentContent,
        $items['due_date_2'],
        $activitystatus,
        $items['close_date_2'],
        $items['remarks_2'],
    ));


}



//output the pdf
$pdf->Output('Activity.pdf', 'I');



