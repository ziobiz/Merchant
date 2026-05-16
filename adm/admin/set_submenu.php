<?
// 탑메뉴 포인트 초기화
$top_menu_pos = array("","","","","","","","","");

// 포지션, 서브 메뉴 설정
if ($sub_menu > 10){
	$ss_menu = $sub_menu -10;
}else {
	$ss_menu = $sub_menu ;}

$sub_menu_name = sub_menu_id.$ss_menu;

//$sub_right =  iconv("EUC-KR", "UTF-8",$l_menus[$menu][$sub_menu_name]);

$top_menu_pos[$menu] = "current";
$title_menu  = $top_menu[$menu];
$sub_title   = $top_menu[$menu]." - ".$l_menus[$menu][$sub_menu_name];
$sub_title2	 = $l_menus[$menu][$sub_menu_name];

if ($menu == 100 || $menu == "" || $menu == -1)
{
	$title_menu  = "ADMIN 관리자 페이지";
	$sub_title   = "ADMIN 관리자 페이지";
}

?>