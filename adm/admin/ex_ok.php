<?
	include "com.php";
	
	$uid	= trim($_POST['uid']);
	$point	= trim($_POST['cash']);

	$db->get("select * from cust_member where C_ID='$uid'",$rs, $rn);
	$code = $rs[0]['C_CODE'];
	
	if ($code == "")
	{
		echo("<script>alert('아이디를 확인하세요.');location.replace('main.php?menu=4&sub_menu=4')</script>");
		
	}
	else
	{
	$date = date("Y-m-d H:i:s");
	
	$sql = "c_code	='$code',
			c_id	='$uid',
			c_date	='$date',
			c_qty	='$point'";
			
	$db->insert($lanx_ex_diot, $sql);
	
	echo("<script>alert('입력되었습니다..');location.replace('main.php?menu=4&sub_menu=4')</script>");
	}
?>