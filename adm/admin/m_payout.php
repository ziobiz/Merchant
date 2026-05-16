<?
	switch($sub_menu)
	{
		case 1:
			include "withdrawal_m.php";
			break;
			// if ($_GET[in_menu] == 1){ include "withdrawal_add.php";}
			// if ($_GET[in_menu] == 2){ include "withdrawal_change.php";}
			// else{include "withdrawal_m.php";}
			// break;
		case 2:
			include "withdrawal_m2.php";
			break;
		case 3:
			include "withdrawal_m3.php";
			break;
		case 4:
			if ($_GET[in_menu] == 1){ include "emoney_add.php";}
			if ($_GET[in_menu] == 2){ include "emoney_edit.php";}
			include "emoney.php";
			
			break;
		// case 4:
		// 	if ($_GET[in_menu] == 1){ include "deposit_add.php";}
		// 	if ($_GET[in_menu] == 2){ include "deposit_edit.php";}
		// 	include "withdrawal_m4.php";
		// 	break;
		
	
		default:
			include "withdrawal_m.php";
			break;
	}
?>