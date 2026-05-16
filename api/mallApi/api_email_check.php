<?php
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");

	$email			= addslashes($_POST['email']);
	$deId			= $_POST['deId'];
	$type			= $_POST['type'];
	$request_uri	= $_POST['request_uri'];
	$ip			= $_POST['ip'];
	$type			= $_POST['type'];
	$new_pass = $_POST["new_pass"];


	
	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
	}
	else
	{
		


		$history="email";

		$pay_date=date("Y-m-d H:i:s");
		$edate = date("Y-m-d H:i:s", strtotime("-3 minutes".$pay_date));

		
		$DB->single("select * from $history where c_id=:email and c_date>:edate    ",$emails,$emailn,array("email"=>$email,"edate"=>$edate),"key");
	

		if ($emailn > 0)
		{
			$result = array("result"=>"2","msg"=>"email is wrong");
			echo json_encode($result);
            exit;
		}

		
		
		$query="c_ip	=:ip,
		c_date	=:date,
		c_id	=:id,
		c_url	=:request_uri";
		$DB->insert($query,array("date"=>date("Y-m-d H:i:s"),"ip"=>$ip,"id"=>$email,"request_uri"=>$request_uri),"key",$history);
		/*
		if($type == "join"){
			$DB->single("select * from $member_table where C_EMAIL=:email  ",$custs,$custn,array("email"=>$email),"key");

			if ($custn > 0)
			{
				$result = array("result"=>"0","msg"=>"email is wrong");
				echo json_encode($result);
				exit;
			}
		}
		*/

        $result = array("result"=>"1","msg"=>"Complete","email"=>$email);
        echo json_encode($result);
		
	}
