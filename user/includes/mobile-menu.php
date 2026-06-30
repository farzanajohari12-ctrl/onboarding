
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
    /* CSS for desktop view (screens wider than a certain breakpoint) */
@media (min-width: 768px) {
  .nav.navbar-nav.mai-top-nav.header-right-menu {
    display: block; /* Display the menu for screens wider than 768px */
  }
}

/* CSS for mobile view (screens up to a certain breakpoint) */
@media (max-width: 767px) {
  .nav.navbar-nav.mai-top-nav.header-right-menu {
    display: none; /* Hide the menu for screens up to 767px wide (mobile view) */
  }
}

</style>
<?php

    // session_start();
    
    $idm = $_SESSION["idm"];
    // echo "Session idm: " . $idm; 

    ## _________role user _______________##
    // Query user information based on the 'idm' session variable
    $sql ="SELECT * FROM tbl_user WHERE idm='".$idm."'";
    $res = mysqli_query($link, $sql);
    $row=mysqli_fetch_array($res);
    $role = $row["role"];

?>

<?php 
    if($role == "1"){
        ?>
            <!-- Mobile Menu start -->
            <div class="mobile-menu-area">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mobile-padding">
                            <div class="mobile-menu">
                                <nav id="dropdown">
                                    <ul class="mobile-menu-nav">
                                        <li><a data-toggle="collapse" data-target="#Charts" href="index.php">Dashboard <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a></li>
                                        <li><a data-toggle="collapse" data-target="#demo" href="#">Users <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="demo" class="collapse dropdown-header-top">
                                                <li><a href="user-list.php">User List</a>
                                                </li>
                                                <li><a href="role.php">Role Management</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#others" href="#">Project Setting <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="others" class="collapse dropdown-header-top">
                                                <li><a href="category.php">Category</a>
                                                </li>
                                                <li><a href="end-user-list.php">End User List</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Miscellaneousmob" href="#">Project Management <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="Miscellaneousmob" class="collapse dropdown-header-top">
                                                <li><a href="projects.php">Create Project</a>
                                                </li>
                                                <!-- <li><a href="projects.php">List Of Project</a>
                                                </li> -->
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Chartsmob" href="#">Reports <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="Chartsmob" class="collapse dropdown-header-top">
                                                <li><a href="user-report.php">User Report</a>
                                                </li>
                                                <li><a href="status-report.php">Status Report</a>
                                                </li>
                                                <li><a href="project-report.php">Project Report</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Tablesmob" href="#">System Setting <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="Tablesmob" class="collapse dropdown-header-top">
                                                <li><a href="ldap-setting.php">LDAP Setting</a>
                                                </li>
                                                <li><a href="email-setting.php">Email Setting </a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#formsmob" href="my-activity.php">My Activity <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>   
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Appviewsmob" href="task.php">Task <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>  
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Pagemob" href="my-task.php">My Task <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Charts" href="../logout.php"><b>Logout</b> <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Mobile Menu end -->
        <?php
    }else if($role == "2"){
        ?>
            <!-- Mobile Menu start -->
            <div class="mobile-menu-area">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mobile-padding">
                            <div class="mobile-menu">
                                <nav id="dropdown">
                                    <ul class="mobile-menu-nav">
                                        <li><a data-toggle="collapse" data-target="#Charts" href="index.php">Dashboard <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a></li>
                                        <!-- <li><a data-toggle="collapse" data-target="#demo" href="#">Users <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="demo" class="collapse dropdown-header-top">
                                                <li><a href="user-list.php">User List</a>
                                                </li>
                                                <li><a href="role.php">Role Management</a>
                                                </li>
                                            </ul>
                                        </li> -->
                                        <li><a data-toggle="collapse" data-target="#others" href="#">Project Setting <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="others" class="collapse dropdown-header-top">
                                                <li><a href="category.php">Category</a>
                                                </li>
                                                <li><a href="end-user-list.php">End User List</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Miscellaneousmob" href="#">Project Management <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="Miscellaneousmob" class="collapse dropdown-header-top">
                                                <li><a href="projects.php">Create Project</a>
                                                </li>
                                                <!-- <li><a href="projects.php">List Of Project</a>
                                                </li> -->
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Chartsmob" href="#">Reports <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="Chartsmob" class="collapse dropdown-header-top">
                                                <li><a href="user-report.php">User Report</a>
                                                </li>
                                                <li><a href="status-report-user.php">Status Report</a>
                                                </li>
                                                <li><a href="project-report.php">Project Report</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <!-- <li><a data-toggle="collapse" data-target="#Tablesmob" href="#">System Setting <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="Tablesmob" class="collapse dropdown-header-top">
                                                <li><a href="ldap-setting.php">LDAP Setting</a>
                                                </li>
                                                <li><a href="email-setting.php">Email Setting </a>
                                                </li>
                                            </ul>
                                        </li> -->
                                        <li><a data-toggle="collapse" data-target="#formsmob" href="my-activity.php">My Activity <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>   
                                        </li>
                                        <!-- <li><a data-toggle="collapse" data-target="#Appviewsmob" href="task.php">Task <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>  
                                        </li> -->
                                        <!-- <li><a data-toggle="collapse" data-target="#Pagemob" href="my-task.php">My Task <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                        </li> -->
                                        <li><a data-toggle="collapse" data-target="#Charts" href="../logout.php"><b>Logout</b> <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Mobile Menu end -->
        <?php
    }else if($role == "3"){
        ?>
            <!-- Mobile Menu start -->
            <div class="mobile-menu-area">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mobile-padding">
                            <div class="mobile-menu">
                                <nav id="dropdown">
                                    <ul class="mobile-menu-nav">
                                        <li><a data-toggle="collapse" data-target="#Charts" href="index.php">Dashboard <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a></li>
                                        <!-- <li><a data-toggle="collapse" data-target="#demo" href="#">Users <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="demo" class="collapse dropdown-header-top">
                                                <li><a href="user-list.php">User List</a>
                                                </li>
                                                <li><a href="role.php">Role Management</a>
                                                </li>
                                            </ul>
                                        </li> -->
                                        <!-- <li><a data-toggle="collapse" data-target="#others" href="#">Project Setting <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="others" class="collapse dropdown-header-top">
                                                <li><a href="category.php">Category</a>
                                                </li>
                                                <li><a href="end-user-list.php">End User List</a>
                                                </li>
                                            </ul>
                                        </li> -->
                                        <li><a data-toggle="collapse" data-target="#Miscellaneousmob" href="#">Project Management <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="Miscellaneousmob" class="collapse dropdown-header-top">
                                                <li><a href="projects.php">Create Project</a>
                                                </li>
                                                <!-- <li><a href="projects.php">List Of Project</a>
                                                </li> -->
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Chartsmob" href="#">Reports <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="Chartsmob" class="collapse dropdown-header-top">
                                                <li><a href="user-report.php">User Report</a>
                                                </li>
                                                <li><a href="status-report.php">Status Report</a>
                                                </li>
                                                <li><a href="project-report.php">Project Report</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <!-- <li><a data-toggle="collapse" data-target="#Tablesmob" href="#">System Setting <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="Tablesmob" class="collapse dropdown-header-top">
                                                <li><a href="ldap-setting.php">LDAP Setting</a>
                                                </li>
                                                <li><a href="email-setting.php">Email Setting </a>
                                                </li>
                                            </ul>
                                        </li> -->
                                        <!-- <li><a data-toggle="collapse" data-target="#formsmob" href="my-activity.php">My Activity <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>   
                                        </li> -->
                                        <!-- <li><a data-toggle="collapse" data-target="#Appviewsmob" href="task.php">Task <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>  
                                        </li> -->
                                        <!-- <li><a data-toggle="collapse" data-target="#Pagemob" href="my-task.php">My Task <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                        </li> -->
                                        <li><a data-toggle="collapse" data-target="#Charts" href="../logout.php"><b>Logout</b> <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Mobile Menu end -->
        <?php
    }else if($role == "4"){
        ?>
            <!-- Mobile Menu start -->
            <div class="mobile-menu-area">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mobile-padding">
                            <div class="mobile-menu">
                                <nav id="dropdown">
                                    <ul class="mobile-menu-nav">
                                        <li><a data-toggle="collapse" data-target="#Charts" href="index.php">Dashboard <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a></li>
                                        <!-- <li><a data-toggle="collapse" data-target="#demo" href="#">Users <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="demo" class="collapse dropdown-header-top">
                                                <li><a href="user-list.php">User List</a>
                                                </li>
                                                <li><a href="role.php">Role Management</a>
                                                </li>
                                            </ul>
                                        </li> -->
                                        <li><a data-toggle="collapse" data-target="#others" href="#">Project Setting <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="others" class="collapse dropdown-header-top">
                                                <li><a href="category.php">Category</a>
                                                </li>
                                                <li><a href="end-user-list.php">End User List</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Miscellaneousmob" href="#">Project Management <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="Miscellaneousmob" class="collapse dropdown-header-top">
                                                <li><a href="projects.php">Create Project</a>
                                                </li>
                                                <!-- <li><a href="projects.php">List Of Project</a>
                                                </li> -->
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Chartsmob" href="#">Reports <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="Chartsmob" class="collapse dropdown-header-top">
                                                <li><a href="user-report.php">User Report</a>
                                                </li>
                                                <li><a href="status-report.php">Status Report</a>
                                                </li>
                                                <li><a href="project-report.php">Project Report</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <!-- <li><a data-toggle="collapse" data-target="#Tablesmob" href="#">System Setting <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="Tablesmob" class="collapse dropdown-header-top">
                                                <li><a href="ldap-setting.php">LDAP Setting</a>
                                                </li>
                                                <li><a href="email-setting.php">Email Setting </a>
                                                </li>
                                            </ul>
                                        </li> -->
                                        <li><a data-toggle="collapse" data-target="#formsmob" href="my-activity.php">My Activity <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>   
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Appviewsmob" href="task.php">Task <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>  
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Pagemob" href="my-task.php">My Task <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Charts" href="../logout.php"><b>Logout</b> <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Mobile Menu end -->
        <?php
    }else if($role == "5"){
        ?>
            <!-- Mobile Menu start -->
            <div class="mobile-menu-area">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mobile-padding">
                            <div class="mobile-menu">
                                <nav id="dropdown">
                                    <ul class="mobile-menu-nav">
                                        <li><a data-toggle="collapse" data-target="#Charts" href="index.php">Dashboard <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a></li>
                                        <li><a data-toggle="collapse" data-target="#demo" href="#">Users <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="demo" class="collapse dropdown-header-top">
                                                <li><a href="user-list.php">User List</a>
                                                </li>
                                                <li><a href="role.php">Role Management</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#others" href="#">Project Setting <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="others" class="collapse dropdown-header-top">
                                                <li><a href="category.php">Category</a>
                                                </li>
                                                <li><a href="end-user-list.php">End User List</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Miscellaneousmob" href="#">Project Management <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="Miscellaneousmob" class="collapse dropdown-header-top">
                                                <li><a href="projects.php">Create Project</a>
                                                </li>
                                                <!-- <li><a href="projects.php">List Of Project</a>
                                                </li> -->
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Chartsmob" href="#">Reports <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="Chartsmob" class="collapse dropdown-header-top">
                                                <li><a href="user-report.php">User Report</a>
                                                </li>
                                                <li><a href="status-report.php">Status Report</a>
                                                </li>
                                                <li><a href="project-report.php">Project Report</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <!-- <li><a data-toggle="collapse" data-target="#Tablesmob" href="#">System Setting <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="Tablesmob" class="collapse dropdown-header-top">
                                                <li><a href="ldap-setting.php">LDAP Setting</a>
                                                </li>
                                                <li><a href="email-setting.php">Email Setting </a>
                                                </li>
                                            </ul>
                                        </li> -->
                                        <li><a data-toggle="collapse" data-target="#formsmob" href="my-activity.php">My Activity <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>   
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Appviewsmob" href="task.php">Task <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>  
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Pagemob" href="my-task.php">My Task <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Charts" href="../logout.php"><b>Logout</b> <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Mobile Menu end -->
        <?php
    }else if($role == "6"){
        ?>
            <!-- Mobile Menu start -->
            <div class="mobile-menu-area">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mobile-padding">
                            <div class="mobile-menu">
                                <nav id="dropdown">
                                    <ul class="mobile-menu-nav">
                                        <li><a data-toggle="collapse" data-target="#Charts" href="index.php">Dashboard <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a></li>
                                        <!-- <li><a data-toggle="collapse" data-target="#demo" href="#">Users <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="demo" class="collapse dropdown-header-top">
                                                <li><a href="user-list.php">User List</a>
                                                </li>
                                                <li><a href="role.php">Role Management</a>
                                                </li>
                                            </ul>
                                        </li> -->
                                        <!-- <li><a data-toggle="collapse" data-target="#others" href="#">Project Setting <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="others" class="collapse dropdown-header-top">
                                                <li><a href="category.php">Category</a>
                                                </li>
                                                <li><a href="end-user-list.php">End User List</a>
                                                </li>
                                            </ul>
                                        </li> -->
                                        <li><a data-toggle="collapse" data-target="#Miscellaneousmob" href="#">Project Management <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="Miscellaneousmob" class="collapse dropdown-header-top">
                                                <li><a href="projects.php">Create Project</a>
                                                </li>
                                                <!-- <li><a href="projects.php">List Of Project</a>
                                                </li> -->
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Chartsmob" href="#">Reports <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="Chartsmob" class="collapse dropdown-header-top">
                                                <li><a href="user-report.php">User Report</a>
                                                </li>
                                                <li><a href="status-report.php">Status Report</a>
                                                </li>
                                                <li><a href="project-report.php">Project Report</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <!-- <li><a data-toggle="collapse" data-target="#Tablesmob" href="#">System Setting <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="Tablesmob" class="collapse dropdown-header-top">
                                                <li><a href="ldap-setting.php">LDAP Setting</a>
                                                </li>
                                                <li><a href="email-setting.php">Email Setting </a>
                                                </li>
                                            </ul>
                                        </li> -->
                                        <!-- <li><a data-toggle="collapse" data-target="#formsmob" href="my-activity.php">My Activity <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>   
                                        </li> -->
                                        <!-- <li><a data-toggle="collapse" data-target="#Appviewsmob" href="task.php">Task <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>  
                                        </li> -->
                                        <!-- <li><a data-toggle="collapse" data-target="#Pagemob" href="my-task.php">My Task <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                        </li> -->
                                        <li><a data-toggle="collapse" data-target="#Charts" href="../logout.php"><b>Logout</b> <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Mobile Menu end -->
        <?php
    }else if($role == "7"){
        ?>
            <!-- Mobile Menu start -->
            <div class="mobile-menu-area">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mobile-padding">
                            <div class="mobile-menu">
                                <nav id="dropdown">
                                    <ul class="mobile-menu-nav">
                                        <li><a data-toggle="collapse" data-target="#Charts" href="index.php">Dashboard <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a></li>
                                        <!-- <li><a data-toggle="collapse" data-target="#demo" href="#">Users <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="demo" class="collapse dropdown-header-top">
                                                <li><a href="user-list.php">User List</a>
                                                </li>
                                                <li><a href="role.php">Role Management</a>
                                                </li>
                                            </ul>
                                        </li> -->
                                        <!-- <li><a data-toggle="collapse" data-target="#others" href="#">Project Setting <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="others" class="collapse dropdown-header-top">
                                                <li><a href="category.php">Category</a>
                                                </li>
                                                <li><a href="end-user-list.php">End User List</a>
                                                </li>
                                            </ul>
                                        </li> -->
                                        <li><a data-toggle="collapse" data-target="#Miscellaneousmob" href="#">Project Management <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="Miscellaneousmob" class="collapse dropdown-header-top">
                                                <!-- <li><a href="projects.php">Create Project</a>
                                                </li> -->
                                                <li><a href="projects.php">List Of Project</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Chartsmob" href="#">Reports <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="Chartsmob" class="collapse dropdown-header-top">
                                                <li><a href="user-report.php">User Report</a>
                                                </li>
                                                <li><a href="status-reports.php">Status Report</a>
                                                </li>
                                                <li><a href="project-report.php">Project Report</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <!-- <li><a data-toggle="collapse" data-target="#Tablesmob" href="#">System Setting <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                            <ul id="Tablesmob" class="collapse dropdown-header-top">
                                                <li><a href="ldap-setting.php">LDAP Setting</a>
                                                </li>
                                                <li><a href="email-setting.php">Email Setting </a>
                                                </li>
                                            </ul>
                                        </li> -->
                                        <li><a data-toggle="collapse" data-target="#formsmob" href="my-activity.php">My Activity <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>   
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Appviewsmob" href="task.php">Task <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>  
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Pagemob" href="my-task.php">My Task <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Charts" href="../logout.php"><b>Logout</b> <span class="admin-project-icon adminpro-icon adminpro-down-arrow"></span></a></li>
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

           