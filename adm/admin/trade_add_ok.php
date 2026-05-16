<?
	include "com.php";

	


	$c_type	= $_POST['c_type'];
	$price		= $_POST['price'];
	$maxAmount		= $_POST['maxAmount'];

		

			$edate = date("Y-m-d", strtotime("+200 day".$date));

			//매출등록
			$sql = "c_type		='$c_type',
					price		='$price',
					maxAmount		='$maxAmount'";

			$db->insert("tradeInfo", $sql);

		
		js("alert('트레이드 등록을 완료하였습니다.');location.replace('main.php?menu=2&sub_menu=2');");
	
?>