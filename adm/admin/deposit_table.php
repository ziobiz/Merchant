<meta charset="utf-8">

	<table cellpadding="0" cellspacing="0" width="100%" border="1" >
    <tr>
		<td align="center">No.</td>
		<td align="center">요청일</td>
		<td align="center">회원이름</td>
		<td align="center">회원아이디</td>
		<td align="center">코인</td>
		<td align="center">요청금액</td>
		<td align="center">TXID</td>
		<td align="center">입금완료일시</td>
	</tr>

	<?	
		switch($searchsel)
		{
			case "C_ID":
			$db->get("select * from $member_table where C_ID='$sear_date'", $custs, $custn);
			$code = $custs[0]['C_CODE'];
			$searchSql .= "and c_code='$code'";break;
			case "C_NAME":
			$db->get("select * from $member_table where C_NAME='$sear_date'", $custs1, $custn1);
			$code1 = $custs1[0]['C_CODE'];
			$searchSql .= "and c_code='$code1'";break;
			case "C_DATE":$searchSql .= " and c_date like '%".$sear_date."%'";break;
		}

		$sql = "select * from $charge_list  where 1=1 $searchSql order by idx desc";
		
		$db->get($sql,$rs,$rn);

		$start = $_REQUEST['start'];
		if(empty($start)) $start = 1;
		$pagelistcount = $rn;
		$pagecount = 10;

		$listno = $rn-($pagelistcount*($start-1));

		for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$rn; $i++)
		{		
			$code = $rs[$i]['c_code'];
			
			$db->get("select * from $member_table where C_CODE='$code'", $custs, $custn);

			$deposit_qty = floor($rs[$i]['c_qty'] * 1000000);
			$deposit_qty = $deposit_qty / 1000000;
	?>
	
	<tr>
		<td align="center"><?=$listno?></td>
		<td align="center"><?=$rs[$i]['c_date']?></td>
		<td align="center"><?=$custs[0]['C_NAME']?></td>
		<td align="center"><?=$custs[0]['C_ID']?></td>
		<td align="center"><?=$rs[$i]['c_type']?></td>
		<td align="center"><?=$deposit_qty?></td>
		<td align="center"><?=$rs[$i]['c_txid']?></td>
		<td align="center"><?=$rs[$i]['e_date']?></td>
	</tr>

	<?
		$listno--;
		}
	?>
	</table>