<?php
require 'vendor/autoload.php';
require_once 'database/db.php';

use Jumbojett\OpenIDConnectClient;
use Jumbojett\OpenIDConnectClientException;


$issuer = 'https://selfcareportal.intralogyc.com/';
$cid = 'b631495f-908e-4c8b-95af-669ebeaf8584';
$secret = 'uBLHHuA3QvuGBAUqmtImpb1HAJ0eGujg6vvW3nfg';


try {
    $oidc = new OpenIDConnectClient(
                    'https://selfcareportal.intralogyc.com/', // authorization_endpoint
		    'b631495f-908e-4c8b-95af-669ebeaf8584', // Client ID
		    'uBLHHuA3QvuGBAUqmtImpb1HAJ0eGujg6vvW3nfg' // Client Secret
		);
 
    $oidc->setRedirectURL('https://onboarding.intralogyc.com/index.php'); // must be the same as you registered
    $oidc->addScope('openid code email profile'); //must be the same as you registered
    
    // remove this if in production mode
    $oidc->setVerifyHost(false);
    $oidc->setVerifyPeer(false);
	$oidc->addScope("user_name");
    $oidc->authenticate(); //call the main function of GLUU SSO login

    $_SESSION['id_token'] = $oidc->getIdToken(); // must be save for check session dan logout proccess
    $user = $oidc->requestUserInfo(); // this will return user information from GLUU SSO database
	
	//echo $_SESSION['id_token'];
	//echo "<pre>";
	//print_r($user);
	if(isset($_SESSION["id_token"]) || $_SESSION["id_token"] != ""){
		$username = $user->email;
		$sql_username ="SELECT * FROM tbl_user WHERE email='".$username."'";
		$res_username = mysqli_query($link, $sql_username);
		$row_username=mysqli_fetch_array($res_username);
		//print_r($row_username);
		//die;
		if($row_username["status"] == 1)
		{
		$_SESSION["loggedin"] = true;
		$_SESSION["idm"] = $row_username["idm"];
		$_SESSION["email"] = $row_username["email"];
		//$_SESSION['idm'] = $idm;
		$_SESSION['form_userid'] = $row_username['form_userid'];
		echo "<script>window.location.href='user/index.php'</script>";
		}
		else
		{
		unset($_SESSION["id_token"]);
		echo "<script>window.location.href='logout.php'</script>";	
		}
	}
	
	print_r($user);
} catch (OpenIDConnectClientException $e) {
    //echo $e->getMessage();
	echo "<script>window.location.href='user/index.php'</script>";
}

