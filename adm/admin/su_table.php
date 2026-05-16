<?
	
	$sdate = $query." 00:00:00";
	$edate = $query2." 23:59:00";
	
?>
				<table cellpadding="0" cellspacing="0" width="100%" border="1">
                <tr><td colspan="7" align="center"><?=$query?> ~ <?=$query2?></td></tr>
				
				<tr>
					<td height="30" width="10%"  class="adcon">No.</td>
					<td width="20%"  class="adcon">지급일</td>
					<td width="25%"  class="adcon">아이디</td>
					<td width="25%"  class="adcon">회원명</td>
					<td width="25%" class="adcon">내용</td>
					<td width="20%" class="adcon">금액</td>
				</tr>
                
                <?		

				
$searchSql = "and c_date between '$sdate' and '$edate'";
//$check_date = "and c_date between '$sdate' and '$edate'";

if ($check_id != "" && $ss == "id")
{
	$db->get("select * from $member_table where C_ID='".$check_id."'", $ids, $idn);

	$searchSql .= "and c_code='".$ids[0]['C_CODE']."'";
	$db->get("select * from su where 1=1 $searchSql", $rs, $rn);
}
else if ($check_id != "" && $ss == "payid")
{
	$searchSql .= "and c_pay_id='".$check_id."'";
	$db->get("select * from su where 1=1 $searchSql", $rs, $rn);
}
else
{
	$db->get("select * from su where 1=1 $searchSql ", $rs, $rn);
}


				// $db->get("select * from su where (c_date>='$s_date' and c_date <='$e_date') group by c_code", $rs, $rn);
				// echo "select * from su where (c_date>='$s_date' and c_date <='$e_date') group by c_code";
				$start = $_REQUEST['start'];
				if(empty($start)) $start = 1;
				$pagelistcount = $rn;
				$pagecount = 10;
						
				$listno = $rn-($pagelistcount*($start-1));

				$all_total = 0;
				
				for($i=0;  $i<$rn; $i++)
				{						
					$totals = 0;
					$totals = $totals+$rs[$i]["sil"];
					$code = $rs[$i]['c_code'];
												
					$db->get("select C_NAME from cust_member where c_code='$code'", $custs, $custn);
					if($rs[$i]["dis"] == "1" ){
						$MINUS = "onclick=delete_minus(".$rs[$i]['idx'].") style='cursor:pointer;'"; 
						if($rs[$i]["c_type"] == "MINUS" ){
							$ms = "style=color:#ff0000;font-weight:bold;>-";
						}
						if( $rs[$i]["c_type"] == "PLUS"){
							$ms = "style=color:#339933;font-weight:bold;>";
						}
					}else{
						$MINUS="";
						$ms=">";
					}
					if($rs[$i]["c_type"] == "MINUS" ){
						$all_total = $all_total - $totals;
					}else{
						$all_total = $all_total + $totals;
					}
			?>

				<tr>
					<td class="adcon" height="25" align="center"><?=$listno?></td>
					<td class="adcon"><?=$rs[$i]['c_date']?></td>
					<td class="adcon"><?=$rs[$i]['c_id']?></td>
					<td class="adcon"><?=$custs[0]['C_NAME']?></td>
					
					<td class="adcon"><?=$rs[$i]['title_1']."/".$rs[$i]['c_pay_id']?></td>
					<td class="adcon"<?=$ms?><?=$rs[$i]['sil']?></td>		
				</tr>
			<?
					$listno--;
				}
			
			?>
				<tr><td colspan="6" align="center"> 총합계 : <? echo number_format($all_total);?></td>
					<!-- <td><?=number_format($total_su1,4)?></td>
					<td><?=number_format($total_su2,4)?></td>
					<td><?=number_format($total_su3,4)?></td> -->
					<!-- <td><?=number_format($all_total,4)?></td>				 -->
				</tr>
                
                </table>