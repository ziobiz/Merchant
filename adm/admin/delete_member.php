<?
	include "com.php";
	$code = $_GET[code];
	$start =$_GET[starts];
	$sql_c = "select * from cust_member where C_C_CODE='$code'";
	$db->get($sql_c,$rcs,$rcn);

	$sql_h2 = "select * from cust_member where C_H_CODE='$code'";
	$db->get($sql_h2,$rhs,$rhn);

	$url = "main.php?menu=1&sub_menu=1&start=".$start;
	if ($rcn > 0 )
	{
		$tools->alertJavaGo('하부에 매니저이 있습니다.',$url);
	}
	if ($rhn > 0 )
	{
		$tools->alertJavaGo('하부에 후원인이 있습니다.', $url);
	}

	$sql = "delete from cust_member where C_CODE = '$code'";

	if ($db->result($sql))
	{
		$tools->alertJavaGo('삭제되었습니다.', $url);
	}
?>