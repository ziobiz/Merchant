<div class="block full">
<table cellpadding="0" cellspacing="0" width="100%">
<tr>
	<td valign="top">
	<?
		//$cash_gubun = empty($_REQUEST[cash_gubun])?"all":$_REQUEST[cash_gubun];
		$search_sel = $_REQUEST[search_sel];
		$search_txt = $_REQUEST[search_txt];
		//$ccheck = $_REQUEST[ccheck];
		$url = "&search_sel=$search_sel&search_txt=$search_txt";

		$sqlsearch = "";
/*		switch($cash_gubun)
		{
			case "all":$sqlsearch = "";break;
			case "d":$sqlsearch = " and gubun = 'd'";break;
			default:$sqlsearch = "";break;
		}
		switch($ccheck)
		{
			case "a":$sqlsearch .= "";break;
			case "c":$sqlsearch .= " and c_state = 'Success'";break;
			case "n":$sqlsearch .= " and c_state = 'pending'";break;
		}
*/		if(empty($search_txt))
		{
			$sqlsearch .= "";
		}
		else
		{
			switch($search_sel)
			{
				case "C_ID":$sqlsearch  .= " and c_id like '%".$search_txt."%'";break;
				case "C_NAME":
				$db->get("select * from $member_table where C_NAME='$search_txt'", $custs, $custn);
				$code = $custs[0]['C_CODE'];
				$sqlsearch .= "and c_code='$code'";break;
				case "C_DATE":$sqlsearch .= " and c_date like '%".$search_txt."%'";break;
			}
		}
	?>
		<form method="post" name="searchwith" action="?menu=3&sub_menu=2">
<input type="hidden" name="ch_data" value="">
<input type="hidden" name="temp_data" value="">
		<table cellpadding="0" cellspacing="0" >
		<tr>
<!--		<td>처리현황</td>
			<td>
				<select name="ccheck" >
					<option value="a" <?if($ccheck=="a")echo("selected")?>>ALL</option>
					<option value="c" <?if($ccheck=="c")echo("selected")?>>처리완료</option>
					<option value="n" <?if($ccheck=="n")echo("selected")?>>미처리</option>
				</select>
			</td>
-->		<td>검색유형</td>
			<td>
				<select name="search_sel">
					<option value="C_ID" <?if($search_sel=="C_ID")echo("selected")?>>ID</option>
					<!--option value="C_CODE" <?if($search_sel=="C_CODE")echo("selected")?>>CODE</option-->
					<option value="C_NAME" <?if($search_sel=="C_NAME")echo("selected")?>>이름</option>
					<option value="C_DATE" <?if($search_sel=="C_DATE")echo("selected")?>>날짜</option>
				</select>
			</td>
			<td><input type="text" name="search_txt" value="<?=$search_txt?>"></td>
			<td><input type="button" value="검색" onClick="fsubmit()">&nbsp;
<input type="button" name="pradd" value="EXCELL" style="height:25px; width:80px; color:#FFFFFF; background-color:#339933;cursor:pointer;font-weight:bold" onclick="excell_out('pay2')" />
			</td>
			<?
			if ($search_sel == "C_NAME")
			{
			$db->get("select * from $member_table where C_NAME='$search_txt'", $custs, $custn);
			$code = $custs[0]['C_CODE'];
			$sqlsearch = "and c_code='$code'";
			}

			$sql = "select * from $with_list  where 1=1 and c_state = 'Complete'  $sqlsearch order by c_date desc";
			$db->get($sql,$rs,$rn);
			
			$g_total = 0;
			$g_real_total = 0;
			for($i=0; $i<$rn; $i++)
			{
				$g_total = $g_total + $rs[$i]['c_total'];
				$g_real_total = $g_real_total + $rs[$i]['c_qty'];
			}
			?>
			<!-- <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<b>출금 요청금액</b> 총계 &nbsp;:&nbsp; <?=number_format($g_total,4)?> &nbsp;&nbsp;/&nbsp;&nbsp;&nbsp;
			<b>실제 출금된 금액</b> 총계 &nbsp;:&nbsp; <?=number_format($g_real_total,4)?></td> -->
		</tr>
		</table>
		<script language="JavaScript">

			function fsubmit()
			{
				document.searchwith.submit();
			}

		</script>
		</form>
	</td>
</tr>
<tr>
	<td>
	<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
	<td class="adcon" width="5%">삭제</td>
		<td class="adcon" width="5%">No.</td>
		<td class="adcon" width="15%">신청일</td>
		<td class="adcon" width="10%">회원이름</td>
		<td class="adcon" width="10%">회원아이디</td>
		<!-- <td class="adcon" width="10%">코인</td> -->
		<td class="adcon" width="10%">요청금액</td>
		<td class="admiddle1" width="5%">은행명</td>
		<td class="admiddle1" width="10%">계좌번호</td>
		<td class="admiddle1" width="10%">예금주명</td>
		<td class="adcon" width="10%">수수료</td> 
		<td class="adcon" width="10%">출금금액</td>
		<!-- <td class="adcon" width="8%">txid</td>
		<td class="adcon" width="15%">코인주소</td> -->
		<td class="adcon" width="15%">출금일</td>
		<td class="adcon" width="15%">점장</td>
	</tr>
	<?
		$start = $_REQUEST[start];
		if(empty($start)) $start = 1;
		$pagelistcount = 30;
		$pagecount = 10;
		$listno = $rn-($pagelistcount*($start-1));

		for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$rn; $i++)
		{
			$code = $rs[$i]['c_code'];
			$db->get("select * from $member_table where C_CODE='$code'", $custs, $custn)
	?>
	<tr>

		<td class="adcon"><a href="#" onClick="updateWith('<?=$rs[$i]['idx']?>',2)"><font color="#000000">[삭제]</font></a></td>
	
		<td class="adcon"><?=$listno?></td>
		<td class="adcon"><?=$rs[$i]['c_date']?></td>
		<td class="adcon"><?=$custs[0]['C_NAME']?></td>
		<td class="adcon"><?=$rs[$i]['c_id']?></td>
		<!-- <td class="adcon"><?=$rs[$i]['c_type']?></td> -->
		<td class="adcon"><?=$rs[$i]['c_amount']?></td>
		<td class="adcon"><?=$bank_array[$rs[$i]['c_bank']]?></td>
		<td class="adcon"><?=$rs[$i]['c_banknum']?></td>
		<td class="adcon"><?=$rs[$i]['c_bankname']?></td>
		<td class="adcon"><?=$rs[$i]['c_fee']?></td>
		<td class="adcon"><?=$rs[$i]['c_total']?></td>
		<!-- <td class="adcon"><?=$rs[$i]['c_txid']?></td> -->
		<!-- <td class="adcon"><?=$rs[$i]['c_addr']?></td> -->
		
		<td class="adcon"><?=$rs[$i]['c_e_date']?></td>
		<?
		$db->get("select * from $member_table where c_code='$code'", $lows, $lown);
		$ju_id='';
		$ju_name='';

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
		$url = "&menu=3&sub_menu=2&searchSel=$ss&searchText=$st";
	?>
	</table>
	</td>
</tr>
<tr>
	<td width="100%" class="style14"><?=paging($rn,$pagelistcount,$start,$pagecount,$url)?></td>
</tr>
</table>
<form method="post" action="withdrawal_m2_db.php" name="updateForm">
	<input type="hidden" name="start" value="<?=$start?>">
	<input type="hidden" name="mode" value="">
	<input type="hidden" name="sidx" value="">
	<input type="hidden" name="ethselect" value="">
	<input type="hidden" name="check">
	<input type="hidden" name="memo">
</form>
<script language="JavaScript">

	function updateWith(idx,types,ethselect)
	{
		if (confirm("삭제하시겠습니까?"))
		{
		document.updateForm.sidx.value = idx;
		document.updateForm.mode.value = types;
		document.updateForm.ethselect.value = ethselect;
		document.updateForm.submit();
		}
	}
	function deleteWith(idx,start)
	{
		if(confirm("삭제하시겠습니까?"))
		{
			location.href = "withdrawal_m2_db.php?sidx="+idx+"&start="+start+"&mode=delete";
		}
	}

</script>