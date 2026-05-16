<?php
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );

	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");

	$logid			= $_POST['userid'];
	$logid			= $_POST['userid'];
	$deId			= $_POST['deId'];
	$type			= $_POST['type'];
	$recom01			= $_POST['recom01'];
	$recom02			= $_POST['recom02'];
	$recom03			= $_POST['recom03'];
	$div			= $_POST['div'];
	$t			= $_POST['t'];
	$username			= trim(Decrypt($_POST['username']));
	$userid			= trim(Decrypt($_POST['userid']));

	$login_str=mb_strlen($logid, 'utf-8');



	function formatPhoneNumber($phoneNumber) {
		// 정규식을 사용하여 숫자만 추출합니다.
		$numbersOnly = preg_replace('/\D/', '', $phoneNumber);

		// 010-1234-5678 형식으로 변환합니다.
		$formattedNumber = preg_replace('/^(\d{3})(\d{4})(\d{4})$/', '$1-$2-$3', $numbersOnly);

		return $formattedNumber;
	}


	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
		exit;
	}
	else
	{
		if($type =="check"){
			$username = $username;
			$userid = $userid;
			$DB->single("select * from $member_table where C_ID=:userid and C_NAME =:username    ",$custs,$custn,array("userid"=>$userid,"username"=>$username),"key");
			$code = $custs['C_CODE'];
			$name = $custs['C_NAME'];
			$cid = $custs['C_ID'];
			$jisa = $custs['C_JISA'];

			if($custn >0){
				$result = array("result"=>"1","msg"=>"Complete","name"=>$name,"code"=>$code,"cid"=>$cid,"jisa"=>$jisa);
				echo json_encode($result);
				exit;
			}else{
				$result = array("result"=>"0","msg"=>"No");
				echo json_encode($result);
				exit;
			}

		}else if($type =="check_id"){

			$DB->single("select * from $member_table where C_ID=:logid    ",$custs,$custn,array("logid"=>$logid),"key");
			$code = $custs['C_CODE'];
			$name = $custs['C_NAME'];
			$cid = $custs['C_ID'];
			$jisa = $custs['C_JISA'];

			if($custn >0){
				$result = array("result"=>"0","msg"=>"이미 등록된 아이디 입니다");
				echo json_encode($result);
				exit;
			}else{
				$result = array("result"=>"1","msg"=>"가입가능 합니다.");
				echo json_encode($result);
				exit;
			}

		}

		else if($type == "center"){
			// echo "select * from center where c_name='$logid'";exit;

			$DB->single("select * from $center_table where c_name=:name    ",$custs,$custn,array("name"=>$logid),"key");
			$c_name = $custs['c_name'];
			if($custn == "0"){
				$result = array("result"=>"0","msg"=>"userid is wrong");
				echo json_encode($result);
			}else{
				$result = array("result"=>"1","msg"=>"Complete","name"=>$c_name);
					echo json_encode($result);
			}
		}else if($type =="rec"){
				if ($t == 1) {
					$DB->get("select * from $member_table where C_ANAME LIKE :recom01 and C_DIV='3' and C_STATE='3'  ", $custs, $custn, array("recom01"=>"%".$recom01."%"), "key");
				}else if ($t == 2) {
					// echo "select * from $member_table where C_NAME LIKE '%$recom02%'   ";
					$DB->get("select * from $member_table where C_NAME LIKE :recom02 and C_DIV='3' and C_STATE='3'  ", $custs, $custn, array("recom02"=>"%".$recom02."%"), "key");

				}else{
					$DB->get("select * from $member_table where C_ATEL LIKE :recom03 and C_DIV='3' and C_STATE='3'  ", $custs, $custn, array("recom03"=>"%".$recom03."%"), "key");
				}

			if($custn == "0"){
				$result = array("result"=>"0","msg"=>"userid is wrong");
				echo json_encode($result);
				exit;
			}else{
				$list=array();
				foreach ($custs as $key => $value) {
					$C_NAME=  $value["C_NAME"];
					$C_ANAME=  $value["C_ANAME"];
					$C_ATEL=  $value["C_ATEL"];
					$C_CODE=  $value["C_CODE"];
					$C_NAME = mb_substr($C_NAME,0,mb_strlen($C_NAME,"UTF-8")-1,"UTF-8")."*";
					$C_ANAME = mb_substr($C_ANAME,0,mb_strlen($C_ANAME,"UTF-8")-1,"UTF-8")."*";
					$C_ATEL = formatPhoneNumber($C_ATEL);
					$C_ATEL = mb_substr($C_ATEL,0,mb_strlen($C_ATEL,"UTF-8")-3,"UTF-8")."***";

					// print_r($value);$jik_array

					$list[]=array("C_NAME"=>$C_NAME,"C_ANAME"=>$C_ANAME,"C_ATEL"=>$C_ATEL,"C_CODE"=>$C_CODE);
				}
				$result = array("result"=>"1","msg"=>"Complete","name"=>$name,"code"=>$code,"cid"=>$cid,"jisa"=>$jisa,"list"=>$list);
					echo json_encode($result);
					exit;
			}
		}else if($type =="rec2"){
			if ($t == 1) {
				$DB->get("select * from $member_table where C_ANAME LIKE :recom01 and C_DIV='4' and C_STATE='3'  ", $custs, $custn, array("recom01"=>"%".$recom01."%"), "key");
			}else if ($t == 2) {
				// echo "select * from $member_table where C_NAME LIKE '%$recom02%'   ";
				$DB->get("select * from $member_table where C_NAME LIKE :recom02 and C_DIV='4' and C_STATE='3'  ", $custs, $custn, array("recom02"=>"%".$recom02."%"), "key");

			}else{
				$DB->get("select * from $member_table where C_ATEL LIKE :recom03 and C_DIV='4' and C_STATE='3'  ", $custs, $custn, array("recom03"=>"%".$recom03."%"), "key");
			}

		if($custn == "0"){
			$result = array("result"=>"0","msg"=>"userid is wrong");
			echo json_encode($result);
			exit;
		}else{
			$list=array();
			foreach ($custs as $key => $value) {
				$C_NAME=  $value["C_NAME"];
				$C_ANAME=  $value["C_ANAME"];
				$C_ATEL=  $value["C_ATEL"];
				$C_CODE=  $value["C_CODE"];
				$C_NAME = mb_substr($C_NAME,0,mb_strlen($C_NAME,"UTF-8")-1,"UTF-8")."*";
				$C_ANAME = mb_substr($C_ANAME,0,mb_strlen($C_ANAME,"UTF-8")-1,"UTF-8")."*";
				$C_ATEL = formatPhoneNumber($C_ATEL);
				$C_ATEL = mb_substr($C_ATEL,0,mb_strlen($C_ATEL,"UTF-8")-3,"UTF-8")."***";

				// print_r($value);$jik_array

				$list[]=array("C_NAME"=>$C_NAME,"C_ANAME"=>$C_ANAME,"C_ATEL"=>$C_ATEL,"C_CODE"=>$C_CODE);
			}
			$result = array("result"=>"1","msg"=>"Complete","name"=>$name,"code"=>$code,"cid"=>$cid,"jisa"=>$jisa,"list"=>$list);
				echo json_encode($result);
				exit;
		}
	}

		else{

		$DB->single("select * from $member_table where C_ID=:id  ",$custs,$custn,array("id"=>$logid),"key");
		$code = $custs['C_CODE'];

		if ($custn == 0)
		{




			//$str = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890';

			if(!ctype_alnum($logid)) {
				$result = array("result"=>"66","msg"=>"The ID is more than 8 characters.");
				echo json_encode($result);
				exit;
			}

			if(preg_match('/[0-9]/', $logid) && preg_match('/[a-z]/i', $logid)){
			}else{
				$result = array("result"=>"66","msg"=>"The ID is more than 8 characters.");
				echo json_encode($result);
				exit;
			}


			if($login_str<4){
				$result = array("result"=>"66","msg"=>"The ID is more than 8 characters.");
				echo json_encode($result);
			}else{
				$result = array("result"=>"5","msg"=>"userid is wrong");
				echo json_encode($result);
				exit;
			}
		}
		else if ($type == "h")
		{

			$DB->single("select * from $member_table where C_CODE=:code    ",$hs,$hn,array("code"=>$code),"key");

			if ($hn == 0)
			{


				$result = array("result"=>"6","msg"=>"check your sponsor1");
				echo json_encode($result);

			}
			else
			{

				$DB->single("select * from $member_table where C_H_CODE=:code    ",$hs,$hn,array("code"=>$code),"key");
				// echo "select * from $member_table where C_H_CODE='$up_code'";echo $hn;

				if ($hn < 2)
				{
					$result = array("result"=>"1","msg"=>"Complete","name"=>$custs['C_NAME']);
					echo json_encode($result);
				}
				else
				{
					$result = array("result"=>"7","msg"=>"check your sponsor2");
					echo json_encode($result);
				}
			}
		}
		else
		{
			$name = explode("^^",$custs["C_NAME"]);
			$name = $name[0].$name[1];
				$result = array("result"=>"1","msg"=>"Complete","name"=>$name);
				echo json_encode($result);
		}
	}
}

?>