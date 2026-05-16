<?
	include "com.php";

	$user_id	= $_POST['user_id'];
	$total	= $_POST['total'];
	$coins	= $_POST['coins'];
	$status	= $_POST['status'];

	$db->get("select * from $member_table where C_ID='$user_id'", $rs, $rn);

	if ($rn ==0)
	{js("alert('회원ID를 확인하세요.');location.replace('main.php?menu=3&sub_menu=4');");}
	else
	{
		$code = $rs[0]['C_CODE'];
		$date = $_POST['bdate'];	

		$date_now = date('Y-m-d H:i:s');
		

		if($status=="1"){		
			$sql = "c_date		='$date',
				c_code		='$code',
				c_qty		='$total',
				c_state		='$status',
				c_type='$coins',
				e_date		='$date_now',
				c_txid		='1234567890'";
		}else{
			$sql = "c_date		='$date',
				c_code		='$code',
				c_qty		='$total',
				c_state		='$status',
				c_type='$coins'";
		}


		$db->insert($charge_list, $sql);

		js("alert('입금 등록을 완료하였습니다.');location.replace('main.php?menu=3&sub_menu=4');");
	}
?>