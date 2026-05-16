<?
	include "com.php";

	$send_id	= $_POST['send_id'];
	$receive_id	= $_POST['receive_id'];
	$total	= $_POST['total'];
	$c_txid	= $_POST['c_txid'];


	$db->get("select * from $member_table where C_ID='$send_id'", $rs, $rn);

	if ($rn ==0)
	{js("alert('보내는 사람 확인하세요.');location.replace('main.php?menu=3&sub_menu=4');");}
	else
	{
		$send_code = $rs[0]['C_CODE'];
		
		$db->get("select * from $member_table where C_ID='$receive_id'", $rs, $rn);
		if ($rn ==0)
		{js("alert('받는사람 사람 확인하세요.');location.replace('main.php?menu=3&sub_menu=4');");exit;}
		
		$receive_code = $rs[0]['C_CODE'];
		$date = date("Y-m-d H:i:s");

		
		// idx, send_id, send_code, receive_id, receive_code, emoney, fee, total, c_date, c_time, c_state, c_addr, c_txid

		
			$sql = "c_date		='$date',
				send_id		='$send_id',
				send_code		='$send_code',
				receive_id		='$receive_id',
				receive_code		='$receive_code',
				emoney		='$total',
				total		='$total',
				c_txid		='$c_txid'
				";
		


		$db->insert($p2p, $sql);

		js("alert('P2P 등록을 완료하였습니다.');location.replace('main.php?menu=3&sub_menu=4');");
	}
?>