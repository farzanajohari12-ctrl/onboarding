<!doctype html>
<html class="no-js" lang="en">

<?php include 'includes/header.php' ?>

<body class="materialdesign">

    <?php include 'includes/sidebar.php' ?>
    <?php include 'includes/topbar.php' ?>
    <?php include '../database/define.php' ?>
    <?php include 'includes/mobile-menu.php' ?>

    <?php
        $projectid = $_GET['projectid'];

        $tprojectuser ="SELECT * FROM tbl_project JOIN tbl_user ON tbl_project.userIdPJ=tbl_user.idm JOIN tbl_category ON tbl_project.categoryId=tbl_category.cId WHERE pId='$projectid'";
        $sqlprojectuser = mysqli_query($link, $tprojectuser);
        $rowprojectuser = mysqli_fetch_assoc($sqlprojectuser);

        $firstnameuser = $rowprojectuser['firstname'];
        $lastnameuser = $rowprojectuser['lastname'];
        $fullnameuser = $firstnameuser . ' ' . $lastnameuser;

         ##___________________  partner ___________________##
         $tprojectp ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.partner=tbl_end_user.end_user_id WHERE pId='$projectid'";
         $sqlprojectp = mysqli_query($link, $tprojectp);
         $rowprojectpartner = mysqli_fetch_assoc($sqlprojectp);
 
         ##___________________  end user ___________________##
         $tprojecteu ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id WHERE pId='$projectid'";
         $sqlprojecteu = mysqli_query($link, $tprojecteu);
         $rowprojectEndUser = mysqli_fetch_assoc($sqlprojecteu);

        $tproject ="SELECT * FROM tbl_project JOIN tbl_company ON tbl_project.company=tbl_company.c_id WHERE pId='$projectid'";
        $sqlproject = mysqli_query($link, $tproject);
        $rowproject = mysqli_fetch_assoc($sqlproject);

        if($rowproject['company'] == "1"){
            $companyname= "Fronix Sdn Bhd";
        }else if($rowproject['company'] == "2"){
            $companyname= "Intra Logyc Sdn Bhd";
        }

        $statusprojectss = $rowprojectuser['statusP'];

        if($statusprojectss == 4){
            $statusproject = '<h5 class="badge rounded-pill bg-in-progress"><a style="color: white;" href="#">In Progress</a></h5>';
        }else if($statusprojectss == 5){
            $statusproject = '<h5 class="badge rounded-pill bg-completed"><a style="color: white;" href="#">Completed</a></h5>';
        }else if($statusprojectss == 0){
            $statusproject = '<h5 class="badge rounded-pill bg-rejected"><a style="color: white;" href="#">Rejected</a></h5>';
        }else if($statusprojectss == 1){
            $statusproject = '<h5 class="badge rounded-pill bg-new-project"><a style="color: white;" href="#">New Project</a></h5>';
        }else if($statusprojectss == 6){
            $statusproject = '<h5 class="badge rounded-pill bg-invoice"><a style="color: white;" href="#">Invoice</a></h5>';
        }else if($statusprojectss == 7){
            $statusproject = '<h5 class="badge rounded-pill bg-on-hold"><a style="color: white;" href="#">On Hold</a></h5>';
        }else if($statusprojectss == 2){
            $statusproject = '<h5 class="badge rounded-pill bg-approved"><a style="color: white;" href="#">Approved</a></h5>';
        }else if($statusprojectss == 3){
            $statusproject = '<h5 class="badge rounded-pill bg-acknowledge"><a style="color: white;" href="#">Acknowledge</a></h5>';
        }

        $tprojectpm ="SELECT * FROM tbl_project JOIN tbl_user ON tbl_project.project_manager=tbl_user.idm WHERE pId='$projectid'";
        $sqlprojectpm = mysqli_query($link, $tprojectpm);
        $rowprojectpm = mysqli_fetch_assoc($sqlprojectpm);

        $tprojectx ="SELECT * FROM tbl_project JOIN tbl_category ON tbl_category.cId=tbl_project.categoryId JOIN tbl_user ON tbl_user.idm=tbl_project.project_manager WHERE pId='$projectid'";
        $sqlprojectx = mysqli_query($link, $tprojectx);
        $rowprojectx = mysqli_fetch_assoc($sqlprojectx);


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
                                    <li><a href="projects.php">Project</a> <span class="bread-slash">/</span>
                                    </li>
                                    <li><span class="bread-blod">Project Details</span>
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
                                    <li><a href="projects.php">Project</a> <span class="bread-slash">/</span>
                                    </li>
                                    <li><span class="bread-blod">Project Details</span>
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

    <!-- Static Table Start -->
    <div class="data-table-area mg-b-15">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="sparkline13-list shadow-reset">
                        <div class="sparkline13-hd">
                            <div class="main-sparkline13-hd">
                                <h1><i class="fa big-icon fa-comment"></i> Project Details</h1>
                            </div>
                            
                           
                        </div>
                        <?php
                            if($role == "7"){
                                ?>
                                <div class="sparkline13-graph">
                                    <div class="datatable-dashv1-list custom-datatable-overright">

                                        
                                        <div class="container" style="width: 100% !important">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="tab" role="tabpanel">
                                                    
                                                        <div class="tab-content tabs">
                                                            <div role="tabpanel" class="tab-pane fade in active" id="Section1">
                                                                <br>

                                                                <div class="col-lg-7" style="text-align: left !important;">
                                                                    <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                                                        <div class="income-title">
                                                                            <div class="main-income-head">
                                                                                
                                                                                <div class="main-income-phara">
                                                                                    <p><i class="fa big-icon fa-folder fa-2x"></i></p>
                                                                                    <div class="menu-item"><h4 style="text-align: left !important" class="brief">Date: <?php echo $rowprojectuser['date_project'] ?></h4>
                                                                                        <h1><b><?php echo $rowprojectuser['project_name'] ?></b></h1></div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="income-dashone-pro">
                                                                            <div class="income-rate-total">
                                                                                <div class="price-adminpro-rate">
                                                                              
                                                                                <p><strong>Project Code: </strong><?php echo $rowproject['project_code'] ?></p>
                                                                                <p><strong>Contract Number: </strong><?php echo $rowproject['contact_number'] ?></p>
                                                                                <p><strong>Start Date: </strong><?php echo $rowproject['start_date'] ?></p>
                                                                                <p><strong>End Date: </strong><?php echo $rowproject['end_date'] ?></p>
                                                                                <p><strong>Partner: </strong>[<?php echo $rowprojectpartner['customer_code'] ?>] <?php echo $rowprojectpartner['company_name'] ?></p>
                                                                                <p><strong>End User: </strong>[<?php echo $rowprojectEndUser['customer_code'] ?>] <?php echo $rowprojectEndUser['company_name'] ?></p>
                                                                                <p><strong>End User Contact: </strong><?php echo $rowproject['end_user_contact'] ?></p>
                                                                                <p><strong>Category: </strong><?php echo $rowprojectx['category_name'] ?></p>
                                                                                <p><strong>Job Scope: </strong><pre><?php echo $rowprojectx['job_scope'] ?></pre></p>
                                                                            </div>
                                                                                
                                                                            </div>
                                                                            
                                                                        
                                                                        </div>
                                                                    </div>
                                                                    <a class="btn btn-primary" href='detail.php?project=<?php echo $projectid; ?>'>View more details</a>

                                                                    
                                                                </div>
                                                                
                                                                <div class="col-lg-5">
                                                                    <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                                                        
                                                                        <div class="income-dashone-pro">
                                                                            <div class="income-rate-total">
                                                                                <div class="price-adminpro-rate">
                                                                                <p><strong>Project Status: </strong> <?php echo $statusproject ?></p>

                                                                                <?php
                                                                                    //check project exits
                                                                                    $checkprojectid = "SELECT * FROM tbl_activity_status WHERE pidas='$projectid'";
                                                                                    $res_id = mysqli_query($link, $checkprojectid); 

                                                                                    //count complete activity status
                                                                                    $tcomplete_task ="SELECT * FROM tbl_activity_status WHERE activity_status='3' AND pidas='$projectid'";
                                                                                    $sqlcomplete_task = mysqli_query($link, $tcomplete_task);
                                                                                    $rowcomplete_task = mysqli_num_rows($sqlcomplete_task);

                                                                                    //count all activity status
                                                                                    $tall_task ="SELECT * FROM tbl_activity_status WHERE pidas='$projectid'";
                                                                                    $sqlall_task = mysqli_query($link, $tall_task);
                                                                                    $rowall_task = mysqli_num_rows($sqlall_task);

                                                                                    if(mysqli_num_rows($res_id) > 0){
                                                                                        $totalpercentproject = number_format(($rowcomplete_task/$rowall_task) * 100);
                                                                                    }else{
                                                                                        $totalpercentproject="0";
                                                                                    }

                                                                                ?>
                                                                                <p><strong>Activity Status: </strong></p>
                                                                                <p><span class="skill" style="width:<?php echo $totalpercentproject; ?>%;"> <span class="info_valume"><?php echo $totalpercentproject; ?>%</span></span>                  
                                                                                <div class="progress skill-bar">
                                                                                    <div class="progress-bar progress-bar-animated progress-bar-striped" role="progressbar" aria-valuenow="<?php echo $totalpercentproject; ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $totalpercentproject; ?>%;">
                                                                                    </div>
                                                                                </div></p>

                                                                                
                                                                                <p><strong>Project Owner: </strong> <?php echo $fullnameuser ?></p>
                                                                                <p><strong>Company: </strong> <?php echo $companyname; ?></p>
                                                                                <p><strong>Project Manager: </strong> <br>
                                                                                    <?php

                                                                                        $resultpm = mysqli_query($link, "SELECT * FROM tbl_project_manager JOIN tbl_user ON tbl_project_manager.pm_pic=tbl_user.idm WHERE pm_pid='$projectid'");
                                                                                        $countpm = 0;

                                                                                        if(mysqli_num_rows($resultpm) > 0){

                                                                                        while($rowupm = mysqli_fetch_array($resultpm)){
                                                                                        $countpm++;
                                                                                    ?>
                                                                                        <?php echo $countpm; ?>. [<?php echo $rowupm['staffid_user'] ?>] <?php echo $rowupm['firstname'] ?> <?php echo $rowupm['lastname'] ?><br>

                                                                                    <?php
                                                                                        }
                                                                                    }
                                                                                    ?>

                                                                                </p>
                                                                                <p><strong>Person In Charge: </strong> <br>
                                                                                    <?php

                                                                                        $result = mysqli_query($link, "SELECT * FROM tbl_person_in_charge JOIN tbl_user ON tbl_person_in_charge.mid_pic=tbl_user.idm WHERE pid_pic='$projectid'");
                                                                                        $count = 0;

                                                                                        if(mysqli_num_rows($result) > 0){

                                                                                        while($rowu = mysqli_fetch_array($result)){
                                                                                            $count++;
                                                                                        ?>
                                                                                        <?php echo $count; ?>. [<?php echo $rowu['staffid_user'] ?>] <?php echo $rowu['firstname'] ?> <?php echo $rowu['lastname'] ?><br>

                                                                                        <?php
                                                                                        }
                                                                                        }
                                                                                    ?>

                                                                                </p>
                                                                                </div>

                                                                                
                                                                            
                                                                            </div>
                                                                            
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                
                                                            </div>
                                                        
                                                        </div>
                                                    </div>
                                                </div>

                                                

                                            </div>
                                    
                                            
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }else{
                                ?>
                                <div class="sparkline13-graph">
                                    <div class="datatable-dashv1-list custom-datatable-overright">

                                        
                                        <div class="container" style="width: 100% !important">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="tab" role="tabpanel">
                                                    
                                                        <div class="tab-content tabs">
                                                            <div role="tabpanel" class="tab-pane fade in active" id="Section1">
                                                                <br>

                                                                <div class="col-lg-7" style="text-align: left !important;">
                                                                    <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                                                        <div class="income-title">
                                                                            <div class="main-income-head">
                                                                                
                                                                                <div class="main-income-phara">
                                                                                    <p><i class="fa big-icon fa-folder fa-2x"></i></p>
                                                                                    <div class="menu-item"><h4 style="text-align: left !important" class="brief">Date: <?php echo $rowprojectuser['date_project'] ?></h4>
                                                                                        <h1><b><?php echo $rowprojectuser['project_name'] ?></b></h1></div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="income-dashone-pro">
                                                                            <div class="income-rate-total">
                                                                                <div class="price-adminpro-rate">
                                                                                <p><strong>Project Value (RM): </strong><?php echo $rowproject['project_value'] ?></p>
                                                                                <p><strong>Project Code: </strong><?php echo $rowproject['project_code'] ?></p>
                                                                                <p><strong>Contract Number: </strong><?php echo $rowproject['contact_number'] ?></p>
                                                                                <p><strong>Start Date: </strong><?php echo $rowproject['start_date'] ?></p>
                                                                                <p><strong>End Date: </strong><?php echo $rowproject['end_date'] ?></p>
                                                                                <p><strong>Partner: </strong>[<?php echo $rowprojectpartner['customer_code'] ?>] <?php echo $rowprojectpartner['company_name'] ?></p>
                                                                                <p><strong>End User: </strong>[<?php echo $rowprojectEndUser['customer_code'] ?>] <?php echo $rowprojectEndUser['company_name'] ?></p>
                                                                                <p><strong>End User Contact: </strong><?php echo $rowproject['end_user_contact'] ?></p>
                                                                                <p><strong>Category: </strong><?php echo $rowprojectx['category_name'] ?></p>
                                                                                <p><strong>Job Scope: </strong><pre><?php echo $rowprojectx['job_scope'] ?></pre></p>
                                                                            </div>
                                                                                
                                                                            </div>
                                                                            
                                                                        
                                                                        </div>
                                                                    </div>
                                                                    <a class="btn btn-primary" href='detail.php?project=<?php echo $projectid; ?>'>View more details</a>

                                                                    
                                                                </div>
                                                                
                                                                <div class="col-lg-5">
                                                                    <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                                                        
                                                                        <div class="income-dashone-pro">
                                                                            <div class="income-rate-total">
                                                                                <div class="price-adminpro-rate">
                                                                                <p><strong>Project Status: </strong> <?php echo $statusproject ?></p>

                                                                                <?php
                                                                                    //check project exits
                                                                                    $checkprojectid = "SELECT * FROM tbl_activity_status WHERE pidas='$projectid'";
                                                                                    $res_id = mysqli_query($link, $checkprojectid); 

                                                                                    //count complete activity status
                                                                                    $tcomplete_task ="SELECT * FROM tbl_activity_status WHERE activity_status='3' AND pidas='$projectid'";
                                                                                    $sqlcomplete_task = mysqli_query($link, $tcomplete_task);
                                                                                    $rowcomplete_task = mysqli_num_rows($sqlcomplete_task);

                                                                                    //count all activity status
                                                                                    $tall_task ="SELECT * FROM tbl_activity_status WHERE pidas='$projectid'";
                                                                                    $sqlall_task = mysqli_query($link, $tall_task);
                                                                                    $rowall_task = mysqli_num_rows($sqlall_task);

                                                                                    if(mysqli_num_rows($res_id) > 0){
                                                                                        $totalpercentproject = number_format(($rowcomplete_task/$rowall_task) * 100);
                                                                                    }else{
                                                                                        $totalpercentproject="0";
                                                                                    }

                                                                                ?>
                                                                                <p><strong>Activity Status: </strong></p>
                                                                                <p><span class="skill" style="width:<?php echo $totalpercentproject; ?>%;"> <span class="info_valume"><?php echo $totalpercentproject; ?>%</span></span>                  
                                                                                <div class="progress skill-bar">
                                                                                    <div class="progress-bar progress-bar-animated progress-bar-striped" role="progressbar" aria-valuenow="<?php echo $totalpercentproject; ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $totalpercentproject; ?>%;">
                                                                                    </div>
                                                                                </div></p>

                                                                                
                                                                                <p><strong>Project Owner: </strong> <?php echo $fullnameuser ?></p>
                                                                                <p><strong>Company: </strong> <?php echo $companyname; ?></p>
                                                                                <p><strong>Project Manager: </strong> <br>
                                                                                    <?php

                                                                                        $resultpm = mysqli_query($link, "SELECT * FROM tbl_project_manager JOIN tbl_user ON tbl_project_manager.pm_pic=tbl_user.idm WHERE pm_pid='$projectid'");
                                                                                        $countpm = 0;

                                                                                        if(mysqli_num_rows($resultpm) > 0){

                                                                                        while($rowupm = mysqli_fetch_array($resultpm)){
                                                                                        $countpm++;
                                                                                    ?>
                                                                                        <?php echo $countpm; ?>. [<?php echo $rowupm['staffid_user'] ?>] <?php echo $rowupm['firstname'] ?> <?php echo $rowupm['lastname'] ?><br>

                                                                                    <?php
                                                                                        }
                                                                                    }
                                                                                    ?>

                                                                                </p>
                                                                                <p><strong>Person In Charge: </strong> <br>
                                                                                    <?php

                                                                                        $result = mysqli_query($link, "SELECT * FROM tbl_person_in_charge JOIN tbl_user ON tbl_person_in_charge.mid_pic=tbl_user.idm WHERE pid_pic='$projectid'");
                                                                                        $count = 0;

                                                                                        if(mysqli_num_rows($result) > 0){

                                                                                        while($rowu = mysqli_fetch_array($result)){
                                                                                            $count++;
                                                                                        ?>
                                                                                        <?php echo $count; ?>. [<?php echo $rowu['staffid_user'] ?>] <?php echo $rowu['firstname'] ?> <?php echo $rowu['lastname'] ?><br>

                                                                                        <?php
                                                                                        }
                                                                                        }
                                                                                    ?>

                                                                                </p>
                                                                                </div>

                                                                                
                                                                            
                                                                            </div>
                                                                            
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                
                                                            </div>
                                                        
                                                        </div>
                                                    </div>
                                                </div>

                                                

                                            </div>
                                    
                                            
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        ?>

                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Static Table End -->

    
   

    </div>
    </div>


    <?php include 'includes/footer.php' ?>

    <script>
            localStorage.clear();
        </script>

</body>

</html>