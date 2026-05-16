<?
	include "com.php";

	$user_id	= strtolower($_POST['user_id']);
	$c_date	= $_POST['c_date'];
	$c_qty	= $_POST['c_qty'];
	$iidx	= $_POST['iidx'];
	$c_content = $_POST['c_content'];

	$db->get("select * from $member_table where C_ID='$user_id'", $rs, $rn);

	if ($rn ==0)
	{js("alert('회원ID를 확인하세요.');location.replace('main.php?menu=2&sub_menu=2');");}
	else
	{
		$code = $rs[0]['C_CODE'];
		$date = $_POST['bdate'];
		$C_ETH = $rs[0]['C_ETH'];
		$C_ETH_PATH = $rs[0]['C_ETH_PATH'];


		$amount = $total;
			

			//매출등록
			$sql = "c_date		='$c_date',
				c_qty		='$c_qty',	
				c_content		='$c_content' where idx='$iidx'";
			
			$db->update($airdrop_table, $sql);

			js("alert('입금내역 수정을 완료하였습니다.');location.replace('main.php?menu=2&sub_menu=3&sub_menu=3&in_menu=2&idx=$iidx');");
		
	}
?>