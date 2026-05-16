<?
	include "com.php";	
	
	$idx = $_GET["idx"];
	
	$sql_pr = "select * from product where idx = '$idx'";
	$db->get($sql_pr, $rs, $rn);
	// print_r($rs);exit;
	$pr_img = $rs[0]["pr_img"];
	$img1 = $rs[0]["img1"];
	$img2 = $rs[0]["img2"];
	$img3 = $rs[0]["img3"];
	$img4 = $rs[0]["img4"];
	$img5 = $rs[0]["img5"];
	$img6 = $rs[0]["img6"];
	$img7 = $rs[0]["img7"];
	$file_dir = $_SERVER["DOCUMENT_ROOT"]."/upload";
	if($pr_img != ""){
			@unlink($file_dir."/".$pr_img);

	}
	if($img1 != ""){
			@unlink($file_dir."/".$img1);

	}
	if($img2 != ""){
			@unlink($file_dir."/".$img2);

	}
	if($img3 != ""){
			@unlink($file_dir."/".$img3);

	}
	if($img4 != ""){
			@unlink($file_dir."/".$img4);

	}
	if($img5 != ""){
			@unlink($file_dir."/".$img5);

	}
	if($img6 != ""){
			@unlink($file_dir."/".$img6);

	}
	if($img7	 != ""){
			@unlink($file_dir."/".$img7);

	}
	

	$sql = "where idx='$idx'";
	
	$db->delete("product", $sql);
	
	$tools->alertJavaGo('삭제되었습니다.', 'main.php?menu=6&sub_menu=3');

?>