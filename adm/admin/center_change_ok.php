<?
	include "com.php";

	$upsql = "c_name='$_POST[id]',c_date='$_POST[date]', c_charge='$_POST[charge]', c_tell='$_POST[tel]', c_gubun='$_POST[center_type]' where idx='$_POST[idx]'";

	//echo $upsql;
	$db->update('center', $upsql);
	
	$tools->alertJavaGo('수정되었습니다.', 'main.php?menu=4&sub_menu=4');
?>