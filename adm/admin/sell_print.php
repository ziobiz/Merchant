				<?
					//echo $sql;
					$db->get($excell_query,$rs,$rn);
					//var_dump($rn);

				?>	

				<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
				<tr>
					<td width="10%" class="adcon" align="center">No.</td>
					<td width="20%" class="adcon" align="center">신청일시</td>
					<td width="15%" class="adcon" align="center">사용자 ID</td>
					<td width="15%" class="adcon" align="center">사용자 이름</td>
					<td width="20%" class="adcon" align="center">금액</td>
					<td width="10%" class="adcon" align="center">패키지 구분</td>
					<td width="10%" class="adcon" align="center">매출유형</td>
				</tr>

				<?
					for($i=0; $i < $rn; $i++)
					{
					$idx = $rs[$i]['idx'];
					$total = $total+$rs[$i]['c_cash'];
					$code = $rs[$i]['c_code'];

					$pack_type = $rs[$i]['c_type'];
					if($pack_type == "1") { $pack_text = "멤버"; }
					else if($pack_type == "2") { $pack_text = "대리점"; }
					else if($pack_type == "3") { $pack_text = "총판"; }

					$db->get("select * from $member_table where c_code='$code'", $custs, $custn);
					$cust_name=$custs[0]['C_NAME'];
					?>
				<tr>
					<td class="adcon" height="25" align="center"><?=$idx?></td>
					<td  class="adcon"align="center"><a href="?menu=2&sub_menu=1&in_menu=1&idx=<?=$idx?>&start=<?=$start?>" ><font color="#000000"><?=$rs[$i]['c_date']?></font></a></td>
					<td class="adcon" align="center"><a href="?menu=2&sub_menu=1&in_menu=1&idx=<?=$idx?>&start=<?=$start?>" ><font color="#000000"><?=$rs[$i]['c_id']?></font></a></td>
					<td class="adcon" align="center"><font color="#000000"><?=$cust_name?></font></a></td>
					<td class="adcon" align="center"><font color="#000000">￦ <?=number_format($rs[$i]['c_cash'])?>&nbsp;&nbsp; ( <?=$rs[$i]['c_bit']?> ETH )</font></a></td>
					<td class="adcon" align="center"><font color="#000000"><?=$pack_text?></font></a></td>
					<td class="adcon" align="center"><a href="?menu=2&sub_menu=1&in_menu=1&idx=<?=$idx?>&start=<?=$start?>" ><font color="#000000"><?=$rs[$i]['c_state']?></font></a></td>
				</tr>
			
				<?
						$listno--;
					}
				?>

				<tr><td colspan='6' align='right'>신청액 총계 (해당 페이지 내) :</td><td> &nbsp; ￦ <?=number_format($total)?></td></tr>
				</table>

