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
                                    <li><span class="bread-blod">Fronix Sdn Bhd</span>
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
                                    <li><span class="bread-blod">Fronix Sdn Bhd</span>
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
                                        <h1><i class="fa big-icon fa-folder-open"></i> List of Project</h1>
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
                                                            <th>Project Code</th>
                                                            <th>End User</th>
                                                            <!-- <th>Company</th> -->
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

                $resultp = mysqli_query($link, "SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_approval ON tbl_project.pId=tbl_approval.pIdP JOIN tbl_category ON tbl_project.categoryId=tbl_category.cId JOIN tbl_company ON tbl_project.company=tbl_company.c_id WHERE poc='0' AND company='1' AND userIdPJ='$idm' ORDER BY pId DESC");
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
                                                            <td><?php echo $rowu['project_code']; ?></td>
                                                            <td>[<?php echo $rowu['customer_code'];?>] <?php echo $rowu['company_name']; ?></td>
                                                            <!-- <td>
                                                                <?php if($rowu['company'] == "1") echo $rowu['c_name']; ?>
                                                            </td> -->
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
            <?php


        }else if($role == "1" || $role == "3" || $role == "4" || $role == "5" || $role == "6" || $role == "50"){
            ?>

            <!-- Static Table Start -->
            <div class="data-table-area mg-b-15">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="sparkline13-list shadow-reset">
                                <div class="sparkline13-hd">
                                    <div class="main-sparkline13-hd">
                                        <h1><i class="fa big-icon fa-folder-open"></i> List of Project</h1>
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
                                                            <th>Project Code</th>
                                                            <th>End User</th>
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

                                                        $resultp = mysqli_query($link, "SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_approval ON tbl_project.pId=tbl_approval.pIdP JOIN tbl_category ON tbl_project.categoryId=tbl_category.cId JOIN tbl_company ON tbl_project.company=tbl_company.c_id WHERE poc='0' AND company='1' ORDER BY pId DESC");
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
                                                            <td><?php echo $rowu['project_code']; ?></td>
                                                            <td>[<?php echo $rowu['customer_code'];?>] <?php echo $rowu['company_name']; ?></td>
                                                            <!-- <td>
                                                                <?php if($rowu['company'] == "1") echo $rowu['c_name']; ?>
                                                            </td> -->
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
                                        <h1><i class="fa big-icon fa-folder-open"></i> List of Project</h1>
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
                                                            <th>Project Code</th>
                                                            <th>End User</th>
                                                            <!-- <th>Company</th> -->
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

                $resultp = mysqli_query($link, "SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_approval ON tbl_project.pId=tbl_approval.pIdP JOIN tbl_category ON tbl_project.categoryId=tbl_category.cId JOIN tbl_company ON tbl_project.company=tbl_company.c_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE poc='0' AND company='1' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId DESC");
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
                                                            <td><?php echo $rowu['project_code']; ?></td>
                                                            <td>[<?php echo $rowu['customer_code'];?>] <?php echo $rowu['company_name']; ?></td>
                                                            <!-- <td>
                                                                <?php if($rowu['company'] == "1") echo $rowu['c_name']; ?>
                                                            </td> -->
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
                                        <h1><i class="fa big-icon fa-folder-open"></i> List of Project</h1>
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
                                                            <th>Project Code</th>
                                                            <th>End User</th>
                                                            <!-- <th>Company</th> -->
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

                $resultp = mysqli_query($link, "SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_approval ON tbl_project.pId=tbl_approval.pIdP JOIN tbl_category ON tbl_project.categoryId=tbl_category.cId JOIN tbl_company ON tbl_project.company=tbl_company.c_id WHERE poc='0' AND company='1' AND userIdPJ='$idm' ORDER BY pId DESC");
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
                                                            <td><?php echo $rowu['project_code']; ?></td>
                                                            <td>[<?php echo $rowu['customer_code'];?>] <?php echo $rowu['company_name']; ?></td>
                                                            <!-- <td>
                                                                <?php if($rowu['company'] == "1") echo $rowu['c_name']; ?>
                                                            </td> -->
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



</body>

<script>
            localStorage.clear();
        </script>

</html>