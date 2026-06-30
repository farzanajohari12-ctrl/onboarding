<?php
  require_once '../database/db.php';

  ## ___________________checking validation customer code___________________ ##
  if(isset($_POST['check_submit_btn_customer_code'])){
    $customer_code = $_POST['customer_code'];

    $return = $_POST['return'];


    $cc_query = "SELECT * FROM tbl_end_user WHERE customer_code ='$customer_code'";
    $cc_query_run = mysqli_query($link, $cc_query);
    if(mysqli_num_rows($cc_query_run) > 0){
        
    echo "Customer Code Already Exits. Please try another !";
    }

  }

?>