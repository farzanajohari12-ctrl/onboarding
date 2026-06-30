<!doctype html>
<html class="no-js" lang="en">

<?php include 'includes/header.php' ?>
<link rel="stylesheet" href="../css/c3.min.css">

<body class="materialdesign"><div class="wrapper-pro">

    <?php include 'includes/sidebar.php' ?>
    <?php include 'includes/topbar.php' ?>
    <?php include 'includes/mobile-menu.php' ?>

    
    
    <?php

    //Logout inactive user using session
    if((time()-$_SESSION["Active_time"])>5){
        header('Location: ../logout.php');
    }

    $_SESSION["Active_time"] = time();
   
 ##################################### USER #########################################################################
    //new project
    $tproject1_npu ="SELECT pId FROM tbl_project WHERE statusP='1' AND poc='0' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_npu = mysqli_query($link, $tproject1_npu);
    $rowproject1_npu = mysqli_num_rows($sqlproject1_npu);

    //new project poc
    $tproject1_np_pocu ="SELECT pId FROM tbl_project WHERE statusP='1' AND poc='1' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_np_pocu = mysqli_query($link, $tproject1_np_pocu);
    $rowproject1_np_pocu = mysqli_num_rows($sqlproject1_np_pocu);

    //new project WS
    $tproject1_np_pocu_2 ="SELECT pId FROM tbl_project WHERE statusP='1' AND poc='2' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_np_pocu_2 = mysqli_query($link, $tproject1_np_pocu_2);
    $rowproject1_np_pocu_2 = mysqli_num_rows($sqlproject1_np_pocu_2);


    //approved project
    $tproject1_apu ="SELECT pId FROM tbl_project WHERE statusP='2' AND poc='0' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_apu = mysqli_query($link, $tproject1_apu);
    $rowproject1_apu = mysqli_num_rows($sqlproject1_apu);

    //approved WS
    $tproject1_apu_1 ="SELECT pId FROM tbl_project WHERE statusP='2' AND poc='2' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_apu_1 = mysqli_query($link, $tproject1_apu_1);
    $rowproject1_apu_1 = mysqli_num_rows($sqlproject1_apu_1);


    //acknowledge project
    $tproject1_ackpu ="SELECT pId FROM tbl_project WHERE statusP='3' AND poc='0' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_ackpu = mysqli_query($link, $tproject1_ackpu);
    $rowproject1_ackpu = mysqli_num_rows($sqlproject1_ackpu);

    //in progress project
    $tproject1_ipu ="SELECT pId FROM tbl_project WHERE statusP='4' AND poc='0' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_ipu = mysqli_query($link, $tproject1_ipu);
    $rowproject1_ipu = mysqli_num_rows($sqlproject1_ipu);
 
    //in progress project poc
    $tproject1_ip_pocu ="SELECT pId FROM tbl_project WHERE statusP='4' AND poc='1' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_ip_pocu = mysqli_query($link, $tproject1_ip_pocu);
    $rowproject1_ip_pocu = mysqli_num_rows($sqlproject1_ip_pocu);

    //in progress project WS
    $tproject1_ip_pocu_2 ="SELECT pId FROM tbl_project WHERE statusP='4' AND poc='2' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_ip_pocu_2 = mysqli_query($link, $tproject1_ip_pocu_2);
    $rowproject1_ip_pocu_2 = mysqli_num_rows($sqlproject1_ip_pocu_2);

    //completed project
    $tproject1_cpu ="SELECT pId FROM tbl_project WHERE statusP='5' AND poc='0' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_cpu = mysqli_query($link, $tproject1_cpu);
    $rowproject1_cpu = mysqli_num_rows($sqlproject1_cpu);
 
    //completed project poc
    $tproject1_cp_pocu ="SELECT pId FROM tbl_project WHERE statusP='5' AND poc='1' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_cp_pocu = mysqli_query($link, $tproject1_cp_pocu);
    $rowproject1_cp_pocu = mysqli_num_rows($sqlproject1_cp_pocu);

    //completed project WS
    $tproject1_cp_pocu_2 ="SELECT pId FROM tbl_project WHERE statusP='5' AND poc='2' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_cp_pocu_2 = mysqli_query($link, $tproject1_cp_pocu_2);
    $rowproject1_cp_pocu_2 = mysqli_num_rows($sqlproject1_cp_pocu_2);

    //rejected project
    $tproject1_rpu ="SELECT pId FROM tbl_project WHERE statusP='0' AND poc='0' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_rpu = mysqli_query($link, $tproject1_rpu);
    $rowproject1_rpu = mysqli_num_rows($sqlproject1_rpu);

    //rejected project poc

    $tproject1_rp_pocu ="SELECT pId FROM tbl_project WHERE statusP='0' AND poc='1' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_rp_pocu = mysqli_query($link, $tproject1_rp_pocu);
    
     //rejected project WS

    $tproject1_rp_pocu_2 ="SELECT pId FROM tbl_project WHERE statusP='0' AND poc='2' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_rp_pocu_2 = mysqli_query($link, $tproject1_rp_pocu_2);
    $rowproject1_rp_pocu_2 = mysqli_num_rows($sqlproject1_rp_pocu_2);

    //on hold project
    $tproject1_ohu ="SELECT pId FROM tbl_project WHERE statusP='7' AND poc='0' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_ohu = mysqli_query($link, $tproject1_ohu);
    $rowproject1_ohu = mysqli_num_rows($sqlproject1_ohu);

    //on hold project poc
    $tproject1_oh_pocu ="SELECT pId FROM tbl_project WHERE statusP='7' AND poc='1' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_oh_pocu = mysqli_query($link, $tproject1_oh_pocu);
    $rowproject1_oh_pocu = mysqli_num_rows($sqlproject1_oh_pocu);

    //on hold project WS
    $tproject1_oh_pocu_2 ="SELECT pId FROM tbl_project WHERE statusP='7' AND poc='2' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_oh_pocu_2 = mysqli_query($link, $tproject1_oh_pocu_2);
    $rowproject1_oh_pocu_2 = mysqli_num_rows($sqlproject1_oh_pocu_2);

    //INVOICED project poc
    $tproject1_ivu ="SELECT pId FROM tbl_project WHERE statusP='6' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_ivu= mysqli_query($link, $tproject1_ivu);
    $rowproject1_ivu = mysqli_num_rows($sqlproject1_ivu);

    ##############################################################################################################

    //new project
    $tproject1_np ="SELECT pId FROM tbl_project WHERE statusP='1' AND poc='0' ORDER BY pId";
    $sqlproject1_np = mysqli_query($link, $tproject1_np);
    $rowproject1_np = mysqli_num_rows($sqlproject1_np);

    //new project poc
    $tproject1_np_poc ="SELECT pId FROM tbl_project WHERE statusP='1' AND poc='1' ORDER BY pId";
    $sqlproject1_np_poc = mysqli_query($link, $tproject1_np_poc);
    $rowproject1_np_poc = mysqli_num_rows($sqlproject1_np_poc);

    //new project WS
    $tproject1_np_poc_2 ="SELECT pId FROM tbl_project WHERE statusP='1' AND poc='2' ORDER BY pId";
    $sqlproject1_np_poc_2 = mysqli_query($link, $tproject1_np_poc_2);
    $rowproject1_np_poc_2 = mysqli_num_rows($sqlproject1_np_poc_2);

    //approved project
    $tproject1_ap ="SELECT pId FROM tbl_project WHERE statusP='2' AND poc='0' ORDER BY pId";
    $sqlproject1_ap = mysqli_query($link, $tproject1_ap);
    $rowproject1_ap = mysqli_num_rows($sqlproject1_ap);

    //approved project WS
    $tproject1_ap_2 ="SELECT pId FROM tbl_project WHERE statusP='2' AND poc='2' ORDER BY pId";
    $sqlproject1_ap_2 = mysqli_query($link, $tproject1_ap_2);
    $rowproject1_ap_2 = mysqli_num_rows($sqlproject1_ap_2);

    //acknowledge project
    $tproject1_ackp ="SELECT pId FROM tbl_project WHERE statusP='3' AND poc='0' ORDER BY pId";
    $sqlproject1_ackp = mysqli_query($link, $tproject1_ackp);
    $rowproject1_ackp = mysqli_num_rows($sqlproject1_ackp);

    //in progress project
    $tproject1_ip ="SELECT pId FROM tbl_project WHERE statusP='4' AND poc='0' ORDER BY pId";
    $sqlproject1_ip = mysqli_query($link, $tproject1_ip);
    $rowproject1_ip = mysqli_num_rows($sqlproject1_ip);
 
    //in progress project poc
    $tproject1_ip_poc ="SELECT pId FROM tbl_project WHERE statusP='4' AND poc='1' ORDER BY pId";
    $sqlproject1_ip_poc = mysqli_query($link, $tproject1_ip_poc);
    $rowproject1_ip_poc = mysqli_num_rows($sqlproject1_ip_poc);

    //in progress WS
    $tproject1_ip_poc_2 ="SELECT pId FROM tbl_project WHERE statusP='4' AND poc='2' ORDER BY pId";
    $sqlproject1_ip_poc_2 = mysqli_query($link, $tproject1_ip_poc_2);
    $rowproject1_ip_poc_2 = mysqli_num_rows($sqlproject1_ip_poc_2);

    //completed project
    $tproject1_cp ="SELECT pId FROM tbl_project WHERE statusP='5' AND poc='0' ORDER BY pId";
    $sqlproject1_cp = mysqli_query($link, $tproject1_cp);
    $rowproject1_cp = mysqli_num_rows($sqlproject1_cp);
 
    //completed project poc
    $tproject1_cp_poc ="SELECT pId FROM tbl_project WHERE statusP='5' AND poc='1' ORDER BY pId";
    $sqlproject1_cp_poc = mysqli_query($link, $tproject1_cp_poc);
    $rowproject1_cp_poc = mysqli_num_rows($sqlproject1_cp_poc);

    //completed WS
    $tproject1_cp_poc_2 ="SELECT pId FROM tbl_project WHERE statusP='5' AND poc='2' ORDER BY pId";
    $sqlproject1_cp_poc_2 = mysqli_query($link, $tproject1_cp_poc_2);
    $rowproject1_cp_poc_2 = mysqli_num_rows($sqlproject1_cp_poc_2);

    //rejected project
    $tproject1_rp ="SELECT pId FROM tbl_project WHERE statusP='0' AND poc='0' ORDER BY pId";
    $sqlproject1_rp = mysqli_query($link, $tproject1_rp);
    $rowproject1_rp = mysqli_num_rows($sqlproject1_rp);

    //rejected project poc

    $tproject1_rp_poc ="SELECT pId FROM tbl_project WHERE statusP='0' AND poc='1' ORDER BY pId";
    $sqlproject1_rp_poc = mysqli_query($link, $tproject1_rp_poc);
    $rowproject1_rp_poc = mysqli_num_rows($sqlproject1_rp_poc);

    //rejected project WS

    $tproject1_rp_poc_2 ="SELECT pId FROM tbl_project WHERE statusP='0' AND poc='2' ORDER BY pId";
    $sqlproject1_rp_poc_2 = mysqli_query($link, $tproject1_rp_poc_2);
    $rowproject1_rp_poc_2 = mysqli_num_rows($sqlproject1_rp_poc_2);

    //on hold project
    $tproject1_oh ="SELECT pId FROM tbl_project WHERE statusP='7' AND poc='0' ORDER BY pId";
    $sqlproject1_oh = mysqli_query($link, $tproject1_oh);
    $rowproject1_oh = mysqli_num_rows($sqlproject1_oh);

    //on hold project poc
    $tproject1_oh_poc ="SELECT pId FROM tbl_project WHERE statusP='7' AND poc='1' ORDER BY pId";
    $sqlproject1_oh_poc = mysqli_query($link, $tproject1_oh_poc);
    $rowproject1_oh_poc = mysqli_num_rows($sqlproject1_oh_poc);

    //on hold WS
    $tproject1_oh_poc_2 ="SELECT pId FROM tbl_project WHERE statusP='7' AND poc='2' ORDER BY pId";
    $sqlproject1_oh_poc_2 = mysqli_query($link, $tproject1_oh_poc_2);
    $rowproject1_oh_poc_2 = mysqli_num_rows($sqlproject1_oh_poc_2);

    //invoiced project poc
    $tproject1_iv ="SELECT pId FROM tbl_project WHERE statusP='6' ORDER BY pId";
    $sqlproject1_iv = mysqli_query($link, $tproject1_iv);
    $rowproject1_iv = mysqli_num_rows($sqlproject1_iv);

    ##################################### ENGINEER #########################################################################
    //new project
    $tproject1_npuE ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='1' AND poc='0' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
    $sqlproject1_npuE = mysqli_query($link, $tproject1_npuE);
    $rowproject1_npuE = mysqli_num_rows($sqlproject1_npuE);

    //new project poc
    $tproject1_np_pocuE ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='1' AND poc='1' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
    $sqlproject1_np_pocuE = mysqli_query($link, $tproject1_np_pocuE);
    $rowproject1_np_pocuE = mysqli_num_rows($sqlproject1_np_pocuE);

    //acknowledge project
    $tproject1_ackpuE ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='3' AND poc='0' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
    $sqlproject1_ackpuE = mysqli_query($link, $tproject1_ackpuE);
    $rowproject1_ackpuE = mysqli_num_rows($sqlproject1_ackpuE);

    //in progress project
    $tproject1_ipuE ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='4' AND poc='0' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
    $sqlproject1_ipuE = mysqli_query($link, $tproject1_ipuE);
    $rowproject1_ipuE = mysqli_num_rows($sqlproject1_ipuE);
 
    //in progress project poc
    $tproject1_ip_pocuE ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='4' AND poc='1' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
    $sqlproject1_ip_pocuE = mysqli_query($link, $tproject1_ip_pocuE);
    $rowproject1_ip_pocuE = mysqli_num_rows($sqlproject1_ip_pocuE);

    //completed project
    $tproject1_cpuE ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='5' AND poc='0' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
    $sqlproject1_cpuE = mysqli_query($link, $tproject1_cpuE);
    $rowproject1_cpuE = mysqli_num_rows($sqlproject1_cpuE);
 
    //completed project po
    $tproject1_cp_pocuE ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='5' AND poc='1' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
    $sqlproject1_cp_pocuE = mysqli_query($link, $tproject1_cp_pocuE);
    $rowproject1_cp_pocuE = mysqli_num_rows($sqlproject1_cp_pocuE);

    //rejected project
    $tproject1_rpuE ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='0' AND poc='0' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
    $sqlproject1_rpuE = mysqli_query($link, $tproject1_rpuE);
    $rowproject1_rpuE = mysqli_num_rows($sqlproject1_rpuE);

    //rejected project poc
    $tproject1_rp_pocuE ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='0' AND poc='1' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
    $sqlproject1_rp_pocuE = mysqli_query($link, $tproject1_rp_pocuE);
    $rowproject1_rp_pocuE = mysqli_num_rows($sqlproject1_rp_pocuE);

    //on hold project
    $tproject1_ohuE ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='7' AND poc='0' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
    $sqlproject1_ohuE = mysqli_query($link, $tproject1_ohuE);
    $rowproject1_ohuE = mysqli_num_rows($sqlproject1_ohuE);

    //on hold project poc
    $tproject1_oh_pocuE ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='7' AND poc='1' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
    $sqlproject1_oh_pocuE = mysqli_query($link, $tproject1_oh_pocuE);
    $rowproject1_oh_pocuE = mysqli_num_rows($sqlproject1_oh_pocuE);

    //invoiced project poc
    $tproject1_ivuE ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='6' AND poc='0' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
    $sqlproject1_ivuE= mysqli_query($link, $tproject1_ivuE);
    $rowproject1_ivuE = mysqli_num_rows($sqlproject1_ivuE);

    ##############################################################################################################
    
    ?>

    <!-- Breadcome start-->
    <div class="breadcome-area mg-b-30 small-dn">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcome-list map-mg-t-40-gl shadow-reset">
                        <div class="row">
                            <div class="col-lg-6">
                               
                            </div>
                            
                            <div class="col-lg-6">
                                <ul class="breadcome-menu">
                                    <li><a href="#">Home</a> <span class="bread-slash">/</span>
                                    </li>
                                    <li><span class="bread-blod">Dashboard</span>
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
    <div class="breadcome-area des-none mg-b-30">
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
                                    <li><span class="bread-blod">Dashboard</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
        if($role == "2"){
            ?>
             <!-- Breadcome End-->
            <!-- income order visit user Start -->
            <br>
            <div class="income-order-visit-user-area">
                <div class="container-fluid">
                <h4><b><i class="fa big-icon fa-dashboard"></i> Project With Professional Services</b></h4>
                    <div class="row">
                        <div class="col-lg-3">
                            <a href="new-project.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>New Project</h2>
                                        <div class="main-income-phara">
                                        <p><i class="fa big-icon fa-file fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_npu; ?></span></h3>
                                        </div>
                                    
                                        
                                    </div>
                                    
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="in-progress-project.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Ongoing Project</h2>
                                        <div class="main-income-phara order-cl">
                                        <p><i class="fa big-icon fa-spinner fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_ipu; ?></span></h3>
                                        </div>
                                    
                                    </div>
                                
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="approved-project.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Approved Project</h2>
                                        <div class="main-income-phara">
                                        <p><i class="fa big-icon fa-check fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_apu; ?></span></h3>
                                        </div>
                                        
                                    </div>
                                    
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="acknowledge-project.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Acknowledged Project</h2>
                                        <div class="main-income-phara">
                                        <p><i class="fa big-icon fa-thumbs-up fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_ackpu; ?></span></h3>
                                        </div>
                                    
                                    </div>
                                    
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="completed-project.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Completed Project</h2>
                                        <div class="main-income-phara visitor-cl">
                                        <p><i class="fa big-icon fa-check-circle-o fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_cpu; ?></span></h3>
                                        </div>
                                    
                                    </div>
                                    
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="rejected-project.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Rejected Project</h2>
                                        <div class="main-income-phara low-value-cl">
                                            <p><i class="fa big-icon fa-times fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_rpu; ?></span></h3>
                                        </div>
                                    
                                    </div>
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>  
                        <div class="col-lg-3">
                            <a href="on-hold-project.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Project On Hold</h2>
                                        <div class="main-income-phara low-value-cl">
                                            <p><i class="fa big-icon fa-hand-paper-o fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_ohu; ?></span></h3>
                                        </div>
                                    
                                    </div> 
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>  
                        <div class="col-lg-3">
                            <a href="invoice.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Invoiced</h2>
                                        <div class="main-income-phara low-value-cl">
                                            <p><i class="fa big-icon fa-list fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_ivu; ?></span></h3>
                                        </div>
                                    
                                    </div> 
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>           
                    
                    </div>
                </div>
            </div>

            <br>
            <!-- income order visit user Start -->
            <div class="income-order-visit-user-area">
                <div class="container-fluid">
                <h4><b><i class="fa big-icon fa-dashboard"></i> Proof of Concept Status</b></h4>
                    <div class="row">
                        <div class="col-lg-3">
                            <a href="new-project-poc.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>New Project</h2>
                                        <div class="main-income-phara">
                                        <p><i class="fa big-icon fa-file fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_np_pocu; ?></span></h3>
                                        </div>
                                        
                                    </div>
                                    
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="in-progress-project-poc.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Ongoing Project</h2>
                                        <div class="main-income-phara order-cl">
                                        <p><i class="fa big-icon fa-spinner fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_ip_pocu; ?></span></h3>
                                        </div>
                                    
                                        
                                    </div>
                                
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="completed-project-poc.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Completed Project</h2>
                                        <div class="main-income-phara visitor-cl">
                                        <p><i class="fa big-icon fa-check-circle-o fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_cp_pocu; ?></span></h3>
                                        </div>
                                    
                                    </div>
                                    
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="rejected-project-poc.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Rejected Project</h2>
                                        <div class="main-income-phara low-value-cl">
                                            <p><i class="fa big-icon fa-times fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_rp_pocu; ?></span></h3>
                                        </div>
                                    
                                    </div>
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>  
                        <div class="col-lg-3">
                            <a href="on-hold-project-poc.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Project On Hold</h2>
                                        <div class="main-income-phara low-value-cl">
                                            <p><i class="fa big-icon fa-hand-paper-o fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_oh_pocu; ?></span></h3>
                                        </div>
                                        
                                    </div> 
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>           
                        
                    </div>
                </div>
            </div>

            <br>
            <!-- income order visit user Start -->
            <div class="income-order-visit-user-area">
                <div class="container-fluid">
                <h4><b><i class="fa big-icon fa-dashboard"></i> Project Without Professional Services</b></h4>
                    <div class="row">
                        <div class="col-lg-3">
                            <a href="new-project-without-service.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>New Project</h2>
                                        <div class="main-income-phara">
                                        <p><i class="fa big-icon fa-file fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_np_pocu_2; ?></span></h3>
                                        </div>
                                        
                                    </div>
                                    
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="approved-project-without-service.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Approved Project</h2>
                                        <div class="main-income-phara">
                                        <p><i class="fa big-icon fa-check fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_apu_1; ?></span></h3>
                                        </div>
                                        
                                    </div>
                                    
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="in-progress-project-without-service.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Ongoing Project</h2>
                                        <div class="main-income-phara order-cl">
                                        <p><i class="fa big-icon fa-spinner fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_ip_pocu_2; ?></span></h3>
                                        </div>
                                    
                                        
                                    </div>
                                
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="completed-project-without-service.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Completed Project</h2>
                                        <div class="main-income-phara visitor-cl">
                                        <p><i class="fa big-icon fa-check-circle-o fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_cp_pocu_2; ?></span></h3>
                                        </div>
                                    
                                    </div>
                                    
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="rejected-project-without-service.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Rejected Project</h2>
                                        <div class="main-income-phara low-value-cl">
                                            <p><i class="fa big-icon fa-times fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_rp_pocu_2; ?></span></h3>
                                        </div>
                                    
                                    </div>
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>  
                        <div class="col-lg-3">
                            <a href="on-hold-project-without-service.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Project On Hold</h2>
                                        <div class="main-income-phara low-value-cl">
                                            <p><i class="fa big-icon fa-hand-paper-o fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_oh_pocu_2; ?></span></h3>
                                        </div>
                                        
                                    </div> 
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>           
                        
                    </div>
                </div>
            </div>

            <?php
        }else if($role == "1" || $role == "3" || $role == "4" || $role == "5" || $role == "6" || $role == "50"){
            ?>
                <!-- Breadcome End-->
                <!-- income order visit user Start -->
                <br>
                <div class="income-order-visit-user-area">
                    <div class="container-fluid">
                    <h4><b><i class="fa big-icon fa-dashboard"></i> Project With Professional Services</b></h4>
                        <div class="row">
                            <div class="col-lg-3">
                                <a href="new-project.php">
                                <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                    <div class="income-title">
                                        <div class="main-income-head">
                                            <h2>New Project</h2>
                                            <div class="main-income-phara">
                                            <p><i class="fa big-icon fa-file fa-2x"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="income-dashone-pro">
                                        <div class="income-rate-total">
                                            <div class="price-adminpro-rate">
                                                <h3><span class="counter"><?php echo $rowproject1_np; ?></span></h3>
                                            </div>
                                        
                                            
                                        </div>
                                        
                                        <div class="clear"></div>
                                    </div>
                                </div>
                                </a>
                            </div>
                            <div class="col-lg-3">
                                <a href="approved-project.php">
                                <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                    <div class="income-title">
                                        <div class="main-income-head">
                                            <h2>Approved Project</h2>
                                            <div class="main-income-phara">
                                            <p><i class="fa big-icon fa-check fa-2x"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="income-dashone-pro">
                                        <div class="income-rate-total">
                                            <div class="price-adminpro-rate">
                                                <h3><span class="counter"><?php echo $rowproject1_ap; ?></span></h3>
                                            </div>
                                            
                                        </div>
                                        
                                        <div class="clear"></div>
                                    </div>
                                </div>
                                </a>
                            </div>
                            <div class="col-lg-3">
                                <a href="acknowledge-project.php">
                                <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                    <div class="income-title">
                                        <div class="main-income-head">
                                            <h2>Acknowledged Project</h2>
                                            <div class="main-income-phara">
                                            <p><i class="fa big-icon fa-thumbs-up fa-2x"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="income-dashone-pro">
                                        <div class="income-rate-total">
                                            <div class="price-adminpro-rate">
                                                <h3><span class="counter"><?php echo $rowproject1_ackp; ?></span></h3>
                                            </div>
                                        
                                        </div>
                                        
                                        <div class="clear"></div>
                                    </div>
                                </div>
                                </a>
                            </div>
                            <div class="col-lg-3">
                                <a href="in-progress-project.php">
                                <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                    <div class="income-title">
                                        <div class="main-income-head">
                                            <h2>Ongoing Project</h2>
                                            <div class="main-income-phara order-cl">
                                            <p><i class="fa big-icon fa-spinner fa-2x"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="income-dashone-pro">
                                        <div class="income-rate-total">
                                            <div class="price-adminpro-rate">
                                                <h3><span class="counter"><?php echo $rowproject1_ip; ?></span></h3>
                                            </div>
                                        
                                        </div>
                                    
                                        <div class="clear"></div>
                                    </div>
                                </div>
                                </a>
                            </div>
                            <div class="col-lg-3">
                                <a href="completed-project.php">
                                <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                    <div class="income-title">
                                        <div class="main-income-head">
                                            <h2>Completed Project</h2>
                                            <div class="main-income-phara visitor-cl">
                                            <p><i class="fa big-icon fa-check-circle-o fa-2x"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="income-dashone-pro">
                                        <div class="income-rate-total">
                                            <div class="price-adminpro-rate">
                                                <h3><span class="counter"><?php echo $rowproject1_cp; ?></span></h3>
                                            </div>
                                        
                                        </div>
                                        
                                        <div class="clear"></div>
                                    </div>
                                </div>
                                </a>
                            </div>
                            <div class="col-lg-3">
                                <a href="rejected-project.php">
                                <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                    <div class="income-title">
                                        <div class="main-income-head">
                                            <h2>Rejected Project</h2>
                                            <div class="main-income-phara low-value-cl">
                                                <p><i class="fa big-icon fa-times fa-2x"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="income-dashone-pro">
                                        <div class="income-rate-total">
                                            <div class="price-adminpro-rate">
                                                <h3><span class="counter"><?php echo $rowproject1_rp; ?></span></h3>
                                            </div>
                                        
                                        </div>
                                        <div class="clear"></div>
                                    </div>
                                </div>
                                </a>
                            </div>  
                            <div class="col-lg-3">
                                <a href="on-hold-project.php">
                                <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                    <div class="income-title">
                                        <div class="main-income-head">
                                            <h2>Project On Hold</h2>
                                            <div class="main-income-phara low-value-cl">
                                                <p><i class="fa big-icon fa-hand-paper-o fa-2x"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="income-dashone-pro">
                                        <div class="income-rate-total">
                                            <div class="price-adminpro-rate">
                                                <h3><span class="counter"><?php echo $rowproject1_oh; ?></span></h3>
                                            </div>
                                        
                                        </div> 
                                        <div class="clear"></div>
                                    </div>
                                </div>
                                </a>
                            </div>  
                            <div class="col-lg-3">
                                <a href="invoice.php">
                                <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                    <div class="income-title">
                                        <div class="main-income-head">
                                            <h2>Invoiced</h2>
                                            <div class="main-income-phara low-value-cl">
                                                <p><i class="fa big-icon fa-list fa-2x"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="income-dashone-pro">
                                        <div class="income-rate-total">
                                            <div class="price-adminpro-rate">
                                                <h3><span class="counter"><?php echo $rowproject1_iv; ?></span></h3>
                                            </div>
                                        
                                        </div> 
                                        <div class="clear"></div>
                                    </div>
                                </div>
                                </a>
                            </div>           
                        
                        </div>
                    </div>
                </div>

                <br>
                <!-- income order visit user Start -->
                <div class="income-order-visit-user-area">
                    <div class="container-fluid">
                    <h4><b><i class="fa big-icon fa-dashboard"></i> Proof of Concept Project Status</b></h4>
                        <div class="row">
                            <div class="col-lg-3">
                                <a href="new-project-poc.php">
                                <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                    <div class="income-title">
                                        <div class="main-income-head">
                                            <h2>New Project</h2>
                                            <div class="main-income-phara">
                                            <p><i class="fa big-icon fa-file fa-2x"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="income-dashone-pro">
                                        <div class="income-rate-total">
                                            <div class="price-adminpro-rate">
                                                <h3><span class="counter"><?php echo $rowproject1_np_poc; ?></span></h3>
                                            </div>
                                            
                                        </div>
                                        
                                        <div class="clear"></div>
                                    </div>
                                </div>
                                </a>
                            </div>
                            <div class="col-lg-3">
                                <a href="in-progress-project-poc.php">
                                <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                    <div class="income-title">
                                        <div class="main-income-head">
                                            <h2>Ongoing Project</h2>
                                            <div class="main-income-phara order-cl">
                                            <p><i class="fa big-icon fa-spinner fa-2x"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="income-dashone-pro">
                                        <div class="income-rate-total">
                                            <div class="price-adminpro-rate">
                                                <h3><span class="counter"><?php echo $rowproject1_ip_poc; ?></span></h3>
                                            </div>
                                        
                                            
                                        </div>
                                    
                                        <div class="clear"></div>
                                    </div>
                                </div>
                                </a>
                            </div>
                            <div class="col-lg-3">
                                <a href="completed-project-poc.php">
                                <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                    <div class="income-title">
                                        <div class="main-income-head">
                                            <h2>Completed Project</h2>
                                            <div class="main-income-phara visitor-cl">
                                            <p><i class="fa big-icon fa-check-circle-o fa-2x"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="income-dashone-pro">
                                        <div class="income-rate-total">
                                            <div class="price-adminpro-rate">
                                                <h3><span class="counter"><?php echo $rowproject1_cp_poc; ?></span></h3>
                                            </div>
                                        
                                        </div>
                                        
                                        <div class="clear"></div>
                                    </div>
                                </div>
                                </a>
                            </div>
                            <div class="col-lg-3">
                                <a href="rejected-project-poc.php">
                                <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                    <div class="income-title">
                                        <div class="main-income-head">
                                            <h2>Rejected Project</h2>
                                            <div class="main-income-phara low-value-cl">
                                                <p><i class="fa big-icon fa-times fa-2x"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="income-dashone-pro">
                                        <div class="income-rate-total">
                                            <div class="price-adminpro-rate">
                                                <h3><span class="counter"><?php echo $rowproject1_rp_poc; ?></span></h3>
                                            </div>
                                        
                                        </div>
                                        <div class="clear"></div>
                                    </div>
                                </div>
                                </a>
                            </div>  
                            <div class="col-lg-3">
                                <a href="on-hold-project-poc.php">
                                <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                    <div class="income-title">
                                        <div class="main-income-head">
                                            <h2>Project On Hold</h2>
                                            <div class="main-income-phara low-value-cl">
                                                <p><i class="fa big-icon fa-hand-paper-o fa-2x"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="income-dashone-pro">
                                        <div class="income-rate-total">
                                            <div class="price-adminpro-rate">
                                                <h3><span class="counter"><?php echo $rowproject1_oh_poc; ?></span></h3>
                                            </div>
                                            
                                        </div> 
                                        <div class="clear"></div>
                                    </div>
                                </div>
                                </a>
                            </div>           
                            
                        </div>
                    </div>
                </div>

                <br>
                <!-- income order visit user Start -->
                <div class="income-order-visit-user-area">
                    <div class="container-fluid">
                    <h4><b><i class="fa big-icon fa-dashboard"></i> Project Without Professional Services</b></h4>
                        <div class="row">
                            <div class="col-lg-3">
                                <a href="new-project-without-service.php">
                                <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                    <div class="income-title">
                                        <div class="main-income-head">
                                            <h2>New Project</h2>
                                            <div class="main-income-phara">
                                            <p><i class="fa big-icon fa-file fa-2x"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="income-dashone-pro">
                                        <div class="income-rate-total">
                                            <div class="price-adminpro-rate">
                                                <h3><span class="counter"><?php echo $rowproject1_np_poc_2; ?></span></h3>
                                            </div>
                                            
                                        </div>
                                        
                                        <div class="clear"></div>
                                    </div>
                                </div>
                                </a>
                            </div>
                            <div class="col-lg-3">
                                <a href="approved-project-without-service.php">
                                <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                    <div class="income-title">
                                        <div class="main-income-head">
                                            <h2>Approved Project</h2>
                                            <div class="main-income-phara">
                                            <p><i class="fa big-icon fa-check fa-2x"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="income-dashone-pro">
                                        <div class="income-rate-total">
                                            <div class="price-adminpro-rate">
                                                <h3><span class="counter"><?php echo $rowproject1_ap_2; ?></span></h3>
                                               
                                            </div>
                                            
                                        </div>
                                        
                                        <div class="clear"></div>
                                    </div>
                                </div>
                                </a>
                            </div>
                            <div class="col-lg-3">
                                <a href="in-progress-project-without-service.php">
                                <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                    <div class="income-title">
                                        <div class="main-income-head">
                                            <h2>Ongoing Project</h2>
                                            <div class="main-income-phara order-cl">
                                            <p><i class="fa big-icon fa-spinner fa-2x"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="income-dashone-pro">
                                        <div class="income-rate-total">
                                            <div class="price-adminpro-rate">
                                                <h3><span class="counter"><?php echo $rowproject1_ip_poc_2; ?></span></h3>
                                            </div>
                                        
                                            
                                        </div>
                                    
                                        <div class="clear"></div>
                                    </div>
                                </div>
                                </a>
                            </div>
                            <div class="col-lg-3">
                                <a href="completed-project-without-service.php">
                                <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                    <div class="income-title">
                                        <div class="main-income-head">
                                            <h2>Completed Project</h2>
                                            <div class="main-income-phara visitor-cl">
                                            <p><i class="fa big-icon fa-check-circle-o fa-2x"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="income-dashone-pro">
                                        <div class="income-rate-total">
                                            <div class="price-adminpro-rate">
                                                <h3><span class="counter"><?php echo $rowproject1_cp_poc_2; ?></span></h3>
                                            </div>
                                        
                                        </div>
                                        
                                        <div class="clear"></div>
                                    </div>
                                </div>
                                </a>
                            </div>
                            <div class="col-lg-3">
                                <a href="rejected-project-without-service.php">
                                <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                    <div class="income-title">
                                        <div class="main-income-head">
                                            <h2>Rejected Project</h2>
                                            <div class="main-income-phara low-value-cl">
                                                <p><i class="fa big-icon fa-times fa-2x"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="income-dashone-pro">
                                        <div class="income-rate-total">
                                            <div class="price-adminpro-rate">
                                                <h3><span class="counter"><?php echo $rowproject1_rp_poc_2; ?></span></h3>
                                            </div>
                                        
                                        </div>
                                        <div class="clear"></div>
                                    </div>
                                </div>
                                </a>
                            </div>  
                            <div class="col-lg-3">
                                <a href="on-hold-project-without-service.php">
                                <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                    <div class="income-title">
                                        <div class="main-income-head">
                                            <h2>Project On Hold</h2>
                                            <div class="main-income-phara low-value-cl">
                                                <p><i class="fa big-icon fa-hand-paper-o fa-2x"></i></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="income-dashone-pro">
                                        <div class="income-rate-total">
                                            <div class="price-adminpro-rate">
                                                <h3><span class="counter"><?php echo $rowproject1_oh_poc_2; ?></span></h3>
                                            </div>
                                            
                                        </div> 
                                        <div class="clear"></div>
                                    </div>
                                </div>
                                </a>
                            </div>           
                            
                        </div>
                    </div>
                </div>

            <?php
        }else if($role == "7"){
            ?>
             <!-- Breadcome End-->
            <!-- income order visit user Start -->
            <br>
            <div class="income-order-visit-user-area">
                <div class="container-fluid">
                <h4><b><i class="fa big-icon fa-dashboard"></i> Project With Professional Services</b></h4>
                    <div class="row">
                        <div class="col-lg-3">
                            <a href="acknowledge-project.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Acknowledged Project</h2>
                                        <div class="main-income-phara">
                                        <p><i class="fa big-icon fa-thumbs-up fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_ackpuE; ?></span></h3>
                                        </div>
                                    
                                    </div>
                                    
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        
                        <div class="col-lg-3">
                            <a href="in-progress-project.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Ongoing Project</h2>
                                        <div class="main-income-phara order-cl">
                                        <p><i class="fa big-icon fa-spinner fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_ipuE; ?></span></h3>
                                        </div>
                                    
                                    </div>
                                
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                       
                        
                        <div class="col-lg-3">
                            <a href="completed-project.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Completed Project</h2>
                                        <div class="main-income-phara visitor-cl">
                                        <p><i class="fa big-icon fa-check-circle-o fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_cpuE; ?></span></h3>
                                        </div>
                                    
                                    </div>
                                    
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="rejected-project.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Rejected Project</h2>
                                        <div class="main-income-phara low-value-cl">
                                            <p><i class="fa big-icon fa-times fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_rpuE; ?></span></h3>
                                        </div>
                                    
                                    </div>
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>  
                        <div class="col-lg-3">
                            <a href="on-hold-project.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Project On Hold</h2>
                                        <div class="main-income-phara low-value-cl">
                                            <p><i class="fa big-icon fa-hand-paper-o fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_ohuE; ?></span></h3>
                                        </div>
                                    
                                    </div> 
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>  
                        <div class="col-lg-3">
                            <a href="invoice.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Invoiced</h2>
                                        <div class="main-income-phara low-value-cl">
                                            <p><i class="fa big-icon fa-list fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_ivuE; ?></span></h3>
                                        </div>
                                    
                                    </div> 
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>           
                    
                    </div>
                </div>
            </div>

            <br>
            <!-- income order visit user Start -->
            <div class="income-order-visit-user-area">
                <div class="container-fluid">
                <h4><b><i class="fa big-icon fa-dashboard"></i> Proof of Concept Status</b></h4>
                    <div class="row">
                        <div class="col-lg-3">
                            <a href="new-project-poc.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>New Project</h2>
                                        <div class="main-income-phara">
                                        <p><i class="fa big-icon fa-file fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_np_pocuE; ?></span></h3>
                                        </div>
                                        
                                    </div>
                                    
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="in-progress-project-poc.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Ongoing Project</h2>
                                        <div class="main-income-phara order-cl">
                                        <p><i class="fa big-icon fa-spinner fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_ip_pocuE; ?></span></h3>
                                        </div>
                                    
                                        
                                    </div>
                                
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="completed-project-poc.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Completed Project</h2>
                                        <div class="main-income-phara visitor-cl">
                                        <p><i class="fa big-icon fa-check-circle-o fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_cp_pocuE; ?></span></h3>
                                        </div>
                                    
                                    </div>
                                    
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="rejected-project-poc.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Rejected Project</h2>
                                        <div class="main-income-phara low-value-cl">
                                            <p><i class="fa big-icon fa-times fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_rp_pocuE; ?></span></h3>
                                        </div>
                                    
                                    </div>
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>  
                        <div class="col-lg-3">
                            <a href="on-hold-project-poc.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Project On Hold</h2>
                                        <div class="main-income-phara low-value-cl">
                                            <p><i class="fa big-icon fa-hand-paper-o fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_oh_pocuE; ?></span></h3>
                                        </div>
                                        
                                    </div> 
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>           
                        
                    </div>
                </div>
            </div>

            <?php
        }else{
            ?>
             <!-- Breadcome End-->
            <!-- income order visit user Start -->
            <br>
            <div class="income-order-visit-user-area">
                <div class="container-fluid">
                <h4><b><i class="fa big-icon fa-dashboard"></i> Project With Professional Services</b></h4>
                    <div class="row">
                        <div class="col-lg-3">
                            <a href="new-project.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>New Project</h2>
                                        <div class="main-income-phara">
                                        <p><i class="fa big-icon fa-file fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_npu; ?></span></h3>
                                        </div>
                                    
                                        
                                    </div>
                                    
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="in-progress-project.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Ongoing Project</h2>
                                        <div class="main-income-phara order-cl">
                                        <p><i class="fa big-icon fa-spinner fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_ipu; ?></span></h3>
                                        </div>
                                    
                                    </div>
                                
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="approved-project.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Approved Project</h2>
                                        <div class="main-income-phara">
                                        <p><i class="fa big-icon fa-check fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_apu; ?></span></h3>
                                        </div>
                                        
                                    </div>
                                    
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="acknowledge-project.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Acknowledged Project</h2>
                                        <div class="main-income-phara">
                                        <p><i class="fa big-icon fa-thumbs-up fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_ackpu; ?></span></h3>
                                        </div>
                                    
                                    </div>
                                    
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="completed-project.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Completed Project</h2>
                                        <div class="main-income-phara visitor-cl">
                                        <p><i class="fa big-icon fa-check-circle-o fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_cpu; ?></span></h3>
                                        </div>
                                    
                                    </div>
                                    
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="rejected-project.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Rejected Project</h2>
                                        <div class="main-income-phara low-value-cl">
                                            <p><i class="fa big-icon fa-times fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_rpu; ?></span></h3>
                                        </div>
                                    
                                    </div>
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>  
                        <div class="col-lg-3">
                            <a href="on-hold-project.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Project On Hold</h2>
                                        <div class="main-income-phara low-value-cl">
                                            <p><i class="fa big-icon fa-hand-paper-o fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_ohu; ?></span></h3>
                                        </div>
                                    
                                    </div> 
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>  
                        <div class="col-lg-3">
                            <a href="invoice.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Invoiced</h2>
                                        <div class="main-income-phara low-value-cl">
                                            <p><i class="fa big-icon fa-list fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_ivu; ?></span></h3>
                                        </div>
                                    
                                    </div> 
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>           
                    
                    </div>
                </div>
            </div>

            <br>
            <!-- income order visit user Start -->
            <div class="income-order-visit-user-area">
                <div class="container-fluid">
                <h4><b><i class="fa big-icon fa-dashboard"></i> Proof of Concept Status</b></h4>
                    <div class="row">
                        <div class="col-lg-3">
                            <a href="new-project-poc.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>New Project</h2>
                                        <div class="main-income-phara">
                                        <p><i class="fa big-icon fa-file fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_np_pocu; ?></span></h3>
                                        </div>
                                        
                                    </div>
                                    
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="in-progress-project-poc.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Ongoing Project</h2>
                                        <div class="main-income-phara order-cl">
                                        <p><i class="fa big-icon fa-spinner fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_ip_pocu; ?></span></h3>
                                        </div>
                                    
                                        
                                    </div>
                                
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="completed-project-poc.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Completed Project</h2>
                                        <div class="main-income-phara visitor-cl">
                                        <p><i class="fa big-icon fa-check-circle-o fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_cp_pocu; ?></span></h3>
                                        </div>
                                    
                                    </div>
                                    
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="rejected-project-poc.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Rejected Project</h2>
                                        <div class="main-income-phara low-value-cl">
                                            <p><i class="fa big-icon fa-times fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_rp_pocu; ?></span></h3>
                                        </div>
                                    
                                    </div>
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>  
                        <div class="col-lg-3">
                            <a href="on-hold-project-poc.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Project On Hold</h2>
                                        <div class="main-income-phara low-value-cl">
                                            <p><i class="fa big-icon fa-hand-paper-o fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_oh_pocu; ?></span></h3>
                                        </div>
                                        
                                    </div> 
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>           
                        
                    </div>
                </div>
            </div>

            <br>
            <!-- income order visit user Start -->
            <div class="income-order-visit-user-area">
                <div class="container-fluid">
                <h4><b><i class="fa big-icon fa-dashboard"></i> Project Without Professional Services</b></h4>
                    <div class="row">
                        <div class="col-lg-3">
                            <a href="new-project-without-service.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>New Project</h2>
                                        <div class="main-income-phara">
                                        <p><i class="fa big-icon fa-file fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_np_pocu_2; ?></span></h3>
                                        </div>
                                        
                                    </div>
                                    
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="approved-project-without-service.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Approved Project</h2>
                                        <div class="main-income-phara">
                                        <p><i class="fa big-icon fa-check fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_apu_1; ?></span></h3>
                                        </div>
                                        
                                    </div>
                                    
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="in-progress-project-without-service.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Ongoing Project</h2>
                                        <div class="main-income-phara order-cl">
                                        <p><i class="fa big-icon fa-spinner fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_ip_pocu_2; ?></span></h3>
                                        </div>
                                    
                                        
                                    </div>
                                
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="completed-project-without-service.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Completed Project</h2>
                                        <div class="main-income-phara visitor-cl">
                                        <p><i class="fa big-icon fa-check-circle-o fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_cp_pocu_2; ?></span></h3>
                                        </div>
                                    
                                    </div>
                                    
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-lg-3">
                            <a href="rejected-project-without-service.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Rejected Project</h2>
                                        <div class="main-income-phara low-value-cl">
                                            <p><i class="fa big-icon fa-times fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_rp_pocu_2; ?></span></h3>
                                        </div>
                                    
                                    </div>
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>  
                        <div class="col-lg-3">
                            <a href="on-hold-project-without-service.php">
                            <div class="income-dashone-total shadow-reset nt-mg-b-30">
                                <div class="income-title">
                                    <div class="main-income-head">
                                        <h2>Project On Hold</h2>
                                        <div class="main-income-phara low-value-cl">
                                            <p><i class="fa big-icon fa-hand-paper-o fa-2x"></i></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="income-dashone-pro">
                                    <div class="income-rate-total">
                                        <div class="price-adminpro-rate">
                                            <h3><span class="counter"><?php echo $rowproject1_oh_pocu_2; ?></span></h3>
                                        </div>
                                        
                                    </div> 
                                    <div class="clear"></div>
                                </div>
                            </div>
                            </a>
                        </div>           
                        
                    </div>
                </div>
            </div>

            <?php
        }
    ?>
   

    
    </div>
    </div>


    <?php include 'includes/footer.php' ?>
    <script src="../js/c3-charts/d3.min.js"></script>
    <script src="../js/c3-charts/c3.min.js"></script>
    <script src="../js/c3-charts/c3-active.js"></script>
</body>

        <script>
            localStorage.clear();
        </script>

</html>