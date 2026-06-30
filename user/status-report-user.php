<!doctype html>
<html class="no-js" lang="en">

<?php include 'includes/header.php' ?>
<link rel="stylesheet" href="../css/c3.min.css">

<body class="materialdesign">

    <?php include 'includes/sidebar.php' ?>
    <?php include 'includes/topbar.php' ?>
    <?php include 'includes/mobile-menu.php' ?>

    <?php
    ############################# User Section #############################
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

    ############################# Other User Section #############################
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

    #################################################Total Project With Professional Services#################################################################
    $tproject_wps ="SELECT pId FROM tbl_project WHERE poc='0' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject_wps = mysqli_query($link, $tproject_wps);
    $rowproject_wps = mysqli_num_rows($sqlproject_wps);

    #################################################Total POC#################################################################
    $tproject_poc ="SELECT pId FROM tbl_project WHERE poc='1' AND userIdPJ='$idm' ORDER BY pId";
    $sqlproject_poc = mysqli_query($link, $tproject_poc);
    $rowproject_poc = mysqli_num_rows($sqlproject_poc);

    #################################################Total Project Without Professional Services#################################################################
    $tproject_pws ="SELECT pId FROM tbl_project WHERE poc='2' AND userIdPJ='$idm' ORDER BY pId";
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
    if($role == "2"){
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
                                                        <td><?php echo $rowproject1_npu; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Approved Project</td>
                                                        <td><?php echo $rowproject1_apu; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Acknowledge Project</td>
                                                        <td><?php echo $rowproject1_ackpu; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>In Progress Project</td>
                                                        <td><?php echo $rowproject1_ipu; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Completed Project</td>
                                                        <td><?php echo $rowproject1_cpu; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Rejected Project</td>
                                                        <td><?php echo $rowproject1_rpu; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Onhold Project</td>
                                                        <td><?php echo $rowproject1_ohpu; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Invoice</td>
                                                        <td><?php echo $rowproject1_inpu; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Total Project</b></td>
                                                        <td><b><?php echo $rowproject1_tpu; ?></b></td>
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
    }else{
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
                                                        <td><?php echo $rowproject1_npu; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Approved Project</td>
                                                        <td><?php echo $rowproject1_apu; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Acknowledge Project</td>
                                                        <td><?php echo $rowproject1_ackpu; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>In Progress Project</td>
                                                        <td><?php echo $rowproject1_ipu; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Completed Project</td>
                                                        <td><?php echo $rowproject1_cpu; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Rejected Project</td>
                                                        <td><?php echo $rowproject1_rpu; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Onhold Project</td>
                                                        <td><?php echo $rowproject1_ohpu; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Invoice</td>
                                                        <td><?php echo $rowproject1_inpu; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Total Project</b></td>
                                                        <td><b><?php echo $rowproject1_tpu; ?></b></td>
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

    <!-- user section -->
    <script>
        
        (function ($) {
        "use strict";
                   
            c3.generate({
                bindto: '#pie',
                data:{
                    columns: [
                        ['New', <?php echo $rowproject1_npu; ?>],
                        ['Approved', <?php echo $rowproject1_apu; ?>],
                        ['Acknowledge', <?php echo $rowproject1_ackpu; ?>],
                        ['Rejected', <?php echo $rowproject1_rpu; ?>], 
                        ['In Progress ', <?php echo $rowproject1_ipu; ?>],
                        ['Completed', <?php echo $rowproject1_cpu; ?>],
                        ['On Hold', <?php echo $rowproject1_ohpu; ?>],
                        ['Invoiced', <?php echo $rowproject1_inpu; ?>]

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