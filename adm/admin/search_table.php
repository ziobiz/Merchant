<meta charset="utf-8">
<?	
$ss = $_REQUEST['search'];$st = $_REQUEST['searchText'];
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

if($searchSql ==""){
	$searchSql = " and C_CODE like '123456'";
}
?>
				<table cellpadding="0" cellspacing="0" width="100%" border="1" >
				<tr>
					<td align="center">아이디</td>
					<td align="center">이메일</td>
					<td align="center">몸값</td>

				</tr>
				<?
					
					$sql = "select count(*) as total from $member_table where 1=1 $searchSql ";
					$db->get($sql,$rs,$rn);
					$total_cnt = $rs[0]['total'];
					
					$start = $_REQUEST[start];
					if(empty($start)) $start = 1;
			
					$pagelistcount = 20;
					$pagecount = 10;
			
			
					 $slimit = ($start-1) * $pagelistcount;
					 $elimit = $slimit + $pagelistcount;
			
				
			
					$sql = "select * from $member_table where 1=1 $searchSql order by C_CODE desc limit $slimit,$elimit ";
					
					$db->get($sql,$rs,$rn);
					
					for($i=0; $i<$rn; $i++)
					{
						$member_code = $rs[$i]['C_CODE'];
						$rank = $rs[$i]['C_JIK2'];
						
						$c_c_code = $rs[$i]['C_C_CODE'];
						$c_h_code = $rs[$i]['C_H_CODE'];

					
						$db->get("select sum(c_cash) as total from money_upgrade where c_code='$member_code' and c_state1 ='Active'",$sus1, $sun1);

				?>
				<tr>
					<td><?=$rs[$i]["C_ID"]?></td>
					<td><?=$rs[$i]["C_EMAIL"]?></td>
					<td><?=number_format($sus1[0]["total"])?></td>
				</tr>
				<?
						$listno--;
					}
		
				?>
				</table>
