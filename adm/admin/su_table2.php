<?
		$st = $_REQUEST['sqlsearch']; $st2 =$_REQUEST['sqlsearch2'];

		if ($st == "")
		{
			$sdate = date("Y-m-d");
			$edate = date("Y-m-d");
		}
		else
		{
				 $sdate = $st;
				 $edate = $st2;
		}



		$db->get("select * from su where 1=1 and (c_date >='$sdate' and c_date <='$edate') group by c_code", $rs, $rn);


	?>
				<table cellpadding="0" cellspacing="0" width="100%" border="1">
                <tr><td colspan="7" align="center"><?=$query?> ~ <?=$query2?></td></tr>
				<tr>
				<?
				
			$db->get("select sum(sil) as total from su where title_2='SAVE' and (c_date >='$sdate' and c_date <='$edate') and (c_type <>'minus' || isnull(c_type)) ",$sus11, $sun11);
		$db->get("select sum(sil) as total from su where title_2='SAVE' and (c_date >='$sdate' and c_date <='$edate') and c_type ='MINUS' ",$susm_11, $sunm_11);
		$db->get("select sum(sil) as total from su where title_2='CB' and (c_date >='$sdate' and c_date <='$edate') ",$sus22, $sun22);
		$db->get("select sum(sil) as total from su where title_2='DB' and (c_date >='$sdate' and c_date <='$edate') ",$sus33, $sun33);
		$db->get("select sum(sil) as total from su where title_2='SB' and (c_date >='$sdate' and c_date <='$edate') ",$sus44, $sun44);
		$db->get("select sum(sil) as total from su where title_2='ROL' and (c_date >='$sdate' and c_date <='$edate') ",$sus55, $sun55);
		$db->get("select sum(sil) as total from su where title_2='RANK' and (c_date >='$sdate' and c_date <='$edate') ",$sus66, $sun66);
		
		
		?>
	   <td  colspan="7">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		적립금 총계 &nbsp;:&nbsp; <?=number_format($sus11[0]['total']-$susm_11[0]["total"])?> / 수당 총계 &nbsp;:&nbsp; <?=number_format($sus22[0]['total']+$sus33[0]['total']+$sus44[0]['total']+$sus55[0]['total']+$sus66[0]['total'])?>
	</td>

				</tr>
				<tr>
					<td width="10%"  class="adcon">지급일</td>
					<td width="10%"  class="adcon">회원 ID</td>
					<td width="10%"  class="adcon">회원 이름</td>
					<td width="10%" class="adcon">리테일(적립금)(<?=number_format($sus11[0]['total'])?>)</td>
					<td width="10%" class="adcon">리테일(현금)(<?=number_format($sus22[0]['total'])?>)</td>
					<td width="10%" class="adcon">추천(<?=number_format($sus33[0]['total'])?>)</td>
					<td width="10%" class="adcon">팀(<?=number_format($sus44[0]['total'])?>)</td>
					<td width="10%" class="adcon">관리(<?=number_format($sus55[0]['total'])?>)</td>
					<td width="10%" class="adcon">기여도(<?=number_format($sus66[0]['total'])?>)</td>
					
				</tr>
                
                <?		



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
					$value_sb = 0;
					$value_mb = 0;
					$value_rec = 0;
					$value_days = 0;
					$value_auto = 0;
					$value_jik = 0;

					$code = $rs[$i]['c_code'];
					

					$db->get("select sum(sil) as total from su where c_code='$code' and title_2='SAVE' and (c_date >='$sdate' and c_date <='$edate') and (c_type <>'minus' || isnull(c_type)) ",$sus1, $sun1);
					$db->get("select sum(sil) as total from su where c_code='$code' and title_2='SAVE' and (c_date >='$sdate' and c_date <='$edate') and c_type = 'MINUS' ",$susm_1, $sun1);
					$db->get("select sum(sil) as total from su where c_code='$code' and title_2='CB' and (c_date >='$sdate' and c_date <='$edate') ",$sus2, $sun2);
					$db->get("select sum(sil) as total from su where c_code='$code' and title_2='DB' and (c_date >='$sdate' and c_date <='$edate') ",$sus3, $sun3);
					$db->get("select sum(sil) as total from su where c_code='$code' and title_2='SB' and (c_date >='$sdate' and c_date <='$edate') ",$sus4, $sun4);
					$db->get("select sum(sil) as total from su where c_code='$code' and title_2='ROL' and (c_date >='$sdate' and c_date <='$edate') ",$sus5, $sun5);
					$db->get("select sum(sil) as total from su where c_code='$code' and title_2='RANK' and (c_date >='$sdate' and c_date <='$edate') ",$sus6, $sun6);
					
					$totals = 0;
					
					
					$db->get("select C_ID,C_NAME from cust_member where c_code='$code'", $custs, $custn);
			?>

				<tr>
						<td class="adcon" height="25" align="center"><?=$listno?></td>
						<td class="adcon"><?=$sdate?> ~<?=$edate?></td>
						<td class="adcon"><?=$custs[0]['C_ID']?></td>
						<td class="adcon"><?=$custs[0]['C_NAME']?></td>
						<td class="adcon"><?=number_format($sus1[0]['total']-$susm_1[0]["total"])?></td>
						<td class="adcon"><?=number_format($sus2[0]['total'])?></td>
						<td class="adcon"><?=number_format($sus3[0]['total'])?></td>
						<td class="adcon"><?=number_format($sus4[0]['total'])?></td>
						<td class="adcon"><?=number_format($sus5[0]['total'])?></td>
						<td class="adcon"><?=number_format($sus6[0]['total'])?></td>
					</tr>
			<?
					$listno--;
				}
			
			?>
			
                
                </table>