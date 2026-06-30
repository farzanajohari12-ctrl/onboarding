<!doctype html>
<html class="no-js" lang="en">

<?php include 'includes/header.php' ?>

<body class="materialdesign">

    <?php include 'includes/sidebar.php' ?>
    <?php include 'includes/topbar.php' ?>
    <?php include '../database/define.php' ?>
    <?php include 'includes/mobile-menu.php' ?>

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
                                    <div class="col-lg-4 col-lg-offset-4">
                                        <div class="basic-login-inner"><br><br>
                                            <h3>LDAP Testing</h3><br>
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

                $ldap_columns = NULL;
                $ldap_connection = NULL;
                $ldap_password = trim($row11['setting_value']);

                $ldap_username = trim($row1['setting_value']);

                if($row111['setting_value'] !="" && $ldap_password !="" && $ldap_username !="") 
                {  
                  
                  $ldap_connection = ldap_connect(trim($row111['setting_value']));

                  if (FALSE === $ldap_connection){
                  echo ("<p>Failed to connect to the LDAP server</p>");
                  }
                  
                  ldap_set_option($ldap_connection, LDAP_OPT_PROTOCOL_VERSION, 3) or die('Unable to set LDAP protocol version');
                  ldap_set_option($ldap_connection, LDAP_OPT_REFERRALS, 0); // We need this for doing an LDAP search.

                  if (TRUE !== @ldap_bind($ldap_connection, $ldap_username, $ldap_password)){
                  echo ('<p>Failed to bind to LDAP server.</p>');
                  }
                  else{
                  echo ('<p>Connected to LDAP server.</p>');
                  }
                }
                ?>
          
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