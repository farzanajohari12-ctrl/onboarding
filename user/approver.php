<!doctype html>
<html class="no-js" lang="en">

<?php include 'includes/header.php' ?>

<body class="materialdesign">

    <?php include 'includes/sidebar.php' ?>
    <?php include 'includes/topbar.php' ?>
    <?php include '../database/define.php' ?>
    <?php include 'includes/mobile-menu.php' ?>

    <?php

    $company = "SELECT * FROM tbl_company";
    $rescompany = mysqli_query($link, $company);  

    $role = "SELECT * FROM tbl_role";
    $resrole = mysqli_query($link, $role); 

    ##___________________ update user ___________________##
    if(isset($_POST['edit-user'])){

        $idm = $_POST['idm'];
        $firstname = $link -> real_escape_string($_POST['firstname']);
        $lastname = $link -> real_escape_string($_POST['lastname']);
        $position = $link -> real_escape_string($_POST['position']);
        $mobile = $_POST['mobile'];
        $company_name = $_POST['company_name'];
        $role = $_POST['role'];
        $status = $_POST['status'];
       
        $query_run = mysqli_query($link, "UPDATE `tbl_user` SET `firstname` = '$firstname', `lastname` = '$lastname', `position` = '$position', `mobile` = '$mobile', `company_name` = '$company_name', `role` = '$role', `status` = '$status' WHERE `idm` = '$idm'") or die(mysqli_error());
    
        if($query_run){

            $msg_user_edit = "<div class='alert alert-success alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button> User update successfully ! </div>";
        
        }else{
            $msg_user_edit = "<div class='alert alert-danger alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button> User failed update !</div>";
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
        header("location: approver.php");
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
                                <h1><i class="fa big-icon fa-user"></i> Approver Users</h1>
                            </div>
                        </div>
                        <div class="sparkline13-graph">
                            <div class="datatable-dashv1-list custom-datatable-overright">

                                <div class="row">
                                   
                                    <div class="col-lg-12">
                                        <?php echo $msg_user_edit; ?>
                                        <table id="table" data-toggle="table" data-pagination="true" data-search="true"
                                            data-show-export="true" data-toolbar="#toolbar">
                                            <thead>
                                                <tr>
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

                                                $result = mysqli_query($link, "SELECT * FROM tbl_user JOIN tbl_company ON tbl_user.company_name=tbl_company.c_id JOIN tbl_role ON tbl_user.role=tbl_role.id_role WHERE role='3' || role='4' ORDER BY idm DESC");
                                                $count = 0;

                                                if(mysqli_num_rows($result) > 0){

                                                while($rowumm = mysqli_fetch_array($result)){
                                                    $count++;

                                            ?>
                                                <tr>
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
                                                                        <select name="role" id="role" class="form-control">
                                                                            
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
    </div>
    </div>


    <?php include 'includes/footer.php' ?>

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
                    url: "approver.php",
                    data: {
                    "delete_btn_set_user": 1,
                    "delete_id_user": deleteid,
                    },
                    success: function (response) {
                    swal("Data Deleted Successfully!", {
                        icon: "success",
                    }).then((result) => {
                        // location.reload();
                        window.location='approver.php'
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

</html>