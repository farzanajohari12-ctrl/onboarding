<!doctype html>
<html class="no-js" lang="en">

<?php include 'includes/header.php' ?>

<body class="materialdesign">

    <?php include 'includes/sidebar.php' ?>
    <?php include 'includes/topbar.php' ?>
    <?php include '../database/define.php' ?>
    <?php include 'includes/mobile-menu.php' ?>
     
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
                                    <li><span class="bread-blod">User Report</span>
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
                                    <li><span class="bread-blod">User Report</span>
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
                                        <h1><i class="fa big-icon fa-folder-open"></i> Sales User</h1>
                                    </div>
                                </div>
                                <div class="sparkline13-graph">
                                    <div class="datatable-dashv1-list custom-datatable-overright">
                                    <h4>Project Owner's Report</h4>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <table id="table" data-toggle="table" data-pagination="true" data-search="true"
                                                    data-show-export="true" data-toolbar="#toolbar">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>Name</th>
                                                            <th>New Project</th>
                                                            <th>Ongoing Project</th>
                                                            <th>Approved Project</th>
                                                            <th>Acknowledged Project</th>
                                                            <th>Completed Project</th>
                                                            <th>Rejected Project</th>
                                                            <th>Project On Hold</th>
                                                            <th>Invoiced</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php

                                                            $result = mysqli_query($link, "SELECT * FROM tbl_user WHERE idm ='$idm' ORDER BY firstname ASC");
                                                            $count = 0;

                                                            if(mysqli_num_rows($result) > 0){
                                                                while($rowu = mysqli_fetch_array($result)){
                                                                    $count++;
                                                                    $useridd = $rowu['idm'];

                                                                    ############################# New Project #############################
                                                                    $tproject0_np ="SELECT * FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='1'";
                                                                    $sqlproject0_np = mysqli_query($link, $tproject0_np);
                                                                    $rowproject0_np = mysqli_num_rows($sqlproject0_np);

                                                                    ############################# Approved #############################
                                                                    $tproject0_ap ="SELECT pId FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='2'";
                                                                    $sqlproject0_ap = mysqli_query($link, $tproject0_ap);
                                                                    $rowproject0_ap = mysqli_num_rows($sqlproject0_ap);

                                                                    ############################# Acknowledged #############################
                                                                    $tproject0_ackp ="SELECT pId FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='3'";
                                                                    $sqlproject0_ackp = mysqli_query($link, $tproject0_ackp);
                                                                    $rowproject0_ackp = mysqli_num_rows($sqlproject0_ackp);

                                                                    ############################# In Progress #############################
                                                                    $tproject0_ip ="SELECT pId FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='4'";
                                                                    $sqlproject0_ip = mysqli_query($link, $tproject0_ip);
                                                                    $rowproject0_ip = mysqli_num_rows($sqlproject0_ip);

                                                                    ############################# Completed #############################
                                                                    $tproject0_cp ="SELECT pId FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='5'";
                                                                    $sqlproject0_cp = mysqli_query($link, $tproject0_cp);
                                                                    $rowproject0_cp = mysqli_num_rows($sqlproject0_cp);

                                                                    ############################# Rejected #############################
                                                                    $tproject0_rp ="SELECT pId FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='0'";
                                                                    $sqlproject0_rp = mysqli_query($link, $tproject0_rp);
                                                                    $rowproject0_rp = mysqli_num_rows($sqlproject0_rp);

                                                                    ############################# Invoiced #############################
                                                                    $tproject0_inv ="SELECT pId FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='6'";
                                                                    $sqlproject0_inv = mysqli_query($link, $tproject0_inv);
                                                                    $rowproject0_inv = mysqli_num_rows($sqlproject0_inv);

                                                                    ############################# On Hold #############################
                                                                    $tproject0_oh ="SELECT pId FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='7'";
                                                                    $sqlproject0_oh = mysqli_query($link, $tproject0_oh);
                                                                    $rowproject0_oh = mysqli_num_rows($sqlproject0_oh);


                                                            
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $count; ?></td>
                                                            <td><?php echo $rowu['firstname'] ?> <?php echo $rowu['lastname'] ?></td>
                                                            <td><?php echo $rowproject0_np; ?></td>
                                                            <td><?php echo $rowproject0_ip; ?></td>
                                                            <td><?php echo $rowproject0_ap; ?></td>
                                                            <td><?php echo $rowproject0_ackp ?></td>
                                                            <td><?php echo $rowproject0_cp; ?></td> 
                                                            <td><?php echo $rowproject0_rp; ?></td>
                                                            <td><?php echo $rowproject0_oh; ?></td>
                                                            <td><?php echo $rowproject0_inv; ?></td>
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
                                        <h1><i class="fa big-icon fa-folder-open"></i> User</h1>
                                    </div>
                                </div>
                               
                                <div class="sparkline13-graph">
                                    <div class="datatable-dashv1-list custom-datatable-overright">
                                    <h4>Project Owner's Report</h4>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <table id="table" data-toggle="table" data-pagination="true" data-search="true"
                                                    data-show-export="true" data-toolbar="#toolbar">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>Name</th>
                                                            <th>New Project</th>
                                                            <th>Ongoing Project</th>
                                                            <th>Approved Project</th>
                                                            <th>Acknowledged Project</th>
                                                            <th>Completed Project</th>
                                                            <th>Rejected Project</th>
                                                            <th>Project On Hold</th>
                                                            <th>Invoiced</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php

                                                            $result = mysqli_query($link, "SELECT * FROM tbl_user WHERE role !='7' ORDER BY firstname ASC");
                                                            $count = 0;

                                                            if(mysqli_num_rows($result) > 0){
                                                                while($rowu = mysqli_fetch_array($result)){
                                                                    $count++;
                                                                    $useridd = $rowu['idm'];

                                                                    ############################# New Project #############################
                                                                    $tproject0_np ="SELECT * FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='1'";
                                                                    $sqlproject0_np = mysqli_query($link, $tproject0_np);
                                                                    $rowproject0_np = mysqli_num_rows($sqlproject0_np);

                                                                    ############################# Approved #############################
                                                                    $tproject0_ap ="SELECT pId FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='2'";
                                                                    $sqlproject0_ap = mysqli_query($link, $tproject0_ap);
                                                                    $rowproject0_ap = mysqli_num_rows($sqlproject0_ap);

                                                                    ############################# Acknowledged #############################
                                                                    $tproject0_ackp ="SELECT pId FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='3'";
                                                                    $sqlproject0_ackp = mysqli_query($link, $tproject0_ackp);
                                                                    $rowproject0_ackp = mysqli_num_rows($sqlproject0_ackp);

                                                                    ############################# In Progress #############################
                                                                    $tproject0_ip ="SELECT pId FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='4'";
                                                                    $sqlproject0_ip = mysqli_query($link, $tproject0_ip);
                                                                    $rowproject0_ip = mysqli_num_rows($sqlproject0_ip);

                                                                    ############################# Completed #############################
                                                                    $tproject0_cp ="SELECT pId FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='5'";
                                                                    $sqlproject0_cp = mysqli_query($link, $tproject0_cp);
                                                                    $rowproject0_cp = mysqli_num_rows($sqlproject0_cp);

                                                                    ############################# Rejected #############################
                                                                    $tproject0_rp ="SELECT pId FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='0'";
                                                                    $sqlproject0_rp = mysqli_query($link, $tproject0_rp);
                                                                    $rowproject0_rp = mysqli_num_rows($sqlproject0_rp);

                                                                    ############################# Invoiced #############################
                                                                    $tproject0_inv ="SELECT pId FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='6'";
                                                                    $sqlproject0_inv = mysqli_query($link, $tproject0_inv);
                                                                    $rowproject0_inv = mysqli_num_rows($sqlproject0_inv);

                                                                    ############################# On Hold #############################
                                                                    $tproject0_oh ="SELECT pId FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='7'";
                                                                    $sqlproject0_oh = mysqli_query($link, $tproject0_oh);
                                                                    $rowproject0_oh = mysqli_num_rows($sqlproject0_oh);


                                                            
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $count; ?></td>
                                                            <td><?php echo $rowu['firstname'] ?> <?php echo $rowu['lastname'] ?></td>
                                                            <td><?php echo $rowproject0_np; ?></td>
                                                            <td><?php echo $rowproject0_ip; ?></td>
                                                            <td><?php echo $rowproject0_ap; ?></td>
                                                            <td><?php echo $rowproject0_ackp ?></td>
                                                            <td><?php echo $rowproject0_cp; ?></td> 
                                                            <td><?php echo $rowproject0_rp; ?></td>
                                                            <td><?php echo $rowproject0_oh; ?></td>
                                                            <td><?php echo $rowproject0_inv; ?></td>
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
                                    <h1><i class="fa big-icon fa-folder-open"></i> Engineer</h1>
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
                                                        <th>No</th>
                                                        <th>Name</th>
                                                        <th>New Project</th>
                                                        <th>Ongoing Project</th>
                                                        <th>Approved Project</th>
                                                        <th>Acknowledged Project</th>
                                                        <th>Completed Project</th>
                                                        <th>Rejected Project</th>
                                                        <th>Project On Hold</th>
                                                        <th>Invoiced</th>
                                                        
                                                        
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php

                                                    $result = mysqli_query($link, "SELECT * FROM tbl_user WHERE role = '7' ORDER BY firstname ASC");
                                                    $count = 0;

                                                    if(mysqli_num_rows($result) > 0){

                                                    while($rowu = mysqli_fetch_array($result)){
                                                        $count++;
                                                        $idm = $rowu['idm'];

                                                        ############################# New Project #############################
                                                        $tproject1_np ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='1' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
                                                        $sqlproject1_np = mysqli_query($link, $tproject1_np);
                                                        $rowproject1_np = mysqli_num_rows($sqlproject1_np);

                                                        ############################# Approved #############################
                                                        $tproject1_ap ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='2' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
                                                        $sqlproject1_ap = mysqli_query($link, $tproject1_ap);
                                                        $rowproject1_ap = mysqli_num_rows($sqlproject1_ap);

                                                        ############################# Acknowledged #############################
                                                        $tproject1_ackp ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='3' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
                                                        $sqlproject1_ackp = mysqli_query($link, $tproject1_ackp);
                                                        $rowproject1_ackp = mysqli_num_rows($sqlproject1_ackp);

                                                        ############################# In Progress #############################
                                                        $tproject1_ip ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='4' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
                                                        $sqlproject1_ip = mysqli_query($link, $tproject1_ip);
                                                        $rowproject1_ip = mysqli_num_rows($sqlproject1_ip);

                                                        ############################# Completed #############################
                                                        $tproject1_cp ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='5' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
                                                        $sqlproject1_cp = mysqli_query($link, $tproject1_cp);
                                                        $rowproject1_cp = mysqli_num_rows($sqlproject1_cp);

                                                        ############################# Rejected #############################
                                                        $tproject1_rp ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='0' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
                                                        $sqlproject1_rp = mysqli_query($link, $tproject1_rp);
                                                        $rowproject1_rp = mysqli_num_rows($sqlproject1_rp);

                                                        ############################# Invoiced #############################
                                                        $tproject1_inv ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='6' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
                                                        $sqlproject1_inv = mysqli_query($link, $tproject1_inv);
                                                        $rowproject1_inv = mysqli_num_rows($sqlproject1_inv);

                                                        ############################# On Hold #############################
                                                        $tproject1_oh ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='7' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
                                                        $sqlproject1_oh = mysqli_query($link, $tproject1_oh);
                                                        $rowproject1_oh = mysqli_num_rows($sqlproject1_oh);

                                                    ?>
                                                    <tr>
                                                        <td><?php echo $count; ?></td>
                                                        <td><?php echo $rowu['firstname'] ?> <?php echo $rowu['lastname'] ?></td>
                                                        <td><?php echo $rowproject1_np; ?></td>
                                                        <td><?php echo $rowproject1_ip; ?></td>
                                                        <td><?php echo $rowproject1_ap; ?></td>
                                                        <td><?php echo $rowproject1_ackp ?></td>
                                                        <td><?php echo $rowproject1_cp; ?></td> 
                                                        <td><?php echo $rowproject1_rp; ?></td>
                                                        <td><?php echo $rowproject1_oh; ?></td>
                                                        <td><?php echo $rowproject1_inv; ?></td>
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
                                        <h1><i class="fa big-icon fa-folder-open"></i> User</h1>
                                    </div>
                                </div>
                                <div class="sparkline13-graph">
                                    <div class="datatable-dashv1-list custom-datatable-overright">
                                    <h4>Project Owner's Report</h4>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <table id="table" data-toggle="table" data-pagination="true" data-search="true"
                                                    data-show-export="true" data-toolbar="#toolbar">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>Name</th>
                                                            <th>Acknowledged Project</th>
                                                            <th>Ongoing Project</th>
                                                            <th>Completed Project</th>
                                                            <th>Rejected Project</th>
                                                            <th>Project On Hold</th>
                                                            <th>Invoiced</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php

                                                            $result = mysqli_query($link, "SELECT * FROM tbl_user WHERE idm ='$idm' ORDER BY firstname ASC");
                                                            $count = 0;

                                                            if(mysqli_num_rows($result) > 0){
                                                                while($rowu = mysqli_fetch_array($result)){
                                                                    $count++;
                                                                    $useridd = $rowu['idm'];

                                                                    ############################# New Project #############################
                                                                    $tproject0_np ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='1' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
                                                                    $sqlproject0_np = mysqli_query($link, $tproject0_np);
                                                                    $rowproject0_np = mysqli_num_rows($sqlproject0_np);

                                                                    ############################# Approved #############################
                                                                    $tproject0_ap ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='2' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
                                                                    $sqlproject0_ap = mysqli_query($link, $tproject0_ap);
                                                                    $rowproject0_ap = mysqli_num_rows($sqlproject0_ap);

                                                                    ############################# Acknowledged #############################
                                                                    $tproject0_ackp ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='3' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
                                                                    $sqlproject0_ackp = mysqli_query($link, $tproject0_ackp);
                                                                    $rowproject0_ackp = mysqli_num_rows($sqlproject0_ackp);

                                                                    ############################# In Progress #############################
                                                                    $tproject0_ip ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='4' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
                                                                    $sqlproject0_ip = mysqli_query($link, $tproject0_ip);
                                                                    $rowproject0_ip = mysqli_num_rows($sqlproject0_ip);

                                                                    ############################# Completed #############################
                                                                    $tproject0_cp ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='5' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
                                                                    $sqlproject0_cp = mysqli_query($link, $tproject0_cp);
                                                                    $rowproject0_cp = mysqli_num_rows($sqlproject0_cp);

                                                                    ############################# Rejected #############################
                                                                    $tproject0_rp ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='0' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
                                                                    $sqlproject0_rp = mysqli_query($link, $tproject0_rp);
                                                                    $rowproject0_rp = mysqli_num_rows($sqlproject0_rp);

                                                                    ############################# Invoiced #############################
                                                                    $tproject0_inv ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='6' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
                                                                    $sqlproject0_inv = mysqli_query($link, $tproject0_inv);
                                                                    $rowproject0_inv = mysqli_num_rows($sqlproject0_inv);

                                                                    ############################# On Hold #############################
                                                                    $tproject0_oh ="SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE statusP='7' AND emailnty='$idm' GROUP BY ntypid ORDER BY pId";
                                                                    $sqlproject0_oh = mysqli_query($link, $tproject0_oh);
                                                                    $rowproject0_oh = mysqli_num_rows($sqlproject0_oh);


                                                            
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $count; ?></td>
                                                            <td><?php echo $rowu['firstname'] ?> <?php echo $rowu['lastname'] ?></td>
                                                            <td><?php echo $rowproject0_ackp; ?></td>
                                                            <td><?php echo $rowproject0_ip; ?></td>
                                                            <td><?php echo $rowproject0_cp; ?></td> 
                                                            <td><?php echo $rowproject0_rp; ?></td>
                                                            <td><?php echo $rowproject0_oh; ?></td>
                                                            <td><?php echo $rowproject0_inv; ?></td>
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
                                        <h1><i class="fa big-icon fa-folder-open"></i> Sales User</h1>
                                    </div>
                                </div>
                                <div class="sparkline13-graph">
                                    <div class="datatable-dashv1-list custom-datatable-overright">
                                    <h4>Project Owner's Report</h4>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <table id="table" data-toggle="table" data-pagination="true" data-search="true"
                                                    data-show-export="true" data-toolbar="#toolbar">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>Name</th>
                                                            <th>New Project</th>
                                                            <th>Ongoing Project</th>
                                                            <th>Approved Project</th>
                                                            <th>Acknowledged Project</th>
                                                            <th>Completed Project</th>
                                                            <th>Rejected Project</th>
                                                            <th>Project On Hold</th>
                                                            <th>Invoiced</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php

                                                            $result = mysqli_query($link, "SELECT * FROM tbl_user WHERE idm ='$idm' ORDER BY firstname ASC");
                                                            $count = 0;

                                                            if(mysqli_num_rows($result) > 0){
                                                                while($rowu = mysqli_fetch_array($result)){
                                                                    $count++;
                                                                    $useridd = $rowu['idm'];

                                                                    ############################# New Project #############################
                                                                    $tproject0_np ="SELECT * FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='1'";
                                                                    $sqlproject0_np = mysqli_query($link, $tproject0_np);
                                                                    $rowproject0_np = mysqli_num_rows($sqlproject0_np);

                                                                    ############################# Approved #############################
                                                                    $tproject0_ap ="SELECT pId FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='2'";
                                                                    $sqlproject0_ap = mysqli_query($link, $tproject0_ap);
                                                                    $rowproject0_ap = mysqli_num_rows($sqlproject0_ap);

                                                                    ############################# Acknowledged #############################
                                                                    $tproject0_ackp ="SELECT pId FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='3'";
                                                                    $sqlproject0_ackp = mysqli_query($link, $tproject0_ackp);
                                                                    $rowproject0_ackp = mysqli_num_rows($sqlproject0_ackp);

                                                                    ############################# In Progress #############################
                                                                    $tproject0_ip ="SELECT pId FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='4'";
                                                                    $sqlproject0_ip = mysqli_query($link, $tproject0_ip);
                                                                    $rowproject0_ip = mysqli_num_rows($sqlproject0_ip);

                                                                    ############################# Completed #############################
                                                                    $tproject0_cp ="SELECT pId FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='5'";
                                                                    $sqlproject0_cp = mysqli_query($link, $tproject0_cp);
                                                                    $rowproject0_cp = mysqli_num_rows($sqlproject0_cp);

                                                                    ############################# Rejected #############################
                                                                    $tproject0_rp ="SELECT pId FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='0'";
                                                                    $sqlproject0_rp = mysqli_query($link, $tproject0_rp);
                                                                    $rowproject0_rp = mysqli_num_rows($sqlproject0_rp);

                                                                    ############################# Invoiced #############################
                                                                    $tproject0_inv ="SELECT pId FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='6'";
                                                                    $sqlproject0_inv = mysqli_query($link, $tproject0_inv);
                                                                    $rowproject0_inv = mysqli_num_rows($sqlproject0_inv);

                                                                    ############################# On Hold #############################
                                                                    $tproject0_oh ="SELECT pId FROM tbl_project WHERE userIdPJ='$useridd' AND statusP='7'";
                                                                    $sqlproject0_oh = mysqli_query($link, $tproject0_oh);
                                                                    $rowproject0_oh = mysqli_num_rows($sqlproject0_oh);


                                                            
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $count; ?></td>
                                                            <td><?php echo $rowu['firstname'] ?> <?php echo $rowu['lastname'] ?></td>
                                                            <td><?php echo $rowproject0_np; ?></td>
                                                            <td><?php echo $rowproject0_ip; ?></td>
                                                            <td><?php echo $rowproject0_ap; ?></td>
                                                            <td><?php echo $rowproject0_ackp ?></td>
                                                            <td><?php echo $rowproject0_cp; ?></td> 
                                                            <td><?php echo $rowproject0_rp; ?></td>
                                                            <td><?php echo $rowproject0_oh; ?></td>
                                                            <td><?php echo $rowproject0_inv; ?></td>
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

    <script>
        localStorage.clear();
    </script>



</body>

</html>