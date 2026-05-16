<?
	switch($sub_menu)
	{
		case 1:
			if ($_GET[in_menu] == 1){include "ID_change.php";}
			else{include "idlist.php";}
			break;
		case 2:
			include "id_add.php";
			break;
		case 3:
			include "su_info.php"; break;
			case 4:
				if ($_GET["in_menu"] == 1){include "slide_add.php";}
				else if($_GET["in_menu"] == 2){include "slide_change.php";} 
				else{include "slide_list.php";}
				break;
		case 5:
			if ($_GET[in_menu] == 1){include "center_add.php";}
			else if($_GET[in_menu] == 2){include "center_change.php";} 
			else{include "center_list.php";}
			break;
		/*case 5:
			include "cupon_manage.php"; break;
		case 6:
			include "stock_info.php"; break;
*/
		default:
			include "su_info.php";
			break;
	}
/*
	switch($sub_menu)
	{
		case 1:
			include "su_info.php";
			break;
		
		default:
			include "su_info.php";
			break;
	}
*/
?>