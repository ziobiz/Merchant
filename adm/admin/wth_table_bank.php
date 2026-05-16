<meta charset="utf-8">
<?
	
	$dates = explode("~", $query);

	$date_s =$dates[0];
	$date_e = $dates[1];

	$sdate = $date_s." 00:00:00";
	$edate = $date_e." 23:59:59";
	
?>

	<table cellpadding="0" cellspacing="0" width="100%" border="1" >
    <tr>
		<td class="admiddle1" width="5%">입금은행</td>
		<td class="admiddle1" width="13%">입금계좌</td>
		<td class="admiddle1" width="10%">고객관리성명</td>
		<td class="admiddle1" width="10%">입금액</td>
		<td class="admiddle1" width="8%">출금통장표시내용</td>
		<td class="admiddle1" width="5%">입금통장표시내용</td>
		<td class="admiddle1" width="10%">입금인코드</td>
		<td class="admiddle1" width="10%">비고</td>
		<td class="admiddle1" width="10%">업체사용key</td>
		<td class="admiddle1" width="10%">점장</td>
	</tr>

	<?	
		switch($searchSel)
		{
		case "C_ID":$searchSql = " and c_id like '%$query%'";break;
		case "C_CODE":$searchSql = " and c_code like '%$query%'";break;
		case "C_DATE":$searchSql = " and c_date between '$sdate' and '$edate'";break;
		}
		
		if ($searchSel == "C_NAME") 
		{
			$db->get("select * from $member_table where C_NAME='$query'", $custs, $custn);

			$code = $custs[0]['C_CODE'];


			$searchSql = "and c_code='$code'";
		
		}

		$sql = "select * from $with_list  where 1=1 and c_state = 'Request'  $searchSql order by idx desc";
		
		$db->get($sql,$rs,$rn);

		$start = $_REQUEST['start'];
		if(empty($start)) $start = 1;
		$pagelistcount = $rn;
		$pagecount = 10;

		$listno = $rn-($pagelistcount*($start-1));

		for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$rn; $i++)
		{		
			$code = $rs[$i]['c_code'];
			
			$db->get("select * from $member_table where C_CODE='$code'", $custs, $custn)
	?>
	<tr>		
		<td class="adcon"><?=$rs[$i]['c_bank']?></td>
		<td class="adcon" style="mso-number-format:'\@';"><?=$rs[$i]['c_banknum']?></td>
		<td class="adcon"><?=$rs[$i]['c_bankname']?></td>
		<td class="adcon"><?=$rs[$i]['c_total']?></td>
		<td class="adcon"></td>
		<td class="adcon"></td>
		<td class="adcon"></td>
		<td class="adcon"></td>
		<td class="adcon"></td>
		<?
		$db->get("select * from $member_table where c_code='$code'", $lows, $lown);

		if($lows[0]['C_JIK2']<4){
	
			$up_code = $lows[0]['C_C_CODE'];
		
			$check_low = 1;
			
		
			while ($check_low)
			{
				$sql = '';
				$db->get("select * from $member_table where C_CODE='$up_code' ", $lows2, $lown2);
				
				if($lows2[0]['C_JIK2']>3){
					$ju_id=$lows2[0]['C_ID'];
					$ju_name=$lows2[0]['C_NAME'];
					break;
				}
		
		
				$up_code  	= $lows2[0]['C_C_CODE'];
				
				
				if ($up_code == "0" || $up_code =='') 
				{
					$check_low = 0; 
					break;
				}
				
			}
		}
		?>
		<td class="adcon"><?=$ju_id?>(<?=$ju_name?>)</td>
		

	</tr>

	<?
		$listno--;
		}	
		

		
	?>
	</table>
