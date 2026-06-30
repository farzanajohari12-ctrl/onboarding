<!doctype html>
<html class="no-js" lang="en">

<?php include 'includes/header.php' ?>

<body class="materialdesign">

    <?php include 'includes/sidebar.php' ?>
    <?php include 'includes/topbar.php' ?>
    <?php include '../database/define.php' ?>
    <?php include 'includes/mobile-menu.php' ?>

    <?php
    ## ___________________create role process___________________ ##
    if(isset($_POST['add-role'])){

        $role = $_POST['role'];
        $checkbox = $_POST['permission'];
        
    
        $sql = "INSERT INTO tbl_role (rolename) VALUES ('$role')";
        $query = mysqli_query($link, $sql);
    
        if($query){

            $roleid = mysqli_insert_id($link);

            for($i=0;$i<count($checkbox);$i++){
                $checkid = $checkbox[$i];

                mysqli_query($link,"insert into tbl_permission (permission_role,permission_name) values ('$roleid','".$checkid."')") or die(mysqli_error());
    
                $_SESSION['status'] = "Saved Successfully!";
                $_SESSION['status_code'] = "success";
                header("location: role.php");

            }
           
           
        // $msg_role = "<div class='alert alert-success alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button>Saved successfully !</div>";
        }else{
            $_SESSION['status'] = "Data Failed!";
            $_SESSION['status_code'] = "error";
            header("location: role.php");
        // $msg_role = "<div class='alert alert-danger alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button>Failed Save !</div>";
        }
    
    
    }

    ##___________________ update role ___________________##
    if(isset($_POST['edit-role'])){

        $id_role = $_POST['id_role'];
        $rolename = $_POST['role'];

        $assetlists = $_POST['assetlists'];
        $chk ="";
        
        $query_run = mysqli_query($link, "UPDATE `tbl_role` SET `rolename` = '$rolename' WHERE `id_role` = '$id_role'") or die(mysqli_error());
        
        if($query_run){

            $select_asset = mysqli_query($link, "SELECT * FROM tbl_permission WHERE permission_role  = '$id_role'");
            $array_inserted = array();

            while($datainserted = mysqli_fetch_array($select_asset))
            {
              $array_inserted[] = $datainserted['permission_name'];
            //   echo "<script>console.log('" . json_encode($array_inserted) . "');</script>";
            }

            ########## delete code ######
            foreach($array_inserted as $k1=>$v1){
                if(!in_array($v1,$assetlists)){
                    $sql4 = mysqli_query($link, "DELETE FROM tbl_permission WHERE permission_role='$id_role' AND permission_name ='$v1'");

                }
            }
            #############################
            foreach($assetlists as $items){
                $chk .= $items." , ";

                $insert_again = "INSERT INTO tbl_permission(permission_role, permission_name) VALUES ('$id_role', '$items')";
                $insert_run =mysqli_query($link, $insert_again) or die(mysqli_error($link));

                // $update_others_col = mysqli_query($link, "UPDATE tbl_permission SET permission_role = '$id_role', permission_name='$items'  WHERE permission_role = '$id_role'");

            }

            $_SESSION['status'] = "Saved Successfully!";
            $_SESSION['status_code'] = "success";
            header("location: role.php");
        // $msg_r_edit = "<div class='alert alert-success alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button> Saved Successfully ! </div>";
        
        }else{
            $_SESSION['status'] = "Data Failed!";
            $_SESSION['status_code'] = "error";
            header("location: role.php");
        // $msg_r_edit = "<div class='alert alert-danger alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button> Failed Updated !</div>";
        }
    
    }

    ##___________________ delete role ___________________##
    if(isset($_POST['delete_btn_set_role'])){

        $del_id = $_POST['delete_id_role'];
    
        $query_run = mysqli_query($link, "UPDATE `tbl_user` SET `role` = '0' WHERE `role` = '$del_id'") or die(mysqli_error());
        
        $sql = "
        DELETE FROM tbl_role WHERE id_role  ='$del_id';
        DELETE FROM tbl_permission WHERE permission_role  ='$del_id';";
        
        $res=mysqli_multi_query($link, $sql);

        
        header("location: role.php");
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
                                    <li><span class="bread-blod">Role Management</span>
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
                                    <li><span class="bread-blod">Role Management</span>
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
                                <h1><i class="fa big-icon fa-users"></i> Role Management</h1>
                            </div>
                        </div>
                        <div class="sparkline13-graph">
                            <div class="datatable-dashv1-list custom-datatable-overright">

                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="basic-login-inner"><br><br>
                                            <h3>Create New Role Management</h3><br>

                                            <?php echo $msg_role; ?>

                                            <form action="#" method="post">
                                                
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">Role <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                            <input type="text" name="role" id="role" class="form-control"
                                                                placeholder="ex. Admin" required/>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">Permission</label>
                                                        <br><br>
                                                        <div class="col-lg-12">
                                                        <?php
                                                            
                                                            $list = mysqli_query($link, "SELECT * FROM tbl_sidebar");
                                                            $count = 0;
                                    
                                                            if(mysqli_num_rows($list) > 0){
                                                              while($row = mysqli_fetch_array($list)){
                                                                // $count++;
                                                               
                                                             
                                                        ?>
                                                        <input type="checkbox" value="<?php echo $row['sidebar_id']; ?>" name="permission[]" id="permission" class=""/> <?php echo $row['sidebar_name'];?><br>

                                                        <?php
                                                                }
                                                            }
                                                            ?>
                                                           
                                                        </div>
                                                    </div>
                                                </div>
                                            
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div class="btn-group project-list-ad">
                                                            <button type="submit" name="add-role" class="btn btn-primary"><i
                                                                        class="fa fa-paper-plane"></i> Submit</button>
                                                               
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        <?php echo $msg_r_edit; ?>
                                        <table id="table" data-toggle="table" data-pagination="true" data-search="true"
                                            data-show-export="true" data-toolbar="#toolbar">
                                            <thead>
                                                <tr>
                                                    <!-- <th data-field="state" data-checkbox="true"></th> -->
                                                    <!-- <th>ID</th> -->
                                                    <th>Role</th>
                                                    <th>Permission</th>
                                                    <th data-field="action">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <?php

                                                    $result = mysqli_query($link, "SELECT * FROM tbl_role WHERE id_role != '0' ORDER BY id_role DESC");
                                                    $count = 0;

                                                    if(mysqli_num_rows($result) > 0){

                                                    while($rowu = mysqli_fetch_array($result)){
                                                        // $count++;
                                                ?>

                                                <tr>
                                                    <!-- <td></td> -->
                                                    <!-- <td><?php echo $count; ?></td> -->
                                                    <td><?php echo $rowu['rolename']; ?></td>
                                                    <td>
                                                        <?php
                                                            $getrole = $rowu['id_role'];
                                                            $list = mysqli_query($link, "SELECT * FROM tbl_permission JOIN tbl_sidebar ON tbl_permission.permission_name=tbl_sidebar.sidebar_id WHERE permission_role='$getrole' GROUP BY sidebar_name ORDER BY sidebar_id ASC");
                                                            $count = 0;
                                    
                                                            if(mysqli_num_rows($list) > 0){
                                                              while($row = mysqli_fetch_array($list)){
                                                                // $count++;
                                                                
                                                               
                                                             
                                                        ?>
                                                        <ul style="margin-left: 15px !important; display: flex !important; list-style-type: square; !important">
                                                           
                                                            <li>
                                                                <?php echo $row['sidebar_name']; ?>
                                                            </li>
                                                        </ul>

                                                        <?php
                                                                }
                                                            }
                                                            ?>

                                                    </td>
                                                    <td>
                                                        <a href="#" title="edit" class="btn btn-primary" data-toggle="modal" data-target="#myModalRole<?php echo $rowu['id_role'] ?>"><i class="fa fa-edit"></i></a> 
                            
                                                        <input type="hidden" class="delete_id_value_role" value="<?php echo $rowu['id_role']; ?>">
                                                        <a href="javascript:void(0)" title="delete" onClick="deleterole(<?php echo $rowu['id_role']; ?>)" type="button" class="btn btn-danger delete_btn_ajax_role"><i class="fa fa-trash"></i></a>

                                                    </td>
                                                </tr>

                                                <!-- model popup edit role -->
                                                <!-- The Modal -->
                                                <div class="modal fade" id="myModalRole<?php echo $rowu['id_role'] ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <!-- Modal Header -->
                                                            <div class="modal-header">
                                                            <h4 class="modal-title">Edit Role Management</h4>
                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                            </div>

                                                            <form method="post" action="">
                                                        
                                                            <!-- Modal body -->
                                                            <div class="modal-body">
                                                                <input name="id_role" type="hidden" class="form-control" id="id_role" value="<?php echo $rowu['id_role']; ?>">
                                                                
                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label">Role <span class="required">*</span></label>
                                                                    <div class="col-sm-10">
                                                                        <input name="role" type="text" class="form-control" value="<?php echo $rowu['rolename']; ?>" style="text-transform: capitalize;" id="role" required>
                                                                    </div>
                                                                </div>

                                                                <?php
                                                                    $role = $rowu['id_role'];
                                                                    $sqll_form_asset = mysqli_query($link, "SELECT * FROM tbl_permission WHERE permission_role  = '$role'");
                                                                    
                                                                    $array_inserted = array();
                                                                    while($datainserted = mysqli_fetch_array($sqll_form_asset))
                                                                    {
                                                                        $array_inserted[] = $datainserted['permission_name'];
                                                                    }

                                                                ?>

                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label">Permission</label>
                                                                    <div class="col-sm-10">
                                                                        <div class="form-check">
                                                                            
                                                                            <?php
                                                                                $asset = "SELECT * FROM tbl_sidebar";
                                                                                $q = mysqli_query($link, $asset);

                                                                                if(mysqli_num_rows($q) > 0){
                                                                                    foreach($q as $assets){
                                                                                    if(in_array($assets['sidebar_id'],$array_inserted)){
                                                                                        $style = "checked='checked'";
                                                                                    }else{
                                                                                        $style = "";
                                                                                    }
                                                                                    ?>
                                                                                    <input class="form-check-input" <?php echo $style; ?> type="checkbox" name="assetlists[]" value="<?= $assets['sidebar_id']; ?>" /> <?= $assets['sidebar_name']; ?> <br/>   
                                                                                    <?php

                                                                                    }
                                                                                }else{
                                                                                    echo "No record found";
                                                                                }
                                                                            ?>
                                                                        </div>

                                                                       

                                                                    </div>
                                                                </div>



                                                            </div>
                                                                
                                                            <!-- Modal footer -->
                                                            <div class="modal-footer">
                                                                <button type="submit" name="edit-role" class="btn btn-primary">Save Changes</button>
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


    <?php include 'includes/footer.php' ?>

    <!-- delete role -->
    <script>

        function deleterole(id_role)
        {
            //e.preventDefault();
            var deleteid = id_role;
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
                    url: "role.php",
                    data: {
                    "delete_btn_set_role": 1,
                    "delete_id_role": deleteid,
                    },
                    success: function (response) {
                    swal("Data Deleted Successfully!", {
                        icon: "success",
                    }).then((result) => {
                        // location.reload();
                        window.location='role.php'
                    });
                    }
                });
                
                }
            });
        }

    </script>

<script>
            localStorage.clear();
        </script>
</body>

</html>