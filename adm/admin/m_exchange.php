<?

	switch($sub_menu)
	{
		case 1:
			include "exchange_hntc.php";
			break;
			
		case 2:
			include "exchange_su.php";
			break;

		case 3:
				include "p2p_list.php";
			break;
/*		
		case 4:
				include "point_list.php";
			break;
*/
		default:
			include "exchange_hntc.php";
			break;
			
	}

?>