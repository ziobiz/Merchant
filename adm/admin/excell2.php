<?
//header( "Content-type: application/vnd.ms-excel" );
//header( "Content-Disposition: attachment; filename=report.xls" );
//header( "Content-Description: PHP4 Generated Data" );

	include "../lib_path/basic_class.php";
	include "../lib_path/config1.php";
	include "../lib_path/common.php";
	include "../lib_path/php_page.php"; 
	include "../lib_path/php_function.php"; 

echo $DB_USER."<br>";
$name = $_REQUEST['name'];
$query =  $_REQUEST['sqlsearch'];

if ($_REQUEST['sqlsearch'] != "") {
$query = str_replace("\\","",$query);
$query = str_replace("%","'",$query);
}
else if ($_REQUEST['sqlsearch'] == "") { $query ="";}

$searchSel = $_GET['searchSel'];
$sear_date = $_GET['seardate'];
//디비연결

?>
				<div id=contentLayer style='border:0; width: 1000; height: 600; overflow-x:auto;overflow-y:auto;scrollbar-face-color:#D4D4D4; scrollbar-shadow-color:#D5D5D5; scrollbar-highlight-color:#FFFFFF; scrollbar-3dlight-color:#7f7f7f; scrollbar-darkshadow-color:#757575; scrollbar-track-color:#F0F0F0; scrollbar-arrow-color:#7d7d7d;'>

<?
    if ( $name == "sudang")
	{
		include "su_table.php";
	}
	else if ( $name == "sudang2")
	{
		include "su_table2.php";
	}
	else if ( $name == "pay")
	{
	$top_msg = "출금신청 내역";
		include "wth_table.php";
	}
	else if ($name=="cust")
	{
		include "cust_table.php";	
	}
	else if ($name=="sell")
	{
		include "sell_table.php";	
	}
	else if ($name=="su1")
	{
		$board_type = "boll_list";
		include "su_table.php";	
	}
	else if ($name=="su2")
	{
		$board_type = "point_list";
		include "su_table2.php";	
	}


?>
</div>
