<!doctype html>
<html class="no-js" lang="en">

<?php include 'includes/header.php' ?>

<body class="materialdesign">

    <?php include 'includes/sidebar.php' ?>
    <?php include 'includes/topbar.php' ?>
    <?php include '../database/define.php' ?>
    <?php include 'includes/mobile-menu.php' ?>
    
    <?php
    ## ___________________create category process___________________ ##
    if(isset($_POST['add-category'])){

        $category_name = $link -> real_escape_string($_POST['category_name']);
        $category_description = $link -> real_escape_string($_POST['category_description']);
    
        $sql = "INSERT INTO tbl_category (category_name, category_description) VALUES ('$category_name', '$category_description')";
        $query = mysqli_query($link, $sql);
    
        if($query){
            $_SESSION['status'] = "Saved Successfully!";
            $_SESSION['status_code'] = "success";
            header("location: category.php");
       
        }else{
            $_SESSION['status'] = "Data Failed!";
            $_SESSION['status_code'] = "error";
            header("location: category.php");
       
        }
    
    
    }

    ##___________________ update category ___________________##
    if(isset($_POST['edit-category'])){

        $cId = $_POST['cId'];
        $category_name = $link -> real_escape_string($_POST['category_name']);
        $category_description = $link -> real_escape_string($_POST['category_description']);
        
        $query_run = mysqli_query($link, "UPDATE `tbl_category` SET `category_name` = '$category_name', `category_description` = '$category_description' WHERE `cId` = '$cId'") or die(mysqli_error());
        
        if($query_run){
            $_SESSION['status'] = "Saved Successfully!";
            $_SESSION['status_code'] = "success";
            header("location: category.php");
        
        }else{
            $_SESSION['status'] = "Data Failed!";
            $_SESSION['status_code'] = "error";
            header("location: category.php");
       
        }
    
    }

    ##___________________ delete category ___________________##
    if(isset($_POST['delete_btn_set_category'])){

        $del_id = $_POST['delete_id_category'];
    
        $sql = "
        DELETE FROM tbl_category WHERE cId  ='$del_id';
        DELETE FROM so_project WHERE categoryId ='$del_id';";
        
        $res=mysqli_multi_query($link, $sql);
        header("location: category.php");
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
                                    <li><span class="bread-blod">Category</span>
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
                                    <li><span class="bread-blod">Category</span>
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
                                <h1><i class="fa big-icon fa-windows"></i> Category</h1>
                            </div>
                        </div>
                        <div class="sparkline13-graph">
                            <div class="datatable-dashv1-list custom-datatable-overright">

                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="basic-login-inner"><br><br>
                                            <h3>Create New Category</h3><br>

                                            <?php echo $msg_category; ?>

                                            <form action="#" method="post">
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">Category Name <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                            <input type="text" name="category_name" id="category_name" class="form-control"
                                                                placeholder="Category name" required/>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">Description</label>
                                                        <div class="col-lg-12">
                                                            <textarea class="form-control" name="category_description" id="category_description" placeholder="ex. description."></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div class="btn-group project-list-ad">
                                                            <button type="submit" name="add-category" class="btn btn-primary"><i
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
                                                    <th>ID</th>
                                                    <th>Category Name</th>
                                                    <th>Description</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                
                                                <?php

                                                    $result = mysqli_query($link, "SELECT * FROM tbl_category");
                                                    $count = 0;

                                                    if(mysqli_num_rows($result) > 0){

                                                    while($rowu = mysqli_fetch_array($result)){
                                                        $count++;
                                                ?>
                                                <tr>
                                                    <td><?php echo $count; ?></td>
                                                    <td><?php echo $rowu['category_name']; ?></td>
                                                    <td><?php echo $rowu['category_description']; ?></td>
                                                    <td>
                                                        <a href="#" title="edit" class="btn btn-primary" data-toggle="modal" data-target="#myModalCategory<?php echo $rowu['cId'] ?>"><i class="fa fa-edit"></i></a> 
                            
                                                        <input type="hidden" class="delete_id_value_category" value="<?php echo $rowu['cId']; ?>">
                                                        <a href="javascript:void(0)" title="delete" onClick="deletecategory(<?php echo $rowu['cId']; ?>)" type="button" class="btn btn-danger delete_btn_ajax_category"><i class="fa fa-trash"></i></a>

                                                    </td>
                                                    
                                                </tr>

                                                <!-- model popup edit user -->
                                                <!-- The Modal -->
                                                <div class="modal fade" id="myModalCategory<?php echo $rowu['cId'] ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <!-- Modal Header -->
                                                            <div class="modal-header">
                                                            <h4 class="modal-title">Edit Category</h4>
                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                            </div>

                                                            <form method="post" action="">
                                                        
                                                            <!-- Modal body -->
                                                            <div class="modal-body">
                                                                <input name="cId" type="hidden" class="form-control" id="cId" value="<?php echo $rowu['cId']; ?>">
                                                                
                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label">Category Name <span class="required">*</span></label>
                                                                    <div class="col-sm-10">
                                                                        <input name="category_name" type="text" class="form-control" value="<?php echo $rowu['category_name']; ?>" style="text-transform: capitalize;" id="category_name" required>
                                                                    </div>
                                                                </div>

                                                                <div class="row mb-3">
                                                                    <label for="username" class="col-sm-2 col-form-label"> Description</label>
                                                                    <div class="col-sm-10">
                                                                        <textarea id="category_description" class="form-control" name="category_description" rows="5" cols="100" style="text-transform: capitalize;"><?php echo $rowu['category_description']; ?></textarea>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                                
                                                            <!-- Modal footer -->
                                                            <div class="modal-footer">
                                                                <button type="submit" name="edit-category" class="btn btn-primary">Save Changes</button>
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

        function deletecategory(cId)
        {
            //e.preventDefault();
            var deleteid = cId;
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
                    url: "category.php",
                    data: {
                    "delete_btn_set_category": 1,
                    "delete_id_category": deleteid,
                    },
                    success: function (response) {
                    swal("Data Deleted Successfully!", {
                        icon: "success",
                    }).then((result) => {
                        // location.reload();
                        window.location='category.php'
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