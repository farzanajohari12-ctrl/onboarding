<?php include_once '../database/db.php';
$idm = $_SESSION["idm"]; 

## _________role user _______________##
$sql ="SELECT * FROM tbl_user WHERE idm='".$idm."'";
$res = mysqli_query($link, $sql);
$row=mysqli_fetch_array($res);
$role = $row["role"];

?>

            <?php
            if($role == "2"){
                ?>
                 <!-- Mobile Menu start -->
                <div class="mobile-menu-area">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="mobile-menu">
                                    <nav id="dropdown">
                                        <ul class="mobile-menu-nav">
                                            <li><a data-toggle="collapse" data-target="#Charts" href="index.php">Dashboard <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                                
                                            </li>
                                            <li><a data-toggle="collapse" data-target="#Tablesmob" href="#">Project Management <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                                <ul id="Tablesmob" class="collapse dropdown-header-top">
                                                    <li><a href="projects.php">Create Project</a>
                                                    </li>
                                                    <li><a data-toggle="collapse" data-target="#Tablesmobf" href="#">Fronix Sdn Bhd <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                                        <ul id="Tablesmobf" class="collapse dropdown-header-top">
                                                            
                                                            <li><a href="fronix-project.php">Project</a>
                                                            </li>
                                                            <li><a href="fronix-poc.php">POC</a>
                                                            </li>
                                                        </ul>
                                                    </li>
                                                    <li><a data-toggle="collapse" data-target="#Tablesmobi" href="#">Intra Logyc Sdn Bhd <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                                        <ul id="Tablesmobi" class="collapse dropdown-header-top">
                                                            
                                                            <li><a href="intralogyc-project.php">Project</a>
                                                            </li>
                                                            <li><a href="intralogyc-poc.php">POC</a>
                                                            </li>
                                                        </ul>
                                                    </li>
                                                
                                                    
                                                </ul>
                                            </li>
                                            <li><a data-toggle="collapse" data-target="#others" href="user-report.php">User Reports <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            
                                            </li>
                                            <li><a data-toggle="collapse" data-target="#others" href="status-report.php">Status Reports <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            
                                            </li>
                                            
                                            
                                            
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Mobile Menu end -->
                <?php
            }else if($role == "1"){
                ?>
                 <!-- Mobile Menu start -->
                 <div class="mobile-menu-area">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="mobile-menu">
                                    <nav id="dropdown">
                                        <ul class="mobile-menu-nav">
                                            <li><a data-toggle="collapse" data-target="#Charts" href="index.php">Dashboard <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                                
                                            </li>
                                            <li><a data-toggle="collapse" data-target="#Tablesmobu" href="#">Users <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                                <ul id="Tablesmobu" class="collapse dropdown-header-top">
                                                    <li><a href="user-list.php">User List</a>
                                                    </li>
                                                    <li><a href="role.php">Role Management</a>
                                                    </li>
                                                   
                                                   
                                                </ul>
                                            </li>
                                            <li><a data-toggle="collapse" data-target="#others" href="category.php">Category <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            
                                            </li>
                                            <li><a data-toggle="collapse" data-target="#Tablesmob" href="#">Project Management <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                                <ul id="Tablesmob" class="collapse dropdown-header-top">
                                                    <li><a href="projects.php">Create Project</a>
                                                    </li>
                                                    <li><a data-toggle="collapse" data-target="#Tablesmobf" href="#">Fronix Sdn Bhd <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                                        <ul id="Tablesmobf" class="collapse dropdown-header-top">
                                                            
                                                            <li><a href="fronix-project.php">Project</a>
                                                            </li>
                                                            <li><a href="fronix-poc.php">POC</a>
                                                            </li>
                                                        </ul>
                                                    </li>
                                                    <li><a data-toggle="collapse" data-target="#Tablesmobi" href="#">Intra Logyc Sdn Bhd <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                                        <ul id="Tablesmobi" class="collapse dropdown-header-top">
                                                            
                                                            <li><a href="intralogyc-project.php">Project</a>
                                                            </li>
                                                            <li><a href="intralogyc-poc.php">POC</a>
                                                            </li>
                                                        </ul>
                                                    </li>
                                                
                                                    
                                                </ul>
                                            </li>
                                            <li><a data-toggle="collapse" data-target="#others" href="user-report.php">User Reports <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            
                                            </li>
                                            <li><a data-toggle="collapse" data-target="#others" href="status-report.php">Status Reports <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            
                                            </li>
                                            <li><a data-toggle="collapse" data-target="#Tablesmobld" href="#">System Setting <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                                <ul id="Tablesmobld" class="collapse dropdown-header-top">
                                                    <li><a href="ldap-setting.php">LDAP Setting</a>
                                                    </li>
                                                    <li><a href="email-setting.php">Email Setting</a>
                                                    </li>
                                                   
                                                   
                                                </ul>
                                            </li>
                                            
                                            
                                            
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Mobile Menu end -->

                <?php
            }else if($role == "3" || $role == "4" || $role == "5" || $role == "6"){
                ?>
                 <!-- Mobile Menu start -->
                 <div class="mobile-menu-area">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="mobile-menu">
                                    <nav id="dropdown">
                                        <ul class="mobile-menu-nav">
                                            <li><a data-toggle="collapse" data-target="#Charts" href="index.php">Dashboard <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                                
                                            </li>
                                            <li><a data-toggle="collapse" data-target="#Tablesmob" href="#">Project Management <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                                <ul id="Tablesmob" class="collapse dropdown-header-top">
                                                    <li><a href="projects.php">Create Project</a>
                                                    </li>
                                                    <li><a data-toggle="collapse" data-target="#Tablesmobf" href="#">Fronix Sdn Bhd <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                                        <ul id="Tablesmobf" class="collapse dropdown-header-top">
                                                            
                                                            <li><a href="fronix-project.php">Project</a>
                                                            </li>
                                                            <li><a href="fronix-poc.php">POC</a>
                                                            </li>
                                                        </ul>
                                                    </li>
                                                    <li><a data-toggle="collapse" data-target="#Tablesmobi" href="#">Intra Logyc Sdn Bhd <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                                        <ul id="Tablesmobi" class="collapse dropdown-header-top">
                                                            
                                                            <li><a href="intralogyc-project.php">Project</a>
                                                            </li>
                                                            <li><a href="intralogyc-poc.php">POC</a>
                                                            </li>
                                                        </ul>
                                                    </li>
                                                
                                                    
                                                </ul>
                                            </li>
                                            <li><a data-toggle="collapse" data-target="#others" href="user-report.php">User Reports <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            
                                            </li>
                                            <li><a data-toggle="collapse" data-target="#others" href="status-report.php">Status Reports <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            
                                            </li>
                                            
                                            
                                            
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Mobile Menu end -->
                <?php
            }else{
                ?>
                 <!-- Mobile Menu start -->
                 <div class="mobile-menu-area">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="mobile-menu">
                                    <nav id="dropdown">
                                        <ul class="mobile-menu-nav">
                                            <li><a data-toggle="collapse" data-target="#Charts" href="index.php">Dashboard <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                                
                                            </li>
                                            <li><a data-toggle="collapse" data-target="#Tablesmob" href="#">Project Management <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                                <ul id="Tablesmob" class="collapse dropdown-header-top">
                                                    <li><a href="projects.php">Create Project</a>
                                                    </li>
                                                    <li><a data-toggle="collapse" data-target="#Tablesmobf" href="#">Fronix Sdn Bhd <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                                        <ul id="Tablesmobf" class="collapse dropdown-header-top">
                                                            
                                                            <li><a href="fronix-project.php">Project</a>
                                                            </li>
                                                            <li><a href="fronix-poc.php">POC</a>
                                                            </li>
                                                        </ul>
                                                    </li>
                                                    <li><a data-toggle="collapse" data-target="#Tablesmobi" href="#">Intra Logyc Sdn Bhd <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                                        <ul id="Tablesmobi" class="collapse dropdown-header-top">
                                                            
                                                            <li><a href="intralogyc-project.php">Project</a>
                                                            </li>
                                                            <li><a href="intralogyc-poc.php">POC</a>
                                                            </li>
                                                        </ul>
                                                    </li>
                                                
                                                    
                                                </ul>
                                            </li>
                                            <li><a data-toggle="collapse" data-target="#others" href="user-report.php">User Reports <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            
                                            </li>
                                            <li><a data-toggle="collapse" data-target="#others" href="status-report.php">Status Reports <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            
                                            </li>
                                            
                                            
                                            
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Mobile Menu end -->
                <?php
            }
            ?>
           