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
                                    <li><span class="bread-blod">Project Report</span>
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
                                    <li><span class="bread-blod">Project Report</span>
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
    if($role == "1" || $role == "3" || $role == "4" || $role == "5" || $role == "6" || $role == "50"){
        ?>
       
    <!-- Static Table Start -->
    <div class="data-table-area mg-b-15">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="sparkline13-list shadow-reset">
                        <div class="sparkline13-hd">
                            <div class="main-sparkline13-hd">
                                <h1><i class="fa big-icon fa-folder-open"></i> Project Report</h1>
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
                                                    <th>Project Name</th>
                                                    <th>Start Date</th>
                                                    <th>End Date</th>
                                                    <th>Expired In</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php

                                                    $result = mysqli_query($link, "SELECT * FROM tbl_project ORDER BY date_project DESC");
                                                    $count = 0;

                                                    if(mysqli_num_rows($result) > 0){
                                                        while($rowu = mysqli_fetch_array($result)){
                                                            $count++;
                                                            $useridd = $rowu['idm'];

                                                            // Create DateTime objects for Start Date and End Date
                                                            $start_date = new DateTime($rowu['start_date']);
                                                            $end_date = new DateTime($rowu['end_date']);

                                                            // Create a DateTime object for the Current Date
                                                            $current_date = new DateTime();

                                                            // Compare the End Date with the Current Date
                                                            if ($end_date < $current_date) {
                                                                // The end date has already passed, so display it as "Expired"
                                                                $balance = "Expired";
                                                            } else {
                                                                // Calculate the interval between the Start Date and End Date
                                                                $interval = $start_date->diff($end_date);

                                                                // Format the interval
                                                                $balance = '';
                                                                if ($interval->y > 0) {
                                                                    $balance .= $interval->y . ' years';
                                                                }
                                                                if ($interval->m > 0) {
                                                                    $balance .= ($balance != '' ? ', ' : '') . $interval->m . ' months';
                                                                }
                                                                if ($interval->d > 0) {
                                                                    $balance .= ($balance != '' ? ', ' : '') . $interval->d . ' days';
                                                                }
                                                            }

                                                    ?>
                                                
                                                <tr>
                                                    <td><?php echo $count; ?></td>
                                                    <td><a class="link" href="detail.php?project=<?php echo $rowu['pId'] ?>"><?php echo $rowu['project_name'] ?></a></td>
                                                    <td><?php echo $rowu['start_date'] ?></td>
                                                    <td><?php echo $rowu['end_date'] ?></td>
                                                    <td><?php echo $balance; ?></td>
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
    }else if($role == "2"){
        ?>
        <!-- Static Table Start -->
        <div class="data-table-area mg-b-15">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="sparkline13-list shadow-reset">
                            <div class="sparkline13-hd">
                                <div class="main-sparkline13-hd">
                                    <h1><i class="fa big-icon fa-folder-open"></i> Project Report</h1>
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
                                                        <th>Project Name</th>
                                                        <th>Start Date</th>
                                                        <th>End Date</th>
                                                        <th>Expired In</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php

                                                        $result = mysqli_query($link, "SELECT * FROM tbl_project WHERE userIdPJ='$idm' ORDER BY date_project DESC");
                                                        $count = 0;

                                                        if(mysqli_num_rows($result) > 0){
                                                            while($rowu = mysqli_fetch_array($result)){
                                                                $count++;
                                                                $useridd = $rowu['idm'];

                                                                // Create DateTime objects for Start Date and End Date
                                                                $start_date = new DateTime($rowu['start_date']);
                                                                $end_date = new DateTime($rowu['end_date']);

                                                                // Create a DateTime object for the Current Date
                                                                $current_date = new DateTime();

                                                                // Compare the End Date with the Current Date
                                                                if ($end_date < $current_date) {
                                                                    // The end date has already passed, so display it as "Expired"
                                                                    $balance = "Expired";
                                                                } else {
                                                                    // Calculate the interval between the Start Date and End Date
                                                                    $interval = $start_date->diff($end_date);

                                                                    // Format the interval
                                                                    $balance = '';
                                                                    if ($interval->y > 0) {
                                                                        $balance .= $interval->y . ' years';
                                                                    }
                                                                    if ($interval->m > 0) {
                                                                        $balance .= ($balance != '' ? ', ' : '') . $interval->m . ' months';
                                                                    }
                                                                    if ($interval->d > 0) {
                                                                        $balance .= ($balance != '' ? ', ' : '') . $interval->d . ' days';
                                                                    }
                                                                }

                                                        ?>
                                                    
                                                    <tr>
                                                        <td><?php echo $count; ?></td>
                                                        <td><a class="link" href="detail.php?project=<?php echo $rowu['pId'] ?>"><?php echo $rowu['project_name'] ?></a></td>
                                                        <td><?php echo $rowu['start_date'] ?></td>
                                                        <td><?php echo $rowu['end_date'] ?></td>
                                                        <td><?php echo $balance; ?></td>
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
                                    <h1><i class="fa big-icon fa-folder-open"></i> Project Report</h1>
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
                                                        <th>Project Name</th>
                                                        <th>Start Date</th>
                                                        <th>End Date</th>
                                                        <th>Expired In</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php

                                                        $result = mysqli_query($link, "SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId WHERE emailnty='$idm' GROUP BY ntypid ORDER BY pId");
                                                        $count = 0;

                                                        if(mysqli_num_rows($result) > 0){
                                                            while($rowu = mysqli_fetch_array($result)){
                                                                $count++;
                                                                $useridd = $rowu['idm'];

                                                                // Create DateTime objects for Start Date and End Date
                                                                $start_date = new DateTime($rowu['start_date']);
                                                                $end_date = new DateTime($rowu['end_date']);

                                                                // Create a DateTime object for the Current Date
                                                                $current_date = new DateTime();

                                                                // Compare the End Date with the Current Date
                                                                if ($end_date < $current_date) {
                                                                    // The end date has already passed, so display it as "Expired"
                                                                    $balance = "Expired";
                                                                } else {
                                                                    // Calculate the interval between the Start Date and End Date
                                                                    $interval = $start_date->diff($end_date);

                                                                    // Format the interval
                                                                    $balance = '';
                                                                    if ($interval->y > 0) {
                                                                        $balance .= $interval->y . ' years';
                                                                    }
                                                                    if ($interval->m > 0) {
                                                                        $balance .= ($balance != '' ? ', ' : '') . $interval->m . ' months';
                                                                    }
                                                                    if ($interval->d > 0) {
                                                                        $balance .= ($balance != '' ? ', ' : '') . $interval->d . ' days';
                                                                    }
                                                                }

                                                        ?>
                                                    
                                                    <tr>
                                                        <td><?php echo $count; ?></td>
                                                        <td><a class="link" href="detail.php?project=<?php echo $rowu['pId'] ?>"><?php echo $rowu['project_name'] ?></a></td>
                                                        <td><?php echo $rowu['start_date'] ?></td>
                                                        <td><?php echo $rowu['end_date'] ?></td>
                                                        <td><?php echo $balance; ?></td>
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