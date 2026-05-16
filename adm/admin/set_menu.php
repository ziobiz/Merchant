<?
	$menu = $_GET['menu'];
	if ($menu == "") $menu = -1;	
	$sub_menu = $_GET['sub_menu'];

	$sql = "select * from left_menu where m_country='KR' order by idx";
	$db->get($sql,$l_menus,$l_menun);
	$top_menu 	= array();
	for ($i=0; $i<$l_menun; $i++)
	{
		$top_menu[$i] 	=$l_menus[$i]['m_name'];//$top_trans; iconv("EUC-KR", "UTF-8", $l_menus[$i][m_name]);
	}
?>