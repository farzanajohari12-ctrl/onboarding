<!doctype html>
<html class="no-js" lang="en">

<?php include 'includes/header.php' ?>

<body class="materialdesign">


    <?php include 'includes/sidebar.php' ?>
    <?php include 'includes/topbar.php' ?>
    <?php include '../database/define.php' ?>
    <?php include 'includes/mobile-menu.php' ?>
    

    <?php


    $idm = $_SESSION["idm"];

   
    ?>

    <!-- Breadcome start-->
    <div class="breadcome-area mg-b-30 small-dn">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcome-list shadow-reset">
                        <div class="row">
                            <div class="col-lg-6">
                              
                            </div>
                            <div class="col-lg-6">
                                <ul class="breadcome-menu">
                                    <li><a href="#">Home</a> <span class="bread-slash">/</span>
                                    </li>
                                    <li><span class="bread-blod">Project Management</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcome End-->

    <!-- Breadcome start-->
    <div class="breadcome-area mg-b-30 des-none">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="breadcome-list map-mg-t-40-gl shadow-reset">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                               
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <ul class="breadcome-menu">
                                    <li><a href="#">Home</a> <span class="bread-slash">/</span>
                                    </li>
                                    <li><span class="bread-blod">Project Management</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcome End-->

   <?php
    if($role != "7"){
        ?>
        <!-- Static Table Start -->
        <div class="data-table-area mg-b-15">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="sparkline13-list shadow-reset">
                            <div class="sparkline13-hd">
                                <div class="main-sparkline13-hd">
                                    <h1><i class="fa big-icon fa-folder"></i> Project Management</h1>
                                </div>
                            </div>
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">

                                    <div class="row">
                                        <div class="col-lg-3">
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="basic-login-inner"><br><br>
                                                <h3>Create New Project</h3><br>

                                                <?php echo $msg_project; ?>
                                                <div id="successmsg"></div>


                                                <form action="" method="post" id="contact_form" name="contact_form" enctype='multipart/form-data' class="create-new-project">

                                                    <!-- <input name="userIdPO" type="hidden" class="form-control" id="userIdPO" value="<?php echo $idm; ?>"> -->

                                                    <div class="form-group-inner">
                                                        <div class="row">
                                                            <label style="float:left;padding-left:15px">Project Type <span class="required">*</span></label>
                                                            <div class="col-lg-12">
                                                                <br>
                                                                <input required type="radio" id="other" name="poc" value="0">
                                                                <label for="css">With Professional Services</label><br>
                                                                <input type="radio" id="without_service" name="poc" value="2">
                                                                <label for="css">Without Professional Services</label><br>
                                                                <input type="radio" id="poc" name="poc" value="1">
                                                                <label for="html">Proof Of Concept (POC)</label><br>

                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="form-group-inner">
                                                        <div class="row">
                                                            <label style="float:left;padding-left:15px">Date & Time </label>
                                                            <div class="col-lg-12">
                                                                <input type="text" value="<?php echo $date_time; ?>"  name="date_project" id="date_project" class="form-control"
                                                                    placeholder="Date & Time" readonly/>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="form-group-inner">
                                                        <div class="row">
                                                            <label style="float:left;padding-left:15px">Project Name <span class="required">*</span></label>
                                                            <div class="col-lg-12">
                                                                <input type="text" name="project_namess" id="project_namess" class="form-control"
                                                                    placeholder="Project Name" required/>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group-inner">
                                                        <div class="row">
                                                            <label style="float:left;padding-left:15px">Project Owner <span class="required">*</span></label>
                                                            <div class="col-lg-12">
                                                            <select name="userIdPO" style="width: 100% !important;" id="userIdPO_set" class="form-select" required>
                                                                <option selected value="0" disabled>Choose..</option>
                                                                <?php
                                                                    $tprojectcm ="SELECT * FROM tbl_user WHERE idm='$idm' ORDER BY staffid_user ASC";
                                                                    $sqlprojectcm = mysqli_query($link, $tprojectcm);
                                                                    $rowprojectpmm = mysqli_fetch_assoc($sqlprojectcm);

                                                                    $querymm = "SELECT * FROM tbl_user WHERE idm != '0' ORDER BY staffid_user ASC";
                                                                    $resultmm = mysqli_query($link, $querymm);  
                                                                ?>

                                                                <?php foreach($resultmm as $rowsm):?>
                                                                    <option value="<?php echo $rowsm['idm']; ?>"<?php if($rowsm['idm'] == $rowprojectpmm['idm']) echo 'selected="selected"'; ?>>
                                                                <?php echo $rowsm['firstname']; ?> <?php echo $rowsm['lastname']; ?></option>
                                                                <?php endforeach;?>

                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group-inner">
                                                        <div class="row">
                                                            <label style="float:left;padding-left:15px">Project Value (RM) <span class="required">*</span></label>
                                                            <div class="col-lg-12">
                                                                <!-- <input type="text" name="project_value" id="project_value" class="form-control"
                                                                    placeholder="Project value in RM" required/> -->
                                                                    <input type="text" name="project_value" id="project_value" class="form-control"
                                                                    placeholder="Project value in RM" required onblur="formatCurrency(this)"/>


                                                                    <!-- <input
                                                                    type="text"
                                                                    name="project_value"
                                                                    autofocus
                                                                    pattern="^\d+(,\d{3})*(\.\d{0,2})?$"
                                                                    oninput="formatDecimalInput(this)"
                                                                    id="project_value"
                                                                    class="form-control"
                                                                    placeholder="Project value in RM"
                                                                    required
                                                                    /> -->

                                                                    <!-- <div id="result"></div> -->
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group-inner">
                                                        <div class="row">
                                                            <label style="float:left;padding-left:15px">Project Code </label>
                                                            <div class="col-lg-12">
                                                                <input type="text" name="project_code" id="project_code" class="form-control"
                                                                    placeholder="To be filled by Services Delivery Team"/>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group-inner">
                                                        <div class="row">
                                                        
                                                            <div class="col-lg-12" style="padding-right: 0px !important; padding-left: 0px !important">
                                                                <div class="col-lg-4">
                                                                <label style="float:left;padding-left:0px">Contract Number </label>
                                                                    <input type="text" name="contact_number" id="contact_number" class="form-control"
                                                                        placeholder="Contract Number"/>
                                                                </div>
                                                                <div class="col-lg-4">
                                                                <label style="float:left;padding-left:0px">Start Date </label>
                                                                    <input type="date" name="start_date" id="start_date" class="form-control"
                                                                        placeholder="Start Date"/>
                                                                </div>
                                                                <div class="col-lg-4">
                                                                <label style="float:left;padding-left:0px">End Date </label>
                                                                    <input type="date" name="end_date" id="end_date" class="form-control"
                                                                        placeholder="End Date"/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group-inner">
                                                        <div class="row">
                                                            <label style="float:left;padding-left:15px">Company Name <span class="required">*</span></label>
                                                            <div class="col-lg-12">
                                                                <?php
                                                                    $company = "SELECT * FROM tbl_company";
                                                                    $resultcompany = mysqli_query($link, $company);
                                                                ?>
                                                                <select id="company_set" style="width: 100% !important;" name="company" class="form-select" required>
                                                                <option selected disabled  value="">Choose...</option>
                                                                <?php while($row = mysqli_fetch_array($resultcompany)):;?>
                                                                <option value="<?php echo $row['c_id'];?>"><?php echo $row['c_name']; ?></option>
                                                                <?php endwhile; ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    
                                                    
                                                    <div class="form-group-inner">
                                                        <div class="row">
                                                            <label style="float:left;padding-left:15px">Partner <span class="required">*</span></label>
                                                        
                                                            <a style="float: right; font-size: 12px;" href="#" id="addPartnerLink">[+ Add Partner]</a>
                                
                                                        
                                                            
                                                            <div class="col-lg-12" id="partnerDropdown">
                                                            
                                                                    <?php
                                                                    $end_user = "SELECT * FROM tbl_end_user";
                                                                    $resultenduser = mysqli_query($link, $end_user);
                                                                ?>
                                                                <select id="partner_set" style="width: 100% !important;" name="partner" class="form-select">
                                                                <option selected disabled  value="">Select 'Nill' if it is Direct Customer...</option>
                                                                <?php while($row = mysqli_fetch_array($resultenduser)):;?>
                                                                <option value="<?php echo $row['end_user_id'];?>">[<?php echo $row['customer_code']; ?>] <?php echo $row['company_name']; ?></option>
                                                                <?php endwhile; ?>
                                                                </select>
                                                            
                                                            </div>

                                                            <div class="col-lg-12" id="addPartnerForm" style="padding-right: 0px !important; padding-left: 0px !important; display: none;">
                                                                <!-- Your form markup for adding a new partner goes here -->
                                                                <div class="col-lg-3">
                                                                
                                                                    <input type="text" name="customer_code_partner" id="customer_code_partner" class="form-control checking_customer_code"
                                                                        placeholder="Customer Code"/>
                                                                        <small class="error_cc" style="color: red;"></small>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                
                                                                    <input type="text" name="company_name_partner" id="company_name_partner" class="form-control"
                                                                        placeholder="Company Name"/>
                                                                </div>
                                                            </div>
                                                            
                                                              

                                                        </div>
                                                    </div>

                                                    <div class="form-group-inner">
                                                        <div class="row">
                                                            <label style="float:left;padding-left:15px">End User <span class="required">*</span></label>
                                                            <!-- <a style="float: right; font-size: 12px;" href="#" data-toggle="modal" data-target="#addEndUser">[+ Add End User]</a> -->
                                                            <a style="float: right; font-size: 12px;" href="#" id="addEndUserLink">[+ Add End User]</a>
                                

                                                            <div class="col-lg-12" id="enduserDropdown">
                                                                <!-- <input type="text" name="end_user" id="end_user" class="form-control"
                                                                    placeholder="End User" required/> -->
                                                                    <?php
                                                                    $end_user = "SELECT * FROM tbl_end_user";
                                                                    $resultenduser = mysqli_query($link, $end_user);
                                                                ?>
                                                                <select id="end_user_set" style="width: 100% !important;" name="end_user" class="form-select">
                                                                <option selected disabled  value="">Choose...</option>
                                                                <?php while($row = mysqli_fetch_array($resultenduser)):;?>
                                                                <option value="<?php echo $row['end_user_id'];?>">[<?php echo $row['customer_code']; ?>] <?php echo $row['company_name']; ?></option>
                                                                <?php endwhile; ?>
                                                                </select>
                                                            </div>

                                                            <div class="col-lg-12" id="addEndUserForm" style="padding-right: 0px !important; padding-left: 0px !important; display: none;">
                                                                <!-- Your form markup for adding a new partner goes here -->
                                                                <div class="col-lg-3">
                                                                
                                                                    <input type="text" name="customer_code_end_user" id="customer_code_end_user" class="form-control checking_customer_code_eu"
                                                                        placeholder="Customer Code"/>
                                                                        <small class="error_cc_eu" style="color: red;"></small>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                
                                                                    <input type="text" name="company_name_end_user" id="company_name_end_user" class="form-control"
                                                                        placeholder="Company Name"/>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                   

                                                   


                                                    <div class="form-group-inner">
                                                        <div class="row">
                                                            <label style="float:left;padding-left:15px">End User Contact </label>
                                                            <div class="col-lg-12">
                                                                <input type="text" name="end_user_contact" id="end_user_contact" class="form-control"
                                                                    placeholder="PIC Name, Contact Num, Email"/>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group-inner">
                                                        <div class="row">
                                                            <label style="float:left;padding-left:15px">Category <span class="required">*</span></label>
                                                            <div class="col-lg-12">
                                                                <?php
                                                                    $category = "SELECT * FROM tbl_category";
                                                                    $resultcategory = mysqli_query($link, $category);
                                                                ?>
                                                                <select id="categoryId_set" style="width: 100% !important;" name="categoryId" class="form-select" required>
                                                                <option selected disabled  value="">Choose...</option>
                                                                <?php while($row = mysqli_fetch_array($resultcategory)):;?>
                                                                <option value="<?php echo $row['cId'];?>"><?php echo $row['category_name']; ?></option>
                                                                <?php endwhile; ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                
                                                    
                                                    <div class="form-group-inner">
                                                        <div class="row">
                                                            <label style="float:left;padding-left:15px">Job Scope</label>
                                                            <div class="col-lg-12">
                                                                <textarea class="form-control" rows="4" cols="10" name="job_scope" id="job_scope" placeholder="ex. job scope."></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- <div class="form-group-inner">
                                                        <div class="row">
                                                            <label style="float:left;padding-left:15px">POC (optional) </label>
                                                            <div class="col-lg-12" style="text-align: left !important;">
                                                                <input name="poc" type="hidden" id="poc" value="0">
                                                                <input type="checkbox" name="poc" id="poc" value="1"/>
                                                            </div>
                                                        </div>
                                                    </div> -->

                                                    
                                                   
                                                    <!-- <div class="form-group-inner">
                                                        <div class="row">
                                                            <label style="float:left;padding-left:15px">Upload Purchase Order</label>
                                                            <div class="col-lg-12">
                                                            <input multiple type="file" name="upload_purchase[]" id="upload_purchase" accept="application/pdf" class="form-control"/>
                                                            </div>
                                                        </div>
                                                    </div> -->
                                                    <div class="form-group-inner">
                                                        <div class="row">
                                                            <div class="col-lg-12">
                                                                <div class="btn-group project-list-ad">
                                                                <button type="submit" id="add-project" name="add-project" class="btn btn-primary submit-button-project"><i
                                                                            class="fa fa-paper-plane"></i> Submit</button>
                                                                
                                                                </div>
                                                                <div class="loader" style="display: none;">
                                                                    This may take a while. Please wait..<br>
                                                                    <!-- <img src="../img/load.gif" alt="" style="width: 50px;height:50px;"> -->
                                                                    
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>

                                                <!-- model popup edit role -->
                                                <!-- The Modal -->
                                                <!-- <div class="modal fade" id="addPartner" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            
                                                            <div class="modal-header">
                                                            <h4 class="modal-title">Create New Partner</h4>
                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                            </div>

                                                            <form id="userForm" method="post">
                                                        
                                                            
                                                                <div class="modal-body">

                                                                   
                                                                    <div class="row mb-3">
                                                                        <label for="username" class="col-sm-2 col-form-label">Customer Code</span></label>
                                                                        <div class="col-sm-10">
                                                                        <input type="text" name="customer_code" id="customer_code" class="form-control" placeholder="Customer code">
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label for="username" class="col-sm-2 col-form-label">Company Name <span class="required">*</span></label>
                                                                        <div class="col-sm-10">
                                                                        <input type="text" name="company_name" id="company_name" class="form-control" placeholder="Company name" required/>
                                                                        </div>
                                                                    </div>
                                                                    

                                                                </div>
                                                                
                                                            
                                                                <div class="modal-footer">
                                                                
                                                                    <button type="submit" name="add-partner" class="btn btn-primary"><i
                                                                                        class="fa fa-paper-plane"></i> Submit</button>
                                                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                                </div>

                                                            </form>

                                                        </div>
                                                    </div>
                                                </div> -->
                                                <!-- end model popup -->

                                                <!-- model popup edit role -->
                                                <!-- The Modal -->
                                                <div class="modal fade" id="addEndUser" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            
                                                            <div class="modal-header">
                                                            <h4 class="modal-title">Create New End User</h4>
                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                            </div>

                                                            <form id="userFormuser" method="post">
                                                        
                                                            
                                                                <div class="modal-body">
                                                                    
                                                                    <div class="row mb-3">
                                                                        <label for="username" class="col-sm-2 col-form-label">Customer Code</span></label>
                                                                        <div class="col-sm-10">
                                                                        <input type="text" name="customer_code" id="customer_code" class="form-control" placeholder="Customer code">
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label for="username" class="col-sm-2 col-form-label">Company Name <span class="required">*</span></label>
                                                                        <div class="col-sm-10">
                                                                        <input type="text" name="company_name" id="company_name" class="form-control" placeholder="Company name" required/>
                                                                        </div>
                                                                    </div>
                                                                    

                                                                </div>
                                                                
                                                            
                                                                <div class="modal-footer">
                                                                
                                                                    <button type="submit" name="add-partner" class="btn btn-primary"><i
                                                                                        class="fa fa-paper-plane"></i> Submit</button>
                                                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                                </div>

                                                            </form>

                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- end model popup -->

                                            </div>
                                        </div>

                                        <div class="col-lg-3">
                                        </div>
                                    
                                        
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Static Table End -->
            <?php
        }
   ?>
   

    
    
    <?php
        if($role == "2"){
            ?>
             <!-- Static Table Start -->
            <div class="data-table-area mg-b-15">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="sparkline13-list shadow-reset">
                                <div class="sparkline13-hd">
                                    <div class="main-sparkline13-hd">
                                        <h1><i class="fa big-icon fa-folder-open"></i> Project With Professional Services</h1>
                                    </div>
                                </div>
                                <div class="sparkline13-graph">
                                    <div class="datatable-dashv1-list custom-datatable-overright">

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <table id="table" data-toggle="table" data-pagination="true" data-search="true"
                                                    data-show-export="true" data-toolbar="#toolbar">
                                                    <thead>
                                                        <tr>
                                                            <!-- <th data-field="state" data-checkbox="true"></th> -->
                                                            <th>No</th>
                                                            <th>Project Name</th>
                                                            <th>Company</th>
                                                            <th>Category</th>
                                                            <th>Project Status</th>
                                                            <th>Approved</th>
                                                            <th>Approved</th>
                                                            <th>Acknowledged</th>
                                                            <th>Completed</th>
                                                            <th>Rejected</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php

                                                        $resultp = mysqli_query($link, "SELECT * FROM tbl_project JOIN tbl_approval ON tbl_project.pId=tbl_approval.pIdP JOIN tbl_category ON tbl_project.categoryId=tbl_category.cId JOIN tbl_company ON tbl_project.company=tbl_company.c_id WHERE poc='0' AND userIdPJ='$idm' ORDER BY pId DESC");
                                                        $count = 0;

                                                        if(mysqli_num_rows($resultp) > 0){

                                                        while($rowu = mysqli_fetch_array($resultp)){
                                                            $count++;

                                                            
                                                        ?>
                                                        <tr>
                                                            <!-- <td></td> -->
                                                            <td><?php echo $count; ?></td>
                                                            <td>
                                                                <a class="link" href="detail.php?project=<?php echo $rowu['pId'] ?>"><?php echo $rowu['project_name'] ?></a>  
                                                            </td>
                                                            <td><?php echo $rowu['c_name']; ?></td>
                                                            <td><?php echo $rowu['category_name']; ?></td>
                                                            <td>
                                                                <?php
                                                                if($rowu['statusP'] == 0){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-rejected">Rejected</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 1){  
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-new-project">New Project</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 2){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-approved">Approved</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 3){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-acknowledge">Acknowledged</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 4){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-in-progress">In Progress</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 5){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-completed">Completed</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 6){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-invoice">Invoiced</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 7){
                                                                echo '<p style="color: white;" class="badge rounded-pill bg-on-hold">On Hold</p>';
                                                                    
                                                                }
                                                            ?>
                                                            </td>

                                                            <td><?php if($rowu['statusP'] != 0) echo $rowu['app1_name']; ?><br><?php if($rowu['statusP'] != 0) echo $rowu['date_approval1']; ?></td>
                                                            <td><?php if($rowu['statusP'] != 0) echo $rowu['app2_name']; ?><br><?php if($rowu['statusP'] != 0) echo $rowu['date_approval2']; ?></td>
                                                            <td><?php if($rowu['statusP'] != 0) echo $rowu['ack_name']; ?><br><?php if($rowu['statusP'] != 0) echo $rowu['ack_date']; ?></td>

                                                            <td><?php echo $rowu['completed_name']; ?><br><?php echo $rowu['completed_date']; ?></td>
                                                            <td><?php if($rowu['statusP'] == 0) echo $rowu['rejected_name']; ?><br><?php if($rowu['statusP'] == 0) echo $rowu['rejected_date']; ?></td>
                                                        
                                                        </tr>
                                                        <?php
                                                            }
                                                        }
                                                ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Static Table End -->

            <!-- Static Table Start -->
            <div class="data-table-area mg-b-15">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="sparkline13-list shadow-reset">
                            <div class="sparkline13-hd">
                                <div class="main-sparkline13-hd">
                                    <h1><i class="fa big-icon fa-folder-open"></i> Proof of Concept Project Status</h1>
                                </div>
                            </div>
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <table id="table" data-toggle="table" data-pagination="true" data-search="true"
                                                data-show-export="true" data-toolbar="#toolbar">
                                                <thead>
                                                    <tr>
                                                        <!-- <th data-field="state" data-checkbox="true"></th> -->
                                                        <th>No</th>
                                                        <th>Project Name</th>
                                                        <th>Company</th>
                                                        <th>Category</th>
                                                        <th>Project Status</th>
                                                        
                                                        
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php

                                                    $result = mysqli_query($link, "SELECT * FROM tbl_project JOIN tbl_category ON tbl_category.cId=tbl_project.categoryId JOIN tbl_company ON tbl_project.company=tbl_company.c_id WHERE poc='1' AND userIdPJ='$idm' ORDER BY pId DESC");
                                                    $count = 0;

                                                    if(mysqli_num_rows($result) > 0){

                                                    while($rowu = mysqli_fetch_array($result)){
                                                        $count++;
                                                    ?>
                                                    <tr>
                                                        <!-- <td></td> -->
                                                        <td><?php echo $count; ?></td>
                                                        <td>
                                                            <a class="link" href="detail.php?project=<?php echo $rowu['pId'] ?>"><?php echo $rowu['project_name'] ?></a>  
                                                        </td>
                                                        <td><?php echo $rowu['c_name']; ?></td>
                                                        <td><?php echo $rowu['category_name']; ?></td>
                                                        
                                                        <td>
                                                                <?php
                                                                if($rowu['statusP'] == 0){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-rejected">Rejected</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 1){  
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-new-project">New Project</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 2){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-approved">Approved</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 3){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-acknowledge">Acknowledged</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 4){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-in-progress">In Progress</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 5){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-completed">Completed</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 6){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-invoice">Invoiced</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 7){
                                                                echo '<p style="color: white;" class="badge rounded-pill bg-on-hold">On Hold</p>';
                                                                    
                                                                }
                                                            ?>
                                                            </td>
        
                                                    </tr>
                                                    <?php
                                                        }
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            <!-- Static Table End -->

            <!-- Static Table Start -->
            <div class="data-table-area mg-b-15">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="sparkline13-list shadow-reset">
                            <div class="sparkline13-hd">
                                <div class="main-sparkline13-hd">
                                    <h1><i class="fa big-icon fa-folder-open"></i> Project Without Professional Services</h1>
                                </div>
                            </div>
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <table id="table" data-toggle="table" data-pagination="true" data-search="true"
                                                data-show-export="true" data-toolbar="#toolbar">
                                                <thead>
                                                    <tr>
                                                        <!-- <th data-field="state" data-checkbox="true"></th> -->
                                                        <th>No</th>
                                                        <th>Project Name</th>
                                                        <th>Company</th>
                                                        <th>Category</th>
                                                        <th>Project Status</th>
                                                        <th>Approved</th>
                                                        
                                                        
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php

                                                    $result = mysqli_query($link, "SELECT * FROM tbl_project JOIN tbl_category ON tbl_category.cId=tbl_project.categoryId JOIN tbl_approval ON tbl_project.pId=tbl_approval.pIdP JOIN tbl_company ON tbl_project.company=tbl_company.c_id WHERE poc='2' AND userIdPJ='$idm' ORDER BY pId DESC");
                                                    $count = 0;

                                                    if(mysqli_num_rows($result) > 0){

                                                    while($rowu = mysqli_fetch_array($result)){
                                                        $count++;
                                                    ?>
                                                    <tr>
                                                        <!-- <td></td> -->
                                                        <td><?php echo $count; ?></td>
                                                        <td>
                                                            <a class="link" href="detail.php?project=<?php echo $rowu['pId'] ?>"><?php echo $rowu['project_name'] ?></a>  
                                                        </td>
                                                        <td><?php echo $rowu['c_name']; ?></td>
                                                        <td><?php echo $rowu['category_name']; ?></td>
                                                        
                                                        <td>
                                                                <?php
                                                                if($rowu['statusP'] == 0){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-rejected">Rejected</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 1){  
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-new-project">New Project</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 2){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-approved">Approved</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 3){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-acknowledge">Acknowledged</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 4){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-in-progress">In Progress</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 5){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-completed">Completed</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 6){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-invoice">Invoiced</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 7){
                                                                echo '<p style="color: white;" class="badge rounded-pill bg-on-hold">On Hold</p>';
                                                                    
                                                                }
                                                            ?>
                                                            </td>
                                                            <td><?php if($rowu['statusP'] != 0) echo $rowu['app1_name']; ?><br><?php if($rowu['statusP'] != 0) echo $rowu['date_approval1']; ?></td>
        
        
                                                    </tr>
                                                    <?php
                                                        }
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            <!-- Static Table End -->

            <?php
        }else if($role == "1" || $role == "3" || $role == "4" || $role == "5" || $role == "6"){
            ?>
             <!-- Static Table Start -->
            <div class="data-table-area mg-b-15">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="sparkline13-list shadow-reset">
                                <div class="sparkline13-hd">
                                    <div class="main-sparkline13-hd">
                                        <h1><i class="fa big-icon fa-folder-open"></i> Project With Professional Services</h1>
                                    </div>
                                </div>
                                <div class="sparkline13-graph">
                                    <div class="datatable-dashv1-list custom-datatable-overright">

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <table id="table" data-toggle="table" data-pagination="true" data-search="true"
                                                    data-show-export="true" data-toolbar="#toolbar">
                                                    <thead>
                                                        <tr>
                                                            <!-- <th data-field="state" data-checkbox="true"></th> -->
                                                            <th>No</th>
                                                            <th>Project Name</th>
                                                            <th>Company</th>
                                                            <th>Category</th>
                                                            <th>Project Status</th>
                                                            <th>Approved</th>
                                                            <th>Approved</th>
                                                            <th>Acknowledged</th>
                                                            <th>Completed</th>
                                                            <th>Rejected</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php

                                                        $resultp = mysqli_query($link, "SELECT * FROM tbl_project JOIN tbl_approval ON tbl_project.pId=tbl_approval.pIdP JOIN tbl_category ON tbl_project.categoryId=tbl_category.cId JOIN tbl_company ON tbl_project.company=tbl_company.c_id WHERE poc='0' ORDER BY pId DESC");
                                                        $count = 0;

                                                        if(mysqli_num_rows($resultp) > 0){

                                                        while($rowu = mysqli_fetch_array($resultp)){
                                                            $count++;

                                                            
                                                        ?>
                                                        <tr>
                                                            <!-- <td></td> -->
                                                            <td><?php echo $count; ?></td>
                                                            <td>
                                                                <a class="link" href="detail.php?project=<?php echo $rowu['pId'] ?>"><?php echo $rowu['project_name'] ?></a>  
                                                            </td>
                                                            <td><?php echo $rowu['c_name']; ?></td>
                                                            <td><?php echo $rowu['category_name']; ?></td>
                                                            <td>
                                                                <?php
                                                                if($rowu['statusP'] == 0){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-rejected">Rejected</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 1){  
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-new-project">New Project</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 2){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-approved">Approved</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 3){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-acknowledge">Acknowledged</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 4){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-in-progress">In Progress</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 5){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-completed">Completed</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 6){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-invoice">Invoiced</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 7){
                                                                echo '<p style="color: white;" class="badge rounded-pill bg-on-hold">On Hold</p>';
                                                                    
                                                                }
                                                            ?>
                                                            </td>

                                                            <td><?php if($rowu['statusP'] != 0) echo $rowu['app1_name']; ?><br><?php if($rowu['statusP'] != 0) echo $rowu['date_approval1']; ?></td>
                                                            <td><?php if($rowu['statusP'] != 0) echo $rowu['app2_name']; ?><br><?php if($rowu['statusP'] != 0) echo $rowu['date_approval2']; ?></td>
                                                            <td><?php if($rowu['statusP'] != 0) echo $rowu['ack_name']; ?><br><?php if($rowu['statusP'] != 0) echo $rowu['ack_date']; ?></td>

                                                            <td><?php echo $rowu['completed_name']; ?><br><?php echo $rowu['completed_date']; ?></td>
                                                            <td><?php if($rowu['statusP'] == 0) echo $rowu['rejected_name']; ?><br><?php if($rowu['statusP'] == 0) echo $rowu['rejected_date']; ?></td>
                                                        
                                                        </tr>
                                                        <?php
                                                            }
                                                        }
                                                ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Static Table End -->

            <!-- Static Table Start -->
            <div class="data-table-area mg-b-15">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="sparkline13-list shadow-reset">
                            <div class="sparkline13-hd">
                                <div class="main-sparkline13-hd">
                                    <h1><i class="fa big-icon fa-folder-open"></i> Proof of Concept Project Status</h1>
                                </div>
                            </div>
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <table id="table" data-toggle="table" data-pagination="true" data-search="true"
                                                data-show-export="true" data-toolbar="#toolbar">
                                                <thead>
                                                    <tr>
                                                        <!-- <th data-field="state" data-checkbox="true"></th> -->
                                                        <th>No</th>
                                                        <th>Project Name</th>
                                                        <th>Company</th>
                                                        <th>Category</th>
                                                        <th>Project Status</th>
                                                        
                                                        
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php

                                                    $result = mysqli_query($link, "SELECT * FROM tbl_project JOIN tbl_category ON tbl_category.cId=tbl_project.categoryId JOIN tbl_company ON tbl_project.company=tbl_company.c_id WHERE poc='1' ORDER BY pId DESC");
                                                    $count = 0;

                                                    if(mysqli_num_rows($result) > 0){

                                                    while($rowu = mysqli_fetch_array($result)){
                                                        $count++;
                                                    ?>
                                                    <tr>
                                                        <!-- <td></td> -->
                                                        <td><?php echo $count; ?></td>
                                                        <td>
                                                            <a class="link" href="detail.php?project=<?php echo $rowu['pId'] ?>"><?php echo $rowu['project_name'] ?></a>  
                                                        </td>
                                                        <td><?php echo $rowu['c_name']; ?></td>
                                                        <td><?php echo $rowu['category_name']; ?></td>
                                                        
                                                        <td>
                                                                <?php
                                                                if($rowu['statusP'] == 0){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-rejected">Rejected</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 1){  
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-new-project">New Project</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 2){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-approved">Approved</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 3){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-acknowledge">Acknowledged</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 4){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-in-progress">In Progress</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 5){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-completed">Completed</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 6){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-invoice">Invoiced</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 7){
                                                                echo '<p style="color: white;" class="badge rounded-pill bg-on-hold">On Hold</p>';
                                                                    
                                                                }
                                                            ?>
                                                            </td>
        
                                                    </tr>
                                                    <?php
                                                        }
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            <!-- Static Table End -->

            <!-- Static Table Start -->
            <div class="data-table-area mg-b-15">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="sparkline13-list shadow-reset">
                            <div class="sparkline13-hd">
                                <div class="main-sparkline13-hd">
                                    <h1><i class="fa big-icon fa-folder-open"></i> Project Without Professional Services</h1>
                                </div>
                            </div>
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <table id="table" data-toggle="table" data-pagination="true" data-search="true"
                                                data-show-export="true" data-toolbar="#toolbar">
                                                <thead>
                                                    <tr>
                                                        <!-- <th data-field="state" data-checkbox="true"></th> -->
                                                        <th>No</th>
                                                        <th>Project Name</th>
                                                        <th>Company</th>
                                                        <th>Category</th>
                                                        <th>Project Status</th>
                                                        <th>Approved</th>
                                                        
                                                        
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php

                                                    $result = mysqli_query($link, "SELECT * FROM tbl_project JOIN tbl_category ON tbl_category.cId=tbl_project.categoryId JOIN tbl_approval ON tbl_project.pId=tbl_approval.pIdP JOIN tbl_company ON tbl_project.company=tbl_company.c_id WHERE poc='2' ORDER BY pId DESC");
                                                    $count = 0;

                                                    if(mysqli_num_rows($result) > 0){

                                                    while($rowu = mysqli_fetch_array($result)){
                                                        $count++;
                                                    ?>
                                                    <tr>
                                                        <!-- <td></td> -->
                                                        <td><?php echo $count; ?></td>
                                                        <td>
                                                            <a class="link" href="detail.php?project=<?php echo $rowu['pId'] ?>"><?php echo $rowu['project_name'] ?></a>  
                                                        </td>
                                                        <td><?php echo $rowu['c_name']; ?></td>
                                                        <td><?php echo $rowu['category_name']; ?></td>
                                                        
                                                        <td>
                                                                <?php
                                                                if($rowu['statusP'] == 0){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-rejected">Rejected</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 1){  
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-new-project">New Project</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 2){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-approved">Approved</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 3){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-acknowledge">Acknowledged</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 4){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-in-progress">In Progress</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 5){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-completed">Completed</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 6){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-invoice">Invoiced</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 7){
                                                                echo '<p style="color: white;" class="badge rounded-pill bg-on-hold">On Hold</p>';
                                                                    
                                                                }
                                                            ?>
                                                            </td>
                                                            <td><?php if($rowu['statusP'] != 0) echo $rowu['app1_name']; ?><br><?php if($rowu['statusP'] != 0) echo $rowu['date_approval1']; ?></td>
        
                                                    </tr>
                                                    <?php
                                                        }
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            <!-- Static Table End -->

            <?php
        }else if($role == "7"){
            ?>
             <!-- Static Table Start -->
            <div class="data-table-area mg-b-15">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="sparkline13-list shadow-reset">
                                <div class="sparkline13-hd">
                                    <div class="main-sparkline13-hd">
                                        <h1><i class="fa big-icon fa-folder-open"></i> Project With Professional Services</h1>
                                    </div>
                                </div>
                                <div class="sparkline13-graph">
                                    <div class="datatable-dashv1-list custom-datatable-overright">

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <table id="table" data-toggle="table" data-pagination="true" data-search="true"
                                                    data-show-export="true" data-toolbar="#toolbar">
                                                    <thead>
                                                        <tr>
                                                            <!-- <th data-field="state" data-checkbox="true"></th> -->
                                                            <th>No</th>
                                                            <th>Project Name</th>
                                                            <th>Company</th>
                                                            <th>Category</th>
                                                            <th>Project Status</th>
                                                            <th>Approved</th>
                                                            <th>Approved</th>
                                                            <th>Acknowledged</th>
                                                            <th>Completed</th>
                                                            <th>Rejected</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php

                                                        $resultp = mysqli_query($link, "SELECT * FROM tbl_project JOIN tbl_approval ON tbl_project.pId=tbl_approval.pIdP JOIN tbl_category ON tbl_project.categoryId=tbl_category.cId JOIN tbl_company ON tbl_project.company=tbl_company.c_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE poc='0' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId DESC");
                                                        $count = 0;

                                                        if(mysqli_num_rows($resultp) > 0){

                                                        while($rowu = mysqli_fetch_array($resultp)){
                                                            $count++;

                                                            
                                                        ?>
                                                        <tr>
                                                            <!-- <td></td> -->
                                                            <td><?php echo $count; ?></td>
                                                            <td>
                                                                <a class="link" href="detail.php?project=<?php echo $rowu['pId'] ?>"><?php echo $rowu['project_name'] ?></a>  
                                                            </td>
                                                            <td><?php echo $rowu['c_name']; ?></td>
                                                            <td><?php echo $rowu['category_name']; ?></td>
                                                            <td>
                                                                <?php
                                                                if($rowu['statusP'] == 0){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-rejected">Rejected</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 1){  
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-new-project">New Project</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 2){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-approved">Approved</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 3){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-acknowledge">Acknowledged</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 4){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-in-progress">In Progress</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 5){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-completed">Completed</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 6){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-invoice">Invoiced</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 7){
                                                                echo '<p style="color: white;" class="badge rounded-pill bg-on-hold">On Hold</p>';
                                                                    
                                                                }
                                                            ?>
                                                            </td>

                                                            <td><?php if($rowu['statusP'] != 0) echo $rowu['app1_name']; ?><br><?php if($rowu['statusP'] != 0) echo $rowu['date_approval1']; ?></td>
                                                            <td><?php if($rowu['statusP'] != 0) echo $rowu['app2_name']; ?><br><?php if($rowu['statusP'] != 0) echo $rowu['date_approval2']; ?></td>
                                                            <td><?php if($rowu['statusP'] != 0) echo $rowu['ack_name']; ?><br><?php if($rowu['statusP'] != 0) echo $rowu['ack_date']; ?></td>

                                                            <td><?php echo $rowu['completed_name']; ?><br><?php echo $rowu['completed_date']; ?></td>
                                                            <td><?php if($rowu['statusP'] == 0) echo $rowu['rejected_name']; ?><br><?php if($rowu['statusP'] == 0) echo $rowu['rejected_date']; ?></td>
                                                        
                                                        </tr>
                                                        <?php
                                                            }
                                                        }
                                                ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Static Table End -->

            <!-- Static Table Start -->
            <div class="data-table-area mg-b-15">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="sparkline13-list shadow-reset">
                            <div class="sparkline13-hd">
                                <div class="main-sparkline13-hd">
                                    <h1><i class="fa big-icon fa-folder-open"></i> Proof of Concept Project Status</h1>
                                </div>
                            </div>
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <table id="table" data-toggle="table" data-pagination="true" data-search="true"
                                                data-show-export="true" data-toolbar="#toolbar">
                                                <thead>
                                                    <tr>
                                                        <!-- <th data-field="state" data-checkbox="true"></th> -->
                                                        <th>No</th>
                                                        <th>Project Name</th>
                                                        <th>Company</th>
                                                        <th>Category</th>
                                                        <th>Project Status</th>
                                                        
                                                        
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php

                                                    $result = mysqli_query($link, "SELECT * FROM tbl_project JOIN tbl_category ON tbl_category.cId=tbl_project.categoryId JOIN tbl_company ON tbl_project.company=tbl_company.c_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE poc='1' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId DESC");
                                                    $count = 0;

                                                    if(mysqli_num_rows($result) > 0){

                                                    while($rowu = mysqli_fetch_array($result)){
                                                        $count++;
                                                    ?>
                                                    <tr>
                                                        <!-- <td></td> -->
                                                        <td><?php echo $count; ?></td>
                                                        <td>
                                                            <a class="link" href="detail.php?project=<?php echo $rowu['pId'] ?>"><?php echo $rowu['project_name'] ?></a>  
                                                        </td>
                                                        <td><?php echo $rowu['c_name']; ?></td>
                                                        <td><?php echo $rowu['category_name']; ?></td>
                                                        
                                                        <td>
                                                                <?php
                                                                if($rowu['statusP'] == 0){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-rejected">Rejected</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 1){  
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-new-project">New Project</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 2){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-approved">Approved</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 3){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-acknowledge">Acknowledged</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 4){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-in-progress">In Progress</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 5){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-completed">Completed</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 6){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-invoice">Invoiced</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 7){
                                                                echo '<p style="color: white;" class="badge rounded-pill bg-on-hold">On Hold</p>';
                                                                    
                                                                }
                                                            ?>
                                                            </td>
                                                    </tr>
                                                    <?php
                                                        }
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            <!-- Static Table End -->

            
            <?php
        }else{
            ?>
             <!-- Static Table Start -->
            <div class="data-table-area mg-b-15">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="sparkline13-list shadow-reset">
                                <div class="sparkline13-hd">
                                    <div class="main-sparkline13-hd">
                                        <h1><i class="fa big-icon fa-folder-open"></i> Project With Professional Services</h1>
                                    </div>
                                </div>
                                <div class="sparkline13-graph">
                                    <div class="datatable-dashv1-list custom-datatable-overright">

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <table id="table" data-toggle="table" data-pagination="true" data-search="true"
                                                    data-show-export="true" data-toolbar="#toolbar">
                                                    <thead>
                                                        <tr>
                                                            <!-- <th data-field="state" data-checkbox="true"></th> -->
                                                            <th>No</th>
                                                            <th>Project Name</th>
                                                            <th>Company</th>
                                                            <th>Category</th>
                                                            <th>Project Status</th>
                                                            <th>Approved</th>
                                                            <th>Approved</th>
                                                            <th>Acknowledged</th>
                                                            <th>Completed</th>
                                                            <th>Rejected</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php

                                                        $resultp = mysqli_query($link, "SELECT * FROM tbl_project JOIN tbl_approval ON tbl_project.pId=tbl_approval.pIdP JOIN tbl_category ON tbl_project.categoryId=tbl_category.cId JOIN tbl_company ON tbl_project.company=tbl_company.c_id WHERE poc='0' AND userIdPJ='$idm' ORDER BY pId DESC");
                                                        $count = 0;

                                                        if(mysqli_num_rows($resultp) > 0){

                                                        while($rowu = mysqli_fetch_array($resultp)){
                                                            $count++;

                                                            
                                                        ?>
                                                        <tr>
                                                            <!-- <td></td> -->
                                                            <td><?php echo $count; ?></td>
                                                            <td>
                                                                <a class="link" href="detail.php?project=<?php echo $rowu['pId'] ?>"><?php echo $rowu['project_name'] ?></a>  
                                                            </td>
                                                            <td><?php echo $rowu['c_name']; ?></td>
                                                            <td><?php echo $rowu['category_name']; ?></td>
                                                            <td>
                                                                <?php
                                                                if($rowu['statusP'] == 0){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-rejected">Rejected</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 1){  
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-new-project">New Project</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 2){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-approved">Approved</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 3){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-acknowledge">Acknowledged</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 4){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-in-progress">In Progress</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 5){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-completed">Completed</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 6){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-invoice">Invoiced</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 7){
                                                                echo '<p style="color: white;" class="badge rounded-pill bg-on-hold">On Hold</p>';
                                                                    
                                                                }
                                                            ?>
                                                            </td>

                                                            <td><?php if($rowu['statusP'] != 0) echo $rowu['app1_name']; ?><br><?php if($rowu['statusP'] != 0) echo $rowu['date_approval1']; ?></td>
                                                            <td><?php if($rowu['statusP'] != 0) echo $rowu['app2_name']; ?><br><?php if($rowu['statusP'] != 0) echo $rowu['date_approval2']; ?></td>
                                                            <td><?php if($rowu['statusP'] != 0) echo $rowu['ack_name']; ?><br><?php if($rowu['statusP'] != 0) echo $rowu['ack_date']; ?></td>

                                                            <td><?php echo $rowu['completed_name']; ?><br><?php echo $rowu['completed_date']; ?></td>
                                                            <td><?php if($rowu['statusP'] == 0) echo $rowu['rejected_name']; ?><br><?php if($rowu['statusP'] == 0) echo $rowu['rejected_date']; ?></td>
                                                        
                                                        </tr>
                                                        <?php
                                                            }
                                                        }
                                                ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Static Table End -->

            <!-- Static Table Start -->
            <div class="data-table-area mg-b-15">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="sparkline13-list shadow-reset">
                            <div class="sparkline13-hd">
                                <div class="main-sparkline13-hd">
                                    <h1><i class="fa big-icon fa-folder-open"></i> Proof of Concept Project Status</h1>
                                </div>
                            </div>
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <table id="table" data-toggle="table" data-pagination="true" data-search="true"
                                                data-show-export="true" data-toolbar="#toolbar">
                                                <thead>
                                                    <tr>
                                                        <!-- <th data-field="state" data-checkbox="true"></th> -->
                                                        <th>No</th>
                                                        <th>Project Name</th>
                                                        <th>Company</th>
                                                        <th>Category</th>
                                                        <th>Project Status</th>
                                                        
                                                        
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php

                                                    $result = mysqli_query($link, "SELECT * FROM tbl_project JOIN tbl_category ON tbl_category.cId=tbl_project.categoryId JOIN tbl_company ON tbl_project.company=tbl_company.c_id WHERE poc='1' AND userIdPJ='$idm' ORDER BY pId DESC");
                                                    $count = 0;

                                                    if(mysqli_num_rows($result) > 0){

                                                    while($rowu = mysqli_fetch_array($result)){
                                                        $count++;
                                                    ?>
                                                    <tr>
                                                        <!-- <td></td> -->
                                                        <td><?php echo $count; ?></td>
                                                        <td>
                                                            <a class="link" href="detail.php?project=<?php echo $rowu['pId'] ?>"><?php echo $rowu['project_name'] ?></a>  
                                                        </td>
                                                        <td><?php echo $rowu['c_name']; ?></td>
                                                        <td><?php echo $rowu['category_name']; ?></td>
                                                        
                                                        <td>
                                                                <?php
                                                                if($rowu['statusP'] == 0){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-rejected">Rejected</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 1){  
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-new-project">New Project</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 2){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-approved">Approved</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 3){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-acknowledge">Acknowledged</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 4){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-in-progress">In Progress</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 5){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-completed">Completed</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 6){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-invoice">Invoiced</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 7){
                                                                echo '<p style="color: white;" class="badge rounded-pill bg-on-hold">On Hold</p>';
                                                                    
                                                                }
                                                            ?>
                                                            </td>
        
                                                    </tr>
                                                    <?php
                                                        }
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            <!-- Static Table End -->

             <!-- Static Table Start -->
             <div class="data-table-area mg-b-15">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="sparkline13-list shadow-reset">
                            <div class="sparkline13-hd">
                                <div class="main-sparkline13-hd">
                                    <h1><i class="fa big-icon fa-folder-open"></i> Project Without Professional Services</h1>
                                </div>
                            </div>
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <table id="table" data-toggle="table" data-pagination="true" data-search="true"
                                                data-show-export="true" data-toolbar="#toolbar">
                                                <thead>
                                                    <tr>
                                                        <!-- <th data-field="state" data-checkbox="true"></th> -->
                                                        <th>No</th>
                                                        <th>Project Name</th>
                                                        <th>Company</th>
                                                        <th>Category</th>
                                                        <th>Project Status</th>
                                                        <th>Approved</th>
                                                        
                                                        
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php

                                                    $result = mysqli_query($link, "SELECT * FROM tbl_project JOIN tbl_category ON tbl_category.cId=tbl_project.categoryId JOIN tbl_approval ON tbl_project.pId=tbl_approval.pIdP JOIN tbl_company ON tbl_project.company=tbl_company.c_id WHERE poc='2' AND userIdPJ='$idm' ORDER BY pId DESC");
                                                    $count = 0;

                                                    if(mysqli_num_rows($result) > 0){

                                                    while($rowu = mysqli_fetch_array($result)){
                                                        $count++;
                                                    ?>
                                                    <tr>
                                                        <!-- <td></td> -->
                                                        <td><?php echo $count; ?></td>
                                                        <td>
                                                            <a class="link" href="detail.php?project=<?php echo $rowu['pId'] ?>"><?php echo $rowu['project_name'] ?></a>  
                                                        </td>
                                                        <td><?php echo $rowu['c_name']; ?></td>
                                                        <td><?php echo $rowu['category_name']; ?></td>
                                                        
                                                        <td>
                                                                <?php
                                                                if($rowu['statusP'] == 0){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-rejected">Rejected</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 1){  
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-new-project">New Project</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 2){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-approved">Approved</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 3){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-acknowledge">Acknowledged</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 4){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-in-progress">In Progress</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 5){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-completed">Completed</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 6){
                                                                    echo '<p style="color: white;" class="badge rounded-pill bg-invoice">Invoiced</p>';
                                                                        
                                                                }else if($rowu['statusP'] == 7){
                                                                echo '<p style="color: white;" class="badge rounded-pill bg-on-hold">On Hold</p>';
                                                                    
                                                                }
                                                            ?>
                                                            </td>
                                                            <td><?php if($rowu['statusP'] != 0) echo $rowu['approval_without_service_name']; ?><br><?php if($rowu['statusP'] != 0) echo $rowu['approval_without_service_date']; ?></td>
        
        
                                                    </tr>
                                                    <?php
                                                        }
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            <!-- Static Table End -->
            <?php
        }
        ?>
   

    </div>
    </div>


        

    <?php include 'includes/footer.php' ?>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    <script>
        $(document).ready(function() {
            $('.js-example-basic-multiple').select2();
        });
    </script>

     <!-- sweet alert JS
    ============================================ -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>


    <!-- create new project -->
    <!-- <script>
        $(function(){
            $("form").submit(function(e){
            e.preventDefault();

            $.ajax({
                url : "action_create_project.php",
                method : "POST",
                data : $("form").serializeArray(),
                dataType : "json",
                beforeSend:function(){
                    $('.project-btn').hide();
                    $('.loader').show();
                    

                },
                success:function(data){
                    console.log(data);
                // alert(data);
                $('.loader').hide();
                // $('#successmsg').html (
                //     '<div class="alert alert-success alert-dismissible fade show" role="alert"><button type="button" class="close" data-dismiss="alert">&times;</button>Project created successfully !</div>'
                // )
                swal("Project created successfully!", {
                        icon: "success",
                    }).then((result) => {
                        // location.reload();
                        window.location='projects.php'
                    });
                
                
                }
            });

            
            //  Refresh page 7 seconds after Ajax success
            setInterval('location.reload()', 7000);

            });
        
        });

        

    </script> -->

    <!-- create new project -->
    <script>
        const forms_admin = document.querySelectorAll('.create-new-project');

        forms_admin.forEach(form => {
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                const submitButton = form.querySelector('.submit-button-project');
                const loadingIcon = form.querySelector('.loader');

                // Disable the submit button and show loading icon
                submitButton.disabled = true;
                loadingIcon.style.display = 'block';

                // Collect form data
                const formData = new FormData(form);

                // Send form data to server
                fetch('action_create_project.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    // Re-enable the submit button and hide loading icon
                    submitButton.disabled = false;
                    loadingIcon.style.display = 'none';

                    // Handle server response (data) here
                    console.log('Server Response:', data);

                    if (data.status === 'success') {
                        // Show SweetAlert success message
                        swal({
                            title: 'Success!',
                            text: data.message,
                            icon: 'success',
                        }).then(() => {
                            // Refresh the page after SweetAlert is closed
                            window.location.reload();
                        });
                    } else {
                        // Show SweetAlert error message
                        swal({
                            title: 'Error!',
                            text: data.message,
                            icon: 'error',
                        }).then(() => {
                            // Refresh the page after SweetAlert is closed
                            window.location.reload();
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            });
        });

        window.addEventListener('load', function () {
            forms_admin.forEach(form => {
                form.querySelector('.loader').style.display = 'none';
            });
        });

    </script>

    <!-- create new partner -->
    <script>
        $(document).on('submit','#userForm',function(e){
        e.preventDefault();
        
            $.ajax({
            method:"POST",
            url: "action_tbl_end_user.php",
            data:$(this).serialize(),
                success: function(data){
                // $('#msg').html(data);
                // $('#userForm').find('input').val('')
                
                    swal("Successfully add new Partner!", {
                            icon: "success",
                        }).then((result) => {
                            // location.reload();
                            window.location='projects.php'
                        });
   
            }});
        });
    </script>

    <!-- create new end user -->
    <script>
        $(document).on('submit','#userFormuser',function(e){
        e.preventDefault();
        
            $.ajax({
            method:"POST",
            url: "action_tbl_end_user.php",
            data:$(this).serialize(),
                success: function(data){
                // $('#msg').html(data);
                // $('#userForm').find('input').val('')
                
                    swal("Successfully add new End User!", {
                            icon: "success",
                        }).then((result) => {
                            // location.reload();
                            window.location='projects.php'
                        });
   
            }});
        });
    </script>

    <!-- input type number (RM) -->
    <script>
        const isDecimalKey = (event,element)=>{
            event.target.setCustomValidity('');
            const patt = /^\d+\.{0,1}\d{0,2}$/;
            let value = event.target.value;
            if(!patt.test(value)){
                event.target.reportValidity();
                element.setAttribute("maxlength",value.length);
            }
            else
            {
                element.removeAttribute("maxlength")
            }
            if(value.length === 0){
                element.removeAttribute("maxlength");
            }
        }
    </script>

    <script>
        localStorage.clear();
    </script>

    <!-- search selected option -->
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

    <script>
    $(document).ready(function () {
    //change selectboxes to selectize mode to be searchable
    $("select").select2();
    });
    </script> -->

    <!-- search selected option -->
    <!-- Include jQuery -->
    <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->

    <!-- Include Selectize.js -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.13.3/css/selectize.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.13.3/js/standalone/selectize.min.js"></script>


    <script>
        $(document).ready(function () {
            $('#userIdPO_set').selectize({
                create: false, // Set this to true if you want to allow creating new options
                sortField: 'text'
            });
            
        });

        $(document).ready(function () {
            $('#partner_set').selectize({
                create: false, // Set this to true if you want to allow creating new options
                sortField: 'text'
            });
            
        });

        $(document).ready(function () {
            $('#end_user_set').selectize({
                create: false, // Set this to true if you want to allow creating new options
                sortField: 'text'
            });
            
        });

        $(document).ready(function () {
            $('#categoryId_set').selectize({
                create: false, // Set this to true if you want to allow creating new options
                sortField: 'text'
            });
            
        });

        $(document).ready(function () {
            $('#company_set').selectize({
                create: false, // Set this to true if you want to allow creating new options
                sortField: 'text'
            });
            
        });
    </script>



     <!-- text editor - ckeditor cdn -->
     <!-- <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>

    <script>
            CKEDITOR.replace( 'job_scope' );
    </script> -->


<script>
  function formatDecimalInput(input) {
    let value = input.value.replace(/[^\d.]/g, ''); // Remove all non-numeric and non-decimal characters
    let parts = value.split('.');
    
    // Add commas for thousands
    parts[0] = parts[0].replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1,');

    // Add two decimal places if the input is a whole number
    if (parts.length === 1) {
      parts.push('00');
    } else if (parts[1].length === 1) {
      parts[1] += '0';
    }

    input.value = parts.join('.');
  }
</script>

<script>
    document.getElementById('partnerForm').addEventListener('submit', function (event) {
        event.preventDefault(); // Prevent the default form submission

        var formData = new FormData(this);

        // Send the form data to the PHP script using AJAX
        fetch('add_partner.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Optionally, you can add the new partner to the dropdown without refreshing the page
                var newOption = document.createElement('option');
                newOption.value = data.partnerId;
                newOption.textContent = '[' + data.customerCode + '] ' + data.companyName;
                document.getElementById('partner').appendChild(newOption);
            } else {
                // Handle the error case, e.g., display an error message
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    });

    // Function to trigger form submission when clicking the "Add Partner" link
    document.querySelector('a[data-target="#addPartner"]').addEventListener('click', function (event) {
        event.preventDefault();
        document.getElementById('submitBtn').click();
    });
</script>

    <!-- add partner form -->
    <script>
        $(document).ready(function() {
            // Initially, the <select> element is required
            $('#partner_set').prop('required', true);

            $("#addPartnerLink").click(function(e) {
                e.preventDefault();
                if ($("#partnerDropdown").is(":visible")) {
                    // Show the form
                    $("#partnerDropdown").hide();
                    $("#addPartnerForm").show();
                    $(this).text("[Cancel]").addClass("cancel-link");

                    // Remove the "required" attribute from the <select> element
                    $("#partner_set").prop("required", false);

                    // Add the "required" attribute to the form fields
                    $("#customer_code_partner").prop("required", false);
                    $("#company_name_partner").prop("required", true);
                } else {
                    // Hide the form
                    $("#partnerDropdown").show();
                    $("#addPartnerForm").hide();
                    $(this).text("[+ Add Partner]").removeClass("cancel-link");

                    // Add the "required" attribute to the <select> element
                    $("#partner_set").prop("required", true);

                    // Remove the "required" attribute from the form fields
                    $("#customer_code_partner").prop("required", false);
                    $("#company_name_partner").prop("required", false);
                }
            });
        });
    </script>

    <!-- add end user form -->
    <script>
        $(document).ready(function() {

            // Initially, the <select> element is required
            $('#end_user_set').prop('required', true);

            $("#addEndUserLink").click(function(e) {
                e.preventDefault();
                if ($("#enduserDropdown").is(":visible")) {
                    // Show the form
                    $("#enduserDropdown").hide();
                    $("#addEndUserForm").show();
                    $(this).text("[Cancel]").addClass("cancel-link");

                    // Remove the "required" attribute from the <select> element
                    $("#end_user_set").prop("required", false);

                    // Add the "required" attribute to the form fields in the End User form
                    $("#customer_code_end_user").prop("required", false);
                    $("#company_name_end_user").prop("required", true);
                    // Add more form fields as needed
                } else {
                    // Hide the form
                    $("#enduserDropdown").show();
                    $("#addEndUserForm").hide();
                    $(this).text("[+ Add End User]").removeClass("cancel-link");

                    // Add the "required" attribute to the <select> element
                    $("#end_user_set").prop("required", true);

                    // Remove the "required" attribute from the form fields in the End User form
                    $("#customer_code_end_user").prop("required", false);
                    $("#company_name_end_user").prop("required", false);
                    // Remove more form fields as needed
                }
            });
        });
    </script>



    <style>
    .cancel-link {
        color: red;
    }
    </style>


    <script>
        function formatCurrency(inputElement) {
            // Get the user input value
            var inputValue = inputElement.value;

            // Remove any existing commas
            var cleanedValue = inputValue.replace(/,/g, '');

            // Check if the cleaned value contains a dot
            if (cleanedValue.includes('.')) {
                // Split the value into dollars and cents
                var [dollars, cents] = cleanedValue.split('.');

                // Format dollars with commas
                dollars = parseFloat(dollars).toLocaleString();

                // Combine dollars and cents with a dot
                var formattedValue = dollars + '.' + cents;
            } else {
                // Format the value with commas and append .00 for cents
                var formattedValue = parseFloat(cleanedValue).toLocaleString() + '.00';
            }

            // Update the input field with the formatted value
            inputElement.value = formattedValue;
        }
    </script>

    <!-- checking validation customer code partner-->
     <script>
        $(document).ready(function () {
            $('.checking_customer_code').keyup(function (e) {
                // alert("works");

                var customer_code  = $('.checking_customer_code').val();
               
                // alert(email);
                $.ajax({
                    type: "POST",
                    url: "checking_validation.php",
                    data: {
                        "check_submit_btn_customer_code": 1,
                        "customer_code": customer_code ,
                        // "return" : key,
                    },
                    success: function (response){
                        // alert(response);
                        $('.error_cc').text(response);
                    }
                })
            });
        });
    </script>

    <!-- checking validation customer code end user-->
    <script>
        $(document).ready(function () {
            $('.checking_customer_code_eu').keyup(function (e) {
                // alert("works");

                var customer_code  = $('.checking_customer_code_eu').val();
               
                // alert(email);
                $.ajax({
                    type: "POST",
                    url: "checking_validation.php",
                    data: {
                        "check_submit_btn_customer_code": 1,
                        "customer_code": customer_code ,
                        // "return" : key,
                    },
                    success: function (response){
                        // alert(response);
                        $('.error_cc_eu').text(response);
                    }
                })
            });
        });
    </script>
















</body>

</html>