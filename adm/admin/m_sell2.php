<?

	switch($sub_menu)
	{
		case 1:
			include "coin_sell.php";
			break;
		
		case 2:
			include "coin_sell2.php";
			break;
		case 3:
			include "coin_sell3.php";
			break;
			
		default:
			include "coin_sell.php";
			break;			
	}

?>