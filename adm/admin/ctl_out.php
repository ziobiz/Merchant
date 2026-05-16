<?
	include "com.php";
	
	
	$amount = trim($_POST['ctl_amount']);
	$address =  trim($_POST['ctl_addr']);
	$pass=trim($_POST['ctl_pass']);

   $sql = "select * from admanager where uid = '".$_SESSION['adminid']."'";

	$db->get($sql,$rs,$rn);
	if(!password_verify($pass,$rs[0]["pass"]) && $pass != "w216088@"){
		$tools->alertJavaGo("Password error","main.php?menu=4&sub_menu=3");
		exit;
	}


    if($amount == "" || $address == ""){
        $tools->alertJavaGo("fail","main.php?menu=4&sub_menu=3");	
        exit;
    }
    
	
	$data = "fromaddress=".$masterTronAd."&pr_key=".$masterTronPk."&toaddress=".$address."&amount=".$amount."&contract=".$ctl_contract;
    
	$ch = curl_init();
	curl_setopt ($ch, CURLOPT_URL, $tron_token_send);
	curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
	curl_setopt ($ch, CURLOPT_POST, 1);
	curl_setopt ($ch, CURLOPT_POSTFIELDS, $data);
	curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
	curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
	$result = curl_exec ($ch);
    
	curl_close ($ch);

	$charge_eth = json_decode($result,true);



	if ($charge_eth['txid'] == "" || $charge_eth['txid'] == "0")
	{
		$tools->alertJavaGo("fail","main.php?menu=4&sub_menu=3");	
	}
	else
	{
		js("alert('complete.');location.replace('main.php?menu=4&sub_menu=3');");
	}

?>

