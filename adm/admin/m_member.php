<?
	switch($sub_menu)
	{
		case 1:
			$div=2;
			if ($_GET[in_menu] == 1){ include "member_change.php";}
			else if ($_GET[in_menu] == 2){ include "member_add.php";}
			else{include "member6.php";}
			break;
		case 2:
			$div=3;
			if ($_GET[in_menu] == 1){ include "member_change.php";}
			else if ($_GET[in_menu] == 2){ include "member_add.php";}
			else{include "member.php";}
			break;
		case 3:
			$div=4;
			if ($_GET[in_menu] == 1){ include "member_change.php";}
			else if ($_GET[in_menu] == 2){ include "member_add.php";}
			else{include "member2.php";}
			break;
		case 4:
			$div=5;
			if ($_GET[in_menu] == 1){ include "member_change.php";}
			else if ($_GET[in_menu] == 2){ include "member_add.php";}
			else{include "member3.php";}
			break;
		case 5:
			$div=6;
			if ($_GET[in_menu] == 1){ include "member_change.php";}
			else if ($_GET[in_menu] == 2){ include "member_add.php";}
			else{include "member8.php";}
			break;
		case 6:
			$div=3;
			if ($_GET[in_menu] == 1){ include "member_change.php";}
			else if ($_GET[in_menu] == 2){ include "member_add.php";}
			include "member7.php";
			break;
		case 7:
			$div=4;
			if ($_GET[in_menu] == 1){ include "member_change.php";}
			else if ($_GET[in_menu] == 2){ include "member_add.php";}
			include "member4.php";
			break;
		case 8:
			$div=5;
			if ($_GET[in_menu] == 1){ include "member_change.php";}
			else if ($_GET[in_menu] == 2){ include "member_add.php";}
			include "member5.php";
			break;
		case 9:
			$div=6;
			if ($_GET[in_menu] == 1){ include "member_change.php";}
			else if ($_GET[in_menu] == 2){ include "member_add.php";}
			include "member9.php";
			break;
		default:
			include "member.php";
			break;
	}
?>