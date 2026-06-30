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

    $company = "SELECT * FROM tbl_company";
    $rescompany = mysqli_query($link, $company);  

    $role = "SELECT * FROM tbl_role WHERE id_role != '0'";
    $resrole = mysqli_query($link, $role); 

   
    ##___________________ update user ___________________##
    if(isset($_POST['edit-user'])){

        $idm = $_POST['idm'];
        $email = $_POST['email'];
        $firstname = $link -> real_escape_string($_POST['firstname']);
        $lastname = $link -> real_escape_string($_POST['lastname']);
        $position = $link -> real_escape_string($_POST['position']);
        $mobile = $_POST['mobile'];
        $company_name = $_POST['company_name'];
        $role = $_POST['role'];
        $status = $_POST['status'];
        $staffid_user = $_POST['staffid_user'];
       
        $query_run = mysqli_query($link, "UPDATE `tbl_user` SET `staffid_user` = '$staffid_user', `email` = '$email', `firstname` = '$firstname', `lastname` = '$lastname', `position` = '$position', `mobile` = '$mobile', `company_name` = '$company_name', `role` = '$role', `status` = '$status' WHERE `idm` = '$idm'") or die(mysqli_error());
    
        if($query_run){

            $_SESSION['status'] = "Saved Successfully!";
            $_SESSION['status_code'] = "success";
            header("location: user-list.php");

        }else{
            $_SESSION['status'] = "Data Failed!";
            $_SESSION['status_code'] = "error";
            header("location: user-list.php");

        }
    
    }
    
    
    ##___________________ delete user ___________________##
    if(isset($_POST['delete_btn_set_user'])){

        $del_id = $_POST['delete_id_user'];

        $sql = "
        DELETE FROM tbl_user WHERE idm  ='$del_id';
        DELETE FROM image_profile WHERE piuserId ='$del_id';
        DELETE FROM so_approval WHERE userIdP ='$del_id';
        DELETE FROM so_project WHERE userIdPJ ='$del_id';
        DELETE FROM so_purchase_order WHERE userIdPO='$del_id';";
        
        $res=mysqli_multi_query($link, $sql);
        header("location: user-list.php");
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
                                    <li><span class="bread-blod">User</span>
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
                                    <li><span class="bread-blod">User</span>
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
                                <h1><i class="fa big-icon fa-user"></i> List Of User</h1>
                                <div style="text-align: right;">
                                    <a href="#" type="button" title="create new user" class="btn btn-green font-button" data-toggle="modal" data-target="#newuser"><i class="fa fa-plus"></i> Add User</a> 
                                </div>    
                            </div>
                        </div>
                        <div class="sparkline13-graph">
                            <div class="datatable-dashv1-list custom-datatable-overrigh element">

                                <div class="row">
                                   
                                    <div class="col-lg-12">
                                        <?php echo $msg_user_edit; ?>

                                        <!-- Create the drop down filter -->
                                        <div class="category-filter">
                                        <select id="categoryFilter" class="form-control" style=" display: inline;
                                        width: 200px;
                                        margin-left: 25px;">
                                            <option value="">Show All</option>
                                            <?php while($rowss = mysqli_fetch_array($resrole)):;?>
                                            <option value="<?php echo $rowss['rolename'];?>"><?php echo $rowss['rolename']; ?></option>
                                            <?php endwhile; ?>
                                        </select>
                                        </div>
                                        <br>

                                        <table id="filterTable" class="table" data-toggle="table" data-pagination="true" data-search="true"
                                            data-show-export="true" data-toolbar="#toolbar">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Staff ID</th>
                                                    <th>Full Name</th>
                                                    <th>Company</th>
                                                    <th>Designation</th>
                                                    <th>Role</th>
                                                    <th>Phone Number</th>
                                                    <th>Email</th>
                                                    <th>Account Status</th>
                                                    <th data-field="action">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php

                                                    $result = mysqli_query($link, "SELECT * FROM tbl_user JOIN tbl_company ON tbl_user.company_name=tbl_company.c_id JOIN tbl_role ON tbl_user.role=tbl_role.id_role ORDER BY staffid_user ASC");
                                                    $count = 0;

                                                    if(mysqli_num_rows($result) > 0){

                                                    while($rowumm = mysqli_fetch_array($result)){
                                                        $count++;

                                                ?>
                                                    <tr>
                                                        <td><?php echo $count; ?></td>
                                                        <td><?php echo $rowumm['staffid_user'] ?></td>
                                                        <td><?php echo $rowumm['firstname'] ?> <?php echo $rowumm['lastname'] ?></td>
                                                        <td><?php echo $rowumm['c_name'] ?></td>
                                                        <td><?php echo $rowumm['position'] ?></td>
                                                        <td><?php echo $rowumm['rolename'] ?></td>
                                                        <td><?php echo $rowumm['mobile'] ?></td>
                                                        <td><?php echo $rowumm['email'] ?></td>
                                                        <td>
                                                        <?php
                                                            if($rowumm['status'] == 0){
                                                                echo '<div class="btn-group project-list-ad-rd">
                                                                <button class="btn btn-white btn-xs">Inactive</button>
                                                            </div>';
                                                                    
                                                            }else if($rowumm['status'] == 1){  
                                                                echo '<div class="btn-group project-list-ad">
                                                                <button class="btn btn-white btn-xs">Active</button>
                                                            </div>';
                                                                    
                                                            }
                                                        ?>
                                                        </td> 
                                                        <td>
                                                            <a href="#" title="edit" class="btn btn-primary font-button" data-toggle="modal" data-target="#myModalUser<?php echo $rowumm['idm'] ?>"><i class="fa fa-edit"></i></a> 
                                
                                                            <input type="hidden" class="delete_id_value_user" value="<?php echo $rowumm['idm']; ?>">
                                                            <a href="javascript:void(0)" title="delete" onClick="deleteuser(<?php echo $rowumm['idm']; ?>)" type="button" class="btn btn-danger font-button delete_btn_ajax_user"><i class="fa fa-trash"></i></a>

                                                        </td>
                                                    </tr>

                                                        <!-- model popup edit user -->
                                                        <!-- The Modal -->
                                                        <div class="modal fade" id="myModalUser<?php echo $rowumm['idm'] ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <!-- Modal Header -->
                                                                    <div class="modal-header">
                                                                    <h4 class="modal-title">Edit User</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                    </div>

                                                                    <form method="post" action="">
                                                                
                                                                    <!-- Modal body -->
                                                                    <div class="modal-body">
                                                                        <input name="idm" type="hidden" class="form-control" id="idm" value="<?php echo $rowumm['idm']; ?>">
                                                                        <h6>User Information: </h6>
                                                                        <div class="row mb-3">
                                                                            <label for="username" class="col-sm-3 col-form-label">Staff ID <span class="required">*</span></label>
                                                                            <div class="col-sm-9">
                                                                                <input name="staffid_user" type="text" class="form-control" value="<?php echo $rowumm['staffid_user']; ?>" id="staffid_user" required>
                                                                            </div>
                                                                        </div>

                                                                        <div class="row mb-3">
                                                                            <label for="username" class="col-sm-3 col-form-label">Email <span class="required">*</span></label>
                                                                            <div class="col-sm-9">
                                                                                <input name="email" type="email" class="form-control" value="<?php echo $rowumm['email']; ?>" id="email" required>
                                                                                <small style="color: red;" id="error_msg"></small>
                                                                            </div>
                                                                        </div>

                                                                        <div class="row mb-3">
                                                                            <label for="username" class="col-sm-3 col-form-label">Firstname <span class="required">*</span></label>
                                                                            <div class="col-sm-9">
                                                                                <input name="firstname" type="text" class="form-control" value="<?php echo $rowumm['firstname']; ?>" style="text-transform: capitalize;" id="firstname" required>
                                                                            </div>
                                                                        </div>

                                                                        <div class="row mb-3">
                                                                            <label for="username" class="col-sm-3 col-form-label"> Lastname <span class="required">*</span></label>
                                                                            <div class="col-sm-9">
                                                                                <input name="lastname" type="text" class="form-control" id="lastname" value="<?php echo $rowumm['lastname']; ?>" style="text-transform: capitalize;" required>
                                                                            </div>
                                                                        </div>

                                                                        
                                                                        <div class="row mb-3">
                                                                            <label for="username" class="col-sm-3 col-form-label">Designation <span class="required">*</span></label>
                                                                            <div class="col-sm-9">
                                                                                <input name="position" type="text" class="form-control" id="position" value="<?php echo $rowumm['position']; ?>" style="text-transform: capitalize;" required>
                                                                            </div>
                                                                        </div>

                                                                        
                                                                        <div class="row mb-3">
                                                                        <label for="username" class="col-sm-3 col-form-label">Phone Number <span class="required">*</span></label>
                                                                            <div class="col-sm-9">
                                                                                <input name="mobile" type="text" pattern="^(\+?6?01)[0-46-9]-*[0-9]{7,8}$" class="form-control" id="mobile" value="<?php echo $rowumm['mobile']; ?>" required>
                                                                            </div>
                                                                        </div>

                                                                        <div class="row mb-3">
                                                                            <label for="inputText" class="col-sm-3 col-form-label">Company <span class="required">*</span></label>
                                                                            <div class="col-sm-9">
                                                                            <select name="company_name" id="company_name" class="form-control">
                                                                                
                                                                                <?php foreach($rescompany as $rows):?>
                                                                                <option value="<?php echo $rows['c_id']; ?>"<?php if($rows['c_id'] == $rowumm['company_name']) echo 'selected="selected"'; ?>>
                                                                                <?php echo $rows['c_name']; ?></option>
                                                                                <?php endforeach;?>

                                                                                </select>
                                                                                
                                                                            </div>
                                                                        </div>

                                                                        <div class="row mb-3">
                                                                            <label for="inputText" class="col-sm-3 col-form-label">Role <span class="required">*</span></label>
                                                                            <div class="col-sm-9">
                                                                            <select name="role" id="role" class="form-control" required>
                                                                            <option selected disabled value="">Choose...</option>
                                                                                <?php foreach($resrole as $rowsrr):?>
                                                                                    
                                                                                <option value="<?php echo $rowsrr['id_role']; ?>"<?php if($rowsrr['id_role'] == $rowumm['role']) echo 'selected="selected"'; ?>>
                                                                                <?php echo $rowsrr['rolename']; ?></option>
                                                                                <?php endforeach;?>

                                                                                </select>
                                                                                
                                                                            </div>
                                                                        </div>

                                                                        <div class="row mb-3">
                                                                        <label for="username" class="col-sm-3 col-form-label">Account Status <span class="required">*</span></label>
                                                                            <div class="col-sm-9">
                                                                            <select class="form-control" id="status" name="status" >             
                                                                            <?php
                                                                                    if($rowumm['status'] == "1")
                                                                                    {
                                                                                        ?>
                                                                                        <option value="<?php echo $rowumm['status'] ?>">Active</option>
                                                                                        <option value="0">Inactive</option>
                                                                                        

                                                                                        <?php
                                                                                    }else if($rowumm['status'] == "0"){
                                                                                        ?>
                                                                                        <option value="<?php echo $rowumm['status'] ?>">Inactive</option>
                                                                                        <option value="1">Active</option>
                                                                                    

                                                                                        <?php
                                                                                    }
                                                                                ?>         
                                                                                
                                                                            </select>
                                                                            </div>
                                                                        </div>



                                                                    </div>
                                                                        
                                                                    <!-- Modal footer -->
                                                                    <div class="modal-footer">
                                                                        <button type="submit" name="edit-user" class="btn btn-primary">Save Changes</button>
                                                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                                    </div>

                                                                    </form>

                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- end model popup -->
                                                
                                                    
                                                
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
    <div class="modal fade" id="newuser" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                <h4 class="modal-title">Create New User</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <form action="action_create_user.php" method="post">
                    <?php
                        $company = "SELECT * FROM tbl_company";
                        $rescompany = mysqli_query($link, $company);  
                    
                        $role = "SELECT * FROM tbl_role WHERE id_role != '0'";
                        $resrole = mysqli_query($link, $role); 

                    ?>
                    <!-- Modal body -->
                    <div class="modal-body">
                        <div class="form-group-inner">
                            <div class="row">
                                <label style="float:left;padding-left:15px"><i class="fa big-icon fa-user"></i> User Information</label>
                            </div>
                        </div>
                        <div class="form-group-inner">
                            <div class="row">
                                <label style="float:left;padding-left:15px">Staff ID <span class="required">*</span></label>
                                <div class="col-lg-12">
                                    <input type="text" id="staffid_user" name="staffid_user" class="form-control"
                                        placeholder="FSB0000" required/>
                                </div>
                            </div>
                        </div>
                        <div class="form-group-inner">
                            <div class="row">
                                <label style="float:left;padding-left:15px">First
                                    Name <span class="required">*</span></label>
                                <div class="col-lg-12">
                                    <input type="text" id="firstname" name="firstname" class="form-control"
                                        placeholder="ex. John" required/>
                                </div>
                            </div>
                        </div>
                        <div class="form-group-inner">
                            <div class="row">
                                <label style="float:left;padding-left:15px">Last
                                    Name <span class="required">*</span></label>
                                <div class="col-lg-12">
                                    <input type="text" id="lastname" name="lastname" class="form-control"
                                        placeholder="ex. Doe" required/>
                                </div>
                            </div>
                        </div>
                        <div class="form-group-inner">
                            <div class="row">
                                <label style="float:left;padding-left:15px">Designation <span class="required">*</span></label>
                                <div class="col-lg-12">
                                    <input type="text" id="position" name="position" class="form-control"
                                        placeholder="ex. Designation" required/>
                                </div>
                            </div>
                        </div>
                        <div class="form-group-inner">
                            <div class="row">
                                <label style="float:left;padding-left:15px">Phone Number <span class="required">*</span></label>
                                <div class="col-lg-12">
                                    <input type="text" id="mobile" name="mobile" pattern="^(\+?6?01)[0-46-9]-*[0-9]{7,8}$" class="form-control"
                                        placeholder="ex. 0199999999" required/>
                                </div>
                            </div>
                        </div>
                        <div class="form-group-inner">
                            <div class="row">
                                <label style="float:left;padding-left:15px">Company <span class="required">*</span></label>
                                <div class="col-lg-12">
                                
                                <select id="company_name" name="company_name" class="form-control" required>
                                    <option selected disabled>Choose...</option>
                                    <?php while($row = mysqli_fetch_array($rescompany)):;?>
                                    <option value="<?php echo $row['c_id'];?>"><?php echo $row['c_name']; ?></option>
                                    <?php endwhile; ?>
                                </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group-inner">
                            <div class="row">
                                <label style="float:left;padding-left:15px">Role <span class="required">*</span></label>
                                <div class="col-lg-12">
                                
                                <select id="role" name="role" class="form-control" required>
                                    <option selected disabled>Choose...</option>
                                    <?php while($row = mysqli_fetch_array($resrole)):;?>
                                    <option value="<?php echo $row['id_role'];?>"><?php echo $row['rolename']; ?></option>
                                    <?php endwhile; ?>
                                </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group-inner">
                            <div class="row">
                                <label style="float:left;padding-left:15px"><i class="fa big-icon fa-lock"></i> Account Information</label>
                            </div>
                        </div>
                        <div class="form-group-inner">
                            <div class="row">
                                <label style="float:left;padding-left:15px">Email <span class="required">*</span></label>
                                <div class="col-lg-12">
                                    <input type="email" name="email" id="email" class="form-control checking_email" placeholder="example@gmail.com" required/>
                                    <small class="error_email" style="color: red;"></small>
                                    <small style="color: red;" id="error_msg"></small>
                                </div>
                            </div>
                        </div>
                        <div class="form-group-inner">
                            <div class="row">
                                <label style="float:left;padding-left:15px">Password <span class="required">*</span></label>
                                <div class="col-lg-12">
                                    <input type="password" name="password" id="password" class="form-control" placeholder="**********" required/>
                                </div>
                            </div>
                        </div>

                    </div>
                        
                    <!-- Modal footer -->
                    <div class="modal-footer">
                    
                    <button type="submit" name="add-user" class="btn btn-primary"><i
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

  
 

   <!-- sweet alert JS
    ============================================ -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <!-- success update -->
    <?php
      if(isset($_SESSION['status']) && $_SESSION['status'] !='')
      {
    ?>
    <script>
      swal({
      text: "<?php echo $_SESSION['status']; ?>",
      icon: "<?php echo $_SESSION['status_code']; ?>",
      button: "OK",
    
      });
      window.setTimeout(function(){ 
          location.reload();
      } ,3000);
    </script>
    <?php unset($_SESSION['status']);
      }
      ?>
      
    <!-- delete all user -->
    <script>

        function deleteuser(idm)
        {
            //e.preventDefault();
            var deleteid = idm;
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
                    url: "user-list.php",
                    data: {
                    "delete_btn_set_user": 1,
                    "delete_id_user": deleteid,
                    },
                    success: function (response) {
                    swal("Data Deleted Successfully!", {
                        icon: "success",
                    }).then((result) => {
                        // location.reload();
                        window.location='user-list.php'
                    });
                    }
                });
                
                }
            });
        }

    </script>

   <!-- filter by role user -->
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
            if ($($(this)).html() == "Role") {
            categoryIndex = i; return false;
            }
        });

        //Use the built in datatables API to filter the existing rows by the Category column
        $.fn.dataTable.ext.search.push(
            function (settings, data, dataIndex) {
            var selectedItem = $('#categoryFilter').val()
            var category = data[categoryIndex];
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
        $(document).ready(function () {
            $('.checking_email').keyup(function (e) {
                // alert("works");

                var email = $('.checking_email').val();
                // var key = (key == 8 || key == 32 || (key >= 48 && key <= 57) || (key >= 64 && key < 91) || (key > 96 && key < 123)  );


                // alert(email);
                $.ajax({
                    type: "POST",
                    url: "action_create_user.php",
                    data: {
                        "check_submit_btn": 1,
                        "email_id": email,
                        // "return" : key,
                    },
                    success: function (response){
                        // alert(response);
                        $('.error_email').text(response);
                    }
                })
            });
        });
    </script>

    <script>
        localStorage.clear();
    </script>

    <!-- not allow special character -->
    <script>
        $(document).ready(function(){
            $("#email").keypress(function (e) {
                $("#error_msg").html("");
                var key = e.keyCode;
                $return = (key == 8 || key == 32 || (key >= 48 && key <= 57) || (key >= 64 && key < 91) || (key > 96 && key < 123)  );
                if(!$return) {
                $("#error_msg").html("Not allow special characters!");
                return false;
                }
            });
        });
    </script>
   
</body>

</html>