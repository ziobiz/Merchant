<meta charset="utf-8">
<?
$dates = explode("~", $query2);

$date_s ="2020-01-01";
$date_e = $dates[1];

	switch($searchSel)
	{
		case "C_DATE":$searchSql = " and C_DATE like '%$query%'";break;
	}
		
		
	if ($searchSel == "name")
		{
		$name = $query;
		$db->get("select * from cust_member where C_NAME='$name'", $custs, $custn);
		$mem_code = $custs[0]['C_CODE'];
		$searchSql .= "and c_code='$mem_code'";
		}

?>
<table cellpadding="0" cellspacing="0" width="100%" border="1" >
	<tr>
		<td align="center">No.</td>
		<td align="center">날짜</td>
		<td align="center">사용자</td>
		<td align="center">이름</td>
		<td align="center">ETH</td>
		<td align="center">시세</td>
		<td align="center">USD</td>
		<td align="center">c_txid</td>



	</tr>

	
<?

	

	$start = $_REQUEST[start];
	if(empty($start)) $start = 1;

	
	/*
	$sdate =$date_s." 00:00:00"; 
	$edate = $date_e." 23:00:00";
	$searchSql .= "and c_date between '$sdate' and '$edate'";
	*/


	$sql = "select * from charge_list  where  1=1 $searchSql order by idx desc";
	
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
	
	<td align="center"><?=$listno?></td>
	<td align="center"><?=$rs[$i]['c_date']?></td>
	<td align="center"><?=$custs[0]['C_ID']?></td>
	<td align="center"><?=$custs[0]['C_NAME']?></td>
	<td align="center"><?=$rs[$i]['c_qty']?></td>
	<td align="center"><?=$rs[$i]['c_price']?></td>
	<td align="center"><?=$rs[$i]['c_usd']?></td>
	<td align="center"><?=$rs[$i]['c_txid']?></td>
</tr>
<?
	$listno--;
	}
					
?>
<tr><td colspan=4 align="center">Total :</td><td> &nbsp; <?=$total?></td></tr>
</table>