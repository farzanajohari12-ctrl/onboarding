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
                                   
                                    <li><a href="end-user-list.php">End User List</a> <span class="bread-slash">/</span>
                                    </li>
                                    <li><span class="bread-blod">Project</span>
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
                                   
                                    <li><a href="end-user-list.php">End User List</a> <span class="bread-slash">/</span>
                                    </li>
                                    <li><span class="bread-blod">Project</span>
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
                                <h1><i class="fa big-icon fa-folder-open"></i> Project</h1>
                              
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

                                        <table id="filterTable" data-toggle="table" data-pagination="true" data-search="true"
                                            data-show-export="true" data-toolbar="#toolbar">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Customer Code</th>
                                                    <th>Project Code</th>
                                                    <th>Project Name</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php

                                                $code = $_GET['code'];

                                                $resultp = mysqli_query($link, "SELECT * FROM tbl_project WHERE partner='$code' || end_user='$code'");
                                                
                                                $count = 0;

                                                if(mysqli_num_rows($resultp) > 0){

                                                while($rowu = mysqli_fetch_array($resultp)){
                                                    
                                                    $count++;

                                                    $select ="SELECT * FROM tbl_end_user 
                                                    WHERE end_user_id='$code'";
                                                    $sql = mysqli_query($link, $select);
                                                    $row = mysqli_fetch_assoc($sql);
                                                   
                                                    
                                                    
                                                ?>
                                                <tr>
                                                    <td><?php echo $count; ?></td>
                                                    <td><?php echo $row['customer_code']; ?></td>
                                                    <td><?php echo $rowu['project_code']; ?></td>
                                                    <td><a style="color: blue !important;" href="detail.php?project=<?php echo $rowu['pId'] ?>"><?php echo $rowu['project_name']; ?></a></td>
                            
                                                
                                                    
                                                    
                                                    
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

   
          

    

    <!-- model popup create new user -->
    <!-- The Modal -->
    <div class="modal fade" id="newtask" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
            <h4 class="modal-title">Create New Task</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <form action="" method="post">
        
                <!-- Modal body -->
                <div class="modal-body">
                    <input name="idm" type="hidden" class="form-control" id="idm" value="<?php echo $idm; ?>">

                    <div class="row mb-3">
                        <label for="username" class="col-sm-2 col-form-label">Received Date <span class="required">*</span></label>
                        <div class="col-sm-10">
                        <input type="date" name="date_task" id="date_task" class="form-control" required/>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="username" class="col-sm-2 col-form-label">Title <span class="required">*</span></label>
                        <div class="col-sm-10">
                        <textarea required id="title_task" class="form-control" name="title_task" rows="3" cols="50"></textarea>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="username" class="col-sm-2 col-form-label">Task <span class="required">*</span></label>
                        <div class="col-sm-10">
                        <textarea required id="task_name" class="form-control" name="task_name" rows="3" cols="50"></textarea>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="username" class="col-sm-2 col-form-label">Job Scope</label>
                        <div class="col-sm-10">
                        <textarea id="task_job_scope" class="form-control" name="task_job_scope" rows="3" cols="50"></textarea>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="username" class="col-sm-2 col-form-label">Due Date</label>
                        <div class="col-sm-10">
                        <input type="date" name="due_date_task" id="due_date_task" class="form-control"/>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="username" class="col-sm-2 col-form-label">Close Date</label>
                        <div class="col-sm-10">
                        <input type="date" name="close_date_task" id="close_date_task" class="form-control"/>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="username" class="col-sm-2 col-form-label">Status <span class="required">*</span></label>
                        <div class="col-sm-10">
                        <select name="task_status" style="width: 100% !important;" id="task_status" class="form-control" required>
                            <option disabled selected value="">Choose One..</option>
                            <option value="1">In Progress</option>
                            <option value="2">No Started</option>
                            <option value="4">On Hold</option>
                            <option value="3">Completed</option>
                            
                        </select>
                        </div>
                    </div>

                    <!-- <div class="row mb-3">
                        <label for="username" class="col-sm-2 col-form-label">From</label>
                        <div class="col-sm-10">
                        <?php
                            $user = "SELECT * FROM tbl_user WHERE idm != '0'";
                            $resultuser = mysqli_query($link, $user);
                        ?>
                        <select id="from_as_2" style="width: 100% !important;" name="from_as_2" class="form-select">
                        <option selected value="0">Choose...</option>
                        <?php while($row = mysqli_fetch_array($resultuser)):;?>
                        <option value="<?php echo $row['idm'];?>">[<?php echo $row['staffid_user']; ?>] <?php echo $row['firstname']; ?> <?php echo $row['lastname']; ?></option>
                        <?php endwhile; ?>
                        </select>
                        </div>
                    </div> -->

                    <!-- <div class="row mb-3">
                        <label for="username" class="col-sm-2 col-form-label">Assigned To </label>
                        <div class="col-sm-10">
                        <select multiple id="assigned_to" style="width: 100% !important;" name="assigned_to[]" class="js-example-basic-multiple form-select" style="width: 100% !important;">
                          
                            <?php
                                $userm = "SELECT * FROM tbl_user WHERE idm != '0'";
                                $resultuserm = mysqli_query($link, $userm);

                                if(mysqli_num_rows($resultuserm) > 0){
                                    foreach($resultuserm as $rowhob){
                                        
                                    ?>
                                    
                                    <option value="<?php echo $rowhob['idm']; ?>">[<?php echo $rowhob['staffid_user']; ?>] <?php echo $rowhob['firstname']; ?> <?php echo $rowhob['lastname']; ?></option>
                                    <?php
                                    
                                    }
                                }else{
                                echo "No Record Found";
                                }

                            ?>

                        
                        </select>
                        </div>
                    </div> -->
                
                    <div class="row mb-3">
                        <label for="username" class="col-sm-2 col-form-label">Remarks</label>
                        <div class="col-sm-10">
                        <textarea id="remarks_task" class="form-control" name="remarks_task" rows="3" cols="50"></textarea>
                        </div>
                    </div>
                    

                </div>
                    
                <!-- Modal footer -->
                <div class="modal-footer">
                
                    <button type="submit" name="save-task" class="btn btn-primary"><i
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

    <!-- delete acitivity status -->
    <script>

    function deletetask(task_id)
        {
        //e.preventDefault();
        var deleteid = task_id;
        console.log(deleteid);
        swal({
            title: "Are you sure to delete?",
            text: "Once deleted, you will not be able to recover this data!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    $.ajax({
                    type: "POST",
                    url: "my-task.php",
                    data: {
                    "delete_btn_set_task": 1,
                    "delete_id_task": deleteid,
                    },
                    success: function (response) {
                    swal("Data Deleted Successfully!", {
                        icon: "success",
                    }).then((result) => {
                        // location.reload();
                        window.location='my-task.php';
                    });
                    }
                    });
                
                }
        });
        }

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
    



</body>

</html>