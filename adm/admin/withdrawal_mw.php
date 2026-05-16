<table cellpadding="0" cellspacing="0" width="749">
<tr>
    <td height="30" bgcolor="#215574" align="center" style="color:#ffffff"><b><?=$sub_title?></b></td>
</tr>
<tr><td height="10"></td>
</tr>
</table>
<table cellpadding="0" cellspacing="0" width="1650">
<tr>
	<td valign="top">
	<?
		$cash_gubun = empty($_REQUEST[cash_gubun])?"all":$_REQUEST[cash_gubun];
		$search_sel = $_REQUEST[search_sel];
		$search_txt = $_REQUEST[search_txt];
		$ccheck = $_REQUEST[ccheck];
		$url = "&cash_gubun=$cash_gubun&search_sel=$search_sel&search_txt=$search_txt&ccheck=$ccheck";
		
		$sqlsearch = "";
		switch($cash_gubun)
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
		if(empty($search_txt))
		{
			$sqlsearch .= "";
		}
		else
		{
			switch($search_sel)
			{
				case "C_ID":$sqlsearch 	 .= " and c_id like '%".$search_txt."%'";break;
				case "C_CODE":$sqlsearch .= " and c_code like '%".$search_txt."%'";break;
				case "C_DATE":$sqlsearch .= " and c_date = '".$search_txt."'";break;
			}
		}
	?>
		<form method=post name="searchwith" action="?menu=3&sub_menu=1">
<input type="hidden" name="ch_data" value="">
<input type="hidden" name="temp_data" value="">
		
		
		<table cellpadding="0" cellspacing="0">
		<tr>
			<td></td>
			<td>
			
			</td>
			<td>처리현황</td>
			<td>
				<select name="ccheck" >
					<option value="a" <?if($ccheck=="a")echo("selected")?>>ALL</option>
					<option value="c" <?if($ccheck=="c")echo("selected")?>>처리완료</option>
					<option value="n" <?if($ccheck=="n")echo("selected")?>>미처리</option>
				</select>
			</td>
			<td>검색유형</td>
			<td>
				<select name="search_sel">
					<option value="C_ID" <?if($search_sel=="C_ID")echo("selected")?>>ID</option>
					<option value="C_CODE" <?if($search_sel=="C_CODE")echo("selected")?>>CODE</option>
					<option value="C_NAME" <?if($search_sel=="C_NAME")echo("selected")?>>이름</option>
					<option value="C_DATE" <?if($search_sel=="C_DATE")echo("selected")?>>날짜</option>
				</select>
			</td>
			<td><input type="text" name="search_txt" value="<?=$search_txt?>"></td>
			<td><input type="button" value="검색" onClick="fsubmit()">&nbsp;
<!--<input name="button2" type="button" onclick="select_upgrade()" value="출금승인" style="width:120px; height:25px;" />-->&nbsp; <input type="button" name="pradd" value="EXCELL" style="height:25px; width:80px; color:#FFFFFF; background-color:#339933;cursor:pointer;font-weight:bold" onclick="excell_out('pay')" />			
			</td>
		</tr>
		</table>
		<script language="JavaScript">
		<!--
			function fsubmit()
			{
				document.searchwith.submit();
			}
			
					var block_data = new Array();
					var cnt = 0;
					
					
					function select_data(listno)
					{
						var frm = document.searchwith;
						var nR = 0;
						
						var item_name = "check_"+listno;						
						
					
						if (document.getElementById(item_name).checked )
						{
							block_data[cnt]= listno;
							cnt = cnt + 1;								
						}
						else
						{
							for (var i=0; i<block_data.length;i++)
							{
								if (block_data[i] == listno)	{
									
									block_data[i] = "";
									}
							}
							
						}
						
						frm.temp_data.value ='';
						
						for (var i=0; i<block_data.length;i++)
						{							
							frm.temp_data.value += block_data[i]+",";
							i = i+1;
						}
					}
					
					function select_upgrade()
					{
						var total_data = '';
						
						for (var i=0; i<block_data.length;i++)
						{
							
							total_data += block_data[i]+",";
							
						}
						
						if (total_data == "")
						{
						   alert("승인할 출금신청을 선택하세요.");
						   return false;
						}
						
						document.searchwith.ch_data.value = total_data;
						
						document.searchwith.action = "wh_update.php";
						document.searchwith.submit();	
					}
			
		//-->
		</script>
		</form>
	</td>
</tr>
<tr>
	<td>
	<table cellpadding="0" cellspacing="1" bgcolor="#999999">
		<td class="adcon" width="50">승인</td>
		<td class="adcon" width="50">취소</td>
		<td class="adcon" width="80">No.</td>
		<td class="adcon" width="150">요청일</td>
		<td class="adcon" width="80">회원이름</td>
		<td class="adcon" width="100">회원아이디</td>
		<td class="adcon" width="80">수량</td>
		<td class="adcon" width="50">금액/fee</td>
		<td class="adcon" width="100">이더가격</td>
		<td class="adcon" width="150">이체주소</td>
		<td class="adcon" width="150">Txid</td>
	</tr>
	<?	
		if ($search_sel == "C_NAME") 
		{
			$db->get("select * from $member_table where C_NAME='$search_txt'", $custs, $custn);

			$code = $custs[0]['C_CODE'];


			$sqlsearch = "and c_code='$code'";
		
		}

		$sql = "select * from $pfc_with  where 1=1 and c_txid != ''  $sqlsearch order by idx desc";
		$db->get($sql,$rs,$rn);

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
		<?
			if ($rs[$i]['c_txid'] == "")
			{
		?>
		<td class="adcon"><a href="#" onClick="updateWith('<?=$rs[$i]['idx']?>',1)"><font color="#000000">Success</font></a></td>
		<td class="adcon"><a href="#" onClick="updateWith('<?=$rs[$i]['idx']?>',2)"><font color="#000000">Cancle</font></a></td>
		<?
			}
			else
			{
		?>
		<td class="adcon"><a href="#" ><font color="#000000">&nbsp;</font></a></td>
		<td class="adcon"><a href="#" ><font color="#000000">&nbsp;</font></a></td>

		<?
			}	
		?>
	
		<td class="adcon"><?=$listno?></td>
		<td class="adcon"><?=$rs[$i]['c_date']?></td>
		<td class="adcon"><?=$custs[0]['C_NAME']?></td>
		<td class="adcon"><?=$rs[$i]['c_id']?></td>
		<td class="adcon"> <?=$rs[$i]['c_eth_qty']?></td>
		<td class="adcon"> <?=$rs[$i]['c_amount']."/".$rs[$i]['c_fee']?></td>
		<td class="adcon"> <?=$rs[$i]['c_eth_price']?></td>
		<td class="adcon"> <?=$rs[$i]['c_eth_addr']?></td>
		<td class="adcon"> <?=$rs[$i]['c_txid']?></td>

	</tr>
	<?
		$listno--;
		}	
		$url = "&menu=3&sub_menu=1&searchSel=$ss&searchText=$st";

		
	?>
	</table>
	</td>
</tr>
<tr>
	<td align="center" class="style14"><?=paging($rn,$pagelistcount,$start,$pagecount,$url)?></td>
</tr>
</table>
<form method=post action="withdrawal_m_db.php" name="updateForm">
	<input type="hidden" name="start" value="<?=$start?>">
	<input type="hidden" name="mode" value="">
	<input type="hidden" name="sidx" value="">
	<input type="hidden" name="check">
	<input type="hidden" name="memo">
</form>
<script language="JavaScript">
<!--
	function updateWith(idx,types)
	{
		document.updateForm.sidx.value = idx;
		document.updateForm.mode.value = types;
		document.updateForm.submit();
	}
	function deleteWith(idx,start)
	{
		if(confirm("삭제하시겠습니까?"))
		{
			location.href = "withdrawal_m_db.php?sidx="+idx+"&start="+start+"&mode=delete";
		}
	}
	
//-->
</script>

