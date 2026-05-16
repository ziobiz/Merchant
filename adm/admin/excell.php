<?
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );
ini_set('memory_limit','-1');
$name = $_REQUEST['name'];
if ( $name == "sudang")
{
	$file_name = "수당내역-".date("Y-m-d")."-".rand();
}

else if ($name=="delivery")
{
	$file_name = "배송내역-".date("Y-m-d")."-".rand();
}
else if ($name=="cust")
{
	$file_name = "회원내역-".date("Y-m-d")."-".rand();
}
else if ($name=="sell")
{
	$file_name = "매출내역-".date("Y-m-d")."-".rand();
}
else
{
	$file_name="기타-".date("Y-m-d")."-".rand();
}

// if ($name!="cust"){
// header( "Content-type: application/vnd.ms-excel" );
// header( "Content-Disposition: attachment; filename=$file_name.xls" );
// header( "Content-Description: PHP4 Generated Data" );
// }

	include "../lib/basic_class.php";
	include "../lib/config.php";
	include "../lib/common.php";
	include "../lib/com_class.php";
	include "../lib/php_page.php";
	include "../lib/php_function.php";


$target = is_set($_REQUEST['target']);
$name = is_set($_REQUEST['name']);



$query =  is_set($_REQUEST['sqlsearch']);
$query2 =  is_set($_REQUEST['sqlsearch2']);

if (is_set($_REQUEST['sqlsearch']) != "") {
$query = str_replace("\\","",$query);
$query = str_replace("%","'",$query);
}
else if (is_set($_REQUEST['sqlsearch']) == "") { $query ="";}

$searchSel = is_set($_GET['search']);

$sear_date = is_set($_GET['sqlsearch']);

$stype		= is_set($_GET['stype']);
//디비연결

$excell_query = is_set($_REQUEST['query']);
$excell_query = is_empty($excell_query) ? "" : base64_decode($excell_query);

$excell_query2 = is_set($_REQUEST['query2']);
$excell_query2 = is_empty($excell_query2) ? "" : base64_decode($excell_query2);


if ($name=="cust")
	{
		// echo "asd";exit;
		include "cust_table.php";
		exit;
	}
?>
				<div id=contentLayer style='border:0; width: 1000; height: 600; overflow-x:auto;overflow-y:auto;scrollbar-face-color:#D4D4D4; scrollbar-shadow-color:#D5D5D5; scrollbar-highlight-color:#FFFFFF; scrollbar-3dlight-color:#7f7f7f; scrollbar-darkshadow-color:#757575; scrollbar-track-color:#F0F0F0; scrollbar-arrow-color:#7d7d7d;'>

<?
    if ( $name == "sudang")
	{
		include "su_table.php";
	}else if ( $name == "sudang2")
	{
		include "su_table2.php";
	}
	 else if ( $name == "product")
	{
		include "product_table.php";
	}
	else if ( $name == "pay")
	{
		$top_msg = "출금신청 내역";
		include "wth_table.php";
	}
	else if ( $name == "bank")
	{
		$top_msg = "출금신청 내역";
		include "wth_table_bank.php";
		exit;
	}
	else if ( $name == "pay2")
	{
		$top_msg = "출금승인 내역";
		include "wth_commit_table.php";
	}
	else if ( $name == "pay3")
	{
		$top_msg = "입금 내역";
		include "deposit_table.php";
	}
	else if ( $name == "search")
	{
		$top_msg = "회원검색";
		include "search_table.php";
	}


	else if ($name=="delivery")
	{
		include "delivery_table.php";
	}
	else if ($name=="cust")
	{
		include "cust_table.php";
	}
	else if ($name=="cust2")
	{
		include "cust_table2.php";
	}
	else if ($name=="email")
	{
		include "email_table.php";
	}
	else if ($name=="sell")
	{
		$type = $_GET['type'];
		include "sell_table.php";
	}
	else if ($name=="su1")
	{
		$board_type = "boll_list";
		include "su_table.php";
	}
	else if ($name=="charge")
	{
		include "charge_table.php";
	}
	else if ($name=="airdrop")
	{
		include "airdrop_table.php";
	}
	else if ($name=="su2")
	{
		$board_type = "point_list";
		include "su_table2.php";
	}else {
		include "$target";
	}


?>
</div>

