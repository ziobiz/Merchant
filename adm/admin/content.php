<?
switch($menu)
{
	case 0:
		include "notice.php";
		break;
	case 1:
		include "m_member.php";
		break;
	case 2:
		include "m_sell.php";
		break;
	case 3:
		include "m_payout.php";
		break;
	case 4:
		include "m_info.php";
		break;
	case 5:
		include "m_global.php";
		break;
	case 6:
		include "m_emoney.php";
		break;

	default :
		include "notice.php";
		break;

}
?>
