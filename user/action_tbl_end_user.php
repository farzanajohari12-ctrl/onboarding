<?php
    require_once '../database/db.php';

    ## ___________________create new partner process___________________ ##
    $customer_code = $_POST['customer_code'];
    $company_name = $_POST['company_name'];
    $user_type = $_POST['user_type'];

    // Check if the customer code already exists
    $check_sql = "SELECT * FROM tbl_end_user WHERE TRIM(customer_code) = TRIM('$customer_code') AND customer_code IS NOT NULL AND customer_code <> ''";
    $check_query = mysqli_query($link, $check_sql);

    if(mysqli_num_rows($check_query) > 0){
        // Customer code already exists, send an appropriate response
        echo "exists";
    } else {
        // Customer code doesn't exist, proceed with insertion
        $sql = "INSERT INTO tbl_end_user (customer_code, company_name, user_type) VALUES ('$customer_code', '$company_name', '$user_type')";
        $query = mysqli_query($link, $sql);

        if($query){
            echo "success";
        } else {
            echo "error";
        }
    }
?>
