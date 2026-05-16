<?
	include "com.php";

	$db->get("select * from $member_table where C_ID='$_POST[id]'", $rs, $rn);
	$code = $rs[0]['C_CODE'];
	$date=$_POST['bdate'];

	$upsql = "c_code='$code', c_qty='$_POST[qty]',c_price='$_POST[price]',c_usd='$_POST[usd]', c_type='$_POST[type]',c_txid='1234567890',c_date='$date' where idx='$_POST[idx]'";


		if ($db->update('charge_list', $upsql))
		{
			$tools->alertJavaGo('수정되었습니다.', 'main.php?menu=3&sub_menu=3');
		}
	
?>