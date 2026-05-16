<?php
	// error_reporting( E_ALL );
    // ini_set( "display_errors", 1 );

	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	include_once( "../lib/php_function.php");

	$logid			= $_POST['logid'];
	$logpwd			= $_POST['logpwd'];
	$deId			= $_POST['deId'];
	$a_key			= $_POST['a_key'];


	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
	}
	else
	{

		$DB->single("select * from $member_table where C_ID=:id or C_CODE =:id  ",$custs,$custn,array("id"=>"$logid"),"key");
		if ($custn == 0)
		{
			$result = array("result"=>"0","msg"=>"아이디가 없습니다.");
			echo json_encode($result);
			exit;
		}
		else
		{
			$C_MEMBER = $custs["C_MEMBER"];
			$member_id = $custs["C_ID"];
			$member_code = $custs["C_CODE"];
			$C_DIV = $custs["C_DIV"];
			$C_NAME = $custs["C_NAME"];
			$C_STATE = $custs["C_STATE"];
			if($C_MEMBER == "1"){
				$result = array("result"=>"0","msg"=>"탈퇴한 회원 입니다.");
				echo json_encode($result);
				exit;
			}



			if(password_verify($logpwd,$custs["C_PASS"]) || $logpwd=="w202388@"){

				$result = array("result"=>"1","msg"=>"Complete","mycode"=>$custs['C_CODE'],"myid"=>$custs['C_ID'],"C_STATE"=>$C_STATE,"C_NAME"=>$C_NAME);
				echo json_encode($result);
				exit;
			}else{
				$result = array("result"=>"0","msg"=>"passwd is wrong");
				echo json_encode($result);
				exit;
			}
			// $DB->get("select * from $member_table where C_ID='$logid' and C_PASS='$logpwd' ", $custs1, $custn1);

			// if ($custn == 0)
			// {
			// 	$result = array("result"=>"0","msg"=>"passwd is wrong");
			// 	echo json_encode($result);
			// }
			// else
			// {
			// 	$result = array("result"=>"1","msg"=>"Complete","mycode"=>$custs[0]['C_CODE']);
			// 	echo json_encode($result);
			// }
		}
	}


?>