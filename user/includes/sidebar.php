<?php include_once '../database/db.php' ?>
<?php include '../database/define.php' ?>

<?php  
    $idm = $_SESSION["idm"]; 
    $active_time =  $_SESSION["Active_time"];
?>


<?php
    ## _________remove all SESSION _______________##
    // Check if the 'idm' session variable is not set
    if(!isset($_SESSION["idm"])){
        ?>
        <script>
            alert('You re not logged in.'); // Display an alert message
        </script>
        <?php
        
        header('Location: ../index.php');   // Redirect to the login page
        exit;   // Exit the script
    }

    ## _________role user _______________##
    // Query user information based on the 'idm' session variable
    $sql ="SELECT * FROM tbl_user WHERE idm='".$idm."'";
    $res = mysqli_query($link, $sql);
    $row=mysqli_fetch_array($res);
    $role = $row["role"];

   
?>

<div class="wrapper-pro">
    <!-- Left sidebar navigation menu -->
    <div class="left-sidebar-pro">
        <nav id="sidebar">
            <div class="sidebar-header">
                <!-- Display user profile image and information -->
            <?php
                $select = "SELECT * FROM image_profile WHERE piuserId='$idm' ORDER BY piId DESC LIMIT 1";
                $sql1 = mysqli_query($link, $select);
                $rowImg = mysqli_fetch_assoc($sql1);

                if(!empty($rowImg['profile_img'])){
                $img = "../img/profile/" . $rowImg['profile_img'];
                }else{
                $img = "../img/profile/person.jpg";
                }


            ?>
                <a href="#"><img src="<?php echo $img; ?>" style="height: 80px; width: 80px;" alt="" /></a>

                <h3 class="name-break"><?php echo $fullname; ?></h3>
                <p><?php echo $designation; ?></p>
                <strong>FM</strong>
                
            </div>
        
            <div class="left-custom-menu-adp-wrap">
                <?php
                    // Query user permissions and sidebar items based on the user's role
                    $list = mysqli_query($link, "SELECT * FROM tbl_permission JOIN tbl_sidebar ON tbl_permission.permission_name=tbl_sidebar.sidebar_id WHERE permission_role='$role' GROUP BY sidebar_name ORDER BY sidebar_id ASC");
                    $count = 0;

                    if(mysqli_num_rows($list) > 0){
                        while($row = mysqli_fetch_array($list)){
                            // Display navigation items based on the user's permissions and role
                        
                        
                        
                ?>
                <ul class="nav navbar-nav left-sidebar-menu-pro">
                    
                    <?php
                        if($row['sidebar_id'] == "1"){
                        ?>
                            <li class="nav-item">
                            <a href="<?php echo $row['link']; ?>" ><i class="fa big-icon <?php echo $row['icon']; ?>"></i> <span class="mini-dn"><?php echo $row['sidebar_name']; ?></span> </span></a>
                        </li>
                        <?php
                        }
                    ?>

                   

                    <?php
                        if($row['sidebar_id'] == "8"){
                            ?>
                            <li class="nav-item">
                                <a href="<?php echo $row['link']; ?>" ><i class="fa big-icon <?php echo $row['icon']; ?>"></i> <span class="mini-dn"><?php echo $row['sidebar_name']; ?></span> </span></a>
                            </li>
                            <?php


                        }
                    ?>

                    <?php
                        if($row['sidebar_id'] == "5" && $role == "2"){
                        ?>
                            <li class="nav-item">
                                <a href="#reports" data-toggle="collapse" aria-expanded="false"><i class="fa big-icon <?php echo $row['icon']; ?>"></i> <span class="mini-dn"><?php echo $row['sidebar_name']; ?></span> <i class="fa fa-chevron-down ms-auto"></i></a>
                                <ul class="collapse list-unstyled" id="reports">
                                    <li><a href="user-report.php"><span><i class="fa fa-arrow-right"></i> User Report </span></a></li>
                                    <li><a href="status-report-user.php"><span><i class="fa fa-arrow-right"></i> Status Report</span></a></li>
                                    <li><a href="project-report.php"><span><i class="fa fa-arrow-right"></i> Project Report</span></a></li>
                                    
                                    
                                </ul>
                            </li>
                        <?php
                        }else if($row['sidebar_id'] == "5" && $role == "1"){
                            ?>
                                <li class="nav-item">
                                <a href="#reports" data-toggle="collapse" aria-expanded="false"><i class="fa big-icon <?php echo $row['icon']; ?>"></i> <span class="mini-dn"><?php echo $row['sidebar_name']; ?></span> <i class="fa fa-chevron-down ms-auto"></i></a>
                                <ul class="collapse list-unstyled" id="reports">
                                    <li><a href="user-report.php"><span><i class="fa fa-arrow-right"></i> User Report </span></a></li>
                                    <li><a href="status-report.php"><span><i class="fa fa-arrow-right"></i> Status Report</span></a></li>
                                    <li><a href="project-report.php"><span><i class="fa fa-arrow-right"></i> Project Report</span></a></li>
                                    
                                    
                                </ul>
                            </li>
                            <?php
                        }else if($row['sidebar_id'] == "5" && $role == "3"){
                            ?>
                               <li class="nav-item">
                                <a href="#reports" data-toggle="collapse" aria-expanded="false"><i class="fa big-icon <?php echo $row['icon']; ?>"></i> <span class="mini-dn"><?php echo $row['sidebar_name']; ?></span> <i class="fa fa-chevron-down ms-auto"></i></a>
                                <ul class="collapse list-unstyled" id="reports">
                                    <li><a href="user-report.php"><span><i class="fa fa-arrow-right"></i> User Report </span></a></li>
                                    <li><a href="status-report.php"><span><i class="fa fa-arrow-right"></i> Status Report</span></a></li>
                                    <li><a href="project-report.php"><span><i class="fa fa-arrow-right"></i> Project Report</span></a></li>
                                    
                                    
                                </ul>
                            </li>
                            <?php
                        }else if($row['sidebar_id'] == "5" && $role == "4"){
                            ?>
                               <li class="nav-item">
                                <a href="#reports" data-toggle="collapse" aria-expanded="false"><i class="fa big-icon <?php echo $row['icon']; ?>"></i> <span class="mini-dn"><?php echo $row['sidebar_name']; ?></span> <i class="fa fa-chevron-down ms-auto"></i></a>
                                <ul class="collapse list-unstyled" id="reports">
                                    <li><a href="user-report.php"><span><i class="fa fa-arrow-right"></i> User Report </span></a></li>
                                    <li><a href="status-report.php"><span><i class="fa fa-arrow-right"></i> Status Report</span></a></li>
                                    <li><a href="project-report.php"><span><i class="fa fa-arrow-right"></i> Project Report</span></a></li>
                                    
                                    
                                </ul>
                            </li>
                            <?php
                        }else if($row['sidebar_id'] == "5" && $role == "5"){
                            ?>
                               <li class="nav-item">
                                <a href="#reports" data-toggle="collapse" aria-expanded="false"><i class="fa big-icon <?php echo $row['icon']; ?>"></i> <span class="mini-dn"><?php echo $row['sidebar_name']; ?></span> <i class="fa fa-chevron-down ms-auto"></i></a>
                                <ul class="collapse list-unstyled" id="reports">
                                    <li><a href="user-report.php"><span><i class="fa fa-arrow-right"></i> User Report </span></a></li>
                                    <li><a href="status-report.php"><span><i class="fa fa-arrow-right"></i> Status Report</span></a></li>
                                    <li><a href="project-report.php"><span><i class="fa fa-arrow-right"></i> Project Report</span></a></li>
                                    
                                    
                                </ul>
                            </li>
                            <?php
                        }else if($row['sidebar_id'] == "5" && $role == "6"){
                            ?>
                                <li class="nav-item">
                                <a href="#reports" data-toggle="collapse" aria-expanded="false"><i class="fa big-icon <?php echo $row['icon']; ?>"></i> <span class="mini-dn"><?php echo $row['sidebar_name']; ?></span> <i class="fa fa-chevron-down ms-auto"></i></a>
                                <ul class="collapse list-unstyled" id="reports">
                                    <li><a href="user-report.php"><span><i class="fa fa-arrow-right"></i> User Report </span></a></li>
                                    <li><a href="status-report.php"><span><i class="fa fa-arrow-right"></i> Status Report</span></a></li>
                                    <li><a href="project-report.php"><span><i class="fa fa-arrow-right"></i> Project Report</span></a></li>
                                    
                                    
                                </ul>
                            </li>
                            <?php
                        }else if($row['sidebar_id'] == "5" && $role == "7"){
                            ?>
                               <li class="nav-item">
                                <a href="#reports" data-toggle="collapse" aria-expanded="false"><i class="fa big-icon <?php echo $row['icon']; ?>"></i> <span class="mini-dn"><?php echo $row['sidebar_name']; ?></span> <i class="fa fa-chevron-down ms-auto"></i></a>
                                <ul class="collapse list-unstyled" id="reports">
                                    <li><a href="user-report.php"><span><i class="fa fa-arrow-right"></i> User Report </span></a></li>
                                    <li><a href="status-reports.php"><span><i class="fa fa-arrow-right"></i> Status Report</span></a></li>
                                    <li><a href="project-report.php"><span><i class="fa fa-arrow-right"></i> Project Report</span></a></li>
                                    
                                    
                                </ul>
                            </li>
                            <?php
                        }else if($row['sidebar_id'] == "5"){
                            ?>
                               <li class="nav-item">
                                <a href="#reports" data-toggle="collapse" aria-expanded="false"><i class="fa big-icon <?php echo $row['icon']; ?>"></i> <span class="mini-dn"><?php echo $row['sidebar_name']; ?></span> <i class="fa fa-chevron-down ms-auto"></i></a>
                                <ul class="collapse list-unstyled" id="reports">
                                    <li><a href="user-report.php"><span><i class="fa fa-arrow-right"></i> User Report </span></a></li>
                                    <li><a href="status-report.php"><span><i class="fa fa-arrow-right"></i> Status Report</span></a></li>
                                    <li><a href="project-report.php"><span><i class="fa fa-arrow-right"></i> Project Report</span></a></li>
                                    
                                    
                                </ul>
                            </li>
                            <?php
                        }
                    ?>

                    <?php
                        if($row['sidebar_id'] == "2"){
                            ?>
                                <li class="nav-item">
                                <a href="#user" data-toggle="collapse" aria-expanded="false"><i class="fa big-icon <?php echo $row['icon']; ?>"></i> <span class="mini-dn"><?php echo $row['sidebar_name']; ?></span> <i class="fa fa-chevron-down ms-auto"></i></a>
                                <ul class="collapse list-unstyled" id="user">
                                    <li><a href="user-list.php"><span><i class="fa fa-arrow-right"></i> User List </span></a></li>
                                    <li><a href="role.php"><span><i class="fa fa-arrow-right"></i> Role Management</span></a></li>
                                    
                                    
                                </ul>
                            </li>
                            <?php
                        }
                    ?>

                    <?php 
                        if($row['sidebar_id'] == "3"){
                        ?>
                        <li class="nav-item" >
                            <a href="#projectsetting" data-toggle="collapse" aria-expanded="false"><i class="fa big-icon <?php echo $row['icon']; ?>"></i> <span class="mini-dn"><?php echo $row['sidebar_name']; ?></span> <i class="fa fa-chevron-down ms-auto"></i></a>
                            <ul class="collapse list-unstyled" id="projectsetting">
                                <li><a href="category.php"><span><i class="fa fa-arrow-right"></i> Category</span></a></li>
                                <li><a href="end-user-list.php"><span><i class="fa fa-arrow-right"></i> End User List </span></a></li>
                                <!-- <li><a href="pic-list.php"><span><i class="fa fa-arrow-right"></i> PIC List </span></a></li> -->
                                
                            </ul>
                        </li>
                    <?php
                    }
                    ?>

                    <?php 
                    if($row['sidebar_id'] == "4"){
                    ?>
                    <li>
                        <a href="#project" data-toggle="collapse" aria-expanded="false"><i class="fa big-icon <?php echo $row['icon']; ?>"></i> <span class="mini-dn"><?php echo $row['sidebar_name']; ?></span> <i class="fa fa-chevron-down ms-auto"></i></a>
                        <ul class="collapse list-unstyled" id="project">
                            <?php
                                if($role != "7"){
                                    ?>
                                        <li><a href="projects.php"><span><i class="fa fa-plus"></i> Create Project</span></a></li>
                                    <?php
                                }else if($role == "7"){
                                    ?>
                                        <li><a href="projects.php"><span><i class="fa fa-circle"></i> List Of Project</span></a></li>
                                    <?php
                                }
                            ?>
                            
                            
                            <li>
                                <a href="#projectf" data-toggle="collapse" aria-expanded="false"><i class="fa big-icon fa-arrow-right"></i> <span class="mini-dn">Fronix Sdn Bhd</span> <i class="fa fa-chevron-down ms-auto"></i></a>
                                <ul class="collapse list-unstyled" id="projectf">
                                    <li><a href="fronix-project.php"><span><i class="fa fa-circle"></i>  Project </span></a></li>
                                    <li><a href="fronix-poc.php"><span><i class="fa fa-circle"></i>  POC</span></a></li>
                                    <?php if($role != "7"){
                                    ?>
                                        <li><a href="fronix-project-without-service.php"><span><i class="fa fa-circle"></i> Project Without Service</span></a></li>
                                    <?php
                                    }
                                    ?>
                                
                                </ul>
                            </li>
                            <li>
                                <a href="#projecti" data-toggle="collapse" aria-expanded="false"><i class="fa big-icon fa-arrow-right"></i> <span class="mini-dn">Intra Logyc Sdn Bhd</span> <i class="fa fa-chevron-down ms-auto"></i></a>
                                <ul class="collapse list-unstyled" id="projecti">
                                    <li><a href="intralogyc-project.php"><span><i class="fa fa-circle"></i> Project </span></a></li>
                                    <li><a href="intralogyc-poc.php"><span><i class="fa fa-circle"></i> POC</span></a></li>
                                    <?php if($role != "7"){
                                    ?>
                                        <li><a href="intralogyc-project-without-service.php"><span><i class="fa fa-circle"></i> Project Without Service</span></a></li>
                                    <?php
                                    }
                                    ?>
                                
                                </ul>
                            </li>
                        
                        </ul>
                    </li>
                    <?php
                    }
                    ?>

                    


                    <?php 
                        if($row['sidebar_id'] == "7"){
                        ?>
                        <li class="nav-item" >
                            <a href="#setting" data-toggle="collapse" aria-expanded="false"><i class="fa big-icon <?php echo $row['icon']; ?>"></i> <span class="mini-dn"><?php echo $row['sidebar_name']; ?></span> <i class="fa fa-chevron-down ms-auto"></i></a>
                            <ul class="collapse list-unstyled" id="setting">
                                <li><a href="ldap-setting.php"><span><i class="fa fa-arrow-right"></i> LDAP Setting</span></a></li>
                                <li><a href="email-setting.php"><span><i class="fa fa-arrow-right"></i> Email Setting </span></a></li>
                                
                            </ul>
                        </li>
                    <?php
                    }
                    ?>

                    <?php
                        if($row['sidebar_id'] == "9"){
                            ?>
                            <li class="nav-item">
                                <a href="<?php echo $row['link']; ?>" ><i class="fa big-icon <?php echo $row['icon']; ?>"></i> <span class="mini-dn"><?php echo $row['sidebar_name']; ?></span> </span></a>
                            </li>
                            <?php


                        }
                    ?>

                    <?php
                        if($row['sidebar_id'] == "10"){
                            ?>
                            <li class="nav-item">
                                <a href="<?php echo $row['link']; ?>" ><i class="fa big-icon <?php echo $row['icon']; ?>"></i> <span class="mini-dn"><?php echo $row['sidebar_name']; ?></span> </span></a>
                            </li>
                            <?php


                        }
                    ?>

                    
                    
                    
                </ul>
                <?php
                    }
                }
                ?>
            </div>
                    
            
        </nav>
    </div>
