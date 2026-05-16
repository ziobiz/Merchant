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
			case "b":$sqlsearch = " and a.gubun = 'b'";break;
			case "d":$sqlsearch = " and a.gubun = 'd'";break;
			case "a":$sqlsearch = " and a.gubun = 'a'";break;
			default:$sqlsearch = "";break;
		}
		switch($ccheck)
		{
			case "a":$sqlsearch .= "";break;
			case "c":$sqlsearch .= " and a.C_CHECK = 'yes'";break;
			case "n":$sqlsearch .= " and a.C_CHECK = 'no'";break;
		}
		if(empty($search_txt))
		{
			$sqlsearch .= "";
		}
		else
		{
			switch($search_sel)
			{
				case "C_ID":$sqlsearch .= " and b.C_ID like '%".$search_txt."%'";break;
				case "C_CODE":$sqlsearch .= " and b.C_CODE like '%".$search_txt."%'";break;
				case "C_NAME":$sqlsearch .= " and b.C_NAME like '%".$search_txt."%'";break;
				case "C_DATE":$sqlsearch .= " and b.C_DATE = '$".$search_txt."'";break;
			}
		}
	?>
		<form method=post name="fs" action="?menu=5&sub_menu=1">
		<table cellpadding="0" cellspacing="0">
		<tr>
			<td>출금형태</td>
			<td>
				<select name="cash_gubun" onChange="fsubmit()">
					<option value="all" <?if($cash_gubun=="all")echo("selected")?>>ALL</option>
					<option value="b" <?if($cash_gubun=="b")echo("selected")?>>현금</option>
					<option value="d" <?if($cash_gubun=="d")echo("selected")?>>DebitCard</option>
					<option value="a" <?if($cash_gubun=="a")echo("selected")?>>AlertPay</option>
				</select>
			</td>
			<td>처리현황</td>
			<td>
				<select name="ccheck" onChange="fsubmit()">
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
			<td><input type="button" value="검색" onClick="fsubmit()"></td>
		</tr>
		</table>
		<script language="JavaScript">
		<!--
			function fsubmit()
			{
				document.fs.submit();
			}
		//-->
		</script>
		</form>
	</td>
</tr>
<tr>
	<td>
	<table cellpadding="0" cellspacing="1">
		<td class="adcon" width="80">번호</td>
		<td class="adcon" width="100">신청일자</td>
		<td class="adcon" width="100">신청시간</td>
		<td class="adcon" width="80">회원코드</td>
		<td class="adcon" width="80">회원ID</td>
		<td class="adcon" width="150">이름</td>
		<td class="adcon" width="100">연락처</td>
		<td class="adcon" width="100">신청금액($)</td>
		<td class="adcon" width="80">은행명</td>
		<td class="adcon" width="100">예금주</td>
		<td class="adcon" width="100">계좌번호</td>
		<td class="adcon" width="150">데빗카드번호</td>
		<td class="adcon" width="100">처리일자</td>
		<td class="adcon" width="100">처리결과</td>
		<td class="adcon" width="200">메모</td>
		<td class="adcon" width="50">수정</td>
		<td class="adcon" width="50">삭제</td>
	</tr>
	<?
		
		$sql = "select *, a.C_CHECK as acheck, b.C_NAME as bname, b.C_HAND as bhand, a.C_B_CUST as acbcust from payout_member a, cust_member b where 1=1 and a.C_CODE = b.C_CODE and GU='l' $sqlsearch order by SERIAL desc";
		$db->get($sql,$rs,$rn);

		$start = $_REQUEST[start];
		if(empty($start)) $start = 1;
		$pagelistcount = 20;
		$pagecount = 10;

		$listno = $rn-($pagelistcount*($start-1));

		for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$rn; $i++)
		{		
			$check = empty($rs[$i][acheck])?"no":$rs[$i][acheck];
	?>
	<tr>
		<td class="adcon"><?=$listno?></td>
		<td class="adcon"><?=$rs[$i][C_S_DATE]?></td>
		<td class="adcon"><?=$rs[$i][c_time]?></td>
		<td class="adcon"><?=$rs[$i][C_CODE]?></td>
		<td class="adcon"><?=$rs[$i][C_ID]?></td>
		<td class="adcon"><?=$rs[$i][bname]?></td>
		<td class="adcon"><?=$rs[$i][bhand]?></td>
		<td class="adcon"><?=$rs[$i][C_CASH]?></td>
		<td class="adcon"><?=$rs[$i][acbcust]?></td>
		<td class="adcon"><?=$rs[$i][C_HOLDER]?></td>
		<td class="adcon"><?=$rs[$i][C_ACCOUNT]?></td>
		<td class="adcon"><?=$rs[$i][C_CARD_NUM]?></td>
		<td class="adcon"><?=$rs[$i][C_E_DATE]?></td>
		<td class="adcon">
		<select id="resultSel<?=$rs[$i][SERIAL]?>">
			<option value="no" <?if($check=="no")echo("selected");?>>미처리</option>
			<option value="yes" <?if($check=="yes")echo("selected");?>>처리완료</option>
		</select>
		</td>
		<td class="adcon"><input type="text" id="memo<?=$rs[$i][SERIAL]?>" value="<?=$rs[$i][MEMO]?>"></td>
		<td class="adcon"><a href="#" onClick="updateWith(<?=$rs[$i][SERIAL]?>)">수정</a></td>
		<td class="adcon"><a href="#" onClick="deleteWith(<?=$rs[$i][SERIAL]?>,<?=$start?>)">삭제</a></td>
	</tr>
	<?
		$listno--;
		}	
	?>
	</table>
	</td>
</tr>
<tr>
	<td align="center"><?=paging($rn,$pagelistcount,$start,$pagecount,$url)?></td>
</tr>
</table>
<script language="JavaScript">
<!--
	function resultUp(idx,start,sel)
	{
		location.href="deposit_sel_update.php?idx="+idx+"&start="+start+"&sel="+sel.value;
	}
//-->
</script>
<form method=post action="withdrawal_db.php" name="updateForm">
	<input type="hidden" name="start" value="<?=$start?>">
	<input type="hidden" name="mode" value="update">
	<input type="hidden" name="sidx" value="">
	<input type="hidden" name="check">
	<input type="hidden" name="memo">
</form>
<script language="JavaScript">
<!--
	function updateWith(idx)
	{
		document.updateForm.sidx.value = idx;
		document.updateForm.check.value = $("resultSel"+idx).options[$("resultSel"+idx).selectedIndex].value;
		document.updateForm.memo.value = $("memo"+idx).value;
		document.updateForm.submit();
	}
	function deleteWith(idx,start)
	{
		if(confirm("삭제하시겠습니까?"))
		{
			location.href = "withdrawal_db.php?sidx="+idx+"&start="+start+"&mode=delete";
		}
	}
	
//-->
</script>
