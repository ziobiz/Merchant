<?
	switch($sub_menu)
	{
		case 1:
			if ($_GET[in_menu] == 1){ include "sell_change.php";}
			if ($_GET[in_menu] == 2){ include "sell_add.php";}
			else{

				include "sell.php";


			}
			break;

		case 2:
			// if ($_GET[in_menu] == 1){ include "ex_add.php";include "exchange.php";}
			// if ($_GET[in_menu] == 2){ include "ex_chn.php";include "exchange.php";}
			if($_GET["in_menu"] == ""){
				include "exchange.php";
			}

		break;
		case 3:
			// if ($_GET[in_menu] == 1){ include "trade_add.php";include "tradeList.php";}
			// if ($_GET[in_menu] == 2){ include "trade_change.php";include "tradeList.php";}
			if($_GET["in_menu"] == ""){
				include "tradeList.php";
			}

		break;
		case 3:
			// if ($_GET[in_menu] == 1){ include "deposit_add.php";}
			// if ($_GET[in_menu] == 2){ include "airdrop_edit.php";}
			// include "withdrawal_m5.php";
		break;
		default:
			include "sell.php";
			break;
	}
?>