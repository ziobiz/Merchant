<?
	include "com.php";

	$db->get("select * from center where c_name='$_POST[id]'", $boards, $boardn);

	if($boardn>0){
		$tools->alertJavaGo('이미등록된 센터입니다..', 'main.php?menu=4&sub_menu=4');
		exit;
	}
	
	$upsql = "c_name='$_POST[id]',c_date='$_POST[date]', c_charge='$_POST[charge]', c_tell='$_POST[tel]', c_gubun='$_POST[center_type]'";

	$db->insert('center', $upsql);
	
	$tools->alertJavaGo('등록되었습니다.', 'main.php?menu=4&sub_menu=4');
?>