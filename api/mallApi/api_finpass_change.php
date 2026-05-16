<?
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");

	$userid			= $_POST['userid'];
	$newpass		= password_hash(trim($_POST['passwd']));
	$deId			= $_POST['deId'];
	$old_pass		= trim($_POST['oldpass']);
	
	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
	}
	else
	{
			
			$DB->single("select * from $member_table where C_ID=:id  ", $rs, $rn,array("id"=>$userid),"key");
			if ($rn == 0)
			{
				$result = array("result"=>"0","msg"=>"old password is wrong");
				echo json_encode($result);
				exit;
			}
			else
			{
				if(!password_verify($old_pass,$rs["C_FIN_PASS"])){
					$result = array("result"=>"0","msg"=>"old password is wrong");
					echo json_encode($result);
					exit;
				}
				
				$query = "C_FIN_PASS=:newpass where C_CODE=:code  ";
				$DB->update($query,array("newpass"=>$newpass,"code"=>$rs['C_CODE']),"key",$member_table);

				$result = array("result"=>"1","msg"=>"Complete");
				echo json_encode($result);
			}
	}
?>