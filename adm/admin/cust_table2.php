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
					<td>날짜</td>
					<td>회원코드</td>
					<td>회원ID</td>
					<td>회원이름</td>
					<td>핸드폰</td>
					<td>팀실적</td>
					<td>멤버십/리더십</td>


					<td >매니저ID</td>
					<td >L등급</td>
					<td >상위리더십</td>

				</tr>
				<?

					$start = $_REQUEST[start];
					if(empty($start)) $start = 1;
//					mysql_query("set names utf8");
					$sql = "select * from cust_member where 1=1 $search_sql order by C_CODE desc";

					$db->get($sql,$rs,$rn);


					$pagelistcount = $rn;
					$pagecount = 10;
					$listno = $rn-($pagelistcount*($start-1));

					for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$rn; $i++)
					{
						$c_c_code	= $rs[$i]['C_C_CODE'];
			$c_h_code	= $rs[$i]['C_H_CODE'];
			$C_H_ID	= $rs[$i]['C_H_ID'];
			$C_JIK2	= $rs[$i]['C_JIK2'];
			$up_id = "";
			$up_name = "";
			if($C_JIK2 == 0){
				$array = array($c_c_code);
				$k=0;
				$cnt = count($array);
				for ($j=0;$j<$cnt;$j++){
					$value = $array[$j];
					if ($value != "") {
						$db->get("select * from $member_table where c_code='$value'", $ccs, $ccn);
						// echo "select * from $member_table where c_code='$value'";
						// print_r($ccs);
						// print_r($array);
						if ($ccs[0]['C_JIK2'] > 0) {
							$up_id =$ccs[0]['C_ID'];
							$up_name =$ccs[0]['C_NAME'];
							break;
						} else {
							// echo "ASd";
							array_push($array, $ccs[0]["C_C_CODE"]);
							//  print_r($array);exit;
						}

					}
					$cnt = count($array);
					$k++;
				}
			}else{
				$up_id =$rs[$i]['C_ID'];
				$up_name =$rs[$i]['C_NAME'];
			}
			// exit;
			$member_code	= $rs[$i]['C_CODE'];

			$db->get("select * from $member_table where c_code='$c_c_code'", $recs, $recn);

			$db->get("select * from board1 where c_code='".$member_code."'", $boards, $boardn);
			$c_up_code=$boards[0]["c_up_code"];

			$db->get("select * from board1 where idx='".$c_up_code."'", $boards, $boardn);
			$hid=$boards[0]["c_id"];
			$nal=$boards[0]["c_nal"];



			$db->get("select sum(sil) as total from su where c_code='$member_code' and title_2='SAVE'",$sus1, $sun1);
			$db->get("select sum(sil) as total from su where c_code='$member_code' and title_2='RB'",$sus2, $sun2);
			$db->get("select sum(sil) as total from su where c_code='$member_code' and title_2='TB'",$sus3, $sun3);
			$db->get("select sum(sil) as total from su where c_code='$member_code' and title_2='EB'",$sus4, $sun4);
			$db->get("select sum(sil) as total from su where c_code='$member_code' and title_2='RANK'",$sus5, $sun5);

			$db->get("select sum(c_qty) as total, sum(c_total) as c_total  from $with_list  where c_code =  '$member_code'  and c_state!='Cancel' and c_type='KRW'",$withsM,$withnM);


			$su_1=$sus2[0]['total']+$sus3[0]['total']+$sus4[0]['total']+$sus5[0]['total'];
			$with_1=$withsM[0]['total'];
			$su_total=$su_1-$with_1;

			$db->get("select sum(c_cash) as total from $sell_table  where c_code = '$member_code' and c_state1='Active'"  ,$sells,$selln);

				?>
				<tr>


		<td class="adcon" align="center"><?=$rs[$i]['C_DATE']?></td>
		<td class="adcon"><?=$rs[$i]['C_CODE']?></td>
		<td class="adcon"><?=$rs[$i]['C_ID']?></td>
		<td class="adcon"><?=$rs[$i]['C_NAME']?></td>
		<td class="adcon"><?=$rs[$i]['C_HAND']?></td>
		<td class="adcon" style="font-weight:bold;"><?=number_format($rs[$i]['C_PV_TA1']+$rs[$i]['C_PV_TA2']+$rs[$i]['C_PV_TA3']+$rs[$i]['C_PV_M4']+$rs[$i]['C_PV_M3']+$rs[$i]['C_PV_M2'])?></td>
		<td class="adcon"><?=$rs[$i]['C_JIK']?>/<?=$rs[$i]['C_JIK2']?></td>
		<!-- <td class="adcon"><?=number_format($rs[$i]['C_SU'],4)?></td> -->


		<td class="adcon"<?=$recs[0]['C_ID']?>(<?=$recs[0]['C_NAME']?>)</td>


		<td class="adcon"><?=$hid?></td>
		<td ><?=$up_id?>(<?=$up_name?>)</td>
				</tr>
				<?
						$listno--;
					}

				?>
				</table>
