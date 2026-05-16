<?
	include "com.php";

	$member_code = $_POST['member_code'];
	if(empty($member_code))
	{
		js("alert('로그인이 필요합니다');history.back()");
		exit;
	}




	$uid = trim($_POST['uid']);
	$C_DIV= $_POST['C_DIV'];
	$name= $_POST['fname'];
	$email	= $_POST['email'];
	$country	=	$_POST['country'];
	$c_kind = trim($_POST['kind']);
	$date	= $_POST['date'];
	$center	= $_POST['center'];
	$ccid	= $_POST['c_username'];
	$chid	= $_POST['chid'];
	$cnal	= $_POST['cnal'];
	$cpando	= $_POST['cpando'];
	$ceth	= $_POST['ceth'];
	$csu	= $_POST['csu'];
	$ccnt	= $_POST['ccnt'];
	$ccnt2	= $_POST['ccnt2'];
	$eedate	= $_POST['eedate'];
	$old_email = trim($_POST['old_email']);
	$C_ETHBAL = trim($_POST['C_ETHBAL']);
	$C_SUREG = trim($_POST['C_SUREG']);
	$C_ZIP = trim($_POST['C_ZIP']);
	$C_ADDR = trim($_POST['C_ADDR']);
	$C_ADDR2 = trim($_POST['C_ADDR2']);
	$C_BANK = trim($_POST['C_BANK']);
	$C_BANKNUM = trim($_POST['C_BANKNUM']);
	$C_BANKNAME = trim($_POST['C_BANKNAME']);
	$C_BIRTH = trim($_POST['C_BIRTH']);
	$cjik	= $_POST['cjik'];
	$cjik2	= $_POST['cjik2'];
	$cjik3	= $_POST['cjik3'];
	$cjik_in	= $_POST['cjik_in'];
	$C_SUNAME	= $_POST['C_SUNAME'];
	$C_MEMBER	= $_POST['C_MEMBER'];
	$C_MEMBER_DAY	= $_POST['C_MEMBER_DAY'];
	$C_SPECIAL	= $_POST['C_SPECIAL'];
	$C_JIK2OLD	= $_POST['C_JIK2OLD'];
	$C_ANAME = $_POST["C_ANAME"];
	$C_ATEL = $_POST["C_ATEL"];
	$C_ADIV = $_POST["C_ADIV"];
	$C_AREG = $_POST["C_AREG"];
	$C_ZIP = $_POST["C_ZIP"];
	$C_ADDR = $_POST["C_ADDR"];
	$C_ADDR2 = $_POST["C_ADDR2"];
	$C_NAME = $_POST["C_NAME"];
	$C_BANK = $_POST["C_BANK"];
	$C_BANKNUM = $_POST["C_BANKNUM"];
	$C_BANKNAME = $_POST["C_BANKNAME"];
	$C_DIV = $_POST["C_DIV"];
	$C_FEE = $_POST["C_FEE"];
	$C_HAND = $_POST["C_HAND"];
	$C_STATE = $_POST["C_STATE"];
	$C_PRODUCT = $_POST["C_PRODUCT"];
	$C_URL = $_POST["C_URL"];
	$C_TYPE = $_POST["C_TYPE"];
	$C_COMPANY = $_POST["C_COMPANY"];


	$db->get("select * from $member_table where C_CODE='$member_code'", $rs, $rn);


	if ($_POST['my_passwd'] != "") {
		$pass = trim($_POST['my_passwd']);
		$C_PASSVIEW = $_POST["my_passwd"];
		$pass=password_hash($pass,PASSWORD_DEFAULT);

	}
	else
	{
		$pass =	$rs[0]['C_PASS'];
		$C_PASSVIEW =	$rs[0]['C_PASSVIEW'];
	}

	if ($_POST['f_passwd'] != "")
	{
		$fpass =  trim($_POST['f_passwd']);
		$fpass=password_hash($fpass,PASSWORD_DEFAULT);

	}
	else
	{
		$fpass =	$rs[0]['C_FIN_PASS'];
	}



	 if($uid!=""){
	 	$db->get("select * from cust_member where C_ID='$ccid'", $cs,$cn);
	 	$c_c_code=$cs[0]['C_CODE'];

	 	if($cn==0){
	 		js("alert('추천아이디를 확인하세요.');history.back()");
	 		exit;
	 	}
	 }



	/*
	$db->get("select * from cust_member where C_ID='$chid'", $hs,$hn);
	$c_h_code=$hs[0]['C_CODE'];

	if($hn==0 || $hn>1){
		js("alert('후원아이디를 확인하세요.');history.back()");
		exit;
	}
	*/


	$now = date("Y-m-d H:i:s");
	if($old_email != $email ){
		$addQuery= "C_OLD_EMAIL ='$old_email',C_EMAILDATE='$now',";
	}
	//


	$sql = "C_PASS 		= '$pass',
			C_PASSVIEW	= '$C_PASSVIEW',
			C_FIN_PASS	= '$fpass',
			C_NAME		= '$C_NAME',
			C_URL		= '$C_URL',
			C_TYPE		= '$C_TYPE',
			C_DATE		='$date',
			C_DEL		='$_POST[del]',

			C_EMAIL		= '$email',
			C_ANAME     = '$C_ANAME',
			C_ATEL     = '$C_ATEL',
			C_ADIV     = '$C_ADIV',
			C_AREG     = '$C_AREG',
			C_FEE     = '$C_FEE',
			C_HAND     = '$C_HAND',
			C_COMPANY     = '$C_COMPANY',
			C_STATE     = '$C_STATE',
			c_country_num = '$country',
			C_JISA		='$center',
			C_PRODUCT		='$C_PRODUCT',

			C_C_CNT		='$ccnt',

			C_C_ID		='$ccid',
			C_C_CODE	='$c_c_code',

			C_ZIP		='$C_ZIP',
			C_ADDR		='$C_ADDR',
			C_ADDR2		='$C_ADDR2',

			C_DIV		='$C_DIV',
			C_MEMBER		='$C_MEMBER',
			C_MEMBER_DAY		='$C_MEMBER_DAY',


			C_BANK		='$C_BANK',
			C_BANKNUM	='$C_BANKNUM',
			C_BANKNAME	='$C_BANKNAME'




			where C_CODE='$member_code'";
			// echo $sql;exit;
			/*
			C_JIK2		='$cjik2',
			,
			C_H_ID		='$chid',
			C_H_CODE		='$c_h_code',
			C_NAL	= '$cnal'
			*/



	if ($db->update('cust_member',$sql ))
	{


		$sqls = "c_jik2 = '$cjik2',c_jik3='$cjik3' where c_code='$member_code'";
		//$db->update($board_type, $sqls);



		if ($_POST['old_id'] != $uid)
		{
			$sqls = "C_ID = '".$uid."' where C_CODE='$member_code'";
			$db->update('cust_member', $sqls);

			$sqls="";
			$sqls = "C_C_ID = '".$uid."' where C_C_CODE='$member_code'";
			$db->update('cust_member', $sqls);

			$sqls="";
			$sqls = "C_H_ID = '".$uid."' where C_H_CODE='$member_code'";
			$db->update('cust_member', $sqls);

			$sqls="";
			$sqls = "c_id = '".$uid."' where c_code='$member_code'";
			$db->update($sell_table, $sqls);

			$sqls="";
			$sqls = "c_id = '".$uid."' where c_code='$member_code'";
			$db->update($bonus_table, $sqls);

			$sqls="";
			$sqls = "c_id = '".$uid."' where c_code='$member_code'";
			$db->update($with_list, $sqls);

			$sqls="";
			$sqls = "c_id = '".$uid."' where c_code='$member_code'";
			$db->update($board_type, $sqls);

			$sqls="";
			$sqls = "c_id = '".$uid."' where c_code='$member_code'";
			$db->update('su', $sqls);

		}


		js("alert('수정되었습니다.');location.replace('main.php?menu=1&sub_menu=1&in_menu=1&idx=$member_code');");
	}
?>