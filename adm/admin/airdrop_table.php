<meta charset="utf-8">
<?
$dates = explode("~", $query2);

$date_s ="2020-01-01";
$date_e = $dates[1];

$search_sel = $_REQUEST[search_sel];
$search_txt = $_REQUEST[search_txt];
$url = "&search_sel=$search_sel&search_txt=$search_txt";

$sqlsearch = "";
if(empty($search_txt))$sqlsearch = "";
else
{
	$searchSql = "";
	switch($search_sel)
	{
		case "c_id":
		$db->get("select * from $airdrop_table where c_id='$search_txt'", $custs, $custn);
		$code = $custs[0]['C_CODE'];
		$sqlsearch .= "and c_code='$code'";break;
		case "c_name":
		$db->get("select * from $airdrop_table where c_name='$search_txt'", $custs1, $custn1);
		$code1 = $custs1[0]['C_CODE'];
		$sqlsearch .= "and c_code='$code1'";break;
		case "c_date":$sqlsearch .= " and c_date like '%".$search_txt."%'";break;
		case "c_content":$sqlsearch .= " and c_content like '%".$search_txt."%'";break;
	}
}

?>
<table cellpadding="0" cellspacing="0" width="100%" border="1" >
	<tr>
		<td class="adcon" width="5%">No.</td>
		<td class="adcon" width="8%">일시</td>
		<td class="adcon" width="10%">아이디</td>
		<td class="adcon" width="10%">이름</td>
		<td class="adcon" width="4%">수량</td>
		<td class="adcon" width="20%">내용</td>



	</tr>

	
<?

	

	$start = $_REQUEST[start];
	if(empty($start)) $start = 1;

	
	/*
	$sdate =$date_s." 00:00:00"; 
	$edate = $date_e." 23:00:00";
	$searchSql .= "and c_date between '$sdate' and '$edate'";
	*/


	$sql = "select * from $airdrop_table  where  1=1 $searchSql order by idx desc";
	
	$db->get($sql,$rs,$rn);
	
	$pagelistcount = $rn;
	$pagecount = 10;
	$listno = $rn-($pagelistcount*($start-1));
	
	for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$rn; $i++)
	{

		$code = $rs[$i]['c_code'];	
		$total = $total+$rs[$i]['c_cash'];

		if($rs[$i]['c_ethprice']!=""){
			$eth=$rs[$i]['c_cash']/$rs[$i]['c_ethprice'];
		}else{
			$eth="0";
		}





		$db->get("select * from $member_table where c_code='$code'", $custs, $custn);
?>

<tr>
	
		<td class="adcon"><?=$listno?></td>
		<td class="adcon">
		<font color="#000000"><?=$rs[$i]['c_date']?></font></td>
		<td class="adcon">
		<font color="#000000"><?=$rs[$i]['c_id']?></font></td>
		<td class="adcon">
		<font color="#000000"><?=$rs[$i]['c_name']?></font></td>
		<td class="adcon"><?=$rs[$i]['c_qty']?></td>
		<td class="adcon">
		<font color="#000000"><?=$rs[$i]['c_content']?></font></td>
</tr>
<?
	$listno--;
	}
					
?>
<tr><td colspan=4 align="center">Total :</td><td> &nbsp; <?=$total?></td></tr>
</table>