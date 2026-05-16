<?php
	// error_reporting( E_ALL );
	// ini_set( "display_errors", 1 );
	
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
    
	$sms			= ($_POST['sms']);
	$deId			= $_POST['deId'];
	$type			= $_POST['type'];
	$request_uri	= $_POST['url'];
	$ip			= $_POST['ip'];

	


	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
	}
	else
	{
		


		
		$DB->single("select * from $member_table where C_HAND=:sms   ",$emails,$emailn,array("sms"=>$sms),"key");
	

		if ($emailn > 0)
		{
			$result = array("result"=>"0","msg"=>"이미 가입된 핸드폰 번호 입니다.");
			echo json_encode($result);
            exit;
		}else{
			$result = array("result"=>"1","msg"=>"가입 가능합니다.");
			echo json_encode($result);
            exit;
		}

		
		

        $result = array("result"=>"1","msg"=>"Complete","email"=>$email);
        echo json_encode($result);
		
	}
	
?>