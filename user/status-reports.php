<!doctype html>
<html class="no-js" lang="en">

<?php include 'includes/header.php' ?>
<link rel="stylesheet" href="../css/c3.min.css">

<body class="materialdesign">

    <?php include 'includes/sidebar.php' ?>
    <?php include 'includes/topbar.php' ?>
    <?php include 'includes/mobile-menu.php' ?>

    <?php
    #___________________ table tbl_project (new project)___________________##
    $tproject1_npu ="SELECT pId FROM tbl_project WHERE statusP='1' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_npu = mysqli_query($link, $tproject1_npu);
    $rowproject1_npu = mysqli_num_rows($sqlproject1_npu);

    ##___________________ table tbl_project(approved project)___________________##
    $tproject1_apu ="SELECT pId FROM tbl_project WHERE statusP='2' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_apu = mysqli_query($link, $tproject1_apu);
    $rowproject1_apu = mysqli_num_rows($sqlproject1_apu);

    ##___________________ table tbl_project (acknowledge project)___________________##
    $tproject1_ackpu ="SELECT pId FROM tbl_project WHERE statusP='3' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_ackpu = mysqli_query($link, $tproject1_ackpu);
    $rowproject1_ackpu = mysqli_num_rows($sqlproject1_ackpu);

    ##___________________ table tbl_project (in progress project)___________________##
    $tproject1_ipu ="SELECT pId FROM tbl_project WHERE statusP='4' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_ipu = mysqli_query($link, $tproject1_ipu);
    $rowproject1_ipu = mysqli_num_rows($sqlproject1_ipu);

    ##___________________ table tbl_project (completed project)___________________##
    $tproject1_cpu ="SELECT pId FROM tbl_project WHERE statusP='5' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_cpu = mysqli_query($link, $tproject1_cpu);
    $rowproject1_cpu = mysqli_num_rows($sqlproject1_cpu);

    ##___________________ table tbl_project (rejected project)___________________##
    $tproject1_rpu ="SELECT pId FROM tbl_project WHERE statusP='0' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_rpu = mysqli_query($link, $tproject1_rpu);
    $rowproject1_rpu = mysqli_num_rows($sqlproject1_rpu);

    ##___________________ table tbl_project (invoice)___________________##
    $tproject1_inpu ="SELECT pId FROM tbl_project WHERE statusP='6' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_inpu = mysqli_query($link, $tproject1_inpu);
    $rowproject1_inpu = mysqli_num_rows($sqlproject1_inpu);

    ##___________________ table tbl_project (on hold project)___________________##
    $tproject1_ohpu ="SELECT pId FROM tbl_project WHERE statusP='7' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject1_ohpu = mysqli_query($link, $tproject1_ohpu);
    $rowproject1_ohpu = mysqli_num_rows($sqlproject1_ohpu);

    ##___________________ table tbl_project (total project)___________________##
    $tproject1_tpu ="SELECT pId FROM tbl_project WHERE userIdPJ='$idm' ";
    $sqlproject1_tpu = mysqli_query($link, $tproject1_tpu);
    $rowproject1_tpu = mysqli_num_rows($sqlproject1_tpu);

##################################################################################################################

    #___________________ table tbl_project (new project)___________________##
    $tproject1_np ="SELECT pId FROM tbl_project WHERE statusP='1' ORDER BY pId";
    $sqlproject1_np = mysqli_query($link, $tproject1_np);
    $rowproject1_np = mysqli_num_rows($sqlproject1_np);

    ##___________________ table tbl_project(approved project)___________________##
    $tproject1_ap ="SELECT pId FROM tbl_project WHERE statusP='2' ORDER BY pId";
    $sqlproject1_ap = mysqli_query($link, $tproject1_ap);
    $rowproject1_ap = mysqli_num_rows($sqlproject1_ap);

    ##___________________ table tbl_project (acknowledge project)___________________##
    $tproject1_ackp ="SELECT pId FROM tbl_project WHERE statusP='3' ORDER BY pId";
    $sqlproject1_ackp = mysqli_query($link, $tproject1_ackp);
    $rowproject1_ackp = mysqli_num_rows($sqlproject1_ackp);

    ##___________________ table tbl_project (in progress project)___________________##
    $tproject1_ip ="SELECT pId FROM tbl_project WHERE statusP='4' ORDER BY pId";
    $sqlproject1_ip = mysqli_query($link, $tproject1_ip);
    $rowproject1_ip = mysqli_num_rows($sqlproject1_ip);

    $rowproject1_ipRM = 'RM1000';
    $rowproject1_ipT = $rowproject1_ip . ' - ' . $rowproject1_ipRM;

    ##___________________ table tbl_project (completed project)___________________##
    $tproject1_cp ="SELECT pId FROM tbl_project WHERE statusP='5' ORDER BY pId";
    $sqlproject1_cp = mysqli_query($link, $tproject1_cp);
    $rowproject1_cp = mysqli_num_rows($sqlproject1_cp);

    ##___________________ table tbl_project (rejected project)___________________##
    $tproject1_rp ="SELECT pId FROM tbl_project WHERE statusP='0' ORDER BY pId";
    $sqlproject1_rp = mysqli_query($link, $tproject1_rp);
    $rowproject1_rp = mysqli_num_rows($sqlproject1_rp);

    ##___________________ table tbl_project (invoice)___________________##
    $tproject1_inp ="SELECT pId FROM tbl_project WHERE statusP='6' ORDER BY pId";
    $sqlproject1_inp = mysqli_query($link, $tproject1_inp);
    $rowproject1_inp = mysqli_num_rows($sqlproject1_inp);

    ##___________________ table tbl_project (on hold project)___________________##
    $tproject1_ohp ="SELECT pId FROM tbl_project WHERE statusP='7' ORDER BY pId";
    $sqlproject1_ohp = mysqli_query($link, $tproject1_ohp);
    $rowproject1_ohp = mysqli_num_rows($sqlproject1_ohp);

    ##___________________ table tbl_project (total project)___________________##
    $tproject1_tp ="SELECT pId FROM tbl_project";
    $sqlproject1_tp = mysqli_query($link, $tproject1_tp);
    $rowproject1_tp = mysqli_num_rows($sqlproject1_tp);

    ##################################### ENGINEER #########################################################################
    //new project
    $tproject1_npuE ="SELECT * FROM tbl_notification JOIN tbl_project ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='1' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
    $sqlproject1_npuE = mysqli_query($link, $tproject1_npuE);
    $rowproject1_npuE = mysqli_num_rows($sqlproject1_npuE);

    //approved project
    $tproject1_apuE ="SELECT * FROM tbl_notification JOIN tbl_project ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='2' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
    $sqlproject1_apuE = mysqli_query($link, $tproject1_apuE);
    $rowproject1_apuE = mysqli_num_rows($sqlproject1_apuE);

    //acknowledge project
    $tproject1_ackpuE ="SELECT * FROM tbl_notification JOIN tbl_project ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='3' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
    $sqlproject1_ackpuE = mysqli_query($link, $tproject1_ackpuE);
    $rowproject1_ackpuE = mysqli_num_rows($sqlproject1_ackpuE);

    //in progress project
    $tproject1_ipuE ="SELECT * FROM tbl_notification JOIN tbl_project ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='4' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
    $sqlproject1_ipuE = mysqli_query($link, $tproject1_ipuE);
    $rowproject1_ipuE = mysqli_num_rows($sqlproject1_ipuE);
 
    
    //completed project
    $tproject1_cpuE ="SELECT * FROM tbl_notification JOIN tbl_project ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='5' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
    $sqlproject1_cpuE = mysqli_query($link, $tproject1_cpuE);
    $rowproject1_cpuE = mysqli_num_rows($sqlproject1_cpuE);
 
    
    //rejected project
    $tproject1_rpuE ="SELECT * FROM tbl_notification JOIN tbl_project ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='0' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
    $sqlproject1_rpuE = mysqli_query($link, $tproject1_rpuE);
    $rowproject1_rpuE = mysqli_num_rows($sqlproject1_rpuE);

    

    //on hold project
    $tproject1_ohuE ="SELECT * FROM tbl_notification JOIN tbl_project ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='7' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
    $sqlproject1_ohuE = mysqli_query($link, $tproject1_ohuE);
    $rowproject1_ohuE = mysqli_num_rows($sqlproject1_ohuE);


    //invoiced project poc
    $tproject1_ivuE ="SELECT * FROM tbl_notification JOIN tbl_project ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='6' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
    $sqlproject1_ivuE= mysqli_query($link, $tproject1_ivuE);
    $rowproject1_ivuE = mysqli_num_rows($sqlproject1_ivuE);

    ##___________________ table tbl_project (total project)___________________##
    $tproject1_tpE ="SELECT * FROM tbl_notification JOIN tbl_project ON tbl_notification.ntypid=tbl_project.pId WHERE emailnty='$idm' GROUP BY ntypid";
    $sqlproject1_tpE = mysqli_query($link, $tproject1_tpE);
    $rowproject1_tpE = mysqli_num_rows($sqlproject1_tpE);

    #################################################Total Project With Professional Services#################################################################
    $tproject_wps ="SELECT * FROM tbl_notification JOIN tbl_project ON tbl_notification.ntypid=tbl_project.pId WHERE emailnty='$idm' AND poc='0' ORDER BY pId";
    $sqlproject_wps = mysqli_query($link, $tproject_wps);
    $rowproject_wps = mysqli_num_rows($sqlproject_wps);

    #################################################Total POC#################################################################
    $tproject_poc ="SELECT * FROM tbl_notification JOIN tbl_project ON tbl_notification.ntypid=tbl_project.pId WHERE emailnty='$idm' AND poc='1' ORDER BY pId";
    $sqlproject_poc = mysqli_query($link, $tproject_poc);
    $rowproject_poc = mysqli_num_rows($sqlproject_poc);

    #################################################Total Project Without Professional Services#################################################################
    $tproject_pws ="SELECT * FROM tbl_notification JOIN tbl_project ON tbl_notification.ntypid=tbl_project.pId WHERE emailnty='$idm' AND poc='2' ORDER BY pId";
    $sqlproject_pws = mysqli_query($link, $tproject_pws);
    $rowproject_pws = mysqli_num_rows($sqlproject_pws);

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
                                    <li><span class="bread-blod">Status Reports</span>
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
                                    <li><span class="bread-blod">Status Reports</span>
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
    if($role == "7"){
        ?>
         <!-- Static Table Start -->
        <div class="data-table-area mg-b-15">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-4">
                       
                        <div class="income-dashone-total shadow-reset nt-mg-b-30">
                            <div class="income-title">
                                <div class="main-income-head">
                                    <h2>Project With Professional Services</h2>
                                    <div class="main-income-phara">
                                    <p><i class="fa big-icon fa-list fa-2x"></i></p>
                                    </div>
                                </div>
                            </div>
                            <div class="income-dashone-pro">
                                <div class="income-rate-total">
                                    <div class="price-adminpro-rate">
                                        <h3><span class="counter"><?php echo $rowproject_wps; ?></span></h3>
                                    </div>
                                    
                                </div>
                                
                                <div class="clear"></div>
                            </div>
                        </div>
                       
                    </div>
                    
                    <div class="col-lg-4">
                       
                        <div class="income-dashone-total shadow-reset nt-mg-b-30">
                            <div class="income-title">
                                <div class="main-income-head">
                                    <h2>Proof of Concept Project Status</h2>
                                    <div class="main-income-phara visitor-cl">
                                    <p><i class="fa big-icon fa-bars fa-2x"></i></p>
                                    </div>
                                </div>
                            </div>
                            <div class="income-dashone-pro">
                                <div class="income-rate-total">
                                    <div class="price-adminpro-rate">
                                        <h3><span class="counter"><?php echo $rowproject_poc; ?></span></h3>
                                    </div>
                                
                                    
                                </div>
                            
                                <div class="clear"></div>
                            </div>
                        </div>
                        
                    </div>

                    <div class="col-lg-4">
                       
                        <div class="income-dashone-total shadow-reset nt-mg-b-30">
                            <div class="income-title">
                                <div class="main-income-head">
                                    <h2>Project Without Professional Services</h2>
                                    <div class="main-income-phara">
                                    <p><i class="fa big-icon fa-list-alt fa-2x"></i></p>
                                    </div>
                                </div>
                            </div>
                            <div class="income-dashone-pro">
                                <div class="income-rate-total">
                                    <div class="price-adminpro-rate">
                                        <h3><span class="counter"><?php echo $rowproject_pws; ?></span></h3>
                                    </div>
                                    
                                </div>
                                
                                <div class="clear"></div>
                            </div>
                        </div>
                       
                    </div>
                        
                    
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="sparkline13-list shadow-reset">
                            <div class="sparkline13-hd">
                                <div class="main-sparkline13-hd">
                                    <h1><i class="fa big-icon fa-pie-chart"></i> Status Reports</h1>
                                </div>
                            </div>
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">

                                    <div class="row">
                                        <div class="col-lg-4">
                                        <table data-toggle="table">
                                                <thead>
                                                    <tr>
                                                        <th>Status</th>
                                                        <th>Project</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>New Project</td>
                                                        <td><?php echo $rowproject1_npuE; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Approved Project</td>
                                                        <td><?php echo $rowproject1_apuE; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Acknowledge Project</td>
                                                        <td><?php echo $rowproject1_ackpuE; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Ongoing Project</td>
                                                        <td><?php echo $rowproject1_ipuE; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Completed Project</td>
                                                        <td><?php echo $rowproject1_cpuE; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Rejected Project</td>
                                                        <td><?php echo $rowproject1_rpuE; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Onhold Project</td>
                                                        <td><?php echo $rowproject1_ohuE; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Invoice</td>
                                                        <td><?php echo $rowproject1_ivuE; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Total Project</b></td>
                                                        <td><b><?php echo $rowproject1_tpE; ?></b></td>
                                                    </tr>
                                                    
                                                </tbody>
                                            </table>
                                        </div>
                            <div class="col-lg-8">
                                <div class="sparkline8-list shadow-reset">
                                    <div class="sparkline8-hd">
                                        <div class="main-sparkline8-hd">
                                            <h1>Project Status By Percentage</h1>
                                        </div>
                                    </div>
                                    <div class="sparkline8-graph">
                                        <div id="pie"></div>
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
        <!-- Static Table End -->
        </div>
        </div>
        <?php
    }
    ?>
   


    <?php include 'includes/footer.php' ?>
    <script src="../js/c3-charts/d3.min.js"></script>
    <script src="../js/c3-charts/c3.min.js"></script>
    <!-- <script src="../js/c3-charts/c3-active.js"></script> -->

  


    <!-- ####################Engineer######################################## -->

    <script>
        
        (function ($) {
        "use strict";
                   
            c3.generate({
                bindto: '#pie',
                data:{
                    columns: [
                        ['New', <?php echo $rowproject1_npuE; ?>],
                        ['Approved', <?php echo $rowproject1_apuE; ?>],
                        ['Acknowledge', <?php echo $rowproject1_ackpuE; ?>],
                        ['Rejected', <?php echo $rowproject1_rpuE; ?>], 
                        ['In Progress ', <?php echo $rowproject1_ipuE; ?>],
                        ['Completed', <?php echo $rowproject1_cpuE; ?>],
                        ['On Hold', <?php echo $rowproject1_ohuE; ?>],
                        ['Invoiced', <?php echo $rowproject1_ivuE; ?>]

                    ],
                    colors:{
                        data1: '#03a9f4 !important',
                        data2: '#303030 !important',
                        data3: '#ef0032 !important',
                        data4: '#d32d2d !important',
                        data5: '#303030 !important',
                        data6: '#258c47 !important',
                        data7: '#303030 !important',
                        data8: '#303030 !important',
                    },
                    type : 'pie'
                }
            });



        })(jQuery); 

    </script>


<script>
            localStorage.clear();
        </script>

</body>

</html>