<meta charset="utf-8">
<?	
	$date_s = $query." 00:00:00";
	$date_e = $query." 23:59:59";

	switch($searchSel)
	{
		case "code":$search_sql = " and C_CODE like '%$query%'";break;
		case "id":$search_sql = " and C_ID like '%$query%'";break;
		case "name":$search_sql = " and C_NAME like '%$query%'";break;
		case "date":$search_sql = " and C_DATE between '$date_s' and '$date_e'";break;
	}
?>
				<table cellpadding="0" cellspacing="0" width="100%" border="1" >
				<tr>
					<td width="7%" align="center">변경일자</td>
					<td width="5%">아이디</td>
					<td width="8%">변경전 이메일</td>
					<td width="7%">변경후 이메일</td>
					<td width="7%">본인 몸값</td>
				</tr>
				<?
					
					if(empty($_REQUEST[searchText]))$searchSql = "";
		else
		{
			$searchSql = "";

			if ($ss == "date")
			{
				$date_s = $st." 00:00:00";
				$date_e = $st." 23:59:59";
			}

			switch($ss)
			{
				case "code":$searchSql = " and C_CODE like '%$st%'";break;
				case "sponsor":$searchSql = " and C_H_ID like '%$st%'";break;
				case "id":$searchSql   = " and C_ID like '%$st%'";break;
				case "email":$searchSql   = " and C_EMAIL like '%$st%'";break;
				case "name":$searchSql = " and C_NAME like '%$st%'";break;
				case "date":$searchSql = " and C_DATE between '$date_s' and '$date_e'";break;
			}
		}

		
		$start = $_REQUEST[start];
		if(empty($start)) $start = 1;

		$pagelistcount = 30;
		$pagecount = 10;


         $slimit = ($start-1) * $pagelistcount;
         $elimit = $pagelistcount;
		 $sqlsearch = explode("~",$_REQUEST["sqlsearch"]);

		 $date1 = $sqlsearch[0];
		 $date2 = $sqlsearch[1];

		 if ($date1 == "") {$date1 = date("Y")."-01-01"." 00:00:00";}else{$date1.$date1." 00:00:00";}
		 if ($date2 == "") {$date2 = date("Y-m-d")." 23:59:59";}else{$date2=$date2." 23:59:59";}
		 $searchSql .= "and C_EMAILDATE between '$date1' and '$date2'";
		$sql = "select * from $member_table where C_OLD_EMAIL <> '' $searchSql order by C_EMAILDATE desc ";
		
		$db->get($sql,$rs,$rn);

		for($i=0; $i<$rn; $i++)
		{
			$member_code	= $rs[$i]['C_CODE'];

			$db->get("select * from $member_table where c_code='$c_c_code'", $recs, $recn);
			
			
			$db->get("select * from $member_table where C_H_CODE='$c_h_code'", $boards, $boardn);
			

			$jik	= $rs[$i]['C_JIK'];

			$db->get("select sum(c_cash) as total from $sell_table where c_code='$member_code' and c_state1='Active' ", $sells, $selln);
				?>
				<tr>
				<td class="adcon"><?=($rs[$i]['C_EMAILDATE'])?></td>
				<td class="adcon"><?=($rs[$i]['C_ID'])?></td>
				<td class="adcon"><?=($rs[$i]['C_OLD_EMAIL'])?></td>
				<td class="adcon"><?=($rs[$i]['C_EMAIL'])?></td>
				<td class="adcon"><?=number_format($sells[0]['total'])?></td>
				</tr>
				<?
						$listno--;
					}
		
				?>
				</table>
