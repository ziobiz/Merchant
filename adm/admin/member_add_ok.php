<?
	include "com.php";


	$id			= trim($_POST['uid']);
	$email		= trim($_POST['email']);
	$C_PASSVIEW		= trim($_POST['my_passwd']);
	$passwd 	= password_hash(trim($_POST['my_passwd']),PASSWORD_DEFAULT);
	$name		= trim($_POST['name']);
	$country	= trim($_POST['country']);
	$hand		= $_POST['hand'];
	$finpass	= password_hash(trim($_POST['f_passwd']),PASSWORD_DEFAULT);
	$centers		= $_POST['centers'];
	$c_username		= $_POST['c_username'];
	$C_ETHBAL		= $_POST['C_ETHBAL'];
	$h_username		= $_POST['h_username'];
	$C_ZIP		= $_POST['C_ZIP'];
	$C_ADDR		= $_POST['C_ADDR'];
	$C_SUREG		= $_POST['C_SUREG'];
	$C_ADDR2		= $_POST['C_ADDR2'];
	$C_BANK		= $_POST['C_BANK'];
	$C_BANKNUM		= $_POST['C_BANKNUM'];
	$C_BANKNAME		= $_POST['C_BANKNAME'];
	$C_BIRTH		= $_POST['C_BIRTH'];
	$C_DIV		= $_POST['C_DIV'];
	$C_STATE		= $_POST['C_STATE'];
	$C_SPECIAL		= $_POST['C_SPECIAL'];
	$C_ANAME = $_POST["C_ANAME"];
	$C_ATEL = $_POST["C_ATEL"];
	$C_ADIV = $_POST["C_ADIV"];
	$C_AREG = $_POST["C_AREG"];
	$C_ZIP = $_POST["C_ZIP"];
	$C_ADDR = $_POST["C_ADDR"];
	$C_ADDR2 = $_POST["C_ADDR2"];
	$C_NAME = $_POST["C_NAME"];
	$C_HAND = $_POST["C_HAND"];
	$C_BANK = $_POST["C_BANK"];
	$C_BANKNUM = $_POST["C_BANKNUM"];
	$C_BANKNAME = $_POST["C_BANKNAME"];
	$C_DIV = $_POST["C_DIV"];
	$C_FEE = $_POST["C_FEE"];
	$C_PRODUCT = $_POST["C_PRODUCT"];


	$date	= $_POST['date'];

	$db->get("select * from $member_table where C_ID='$id'", $custs, $custn);

	if ($custn>0 )
	{
		js("alert('해당 ID는 이미 사용중입니다.');location.replace('main.php?menu=1&sub_menu=1');");
	}
	else
	{

		if($c_username != ""){
		$db->get("select * from $member_table where C_ID='$c_username'", $recs, $recn);
		$r_code	= $recs[0]['C_CODE'];
		$r_name	= $recs[0]['C_NAME'];
		if($recn == "0"){
			js("alert('상위업체 아이디를 확인해주세요');location.replace('main.php?menu=1&sub_menu=1');");
			exit;
		}
	}
		$C_NAL =0;
		$db->get("select * from $member_table where C_C_CODE='$r_code'", $recs, $recn);
		$C_NAL = $recn+1;
		// $db->get("select * from $member_table where C_ID='$h_username'", $recs, $recn);
		// $h_code	= $recs[0]['C_CODE'];
		// $h_name	= $recs[0]['C_NAME'];
		// $db->get("select * from $member_table where C_H_CODE='$h_code'", $recs, $recn);
		// if($recn>1){
		// 	js("alert('후원인을 확인해주세요');location.replace('main.php?menu=1&sub_menu=1');");
		// 	exit;
		// }




		$db->get("select * from $member_table order by C_CODE desc limit 0,1", $cnts, $cntn);
		$code	= $cnts[0]['C_CODE'] +1;

		$sql = "C_CODE			='$code',
				C_DATE			='$date',
				C_NAME			='$C_NAME',
				C_HAND			='$C_HAND',
				C_ID			='$id',
				C_PASS			='$passwd',
				C_EMAIL			='$email',
				C_C_CODE		='$r_code',
				C_C_ID		='$c_username',
				C_JISA			='$centers',
				c_country_num		='$country',
				C_FIN_PASS		='$finpass',
				C_ANAME     = '$C_ANAME',
				C_ATEL     = '$C_ATEL',
				C_ADIV     = '$C_ADIV',
				C_AREG     = '$C_AREG',
				C_PASSVIEW     = '$C_PASSVIEW',
				C_FEE     = '$C_FEE',
				C_BANK		='$C_BANK',
				C_BANKNUM		='$C_BANKNUM',
				C_BANKNAME		='$C_BANKNAME',
				C_STATE		='$C_STATE',

				C_DIV		='$C_DIV',


				C_ZIP		='$C_ZIP',
				C_ADDR		='$C_ADDR',
				C_ADDR2		='$C_ADDR2',
				C_PRODUCT		='$C_PRODUCT',
				c_dis='1',
				C_NAL='$C_NAL'
				";
				// echo $sql;exit;
				$db->insert($member_table, $sql);

				$date = date("Y-m-01");
				$sql = "c_code		='$code',
				c_id		='$id',
				c_date			='$date'";
				$db->insert($userinfo, $sql);

				if($C_DIV == 2){

					js("alert('회원등록이 완료되었습니다.');location.replace('main.php?menu=1&sub_menu=1');");
				}
				else if($C_DIV == 3){

					js("alert('회원등록이 완료되었습니다.');location.replace('main.php?menu=1&sub_menu=2');");
				}else if($C_DIV == 4){
					js("alert('회원등록이 완료되었습니다.');location.replace('main.php?menu=1&sub_menu=3');");
				}else if($C_DIV == 5){
					js("alert('회원등록이 완료되었습니다.');location.replace('main.php?menu=1&sub_menu=4');");
				}else if($C_DIV == 6){
					js("alert('회원등록이 완료되었습니다.');location.replace('main.php?menu=1&sub_menu=5');");
				}else{
					js("alert('회원등록이 완료되었습니다.');location.replace('main.php?menu=1&sub_menu=2');");
				}
	}
?>