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
    

    <?php $idm = $_SESSION["idm"];?>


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
                                    <li><span class="bread-blod">Project Status</span>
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
                                    <li><span class="bread-blod">Project Status</span>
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
                                    <h1><i class="fa big-icon fa-folder-open"></i> Approved Project</h1>
                                
                                </div>
                            </div>
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright element">

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <!-- Create the drop down filter -->
                                            <div class="category-filter">
                                                <select id="categoryFilter" class="form-control" style=" display: inline;
                                                width: 200px;
                                                margin-left: 25px;">
                                                    <?php
                                                        $activity_status = "SELECT * FROM tbl_category";
                                                        $res_activity_status = mysqli_query($link, $activity_status); 
                                                    ?>
                                                    <option value="">Show All</option>
                                                    <?php while($rowss = mysqli_fetch_array($res_activity_status)):;?>
                                                    <option value="<?php echo $rowss['category_name'];?>"><?php echo $rowss['category_name']; ?></option>
                                                    <?php endwhile; ?>
                                                </select>
                                            </div>
                                            <br>

                                            <table id="filterTable" data-toggle="table" data-pagination="true" data-search="true"
                                                data-show-export="true" data-toolbar="#toolbar">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Date & Time</th>
                                                        <th>Project Name</th>
                                                        <th>Project Code</th>
                                                        <th>End User</th>
                                                        <th>Category</th>
                                                        <th>Status</th>
                                                        <th>Approved</th>
                                                        <th>Approved</th>
                                                    
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                            <?php

                                                                $result = mysqli_query($link, "SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_approval ON tbl_project.pId=tbl_approval.pIdP JOIN tbl_category ON tbl_project.categoryId=tbl_category.cId WHERE statusP='2' AND poc='0' AND userIdPJ='$idm' ORDER BY STR_TO_DATE(date_project, '%d/%m/%Y, %h:%i%p') DESC");
                                                                $count = 0;

                                                                if(mysqli_num_rows($result) > 0){
                                                                    while($rowu = mysqli_fetch_array($result)){
                                                                        $count++;

                                                                    
                                                            ?>
                                                            <tr>
                                                                <!-- <td></td> -->
                                                                <td><?php echo $count; ?></td>
                                                                <td><?php echo $rowu['date_project']; ?></td>
                                                                <td><a class="link" href="detail.php?project=<?php echo $rowu['pId'] ?>"><?php echo $rowu['project_name']; ?></a></td>
                                                                <td><?php echo $rowu['project_code']; ?></td>
                                                                <td>[<?php echo $rowu['customer_code'];?>] <?php echo $rowu['company_name']; ?></td>
                                                                <td><?php echo $rowu['category_name']; ?></td>
                                                                <td><?php 
                                                                    if($rowu['statusP'] == '2')
                                                                        echo '<h5 class="badge rounded-pill bg-approved"><a style="color: white;" href="#">Approved</a></h5>';
                                                                        ?>
                                                                </td>
                                                                <td><?php if($rowu['statusP'] != 0) echo $rowu['app1_name']; ?><br><?php if($rowu['statusP'] != 0) echo $rowu['date_approval1']; ?></td>
                                                        <td><?php if($rowu['statusP'] != 0) echo $rowu['app2_name']; ?><br><?php if($rowu['statusP'] != 0) echo $rowu['date_approval2']; ?></td>
                                                    
                                                            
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
                                    <h1><i class="fa big-icon fa-folder-open"></i> Approved Project</h1>
                                
                                </div>
                            </div>
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright element">

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <!-- Create the drop down filter -->
                                            <div class="category-filter">
                                                <select id="categoryFilter" class="form-control" style=" display: inline;
                                                width: 200px;
                                                margin-left: 25px;">
                                                    <?php
                                                        $activity_status = "SELECT * FROM tbl_category";
                                                        $res_activity_status = mysqli_query($link, $activity_status); 
                                                    ?>
                                                    <option value="">Show All</option>
                                                    <?php while($rowss = mysqli_fetch_array($res_activity_status)):;?>
                                                    <option value="<?php echo $rowss['category_name'];?>"><?php echo $rowss['category_name']; ?></option>
                                                    <?php endwhile; ?>
                                                </select>
                                            </div>
                                            <br>

                                            <table id="filterTable" data-toggle="table" data-pagination="true" data-search="true"
                                                data-show-export="true" data-toolbar="#toolbar">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Date & Time</th>
                                                        <th>Project Name</th>
                                                        <th>Project Code</th>
                                                        <th>End User</th>
                                                        <th>Category</th>
                                                        <th>Status</th>
                                                        <th>Approved</th>
                                                        <th>Approved</th>
                                                    
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                            <?php

                                                                $result = mysqli_query($link, "SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_approval ON tbl_project.pId=tbl_approval.pIdP JOIN tbl_notification ON tbl_notification.ntypid=tbl_project.pId JOIN tbl_category ON tbl_project.categoryId=tbl_category.cId WHERE statusP='2' AND poc='0' AND emailnty='$idm' GROUP BY ntypid ORDER BY STR_TO_DATE(date_project, '%d/%m/%Y, %h:%i%p') DESC");
                                                                $count = 0;
                                                                if(mysqli_num_rows($result) > 0){
                                                                    while($rowu = mysqli_fetch_array($result)){
                                                                        $count++;

                                                                    
                                                            ?>
                                                            <tr>
                                                                <!-- <td></td> -->
                                                                <td><?php echo $count; ?></td>
                                                                <td><?php echo $rowu['date_project']; ?></td>
                                                                <td><a class="link" href="detail.php?project=<?php echo $rowu['pId'] ?>"><?php echo $rowu['project_name']; ?></a></td>
                                                                <td><?php echo $rowu['project_code']; ?></td>
                                                                <td>[<?php echo $rowu['customer_code'];?>] <?php echo $rowu['company_name']; ?></td>
                                                                <td><?php echo $rowu['category_name']; ?></td>
                                                                <td><?php 
                                                                    if($rowu['statusP'] == '2')
                                                                        echo '<h5 class="badge rounded-pill bg-approved"><a style="color: white;" href="#">Approved</a></h5>';
                                                                        ?>
                                                                </td>
                                                                <td><?php if($rowu['statusP'] != 0) echo $rowu['app1_name']; ?><br><?php if($rowu['statusP'] != 0) echo $rowu['date_approval1']; ?></td>
                                                        <td><?php if($rowu['statusP'] != 0) echo $rowu['app2_name']; ?><br><?php if($rowu['statusP'] != 0) echo $rowu['date_approval2']; ?></td>
                                                    
                                                            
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
                                    <h1><i class="fa big-icon fa-folder-open"></i> Approved Project</h1>
                                  
                                    <div style="text-align: right;">
                                        <button onclick="exportSelected()" type="button" title="Export to Excel" class="btn btn-green font-button">
                                            <i class="fa fa-download"></i> Export
                                        </button>
                                    </div>
                                
                                </div>
                            </div>
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright element">

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <!-- Create the drop down filter -->
                                            <div class="category-filter">
                                                <select id="categoryFilter" class="form-control" style=" display: inline;
                                                width: 200px;
                                                margin-left: 25px;">
                                                    <?php
                                                        $activity_status = "SELECT * FROM tbl_category";
                                                        $res_activity_status = mysqli_query($link, $activity_status); 
                                                    ?>
                                                    <option value="">Show All</option>
                                                    <?php while($rowss = mysqli_fetch_array($res_activity_status)):;?>
                                                    <option value="<?php echo $rowss['category_name'];?>"><?php echo $rowss['category_name']; ?></option>
                                                    <?php endwhile; ?>
                                                </select>
                                            </div>
                                            <br>

                                            <table id="filterTable" data-toggle="table" data-pagination="true" data-search="true"
                                                data-show-export="true" data-toolbar="#toolbar">
                                                <thead>
                                                    <tr>
                                                        <th><input type="checkbox" id="selectAllCheckbox"></th>
                                                        <th>No</th>
                                                        <th>Date & Time</th>
                                                        <th>Project Name</th>
                                                        <th>Project Code</th>
                                                        <th>End User</th>
                                                        <th>Category</th>
                                                        <th>Status</th>
                                                        <th>Approved</th>
                                                        <th>Approved</th>
                                                    
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                            <?php

                                                            $result = mysqli_query($link, "SELECT * FROM tbl_project JOIN tbl_end_user ON tbl_project.end_user=tbl_end_user.end_user_id JOIN tbl_approval ON tbl_project.pId=tbl_approval.pIdP JOIN tbl_category ON tbl_project.categoryId=tbl_category.cId WHERE statusP='2' AND poc='0' ORDER BY STR_TO_DATE(date_project, '%d/%m/%Y, %h:%i%p') DESC");
                                                            $count = 0;

                                                                if(mysqli_num_rows($result) > 0){
                                                                    while($rowu = mysqli_fetch_array($result)){
                                                                        $count++;

                                                                    
                                                            ?>
                                                            <tr>
                                                                <td><input type="checkbox"></td>
                                                                <td><?php echo $count; ?></td>
                                                                <td><?php echo $rowu['date_project']; ?></td>
                                                                <td><a class="link" href="detail.php?project=<?php echo $rowu['pId'] ?>"><?php echo $rowu['project_name']; ?></a></td>
                                                                <td><?php echo $rowu['project_code']; ?></td>
                                                                <td>[<?php echo $rowu['customer_code'];?>] <?php echo $rowu['company_name']; ?></td>
                                                                <td><?php echo $rowu['category_name']; ?></td>
                                                                <td><?php 
                                                                    if($rowu['statusP'] == '2')
                                                                        echo '<h5 class="badge rounded-pill bg-approved"><a style="color: white;" href="#">Approved</a></h5>';
                                                                        ?>
                                                                </td>
                                                                <td><?php if($rowu['statusP'] != 0) echo $rowu['app1_name']; ?><br><?php if($rowu['statusP'] != 0) echo $rowu['date_approval1']; ?></td>
                                                        <td><?php if($rowu['statusP'] != 0) echo $rowu['app2_name']; ?><br><?php if($rowu['statusP'] != 0) echo $rowu['date_approval2']; ?></td>
                                                    
                                                            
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

    <!-- sweet alert JS
		============================================ -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <!-- sweet alert JS Success Edit
        ============================================ -->
    <?php
    // Check if the 'status' session variable is set and not empty
    if(isset($_SESSION['status']) && $_SESSION['status'] !='')
    {
    ?>
    <script>
    // Display a SweetAlert (JavaScript library) popup
    swal({
    text: "<?php echo $_SESSION['status']; ?>", // Display the message from the session variable
    icon: "<?php echo $_SESSION['status_code']; ?>",  // Display the icon from the session variable
    button: "OK",

    });

    // Reload the page after a delay of 3000 milliseconds (3 seconds)
    window.setTimeout(function(){ 
        location.reload();
    } ,3000);
    </script>

    <?php 
    // Unset (remove) the 'status' session variable to clear the data after it's been used
    unset($_SESSION['status']);
    }
    ?>

    <!-- END FOOTER -->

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

    <!-- search selected option -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

    <script>
    $(document).ready(function () {
    //change selectboxes to selectize mode to be searchable
    $("select").select2();
    });
    </script>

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
            if ($($(this)).html() == "Category") {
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

    <!-- checkbox datatable -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const selectAllCheckbox = document.getElementById('selectAllCheckbox');
            const checkboxes = document.querySelectorAll('tbody input[type="checkbox"]');
            
            selectAllCheckbox.addEventListener('change', function () {
                checkboxes.forEach((checkbox) => {
                    checkbox.checked = selectAllCheckbox.checked;
                });
            });
        });
    </script>

    <!-- ajax function & download file -->
    <script>
        function exportSelected() {
            const selectedRows = [];
            const checkboxes = $("input:checkbox:checked");
            if (checkboxes.length === 0) {
                swal({
                    title: "Sorry...",
                    text: "Please select at least one row to export.",
                    icon: "error",
                });
                return;
            }
            checkboxes.each(function () {
                const $row = $(this).closest("tr");
                const rowData = $row.find("td").map(function (index) {
                    // Exclude the second column (index 1) from the data
                    if (index !== 1) {
                        return $(this).text();
                    }
                }).get();
                selectedRows.push(rowData);
            });

            // Send the selected rows to the server using AJAX
            $.ajax({
                method: "POST",
                url: "../export/approved-project-ps.php", // Replace with the correct path to your server-side script
                data: { data: selectedRows },
                success: function (response) {
                    // Handle the response
                    console.log(response);

                    // Trigger file download
                    const blob = new Blob([response]);
                    const link = document.createElement("a");
                    link.href = window.URL.createObjectURL(blob);
                    link.download = "selected_projects_" + new Date().toDateString() + ".xls";
                    link.click();
                },
                error: function (error) {
                    // Handle the error
                    console.error(error);
                }
            });
        }
    </script>
    



</body>

</html>