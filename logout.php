<?php
// Initialize the session
session_start();
// Unset all of the session variables
if(!isset($_SESSION))
{
	header("Location: login.php");
	exit;
}
// Destroy the session.
// Redirect to login page
require 'vendor/autoload.php';
use Jumbojett\OpenIDConnectClient;
use Jumbojett\OpenIDConnectClientException;
try {
	$redirect = 'https://onboarding.intralogyc.com/logout.php'; 
    if (isset($_SESSION['id_token'])) {
        $accessToken = $_SESSION['id_token'];
        session_destroy();

        $oidc = new OpenIDConnectClient(
            'https://selfcareportal.intralogyc.com/', // authorization_endpoint
		    'b631495f-908e-4c8b-95af-669ebeaf8584', // Client ID
		    'uBLHHuA3QvuGBAUqmtImpb1HAJ0eGujg6vvW3nfg' // Client Secret
		);
	// remove this if in production mode
		$oidc->setVerifyHost(false);
		$oidc->setVerifyPeer(false);
        $oidc->signOut($accessToken, $redirect);
    }
	session_destroy();
    header("Location: index.php");
	exit;
} catch (OpenIDConnectClientException $e) {
    //echo $e->getMessage();
	echo "<script>window.location.href='user/index.php'</script>";
	exit;
}
?>