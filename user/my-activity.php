<!doctype html>
<html class="no-js" lang="en">

<?php include 'includes/header.php' ?>

<body class="materialdesign">

    <?php include 'includes/sidebar.php' ?>
    <?php include 'includes/topbar.php' ?>
    <?php include '../database/define.php' ?>
    <?php include 'includes/mobile-menu.php' ?>

    <!-- CSS datatable -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css" />

    <style>
        /* Default CSS for non-mobile devices */
        .element {
        /* Your regular styles here */
        }

        /* Media query for screens with a maximum width of, for example, 768px (typical mobile width) */
        @media (max-width: 768px) {
        .element {
            overflow: scroll;
            /* Additional styles for mobile devices here */
        }
        }

        @media (max-width: 1024px) {
            .element {
            overflow: scroll;
            /* Additional styles for mobile devices here */
        }
        }


    </style>

    <?php

   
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
                                    <li><span class="bread-blod">Activity</span>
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
                                    <li><span class="bread-blod">Activity</span>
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
                                <h1><i class="fa big-icon fa-user"></i> List Of Activity</h1>
                                <div style="text-align: right;">
                                    <!-- <a href="#" type="button" title="create new" class="btn btn-green font-button" data-toggle="modal" data-target="#newactivity"><i class="fa fa-plus"></i> Add Activity</a>  -->
                                </div>    
                            </div>
                        </div>
                        <div class="sparkline13-graph">
                            <div class="datatable-dashv1-list custom-datatable-overright element">

                                <div class="row">
                                   
                                    <div class="col-lg-12">
                                        <?php echo $msg_user_edit; ?>
                                        <!-- Create the drop down filter -->
                                        <div class="category-filter">
                                            <select id="categoryFilter" class="form-control" style=" display: inline;
                                            width: 200px;
                                            margin-left: 25px;">
                                                <?php
                                                    $activity_status = "SELECT * FROM tbl_status";
                                                    $res_activity_status = mysqli_query($link, $activity_status); 
                                                ?>
                                                <option value="">Show All</option>
                                                <?php while($rowss = mysqli_fetch_array($res_activity_status)):;?>
                                                <option value="<?php echo $rowss['status_name'];?>"><?php echo $rowss['status_name']; ?></option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                        <br>

                                        <table id="filterTable" class="table" data-toggle="table" data-pagination="true" data-search="true"
                                            data-show-export="true" data-toolbar="#toolbar">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Activity Name</th>
                                                    <th>Project Name</th>
                                                    <th data-status-id="<?php echo $rowss['status_id']; ?>">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php

                                                    $resultp = mysqli_query($link, "SELECT * FROM tbl_notification JOIN tbl_activity_status_2 ON tbl_notification.activityid=tbl_activity_status_2.idas_2 JOIN tbl_project ON tbl_project.pId=tbl_notification.ntypid WHERE emailnty='$idm' GROUP BY activityid");
                                                
                                                    $count = 0;

                                                    if(mysqli_num_rows($resultp) > 0){

                                                    while($rowu = mysqli_fetch_array($resultp)){
                                                        $count++;

                                                ?>
                                                <tr>
                                                    <!-- <td></td> -->
                                                    <td><?php echo $count; ?></td>
                                                    <td><pre><a style="color: blue;" href="activity.php?id=<?php echo $rowu['idas_2'] ?>"><?php echo $rowu['comment_activity_2']; ?></a></pre></td>
                                                    <td>
                                                        <?php echo $rowu['project_name'] ?> 
                                                    </td>
                                                    <td data-status-id="<?php echo $rowu['activity_status_2']; ?>">
                                                    <?php
                                                        $statusBadge = '';
                                                        if ($rowu['activity_status_2'] == "1") {
                                                            $statusBadge = '<p class="badge rounded-pill bg-in-progress">In Progress</p>';
                                                        } else if ($rowu['activity_status_2'] == "3") {
                                                            $statusBadge = '<p class="badge rounded-pill bg-completed">Completed</p>';
                                                        } else if ($rowu['activity_status_2'] == "2") {
                                                            $statusBadge = '<p class="badge rounded-pill bg-rejected">No Started</p>';
                                                        } else if ($rowu['activity_status_2'] == "4") {
                                                            $statusBadge = '<p class="badge rounded-pill bg-on-hold">On Hold</p>';
                                                        }
                                                        echo $statusBadge;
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

   
    
    </div>
    </div>

    <!-- FOOTER -->

    <!-- jquery
		============================================ -->
        <script src="../js/vendor/jquery-1.11.3.min.js"></script>
    <!-- bootstrap JS
		============================================ -->
    <script src="../js/bootstrap.min.js"></script>
    <!-- meanmenu JS
		============================================ -->
    <script src="../js/jquery.meanmenu.js"></script>
    <!-- mCustomScrollbar JS
		============================================ -->
    <script src="../js/jquery.mCustomScrollbar.concat.min.js"></script>
    <!-- sticky JS
		============================================ -->
    <script src="../js/jquery.sticky.js"></script>
    <!-- scrollUp JS
		============================================ -->
    <script src="../js/jquery.scrollUp.min.js"></script>
    <!-- scrollUp JS
		============================================ -->
    <script src="../js/wow/wow.min.js"></script>
    <!-- counterup JS
		============================================ -->
    <script src="../js/counterup/jquery.counterup.min.js"></script>
    <script src="../js/counterup/waypoints.min.js"></script>
    <script src="../js/counterup/counterup-active.js"></script>
    <!-- jvectormap JS
		============================================ -->
    <script src="../js/jvectormap/jquery-jvectormap-2.0.2.min.js"></script>
    <script src="../js/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
    <script src="../js/jvectormap/jvectormap-active.js"></script>
    <!-- peity JS
		============================================ -->
    <script src="../js/peity/jquery.peity.min.js"></script>
    <script src="../js/peity/peity-active.js"></script>
    <!-- sparkline JS
		============================================ -->
    <script src="../js/sparkline/jquery.sparkline.min.js"></script>
    <script src="../js/sparkline/sparkline-active.js"></script>
    <!-- flot JS
		============================================ -->
    <script src="../js/flot/jquery.flot.js"></script>
    <script src="../js/flot/jquery.flot.tooltip.min.js"></script>
    <script src="../js/flot/jquery.flot.spline.js"></script>
    <script src="../js/flot/jquery.flot.resize.js"></script>
    <script src="../js/flot/jquery.flot.pie.js"></script>
    <script src="../js/flot/jquery.flot.symbol.js"></script>
    <script src="../js/flot/jquery.flot.time.js"></script>
    <script src="../js/flot/dashtwo-flot-active.js"></script>
  
    <!-- main JS
		============================================ -->
    <script src="../js/main.js"></script>


    <!-- END FOOTER -->


     <!-- jquery
		============================================ -->
        <script src="../js/vendor/jquery-1.11.3.min.js"></script>
    <!-- bootstrap JS
		============================================ -->
    <script src="../js/bootstrap.min.js"></script>

     <!-- meanmenu JS
		============================================ -->
        <script src="../js/jquery.meanmenu.js"></script>

          <!-- meanmenu icon CSS
		============================================ -->
    <!-- <link rel="stylesheet" href="../css/meanmenu.min.css"> -->
  
    
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"
    integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>

     <!-- data table JS
    ============================================ -->
  <script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>

   <!-- filter by status -->

    <script>
        $("document").ready(function () {

        $("#filterTable").dataTable({
            "searching": true
        });

        //Get a reference to the new datatable
        var table = $('#filterTable').DataTable();

        //Take the category filter drop down and append it to the datatables_filter div. 
        //You can use this same idea to move the filter anywhere withing the datatable that you want.
        $("#filterTable_filter.dataTables_filter").append($("#categoryFilter"));
        
        //Get the column index for the Category column to be used in the method below ($.fn.dataTable.ext.search.push)
        //This tells datatables what column to filter on when a user selects a value from the dropdown.
        //It's important that the text used here (Category) is the same for used in the header of the column to filter
        var categoryIndex = 0;
        $("#filterTable th").each(function (i) {
            if ($($(this)).html() == "Status") {
            categoryIndex = i; return false;
            }
        });

        //Use the built in datatables API to filter the existing rows by the Category column
        $.fn.dataTable.ext.search.push(
            function (settings, data, dataIndex) {
            var selectedItem = $('#categoryFilter').val()
            console.log("selectedItem:", selectedItem);

            var category = data[categoryIndex];
            console.log("category:", category);

            if (selectedItem === "" || category.includes(selectedItem)) {
                return true;
            }
            return false;
            }
        );

        //Set the change event for the Category Filter dropdown to redraw the datatable each time
        //a user selects a new filter.
        $("#categoryFilter").change(function (e) {
            table.draw();
        });

        table.draw();
        });
    </script>

    <script>
        localStorage.clear();
    </script>

   
</body>

</html>