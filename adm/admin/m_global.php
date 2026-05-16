<?
	switch($sub_menu)
	{
		case 1:
			include "global_bonus.php";
			break;
		case 2:
			include "global_list4.php";
			break;
		case 3:
			include "global_list5.php";
			break;
			/*
		case 4:
			include "global_list6.php";
			break;
		case 5:
			include "stock_manage.php";
			break;
*/
		default:
			include "global_bonus.php";
			break;
	}
?>