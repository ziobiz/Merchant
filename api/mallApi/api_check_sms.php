<?php
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");

	$logid			= addslashes($_POST['userid']);
	$deId			= $_POST['deId'];
	$type			= $_POST['type'];
    $new_pass = $_POST["new_pass"];

	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
	}
	else
	{
		$DB->single("select * from $member_table where C_ID=:id  ", $custs, $custn,array("id"=>$logid),"key");
		$code = $custs['C_CODE'];
        $email =  $custs["C_EMAIL"];
		$c_country_num =$custs["c_country_num"];
		$C_HAND = $custs["C_HAND"];
		if ($custn == 0)
		{
			$result = array("result"=>"0","msg"=>"userid is wrong");
			echo json_encode($result);
            exit;
		}
            if($type == "find"){
                $new_pass=password_hash($new_pass,PASSWORD_DEFAULT);
					
                $query = "C_PASS=:new_pass where C_CODE=:code  ";
                $DB->update($query,array("new_pass"=>$new_pass,"code"=>$code),"key",$member_table);
                
            }
            $result = array("result"=>"1","msg"=>"Complete","C_HAND"=>$C_HAND,"c_country_num"=>$c_country_num);
            echo json_encode($result);
		
	}
	
?>