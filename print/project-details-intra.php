<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

//include pdf_mc_table.php, not fpdf17/fpdf.php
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

##___________________  partner ___________________##
$tprojectp ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.partner=tbl_end_user.end_user_id WHERE pId='$projectid'";
$sqlprojectp = mysqli_query($link, $tprojectp);
$rowprojectpartner = mysqli_fetch_assoc($sqlprojectp);

$customer_code = $rowprojectpartner['customer_code'];
$company_name = $rowprojectpartner['company_name'];
$partner = '['.$customer_code.']' . ' ' .$company_name;


##___________________  end user ___________________##
$tprojecteu ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id WHERE pId='$projectid'";
$sqlprojecteu = mysqli_query($link, $tprojecteu);
$rowprojectEndUser = mysqli_fetch_assoc($sqlprojecteu);

$customer_codeeu = $rowprojectEndUser['customer_code'];
$company_nameeu = $rowprojectEndUser['company_name'];
$end_user = '['.$customer_codeeu.']' . ' ' .$company_nameeu;

//project manager

$select ="SELECT * FROM tbl_project_manager 
WHERE pm_pid='$projectid'";
$sql = mysqli_query($link, $select);
$row = mysqli_fetch_assoc($sql);

if($row > 0){
    $tprojectpm ="SELECT * FROM tbl_project_manager JOIN tbl_user ON tbl_project_manager.pm_pic=tbl_user.idm WHERE pm_pid='$projectid'";
    $sqlprojectpm = mysqli_query($link, $tprojectpm);
    $rowprojectpm = mysqli_fetch_assoc($sqlprojectpm);

    $staffid_user = $rowprojectpm['staffid_user'];
    $firstnameuser = $rowprojectpm['firstname'];
    $lastnameuser = $rowprojectpm['lastname'];
    $fullnamepm = '[' . $staffid_user . '] ' . $firstnameuser. ' ' .$lastnameuser;
}else{
    $fullnamepm = "";
}

//person in charge
$result = mysqli_query($link, "SELECT * FROM tbl_person_in_charge JOIN tbl_user ON tbl_person_in_charge.mid_pic=tbl_user.idm  WHERE pid_pic='$projectid'");
$count = 0;

//tbl approval
$tapp1 ="SELECT * FROM tbl_approval WHERE pIdP='$projectid'";
$sql_app1= mysqli_query($link, $tapp1);
$row_app1= mysqli_fetch_assoc($sql_app1);

//make new object
$pdf = new PDF_MC_Table();


//add page, set font
$pdf->AddPage();
$pdf->SetFont('Arial', '', 14);

$pdf->Cell(190	,0,'PROJECT DETAILS',0,1,'C');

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

$pdf->Cell(60, 7, 'Project Value (RM):', 1, 0);
$pdf->MultiCell(130, 7, $dataproject['project_value'], 1, 'L');//end of line

$pdf->Cell(60, 7, 'Project Code:', 1, 0);
$pdf->MultiCell(130, 7, $dataproject['project_code'], 1, 'L');//end of line

$pdf->Cell(60	,7,'Contact Number:',1,0);
$pdf->Cell(130	,7,$dataproject['contact_number'],1,1,'L');//end of line

$pdf->Cell(60	,7,'Start Date:',1,0);
$pdf->Cell(130	,7,$dataproject['start_date'],1,1,'L');//end of line

$pdf->Cell(60	,7,'End Date:',1,0);
$pdf->Cell(130	,7,$dataproject['end_date'],1,1,'L');//end of line

$pdf->Cell(60, 7, 'Project Owner:', 1, 0);
$pdf->MultiCell(130, 7, $fullnameuser, 1, 'L');//end of line

$pdf->Cell(60	,7,'Partner:',1,0);
$pdf->Cell(130	,7,$partner,1,1,'L');//end of line

$pdf->Cell(60	,7,'End User:',1,0);
$pdf->Cell(130	,7,$end_user,1,1,'L');//end of line

$pdf->Cell(60	,7,'End User Contact:',1,0);
$pdf->Cell(130	,7,$dataproject['end_user_contact'],1,1,'L');//end of line

$pdf->Cell(60	,7,'Category:',1,0);
$pdf->MultiCell(130	,7,$dataproject['category_name'], 1, 'L');//end of line

$pdf->Cell(60	,7,'Company:',1,0);
$pdf->Cell(130	,7,$dataproject['c_name'],1,1,'L');//end of line

$pdf->Cell(60	,7,'Project Manager:',1,0);
$pdf->Cell(130	,7,$fullnamepm,1,1,'L');//end of line

$pdf->Cell(60	,7,'Person In Charge:',1,0,'L');
$pdf->Cell(130	,7,'',1,1,'L');//end of line
while($row_pic = $result->fetch_object()){
    $count++;
    $emp_id = $row_pic->staffid_user;
    $emp_name = $row_pic->firstname;
	$lastname = $row_pic->lastname;

    $pic = $count . '. [' . $emp_id . '] ' . $emp_name. ' ' . $lastname;

   
    $pdf->Cell(190	,7,$pic,1,1,'L');//end of line
    
}

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

$pdf->SetFont('Arial','',10);

$pdf->Cell(190	,7,'Job Scope:',1,0,'L');
$pdf->Cell(189	,7,'',0,1);//end of line
$pdf->MultiCell(190	,7,$dataproject['job_scope'],1);//end of line

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

$pdf->SetFont('Arial','',10);

//Numbers are right-aligned so we give 'R' after new line parameter

$pdf->Cell(60	,7,'Approved:',1,0);
$pdf->Cell(130	,7,$row_app1['app1_name'],1,1,'L');//end of line
$pdf->Cell(60	,7,'Date:',1,0);
$pdf->Cell(130	,7,$row_app1['date_approval1'],1,1,'L');//end of line

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

$pdf->Cell(60	,7,'Approved:',1,0);
$pdf->Cell(130	,7,$row_app1['app2_name'],1,1,'L');//end of line
$pdf->Cell(60	,7,'Date:',1,0);
$pdf->Cell(130	,7,$row_app1['date_approval2'],1,1,'L');//end of line

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

$pdf->Cell(60	,7,'Acknowledged:',1,0);
$pdf->Cell(130	,7,$row_app1['ack_name'],1,1,'L');//end of line
$pdf->Cell(60	,7,'Date:',1,0);
$pdf->Cell(130	,7,$row_app1['ack_date'],1,1,'L');//end of line

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

$pdf->Cell(60	,7,'Completed:',1,0);
$pdf->Cell(130	,7,$dataproject['completed_name'],1,1,'L');//end of line
$pdf->Cell(60	,7,'Date:',1,0);
$pdf->Cell(130	,7,$dataproject['completed_date'],1,1,'L');//end of line

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

$pdf->Cell(60	,7,'Rejected:',1,0);
$pdf->Cell(130	,7,$dataproject['rejected_name'],1,1,'L');//end of line
$pdf->Cell(60	,7,'Date:',1,0);
$pdf->Cell(130	,7,$dataproject['rejected_date'],1,1,'L');//end of line
$pdf->Cell(60	,7,'Reason:',1,0);
$pdf->Cell(130	,7,$dataproject['reason'],1,1,'L');//end of line





//output the pdf
$pdf->Output('Project Detail.pdf', 'I');



