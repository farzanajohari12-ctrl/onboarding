<?php
    include('header.php');
    include('sidebar.php');

    // session_start();

    // Check if the user is logged in, if not then redirect him to login page
    if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
      header("location: ../index.php");
      exit;
    }

    require_once "database/db.php";
    $id = $_SESSION['id'];

    // edit profile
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

    <main id="main" class="main">
    <div class="pagetitle">
      <h1>LDAP Settings</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item">System Settings</li>
          <li class="breadcrumb-item active">LDAP Sync</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->
    <section class="section profile">
      <div class="row">
       <div class="col-xl-12">
       <div class="card">
       <div class="card-body pt-3">
       <!-- <h5 class="card-title"> User</h5> -->
       <!-- Profile Edit Form -->
	   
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
                  echo("<p>Failed to connect to the LDAP server</p>");
                  }

                  ldap_set_option($ldap_connection, LDAP_OPT_PROTOCOL_VERSION, 3) or die('Unable to set LDAP protocol version');
                  ldap_set_option($ldap_connection, LDAP_OPT_REFERRALS, 0); // We need this for doing an LDAP search.

                  if (TRUE !== @ldap_bind($ldap_connection, $ldap_username, $ldap_password)){
                  echo ('<p>Failed to bind to LDAP server.</p>');
                  }
                  $ldap_base_dn = trim($row2['setting_value']);//'DC=nfcc,DC=gov,DC=my';
                  $search_filter = "(&(objectClass=organizationalPerson)(objectCategory=person))";
                  $result = ldap_search($ldap_connection, $ldap_base_dn, $search_filter);

                  if (FALSE !== $result)
                  {
                  $entries = ldap_get_entries($ldap_connection, $result);
                  //echo "<pre>";print_r($entries);
                  if ($entries['count'] > 0)
                  {
                  $odd = 0;
                  foreach ($entries[0] AS $key => $value)
                  {
                  if (0 === $odd%2)
                  {
                    $ldap_columns[] = $key;
                  }
                  $odd++;
                  }
                  $maincounter = 0;
                  for ($i = 0; $i < $entries['count']; $i++)
                  {
                  foreach ($ldap_columns AS $col_name)
                  {
                    if (isset($entries[$i][$col_name]))
                    {
                      $output = NULL;
                          
                      if ('cn' === $col_name)
                      {
                        $email = @$entries[$i]['userprincipalname'][0];
                        $username = $entries[$i]['samaccountname'][0];
                        $fullname = $entries[$i]['name'][0];
                        $status = "Inactive";
                        $password = 1234560009;
                        $checkusername = "SELECT * FROM tbl_user WHERE username='$username' LIMIT 1";
                        $res_u = mysqli_query($link, $checkusername);
                        if(mysqli_num_rows($res_u) == 0){
                        $sql = "INSERT INTO tbl_user (username, password, name, role, status,email) VALUES ('$username','$password','$fullname', '2', '$status','$email')";
                        //echo "<hr/>";
                          if (mysqli_query($link, $sql) === TRUE) {
                            echo $username." created successfully";echo "<br>";
                          } else {
                            echo "Error: " . $sql . "<br>" . $mysqli->error;
                          }
                        }
                        else{
                          $maincounter++;
                        }

                      }
                    }
                  }
                  }
                  }

                  if($maincounter == $entries['count'])
                  {
                  echo "No New user to sync";echo "<br>";
                  }
                  }

                  ldap_unbind($ldap_connection);
                      }
              ?>
          
                </div>
            </div>
          </div>

        </div>
      </div>
    </section>

  </main><!-- End #main -->

<?php
    include('footer.php');

    
?>
<script>
            localStorage.clear();
        </script>