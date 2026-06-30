<!doctype html>
<html class="no-js" lang="en">

<?php include 'includes/header.php' ?>

<body class="materialdesign">

    <?php include 'includes/sidebar.php' ?>
    <?php include 'includes/topbar.php' ?>
    <?php include '../database/define.php' ?>
    <?php include 'includes/mobile-menu.php' ?>

    <?php
    // Update LDAP Setting
    if(isset($_POST['edit'])){
		
		
      $server = $_POST['server'];
      $username = $_POST['username'];
      $password = $_POST['password'];
	    $basedn = $_POST['basedn'];
	  
      $update1 = "UPDATE tbl_ldap_setting SET setting_value='$server' where setting_name='LDAP_SERVER'";
        $sql1 = mysqli_query($link, $update1);
      
      $update2 = "UPDATE tbl_ldap_setting SET setting_value='$username' where setting_name='LDAP_USERNAME'";
        $sql2 = mysqli_query($link, $update2);
      
      $update3 = "UPDATE tbl_ldap_setting SET setting_value='$password' where setting_name='LDAP_PASSWORD'";
        $sql3 = mysqli_query($link, $update3);
      
      $update4 = "UPDATE tbl_ldap_setting SET setting_value='$basedn' where setting_name='LDAP_BASEDN'";
        $sql4 = mysqli_query($link, $update4);

          if($sql1){
            $_SESSION['status'] = "Data Saved Successfully";
            $_SESSION['status_code'] = "success";
            header("location: details.php");

          }else{
            header('location: index.php');
          }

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
                                    <li><span class="bread-blod"> Settings</span>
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
                                    <li><span class="bread-blod"> Settings</span>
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
                                <h1><i class="fa big-icon fa-cog"></i> Settings</h1>
                            </div>
                        </div>
                        <div class="sparkline13-graph">
                            <div class="datatable-dashv1-list custom-datatable-overright">

                                <div class="row">
                                    <div class="col-lg-6 col-lg-offset-4">
                                        <div class="basic-login-inner"><br><br>
                                            <h3>LDAP Settings</h3><br>
                                            <?php echo $msg_ldap_setting; ?>
                                            <form action="ldap-setting.php" method="post">

                                                <?php
                                                    $select1 ="SELECT * FROM tbl_ldap_setting WHERE setting_name='LDAP_USERNAME'";
                                                    $sql1 = mysqli_query($link, $select1);
                                                    $row1 = mysqli_fetch_assoc($sql1);
                                                    
                                                    $select11 ="SELECT * FROM tbl_ldap_setting WHERE setting_name='LDAP_PASSWORD'";
                                                    $sql11 = mysqli_query($link, $select11);
                                                    $row11 = mysqli_fetch_assoc($sql11);
                                                    
                                                    $select111 ="SELECT * FROM tbl_ldap_setting WHERE setting_name='LDAP_SERVER'";
                                                    $sql111 = mysqli_query($link, $select111);
                                                    $row111 = mysqli_fetch_assoc($sql111);
                                                    
                                                    $select2 ="SELECT * FROM tbl_ldap_setting WHERE setting_name='LDAP_BASEDN'";
                                                    $sql2 = mysqli_query($link, $select2);
                                                    $row2 = mysqli_fetch_assoc($sql2);
                                                    
                                                ?>

                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">LDAP SERVER <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                        <input name="server" type="text" class="form-control" id="server" value="<?php echo $row111['setting_value']; ?>" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">LDAP USERNAME <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                        <input name="username" type="text" class="form-control" id="username" value="<?php echo $row1['setting_value']; ?>" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">LDAP PASSWORD <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                        <input name="password" type="password" class="form-control" id="password" value="<?php echo $row11['setting_value']; ?>" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <label style="float:left;padding-left:15px">LDAP BASE DN <span class="required">*</span></label>
                                                        <div class="col-lg-12">
                                                        <input name="basedn" type="text" class="form-control" id="basedn" value="<?php echo $row2['setting_value']; ?>" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group-inner">
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div class="btn-group project-list-ad">
                                                            <button type="submit" name="edit" class="btn btn-primary" style="margin-right: 10px;">Save Changes</button> 
					                                        <a type="submit" name="edit" class="btn btn-primary" href="ldapsyncconnect.php" target="_new" style="margin-right: 10px;">Test Connection</a>
					                                        <a type="submit" name="edit" class="btn btn-primary" href="ldapsync.php" target="_new" style="margin-right: 10px;">Sync LDAP Users</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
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
</body>

<script>
            localStorage.clear();
        </script>

</html>