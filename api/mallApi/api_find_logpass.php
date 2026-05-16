<?
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	include_once( "../lib/php_function.php"); 

	

	$deId		= $_POST['deId'];
	$userid		= $_POST['userid'];
	$new_pass   = $_POST["new_pass"];
	$new_pass = $new_pass;
	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
		exit;
	}
	else
	{


 
		if ($_POST['userid'] != "")
		{
			$DB->single("select * from $member_table where C_ID=:id  ", $rs, $rn,array("id"=>$userid),"key");
			if ($rn == "0")
			{
					$result = array("result"=>"0","msg"=>"userid is empty");
					echo json_encode($result);
					exit;
			
			}
			
			if ($rs['C_EMAIL'] == "")
			{
					$result = array("result"=>"1","msg"=>"user email is empty");
					echo json_encode($result);
					exit;
			
			}
			else
			{

					$to_mail = trim($rs['C_EMAIL']);
					$new_pass=password_hash($new_pass,PASSWORD_DEFAULT);
					
					$query = "C_PASS=:new_pass where C_CODE=:code  ";
					$DB->update($query,array("new_pass"=>$new_pass,"code"=>$rs['C_CODE']),"key",$member_table);
					$result = array("result"=>"2","msg"=>$to_mail);
					echo json_encode($result);
					exit;
				
			}
		}
		else
		{
			$result = array("result"=>"0","msg"=>"userid is empty");
			echo json_encode($result);
			exit;
		
		}

		
	}
?>