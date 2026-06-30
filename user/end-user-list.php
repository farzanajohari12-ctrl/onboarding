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


    ## ___________________create end user process___________________ ##
    if(isset($_POST['add-end-user'])){

        $customer_code = $link -> real_escape_string($_POST['customer_code']);
        $company_name = $link -> real_escape_string($_POST['company_name']);
        $company_user = $_POST['company_user'];
        $user_type = $_POST['user_type'];
    
        $cc_query = "SELECT * FROM tbl_end_user WHERE TRIM(customer_code) = TRIM('$customer_code') AND customer_code IS NOT NULL AND customer_code <> ''";
        $cc_query_run = mysqli_query($link, $cc_query);
        if(mysqli_num_rows($cc_query_run) > 0){
            $_SESSION['status'] = "Customer Code Already Taken. Please Try Another One.";
            $_SESSION['status_code'] = "error";
            header("location: end-user-list.php");
        }else{
                
            $sql = "INSERT INTO tbl_end_user (customer_code, company_name, company_user, user_type) VALUES ('$customer_code', '$company_name', '$company_user', '$user_type')";
            $query = mysqli_query($link, $sql);
        
            if($query){
                $_SESSION['status'] = "Saved Successfully!";
                $_SESSION['status_code'] = "success";
                header("location: end-user-list.php");
            // $msg_category = "<div class='alert alert-success alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button>Save successfully !</div>";
            }else{
                $_SESSION['status'] = "Data Failed!";
                $_SESSION['status_code'] = "error";
                header("location: end-user-list.php");
            // $msg_category = "<div class='alert alert-danger alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button>Failed Save !</div>";
            }
        }
        
    
    }

    ##___________________ update end user ___________________##
    if (isset($_POST['edit-end-user'])) {
        $end_user_id = $_POST['end_user_id'];
        $customer_code = $_POST['customer_code'];
        $company_name = $_POST['company_name'];
        $company_user = $_POST['company_user'];
        $user_type = $_POST['user_type'];
    
        // Retrieve the existing values from the database
        $select_query = mysqli_query($link, "SELECT `customer_code`, `company_name`, `company_user`, `user_type` FROM `tbl_end_user` WHERE `end_user_id` = '$end_user_id'");
        $existing_data = mysqli_fetch_assoc($select_query);
    
        if ($existing_data) {
            // Check if the new values are different from the existing values
            if ($customer_code != $existing_data['customer_code'] || $company_name != $existing_data['company_name'] || $company_user != $existing_data['company_user'] || $user_type != $existing_data['user_type']) {

                // Check if the new customer_code already exists in the database
                $check_existing_customer_code_query = mysqli_query($link, "SELECT COUNT(*) AS count FROM `tbl_end_user` WHERE `customer_code` = '$customer_code' AND `end_user_id` != '$end_user_id'");
                $existing_customer_code_data = mysqli_fetch_assoc($check_existing_customer_code_query);
                
    
                // Check if the new customer_code already exists in the database
                if (!empty($customer_code) && isset($end_user_id)) {
                    $safe_customer_code = mysqli_real_escape_string($link, $customer_code); // To prevent SQL injection

                    $query = "SELECT COUNT(*) AS count FROM `tbl_end_user` WHERE `customer_code` = '$safe_customer_code'";
                    if ($end_user_id !== null) {
                        $safe_end_user_id = mysqli_real_escape_string($link, $end_user_id); // To prevent SQL injection
                        $query .= " AND `end_user_id` != '$safe_end_user_id'";
                    }

                    $check_existing_customer_code_query = mysqli_query($link, $query);

                    if ($check_existing_customer_code_query) {
                        $existing_customer_code_data = mysqli_fetch_assoc($check_existing_customer_code_query);

                        // Use $existing_customer_code_data['count'] for further processing

                        // Example:
                        if ($existing_customer_code_data['count'] > 0) {
                            
                            $_SESSION['status'] = "Customer code already exists in the database!";
                            $_SESSION['status_code'] = "error";
                            header("location: end-user-list.php");
                        } else {
                            
                            // $_SESSION['status'] = "Customer code is unique.";
                            // $_SESSION['status_code'] = "error";
                            // header("location: end-user-list.php");

                            // Update the data in the database
                            $query_run = mysqli_query($link, "UPDATE `tbl_end_user` SET `customer_code` = '$customer_code', `company_name` = '$company_name', `company_user` = '$company_user', `user_type` = '$user_type' WHERE `end_user_id` = '$end_user_id'") or die(mysqli_error());
        
                            if ($query_run) {
                                $_SESSION['status'] = "Saved Successfully!";
                                $_SESSION['status_code'] = "success";
                                header("location: end-user-list.php");
                            } else {
                                $_SESSION['status'] = "Data Failed!";
                                $_SESSION['status_code'] = "error";
                                header("location: end-user-list.php");
                            }
                        }
                    } else {
                        // Handle the case where the query execution fails
                      
                        $_SESSION['status'] = "Query execution failed.";
                        $_SESSION['status_code'] = "error";
                        header("location: end-user-list.php");
                    }
                } else {
                    // Check if the user_type and company_user are not empty
                    if (!empty($user_type) && !empty($company_user)) {
                        // Update the data in the database
                        $query_run = mysqli_query($link, "UPDATE `tbl_end_user` SET `customer_code` = '$customer_code', `company_name` = '$company_name', `company_user` = '$company_user', `user_type` = '$user_type' WHERE `end_user_id` = '$end_user_id'") or die(mysqli_error());
    
                        if ($query_run) {
                            $_SESSION['status'] = "Saved Successfully!";
                            $_SESSION['status_code'] = "success";
                            header("location: end-user-list.php");
                        } else {
                            $_SESSION['status'] = "Data Failed!";
                            $_SESSION['status_code'] = "error";
                            header("location: end-user-list.php");
                        }
                    } else {
                        $_SESSION['status'] = "Fields cannot be empty!";
                        $_SESSION['status_code'] = "error";
                        header("location: end-user-list.php");
                    }
                }


            } else {
                $_SESSION['status'] = "Data is not different. No update needed.";
                $_SESSION['status_code'] = "info";
                header("location: end-user-list.php");
            }
        } else {
            $_SESSION['status'] = "End user not found!";
            $_SESSION['status_code'] = "error";
            header("location: end-user-list.php");
        }
    }
    
    
    
    

    ##___________________ delete end user ___________________##
    if(isset($_POST['delete_btn_set_end_user'])){

        $del_id = $_POST['delete_id_end_user'];
    
        $sql = "
        DELETE FROM tbl_end_user WHERE end_user_id ='$del_id';";
        
        $res=mysqli_multi_query($link, $sql);
        header("location: end-user-list.php");
    } 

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
                                    <li><span class="bread-blod">End User List</span>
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
                                    <li><span class="bread-blod">End User List</span>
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
                                <h1><i class="fa big-icon fa-windows"></i> End User List</h1>
                            </div>
                        </div>
                        <div class="sparkline13-graph">
                            <div class="datatable-dashv1-list custom-datatable-overright">

                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="basic-login-inner"><br><br>
                                            <h3>Create New End User</h3><br>

                                            <?php echo $msg_category; ?>

                                            <form action="#" method="post">

                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">User Type <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                        <select required name="user_type" id="user_type" class="form-control">
                                                            <option selected disabled value="">Choose...</option>
                                                            <option value="1">End User</option>
                                                            <option value="2">Partner</option>
                                                       
                                                        </select>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">Customer Code</label>
                                                        <div class="col-lg-12">
                                                            <input type="text" name="customer_code" id="customer_code" class="form-control checking_customer_code"
                                                                placeholder="Customer code">
                                                                <small class="error_cc" style="color: red;"></small>
                                                               
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">Company Name <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                        <input type="text" name="company_name" id="company_name" class="form-control"
                                                                placeholder="Company name" required/>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">Company <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                            <?php
                                                                $company = "SELECT * FROM tbl_company";
                                                                $resultcompany = mysqli_query($link, $company);
                                                            ?>
                                                            <select id="company_set" style="width: 100% !important;" name="company_user" class="form-control" required>
                                                            <option selected disabled  value="">Choose...</option>
                                                            <?php while($row = mysqli_fetch_array($resultcompany)):;?>
                                                            <option value="<?php echo $row['c_id'];?>"><?php echo $row['c_name']; ?></option>
                                                            <?php endwhile; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div class="btn-group project-list-ad">
                                                            <button type="submit" name="add-end-user" class="btn btn-primary"><i
                                                                        class="fa fa-paper-plane"></i> Submit</button>
                                                               
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        <!-- Create the drop down filter -->
                                        <div class="category-filter">
                                        <select id="categoryFilter" class="form-control" style=" display: inline;
                                            width: 200px;
                                            margin-left: 25px;">
                                            <?php
                                                $user_types = array(1 => 'End User', 2 => 'Partner');
                                            ?>
                                            <option value="">Show All</option>
                                            <?php foreach($user_types as $key => $value): ?>
                                                <option value="<?php echo $value; ?>"><?php echo $value; ?></option>
                                            <?php endforeach; ?>
                                        </select>


                                        

                                        </div>
                                        <br>

                                        <?php echo $msg_c_edit; ?>
                                        <table id="filterTable" data-toggle="table" data-pagination="true" data-search="true"
                                            data-show-export="true" data-toolbar="#toolbar">
                                            <thead>
                                                <tr>
                                                    <!-- <th data-field="state" data-checkbox="true"></th> -->
                                                    <th>ID</th>
                                                    <th>Customer Code</th>
                                                    <th>Company Name</th>
                                                    <th>Company</th>
                                                    <th>User Type</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                
                                                <?php

                                                    $result = mysqli_query($link, "SELECT * FROM tbl_end_user ORDER BY customer_code ASC");
                                                    $count = 0;

                                                    if(mysqli_num_rows($result) > 0){

                                                    while($rowu = mysqli_fetch_array($result)){
                                                        $count++;

                                                        $c_id = $rowu['company_user'];
                                                        $select ="SELECT * FROM tbl_company 
                                                        WHERE c_id='$c_id '";
                                                        $sql = mysqli_query($link, $select);
                                                        $row = mysqli_fetch_assoc($sql);
                                                ?>
                                                <tr>
                                                    <!-- <td></td> -->
                                                    <td><?php echo $count; ?></td>
                                                    <td><a style="color: blue !important;" href="list-project.php?code=<?php echo $rowu['end_user_id'] ?>"><?php echo $rowu['customer_code']; ?></a></td>
                                                    <td><?php echo $rowu['company_name']; ?></td>
                                                    <td><?php echo $row['c_name']; ?></td>
                                                    <td>
                                                        <?php
                                                            if($rowu['user_type'] == "1"){
                                                                echo "End User";
                                                            }else if($rowu['user_type'] == "2"){
                                                                echo "Partner";
                                                            }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <a href="#" title="edit" class="btn btn-primary" data-toggle="modal" data-target="#myModalEndUser<?php echo $rowu['end_user_id'] ?>"><i class="fa fa-edit"></i></a> 
                            
                                                        <input type="hidden" class="delete_id_value_end_user" value="<?php echo $rowu['end_user_id']; ?>">
                                                        <a href="javascript:void(0)" title="delete" onClick="deleteEndUser(<?php echo $rowu['end_user_id']; ?>)" type="button" class="btn btn-danger delete_btn_ajax_end_user"><i class="fa fa-trash"></i></a>

                                                    </td>
                                                    
                                                </tr>

                                                <!-- model popup edit user -->
                                                <!-- The Modal -->
                                                <div class="modal fade" id="myModalEndUser<?php echo $rowu['end_user_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <!-- Modal Header -->
                                                            <div class="modal-header">
                                                            <h4 class="modal-title">Edit End User</h4>
                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                            </div>

                                                            <form method="post" action="">
                                                        
                                                            <!-- Modal body -->
                                                            <div class="modal-body">
                                                                <input name="end_user_id" type="hidden" class="form-control" id="end_user_id" value="<?php echo $rowu['end_user_id']; ?>">
                                                                
                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label">User Type <span class="required">*</span></label>
                                                                    <div class="col-sm-10">
                                                                        <select required name="user_type" style="width: 100% !important;" class="form-control">
                                                                                    
                                                                            <?php
                                                                            if($rowu['user_type'] == "1"){
                                                                                ?>
                                                                                    <option selected value="1">End User</option>
                                                                                    <option value="2">Partner</option>
                                                                            
                                                                               
                                                                                <?php

                                                                            }else if($rowu['user_type'] == "2"){
                                                                                ?>
                                                                               
                                                                                    <option value="1">End User</option>
                                                                                    <option selected value="2">Partner</option>
                                                                            
                                                                             
                                                                                <?php

                                                                            }else{
                                                                                ?>
                                                                                
                                                                                    <option selected disabled value="">Choose...</option>
                                                                                    <option value="1">End User</option>
                                                                                    <option value="2">Partner</option>
                                                                            
                                                                                
                                                                                <?php

                                                                            }
                                                                            ?>

                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                

                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label">Customer Code </label>
                                                                    <div class="col-sm-10">
                                                                        <input name="customer_code" type="text" class="form-control checking_customer_code_edit" value="<?php echo $rowu['customer_code']; ?>" id="customer_code">
                                                                        <small class="error_cc_edit" style="color: red;"></small>
                                                                    </div>
                                                                </div>

                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label"> Company Name <span class="required">*</span></label>
                                                                    <div class="col-sm-10">
                                                                    <input type="text" name="company_name" value="<?php echo $rowu['company_name']; ?>" id="company_name" class="form-control"
                                                                placeholder="Company name" required/>
                                                                    </div>
                                                                </div>

                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label"> Company <span class="required">*</span></label>
                                                                    <div class="col-sm-10">
                                                                    <select required name="company_user" style="width: 100% !important;" class="form-control">
                                                                    <option selected disabled value="">Choose...</option>
                                                                                    
                                                                        <?php
                                                                            $company = "SELECT * FROM tbl_company";
                                                                            $rescompany = mysqli_query($link, $company);  

                                                                            ?>
                                                                            <?php foreach($rescompany as $rows):?>
                                                                           
                                                                            <option value="<?php echo $rows['c_id']; ?>"<?php if($rows['c_id'] == $rowu['company_user']) echo 'selected="selected"'; ?>>
                                                                            <?php echo $rows['c_name']; ?></option>
                                                                            <?php endforeach;?>

                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                

                                                            </div>
                                                                
                                                            <!-- Modal footer -->
                                                            <div class="modal-footer">
                                                                <button type="submit" name="edit-end-user" class="btn btn-primary">Save Changes</button>
                                                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                            </div>

                                                            </form>

                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- end model popup -->

                                                <?php
                                                    }
                                                    }else{
                                                    echo "0 results";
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


    <!-- delete category -->
    <script>

        function deleteEndUser(end_user_id)
        {
            //e.preventDefault();
            var deleteid = end_user_id;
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
                    url: "end-user-list.php",
                    data: {
                    "delete_btn_set_end_user": 1,
                    "delete_id_end_user": deleteid,
                    },
                    success: function (response) {
                    swal("Data Deleted Successfully!", {
                        icon: "success",
                    }).then((result) => {
                        // location.reload();
                        window.location='end-user-list.php'
                    });
                    }
                });
                
                }
            });
        }

    </script>

</body>

        <script>
            localStorage.clear();
        </script>

        <!-- checking validation customer code -->
        <script>
            $(document).ready(function () {
                $('.checking_customer_code').keyup(function (e) {
                    // alert("works");

                    var customer_code  = $('.checking_customer_code').val();
                
                    // alert(email);
                    $.ajax({
                        type: "POST",
                        url: "checking_validation.php",
                        data: {
                            "check_submit_btn_customer_code": 1,
                            "customer_code": customer_code ,
                            // "return" : key,
                        },
                        success: function (response){
                            // alert(response);
                            $('.error_cc').text(response);
                        }
                    })
                });
            });
        </script>

    

        <!-- data table JS
        ============================================ -->
        <script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>

        <!-- filter by user type -->
        <script>
            $("document").ready(function () {

                $("#filterTable").dataTable({
                    "searching": true
                });

                //Get a reference to the new datatable
                var table = $('#filterTable').DataTable();

                //Take the category filter drop down and append it to the datatables_filter div.
                //You can use this same idea to move the filter anywhere within the datatable that you want.
                $("#filterTable_filter.dataTables_filter").append($("#categoryFilter"));

                //Get the column index for the User Type column to be used in the method below ($.fn.dataTable.ext.search.push)
                //This tells datatables what column to filter on when a user selects a value from the dropdown.
                //It's important that the text used here ("User Type") is the same as the header of the column to filter.
                var userTypeIndex = 0;
                $("#filterTable th").each(function (i) {
                    if ($($(this)).html() == "User Type") {
                        userTypeIndex = i;
                        return false;
                    }
                });

                //Use the built-in DataTables API to filter the existing rows by the User Type column
                $.fn.dataTable.ext.search.push(
                    function (settings, data, dataIndex) {
                        var selectedItem = $('#categoryFilter').val();
                        console.log("selectedItem:", selectedItem);

                        var userType = data[userTypeIndex].toLowerCase();
                        console.log("userType:", userType);

                        if (selectedItem === "" || userType === selectedItem.toLowerCase()) {
                            return true;
                        }
                        return false;
                    }
                );

                // Set the change event for the Category Filter dropdown to redraw the datatable each time
                // a user selects a new filter.
                $("#categoryFilter").change(function (e) {
                    table.draw();
                });

                table.draw();
            });
        </script>




</html>