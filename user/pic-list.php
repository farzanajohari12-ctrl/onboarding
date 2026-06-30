<!doctype html>
<html class="no-js" lang="en">

<?php include 'includes/header.php' ?>

<body class="materialdesign">

    <?php include 'includes/sidebar.php' ?>
    <?php include 'includes/topbar.php' ?>
    <?php include '../database/define.php' ?>
    <?php include 'includes/mobile-menu.php' ?>
    

    <?php
    ## ___________________create pic process___________________ ##
    if(isset($_POST['add-pic'])){

        $emp_id = $_POST['emp_id'];
        $emp_name = $link -> real_escape_string($_POST['emp_name']);
    
        $sql = "INSERT INTO tbl_pic_user (emp_id, emp_name) VALUES ('$emp_id', '$emp_name')";
        $query = mysqli_query($link, $sql);
    
        if($query){
            $_SESSION['status'] = "Saved Successfully!";
            $_SESSION['status_code'] = "success";
            header("location: pic-list.php");
        // $msg_category = "<div class='alert alert-success alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button>Save successfully !</div>";
        }else{
            $_SESSION['status'] = "Data Failed!";
            $_SESSION['status_code'] = "error";
            header("location: pic-list.php");
        // $msg_category = "<div class='alert alert-danger alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button>Failed Save !</div>";
        }
    
    
    }

    ##___________________ update pic ___________________##
    if(isset($_POST['edit-pic'])){

        $pic_user_id  = $_POST['pic_user_id'];
        $emp_id = $_POST['emp_id'];
        $emp_name = $link -> real_escape_string($_POST['emp_name']);
        
        $query_run = mysqli_query($link, "UPDATE `tbl_pic_user` SET `emp_id` = '$emp_id', `emp_name` = '$emp_name' WHERE `pic_user_id` = '$pic_user_id'") or die(mysqli_error());
        
        if($query_run){
            $_SESSION['status'] = "Saved Successfully!";
            $_SESSION['status_code'] = "success";
            header("location: pic-list.php");
    
        // $msg_c_edit = "<div class='alert alert-success alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button> Category update successfully ! </div>";
        
        }else{
            $_SESSION['status'] = "Data Failed!";
            $_SESSION['status_code'] = "error";
            header("location: pic-list.php");
        // $msg_c_edit = "<div class='alert alert-danger alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button> Category failed update !</div>";
        }
    
    }

    ##___________________ delete pic ___________________##
    if(isset($_POST['delete_btn_set_pic'])){

        $del_id = $_POST['delete_id_pic'];
    
        $sql = "
        DELETE FROM tbl_pic_user WHERE pic_user_id   ='$del_id';";
        
        $res=mysqli_multi_query($link, $sql);
        header("location: pic-list.php");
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
                                    <li><span class="bread-blod">Person In Charge</span>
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
                                    <li><span class="bread-blod">Person In Charge</span>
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
                                <h1><i class="fa big-icon fa-windows"></i> Person In Charge</h1>
                            </div>
                        </div>
                        <div class="sparkline13-graph">
                            <div class="datatable-dashv1-list custom-datatable-overright">

                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="basic-login-inner"><br><br>
                                            <h3>Create New Person In Charge</h3><br>

                                            <?php echo $msg_category; ?>

                                            <form action="#" method="post">
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">Staff ID <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                            <input type="text" name="emp_id" id="emp_id" class="form-control"
                                                                placeholder="Employee ID" required/>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">Employee Name <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                            <input type="text" name="emp_name" id="emp_name" class="form-control"
                                                                placeholder="Employee Name" required/>
                                                        </div>
                                                    </div>
                                                </div>
                                               
                                                
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div class="btn-group project-list-ad">
                                                            <button type="submit" name="add-pic" class="btn btn-primary"><i
                                                                        class="fa fa-paper-plane"></i> Submit</button>
                                                               
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        <?php echo $msg_c_edit; ?>
                                        <table id="table" data-toggle="table" data-pagination="true" data-search="true"
                                            data-show-export="true" data-toolbar="#toolbar">
                                            <thead>
                                                <tr>
                                                    <!-- <th data-field="state" data-checkbox="true"></th> -->
                                                    <th>ID</th>
                                                    <th>Employee ID</th>
                                                    <th>Employee Name</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                
                                                <?php

                                                    $result = mysqli_query($link, "SELECT * FROM tbl_pic_user");
                                                    $count = 0;

                                                    if(mysqli_num_rows($result) > 0){

                                                    while($rowu = mysqli_fetch_array($result)){
                                                        $count++;
                                                ?>
                                                <tr>
                                                    <!-- <td></td> -->
                                                    <td><?php echo $count; ?></td>
                                                    <td><?php echo $rowu['emp_id']; ?></td>
                                                    <td><?php echo $rowu['emp_name']; ?></td>
                                                    <td>
                                                        <a href="#" title="edit" class="btn btn-primary" data-toggle="modal" data-target="#myModalPIC<?php echo $rowu['pic_user_id'] ?>"><i class="fa fa-edit"></i></a> 
                            
                                                        <input type="hidden" class="delete_id_value_pic" value="<?php echo $rowu['pic_user_id']; ?>">
                                                        <a href="javascript:void(0)" title="delete" onClick="deletepic(<?php echo $rowu['pic_user_id']; ?>)" type="button" class="btn btn-danger delete_btn_ajax_pic"><i class="fa fa-trash"></i></a>

                                                    </td>
                                                    
                                                </tr>

                                                <!-- model popup edit user -->
                                                <!-- The Modal -->
                                                <div class="modal fade" id="myModalPIC<?php echo $rowu['pic_user_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <!-- Modal Header -->
                                                            <div class="modal-header">
                                                            <h4 class="modal-title">Edit Person In Charge</h4>
                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                            </div>

                                                            <form method="post" action="">
                                                        
                                                            <!-- Modal body -->
                                                            <div class="modal-body">
                                                                <input name="pic_user_id" type="hidden" class="form-control" id="pic_user_id" value="<?php echo $rowu['pic_user_id']; ?>">
                                                                
                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label">Staff ID <span class="required">*</span></label>
                                                                    <div class="col-sm-10">
                                                                        <input name="emp_id" type="text" class="form-control" value="<?php echo $rowu['emp_id']; ?>" id="emp_id" required>
                                                                    </div>
                                                                </div>

                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label">Employee Name <span class="required">*</span></label>
                                                                    <div class="col-sm-10">
                                                                        <input name="emp_name" type="text" class="form-control" value="<?php echo $rowu['emp_name']; ?>" id="emp_name" required>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                                
                                                            <!-- Modal footer -->
                                                            <div class="modal-footer">
                                                                <button type="submit" name="edit-pic" class="btn btn-primary">Save Changes</button>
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

    <!-- delete category -->
    <script>

        function deletepic(pic_user_id)
        {
            //e.preventDefault();
            var deleteid = pic_user_id;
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
                    url: "pic-list.php",
                    data: {
                    "delete_btn_set_pic": 1,
                    "delete_id_pic": deleteid,
                    },
                    success: function (response) {
                    swal("Data Deleted Successfully!", {
                        icon: "success",
                    }).then((result) => {
                        // location.reload();
                        window.location='pic-list.php'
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