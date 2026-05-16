<?
	switch($sub_menu)
	{
		case 1:
			if ($_GET["in_menu"] == 1){ include "product_list_add.php";}
			else if ($_GET["in_menu"] == 2){ include "product_list_change.php";}
			else include "product_list.php";
			break;
		case 2:
			if ($_GET["in_menu"] == 2){ include "delivery_list_change.php";}
			else include "delivery_list.php";
			break;

		case 3:
			if ($_GET["in_menu"] == 1){ include "product_add.php";}
			else if ($_GET["in_menu"] == 2){ include "product_change.php";}
			else include "product.php";
			break;

		case 4:
			if ($_GET["in_menu"] == 1){ include "product_class_add.php";}
			else if ($_GET["in_menu"] == 2){ include "product_class_change.php";}
			else include "product_class.php";
			break;

		default:
			include "product_list.php";
			break;
	}
?>