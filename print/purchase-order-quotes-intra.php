<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include('pdf_mc_table_intralogyc.php');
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

############################# tbl_purchase_order #############################
// Step 1: tbl_purchase_order: Fetch data from the database
$query = "SELECT * FROM tbl_purchase_order WHERE pIdPO='$projectid'";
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


############################# tbl_quotation #############################
// Step 1: tbl_quotation: Fetch data from the database
$queryQ = "SELECT * FROM tbl_quotation WHERE pIdq='$projectid'";
$resultQ = $link->query($queryQ);

// Check if the query was successful
if (!$resultQ) {
    die("Query failed: " . $link->error);
}

// Create an array to hold the fetched data
$dataQ = array();

while ($rowQ = $resultQ->fetch_assoc()) {
    $dataQ[] = $rowQ;
}

// Free the result set
$resultQ->free();

############################# tbl_vendor_quote #############################
// Step 1: tbl_vendor_quote: Fetch data from the database
$queryVQ = "SELECT * FROM tbl_vendor_quote WHERE pIdv='$projectid'";
$resultVQ = $link->query($queryVQ);

// Check if the query was successful
if (!$resultVQ) {
    die("Query failed: " . $link->error);
}

// Create an array to hold the fetched data
$dataVQ = array();

while ($rowVQ = $resultVQ->fetch_assoc()) {
    $dataVQ[] = $rowVQ;
}

// Free the result set
$resultVQ->free();

############################# tbl_milestone #############################
// Step 1: tbl_milestone: Fetch data from the database
$queryM = "SELECT * FROM tbl_milestone WHERE milestone_projectid='$projectid'";
$resultM = $link->query($queryM);

// Check if the query was successful
if (!$resultM) {
    die("Query failed: " . $link->error);
}

// Create an array to hold the fetched data
$dataM = array();

while ($rowM = $resultM->fetch_assoc()) {
    $dataM[] = $rowM;
}

// Free the result set
$resultM->free();

############################# create PDF #############################
//make new object
$pdf = new PDF_MC_Table();

//add page, set font
$pdf->AddPage();
$pdf->SetFont('Arial', '', 14);

$pdf->Cell(190	,0,'Purchase Order & Quotes',0,1,'C');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

$pdf->SetFont('Arial','',10);

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

############################# Detail project #############################
//Numbers are right-aligned so we give 'L' after new line parameter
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
$pdf->Cell(189	,10,'',0,1);//end of line

############################# PO Value Break Down #############################
//PO Value Break Down contents
$pdf->SetFont('Arial','',10);

//tbl_po_quotes
$tpoq ="SELECT * FROM tbl_po_quotes WHERE projectid_po='$projectid'";
$sqlpoq = mysqli_query($link, $tpoq);
$rowpoq = mysqli_fetch_assoc($sqlpoq);

if($rowpoq > 0){
    $tpoq2 ="SELECT * FROM tbl_po_quotes WHERE projectid_po='$projectid'";
    $sqlpoq2 = mysqli_query($link, $tpoq2);
    $rowpoq2 = mysqli_fetch_assoc($sqlpoq2);

    $product_value = $rowpoq2['product_value'];
    $services_value = $rowpoq2['services_value'];
    $maintenance_value = $rowpoq2['maintenance_value'];
    $total_value = $rowpoq2['total_value'];
    $quote_value = $rowpoq2['quote_value'];
    $po_value = $rowpoq2['po_value'];
    $differences = $rowpoq2['differences'];
    $remarks_value = $rowpoq2['remarks_value'];
}else{
    $product_value = "";
    $services_value = "";
    $maintenance_value = "";
    $total_value = "";
    $quote_value = "";
    $po_value = "";
    $differences = "";
    $remarks_value = "";
}

$pdf->Cell(190	,0,'PO Value Break Down',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

$pdf->Cell(130	,5,'Product Value:',1,0);
$pdf->Cell(25	,5,'-',1,0);
$pdf->Cell(34	,5,$product_value,1,1,'R');//end of line

$pdf->Cell(130	,5,'Services Value:',1,0);
$pdf->Cell(25	,5,'-',1,0);
$pdf->Cell(34	,5,$services_value,1,1,'R');//end of line

$pdf->Cell(130	,5,'Maintenance Value:',1,0);
$pdf->Cell(25	,5,'-',1,0);
$pdf->Cell(34	,5,$maintenance_value,1,1,'R');//end of line

//summary
$pdf->Cell(130	,5,'',0,0);
$pdf->Cell(25	,5,'Total',0,0,'R');
$pdf->Cell(8	,5,'RM',1,0);
$pdf->Cell(26	,5,$total_value,1,1,'R');//end of line


//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

############################# Quote Value #############################
//Quote Value contents
$pdf->SetFont('Arial','',10);

//Numbers are right-aligned so we give 'R' after new line parameter

$pdf->Cell(190	,0,'Quote Value',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

$pdf->Cell(130	,5,'Quote Value:',1,0);
$pdf->Cell(25	,5,'-',1,0);
$pdf->Cell(34	,5,$quote_value,1,1,'R');//end of line

$pdf->Cell(130	,5,'PO Value:',1,0);
$pdf->Cell(25	,5,'-',1,0);
$pdf->Cell(34	,5,$po_value,1,1,'R');//end of line

//summary
$pdf->Cell(130	,5,'',0,0);
$pdf->Cell(25	,5,'Differences',0,0,'R');
$pdf->Cell(8	,5,'RM',1,0);
$pdf->Cell(26	,5,$differences,1,1,'R');//end of line

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

############################# Purchase Order #############################
$pdf->Cell(190	,0,'Purchase Order',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,4,'',0,1);//end of line

//set width for each column (4 columns)
$pdf->SetWidths(Array(8, 25, 40, 87, 30));

//set line height. This is the height of each line, not rows.
$pdf->SetLineHeight(5);

//add table heading using standard cells
//set font to bold
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(8, 5, "No", 1, 0);
$pdf->Cell(25, 5, "PO Date", 1, 0);
$pdf->Cell(40, 5, "PO Number", 1, 0);
$pdf->Cell(87, 5, "File Name", 1, 0);
$pdf->Cell(30, 5, "Status", 1, 0);

$pdf->Ln();

//reset font
$pdf->SetFont('Arial', '', 10);
// Initialize a counter
$rowCount = 0;

//loop the data
foreach ($data as $items) {
    $rowCount++;

    if ($items['statusPO'] == "1") {
        $status = "Submitted";
    } else if ($items['statusPO'] == "0") {
        $status = "Rejected";
    } 

    //write data using Row() method containing array of values.
    $pdf->Row(Array(
        $rowCount,
        $items['po_date'],
        $items['po_number'],
        $items['purchaseOrder'],
        $status,
    ));


}

############################# Quotation #############################
//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

$pdf->Cell(190	,0,'Quotation',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,4,'',0,1);//end of line


//set width for each column (4 columns)
$pdf->SetWidths(Array(8, 25, 40, 87, 30));

//set line height. This is the height of each line, not rows.
$pdf->SetLineHeight(5);

//add table heading using standard cells
//set font to bold
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(8, 5, "No", 1, 0);
$pdf->Cell(25, 5, "Date", 1, 0);
$pdf->Cell(40, 5, "Quotation Number", 1, 0);
$pdf->Cell(87, 5, "File Name", 1, 0);
$pdf->Cell(30, 5, "Status", 1, 0);
$pdf->Ln();

//reset font
$pdf->SetFont('Arial', '', 10);
// Initialize a counter
$rowCountQ = 0;

//loop the data
foreach ($dataQ as $itemsQ) {
    $rowCountQ++;

    if ($itemsQ['statusq'] == "1") {
        $statusQ = "Submitted";
    } else if ($itemsQ['statusq'] == "0") {
        $statusQ = "Rejected";
    } 

    //write data using Row() method containing array of values.
    $pdf->Row(Array(
        $rowCountQ,
        $itemsQ['q_date'],
        $itemsQ['q_number'],
        $itemsQ['quotation'],
        $statusQ,
    ));


}

############################# Vendor Quote #############################
$pdf->Cell(189	,10,'',0,1);//end of line

$pdf->Cell(190	,0,'Vendor Quote',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,4,'',0,1);//end of line

//set width for each column (4 columns)
$pdf->SetWidths(Array(8, 25, 40, 87, 30));

//set line height. This is the height of each line, not rows.
$pdf->SetLineHeight(5);

//add table heading using standard cells
//set font to bold
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(8, 5, "No", 1, 0);
$pdf->Cell(25, 5, "Date", 1, 0);
$pdf->Cell(40, 5, "Number", 1, 0);
$pdf->Cell(87, 5, "File Name", 1, 0);
$pdf->Cell(30, 5, "Status", 1, 0);

$pdf->Ln();

//reset font
$pdf->SetFont('Arial', '', 10);

// Initialize a counter
$rowCountVQ = 0;

//loop the data
foreach ($dataVQ as $itemsVQ) {
    $rowCountVQ++;

    if ($itemsVQ['statusv'] == "1") {
        $statusVQ = "Submitted";
    } else if ($itemsVQ['statusv'] == "0") {
        $statusVQ = "Rejected";
    } 

    //write data using Row() method containing array of values.
    $pdf->Row(Array(
        $rowCountVQ,
        $itemsVQ['v_date'],
        $itemsVQ['v_number'],
        $itemsVQ['vendor_quote'],
        $statusVQ,
    ));


}


############################# Milestone #############################
$pdf->Cell(189	,10,'',0,1);//end of line

$pdf->Cell(190	,0,'Milestone',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,4,'',0,1);//end of line

//set width for each column (4 columns)
$pdf->SetWidths(Array(8, 80, 41, 60));

//set line height. This is the height of each line, not rows.
$pdf->SetLineHeight(5);

//add table heading using standard cells
//set font to bold
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(8, 5, "No", 1, 0);
$pdf->Cell(80, 5, "Milestone Name", 1, 0);
$pdf->Cell(41, 5, "Milestone Value", 1, 0);
$pdf->Cell(60, 5, "Remarks", 1, 0);
$pdf->Ln();

//reset font
$pdf->SetFont('Arial', '', 10);
// Initialize a counter
$rowCountM = 0;

//loop the data
foreach ($dataM as $itemsM) {
    $rowCountM++;


    //write data using Row() method containing array of values.
    $pdf->Row(Array(
        $rowCountM,
        $itemsM['milestone_name'],
        $itemsM['milestone_value'],
        $itemsM['milestone_remarks'],
    ));


}


############################# Output PDF #############################
//output the pdf
$pdf->Output('Purchase Order.pdf', 'I');



