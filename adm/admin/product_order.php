<?
	include "com.php";	

	$idx = $_GET["idx"];
	$p_total = $_POST["p_total"];
	// print_r($_POST);exit;
	
	
	for($i=0; $i<$p_total; $i++){
		$p_idx = $_POST["idx$i"];
		$c_order = $_POST["order$p_idx"];

		$upsql = "c_order ='$c_order'
			
		
			where idx	='$p_idx'";
			// echo $upsql;exit;
			$db->update("product", $upsql);

			
	}



	$tools->alertJavaGo('배송정보 수정 하였습니다.', 'main.php?menu=6&sub_menu=3');
?>