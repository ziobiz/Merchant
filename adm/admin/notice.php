<script type="text/javascript" src="se2/js/HuskyEZCreator.js" charset="utf-8"></script>

<?

/*
	switch($sub_menu)
	{
		case 0:
			include "board_list.php";
			break;
		case 1:
			include "board_list.php";
			break;
		case 11:
			include "board_write.php";
			break;
		case 111:
			include "board_view.php";
			break;
		case 2:
			include "pop.php";
			break;
		default :
			include "board_list.php";
			break;
	}

	*/

		switch($sub_menu)
	{
		// case 1:
		// 	if ($_GET[in_menu] == 1){include "board_write.php";}
		// 	if ($_GET[in_menu] == 2){include "board_view.php";}
		// 	else{include "board_list.php";}
		// 	break;
			/*
		case 2:
			include "pop.php";
			break;
	*/
	default:
	if ($_GET["in_menu"] == 1){include "board_write.php";}
	if ($_GET["in_menu"] == 2){include "board_view.php";}
	else{include "board_list.php";}
		break;
	}
?>