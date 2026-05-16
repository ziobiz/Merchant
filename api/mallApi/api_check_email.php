<?php
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");

	$logid			= addslashes($_POST['userid']);
	$deId			= $_POST['deId'];
	$type			= $_POST['type'];
	$new_pass = password_hash($_POST["new_pass"],PASSWORD_DEFAULT);
	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
	}
	else
	{
		
		$DB->single("select * from $member_table where C_ID=:id    ",$custs,$custn,array("id"=>$logid),"key");
		$code = $custs['C_CODE'];
        $email =  $custs["C_EMAIL"];

		if ($custn == 0)
		{
			$result = array("result"=>"0","msg"=>"userid is wrong");
			echo json_encode($result);
            exit;
		}
		if($type == "find"){
			$query="C_PASS = :C_PASS where C_CODE ='$code'";
			$DB->update($query,array("C_PASS"=>$new_pass),"key",$member_table);
		}

            $result = array("result"=>"1","msg"=>"Complete","email"=>$email);
            echo json_encode($result);
		
	}
	
?>