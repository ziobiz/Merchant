<script src="calendar.js"></script>
	<div class="block full">

	<table cellpadding="0" cellspacing="0">
	<td>
	<form action="?menu=1&sub_menu=8" method="post" name="searchmember" id="form" enctype="multipart/form-data">
	<input type='hidden' name='starts' value='<?=$_REQUEST['start']?>'>
	<?
	$ss = $_REQUEST['searchSel'];$st = $_REQUEST['searchText'];
	$div=5;
	$jik2_key = $_REQUEST['jik2_key'];
	if($jik2_key ==""){
		$jik2_key="0";
	}

	?>
	<tr>
	<td>
		<select name="searchSel">
			<option value="C_NAME" <?if($ss == "C_NAME")echo"selected";?>>대표자명</option>
			<option value="C_UPNAME" <?if($ss == "C_UPNAME")echo"selected";?>>상위대리점명</option>
			<option value="C_CANAME" <?if($ss == "C_CANAME")echo"selected";?>>가맹점명</option>
		</select>
		<select name="jik2_key" id="jik2_key">
			<option <?=$jik2_key == "" ? " selected " : " " ?> value="">전체</option>
			<option <?=$jik2_key == "0" ? " selected " : " "?> value="0">승인검토중</option>
			<option <?=$jik2_key == "1" ? " selected " : " "?> value="1">승인거절</option>
			<option <?=$jik2_key == "2" ? " selected " : " "?> value="2">승인보류</option>
			<option <?=$jik2_key == "3" ? " selected " : " "?> value="3">승인완료</option>


		</select>
	</td>

	<td>&nbsp;&nbsp;<input type="text" name="searchText" value="<?=$_REQUEST[searchText]?>"></td>
	<td>
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					날짜: <input type="text" name="searDate" value="<?=$_REQUEST['searDate']?>" onclick="fnPopUpCalendar(searDate,searDate,'yyyy-mm-dd')" style="width:100px;" readonly="readonly"> 부터 <input type="text" name="searDate2" value="<?=$_REQUEST['searDate2']?>" onclick="fnPopUpCalendar(searDate2,searDate2,'yyyy-mm-dd')" style="width:100px;" readonly="readonly">
					<!-- <label><input type="radio" <?=$div == "99" || $div == "" ? " checked " : " "?> name="div" value='99'>전체</label>
					<label><input type="radio" <?=$div == "0" ? " checked " : " "?> name="div" value='0'>멤버십</label>
					<label><input type="radio" <?=$div == "1" ? " checked " : " "?> name="div" value='1'>소비자몰</label> -->
	<input type="button" value="search" onClick="searchForm()">&nbsp;

		<input type="button" name="pradd" value="REAL TIME" style="height:25px; width:80px; color:#FFFFFF; background-color:#339933;cursor:pointer;font-weight:bold" onclick="excell_cust()" />
		<input type="button" name="pradd" value="D+1" style="height:25px; width:80px; color:#FFFFFF; background-color:#F44336;cursor:pointer;font-weight:bold" onclick="excell_cust2()" />
		<input type="button" name="pradd" value="FAST RT" style="height:25px; width:80px; color:#FFFFFF; background-color:#ff9800;cursor:pointer;font-weight:bold" onclick="excell_cust3()" />
		<input type="button" name="pradd" value="FAST D1" style="height:25px; width:80px; color:#FFFFFF; background-color:#2196f3;cursor:pointer;font-weight:bold" onclick="excell_cust4()" />
		<input type="button" name="pradd" value="FAST EP" style="height:25px; width:80px; color:#FFFFFF; background-color:#795548;cursor:pointer;font-weight:bold" onclick="excell_cust5()" />
		<!-- <input type="button" name="admember" value="회원추가" style="height:25px; width:80px; color:#FFFFFF; background-color:#1AAFF4;cursor:pointer;font-weight:bold" onclick="member_add()" /> -->

		<!-- <input type="button" name="admember" value="전체 매니저 조직도" style="height:25px; width:130px; color:#FFFFFF; background-color:#9c27b0;cursor:pointer;font-weight:bold" onclick="window.open('./tree_view2.php?type=all&sortfield=6&line=8')" /> -->
		<!-- <input type="button" name="admember" value="엑셀샘플" style="height:25px; width:130px; color:#FFFFFF; background-color:#9c27b0;cursor:pointer;font-weight:bold" onclick="window.open('./member_excel_sample.php')" />
		<input type="file" name="file" id="file" accept="application/vnd.ms-excel" style="display:inline-block;">
		<input type="button" name="admember" value="엑셀업로드" style="height:25px; width:80px; color:#FFFFFF; background-color:#1AAFF4;cursor:pointer;font-weight:bold" onclick="excel_upload()" /> -->
	 </td>
	</tr>
<tr >
	<td style="padding-top:15px;">
		<input type="button" name="pradd" value="REAL TIME API" style="height:25px; width:120px; color:#FFFFFF; background-color:#339933;cursor:pointer;font-weight:bold" onclick="api_cust()" />
		<input type="button" name="pradd" value="D+1 API" style="height:25px; width:120px; color:#FFFFFF; background-color:#F44336;cursor:pointer;font-weight:bold" onclick="api_cust2()" />
		<input type="button" name="pradd" value="FAST RT API" style="height:25px; width:120px; color:#FFFFFF; background-color:#ff9800;cursor:pointer;font-weight:bold" onclick="api_cust3()" />
		<input type="button" name="pradd" value="FAST D1 API" style="height:25px; width:120px; color:#FFFFFF; background-color:#2196f3;cursor:pointer;font-weight:bold" onclick="api_cust4()" />
		<input type="button" name="pradd" value="FAST EP API" style="height:25px; width:120px; color:#FFFFFF; background-color:#795548;cursor:pointer;font-weight:bold" onclick="api_cust5()" />
		</td>
</tr>
	</table>

	<script language="JavaScript">
		function api_cust(){
			if($(".chk:checked").length == 0){
				alert("하나이상 선택 하셔야 합니다");
				return false;
			}
			if(!confirm("선택된 항목들은 자동으로 승인완료 처리 됩니다 ")){
				return false;
			}
			document.searchmember.action="./member9_api.php";
			document.searchmember.submit();
		}
		function api_cust2(){
			if($(".chk:checked").length == 0){
				alert("하나이상 선택 하셔야 합니다");
				return false;
			}
			if(!confirm("선택된 항목들은 자동으로 승인완료 처리 됩니다 ")){
				return false;
			}
			document.searchmember.action="./member9_api2.php";
			document.searchmember.submit();
		}
		function api_cust3(){
			if($(".chk:checked").length == 0){
				alert("하나이상 선택 하셔야 합니다");
				return false;
			}
			if(!confirm("선택된 항목들은 자동으로 승인완료 처리 됩니다 ")){
				return false;
			}
			document.searchmember.action="./member9_api3.php";
			document.searchmember.submit();
		}
		function api_cust4(){
			if($(".chk:checked").length == 0){
				alert("하나이상 선택 하셔야 합니다");
				return false;
			}
			if(!confirm("선택된 항목들은 자동으로 승인완료 처리 됩니다 ")){
				return false;
			}
			document.searchmember.action="./member9_api4.php";
			document.searchmember.submit();
		}
		function api_cust5(){
			if($(".chk:checked").length == 0){
				alert("하나이상 선택 하셔야 합니다");
				return false;
			}
			if(!confirm("선택된 항목들은 자동으로 승인완료 처리 됩니다 ")){
				return false;
			}
			document.searchmember.action="./member9_api5.php";
			document.searchmember.submit();
		}
		function excell_cust(){
			if($(".chk:checked").length == 0){
				alert("하나이상 선택 하셔야 합니다");
				return false;
			}
			if(!confirm("선택된 항목들은 자동으로 승인완료 처리 됩니다 ")){
				return false;
			}
			document.searchmember.action="./member4_excel.php";
			document.searchmember.submit();
		}
		function excell_cust2(){
			if($(".chk:checked").length == 0){
				alert("하나이상 선택 하셔야 합니다");
				return false;
			}
			if(!confirm("선택된 항목들은 자동으로 승인완료 처리 됩니다 ")){
				return false;
			}
			document.searchmember.action="./member4_excel2.php";
			document.searchmember.submit();
		}
		function excell_cust3(){
			if($(".chk:checked").length == 0){
				alert("하나이상 선택 하셔야 합니다");
				return false;
			}
			if(!confirm("선택된 항목들은 자동으로 승인완료 처리 됩니다 ")){
				return false;
			}
			document.searchmember.action="./member4_excel3.php";
			document.searchmember.submit();
		}
		function excell_cust4(){
			if($(".chk:checked").length == 0){
				alert("하나이상 선택 하셔야 합니다");
				return false;
			}
			if(!confirm("선택된 항목들은 자동으로 승인완료 처리 됩니다 ")){
				return false;
			}
			document.searchmember.action="./member4_excel4.php";
			document.searchmember.submit();
		}
		function excell_cust5(){
			if($(".chk:checked").length == 0){
				alert("하나이상 선택 하셔야 합니다");
				return false;
			}
			if(!confirm("선택된 항목들은 자동으로 승인완료 처리 됩니다 ")){
				return false;
			}
			document.searchmember.action="./member4_excel5.php";
			document.searchmember.submit();
		}
		function excel_upload(){
			if($("#file").val() == "" || $("#file").val() == undefined ){
				alert("xls 파일을 선택해주세요. 샘플파일은 엑셀샘플 버튼을 눌러 다운받은후 업로드해주세요");
				return false;
			}
			document.searchmember.action="./member_excel_change.php";
			document.searchmember.submit();
		}
		function searchForm()
		{
			document.searchmember.submit();
		}
		function member_add()
		{
			location.replace('main.php?menu=1&sub_menu=8&in_menu=2&div=<?=$div?>');
		}
	</script>

	<table id="ecom-products" class="table table-bordered table-striped table-vcenter">

	<tr>

                <td width="2%" class="adcon" align="center">No.</td>
		<td width="3%" align="center">선택</td>
		<td width="7%" align="center">날짜</td>
		<td width="5%" align="center">회원코드</td>
		<td width="5%" align="center">상위대리점명</td>
		<td width="8%" align="center">회원ID</td>
		<td width="7%" align="center">가맹점명</td>
		<td width="7%" align="center">업체번호</td>
		<td width="7%" align="center">대표자명</td>
		<td width="7%" align="center">대표자번호</td>
		<td width="7%" align="center">사업자 or 주민번호</td>
		<td width="5%" align="center">상태</td>

	</tr>
	<?
		if(empty($_REQUEST['searchText']))$searchSql = "";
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
				case "C_NAME":$searchSql = " and C_NAME like '%$st%'";break;
				case "C_ANAME":$searchSql = " and C_ANAME like '%$st%'";break;
				case "C_UPNAME":

					$sql = "select * from $member_table where 1=1 and C_ANAME LIKE '%$st%' ";
					$db->get($sql,$ss,$sn);
					$arr=array();
					foreach ($ss as $key => $value) {
						$arr[]=$value["C_CODE"];
					}
					$arr= implode("','",$arr);
					$arr="('".$arr."')";

					$searchSql = " and C_C_CODE in $arr";
					break;

			}
		}

		$date1 = $_REQUEST['searDate'];
					$date2 = $_REQUEST['searDate2'];

					if ($date1 == "") $date1 = "2020-01-01";
					if ($date2 == "") $date2 = date("Y-m-t");
					$sdate =$date1." 00:00:00";
					$edate = $date2." 23:59:59";
					$searchSql .= "and C_DATE between '$sdate' and '$edate'";
		// if($div != "99" && $div != ""){
			// }
		$searchSql .= "and C_DIV='$div'";
		if($jik2_key != ""){
			$searchSql.= " and C_STATE='$jik2_key'";
		}
		$sql = "select count(*) as total from $member_table where 1=1 $searchSql ";

		$db->get($sql,$rs,$rn);
		$total_cnt = $rs[0]['total'];

		$start = $_REQUEST[start];
		if(empty($start)) $start = 1;

		$pagelistcount = 30;
		$pagecount = 10;


         $slimit = ($start-1) * $pagelistcount;
         $elimit = $pagelistcount;



		$sql = "select * from $member_table where 1=1 $searchSql  order by C_DATE desc limit $slimit,$elimit ";

		// echo $sql;exit;
		$db->get($sql,$rs,$rn);


		for($i=0; $i<$rn; $i++)
		{

			$c_c_code	= $rs[$i]['C_C_CODE'];
			$sql = "select * from $member_table where 1=1 and C_CODE ='$c_c_code'  order by C_DATE desc limit $slimit,$elimit ";
			$db->get($sql,$ccs,$ccn);

			if($rs[$i]["C_STATE"] =="0"){
				$C_STATE="승인검토중";
			}else if($rs[$i]["C_STATE"] =="1"){
				$C_STATE="승인거절";
			}else if($rs[$i]["C_STATE"] =="2"){
				$C_STATE="승인보류";
			}else if($rs[$i]["C_STATE"] =="3"){
				$C_STATE="승인완료";
			}


			?>
	<tr>
	<!-- <td width="7%" align="center">날짜</td>
		<td width="5%">회원코드</td>
		<td width="8%">회원ID</td>
		<td width="7%">대표자명</td>
		<td width="7%">업체명</td>
		<td width="7%">대표자번호</td>
		<td width="5%">상태</td> -->
			<input type="hidden" name="type" value="mem">
		<td width="3%" class="adcon" align="center"><?=$total_cnt-($slimit)-$i?></td>
		<td class="adcon" align="center"><label><input type="checkbox" name="chk[]" class="chk" value="<?=$rs[$i]['C_CODE']?>" id=""></label></td>
                <td class="adcon" align="center"><a href="javascript:change_member(<?=$rs[$i]['C_CODE']?>)" ><font color="<?=$style?>"><?=$rs[$i]['C_DATE']?></font></a></td>
		<td class="adcon" align="center"><a href="javascript:change_member(<?=$rs[$i]['C_CODE']?>)" ><font color="<?=$style?>"><?=$rs[$i]['C_CODE']?></font></a></td>
		<td class="adcon" align="center"><a href="javascript:change_member(<?=$rs[$i]['C_CODE']?>)" ><font color="<?=$style?>"><?=$ccs[0]['C_ANAME']?></font></a></td>
		<td class="adcon" align="center"><a href="javascript:change_member(<?=$rs[$i]['C_CODE']?>)" ><font color="<?=$style?>"><?=$rs[$i]['C_ID']?></font></a></td>
		<td class="adcon" align="center"><a href="javascript:change_member(<?=$rs[$i]['C_CODE']?>)" ><font color="<?=$style?>"><?=$rs[$i]['C_ANAME']?></font></a></td>
		<td class="adcon" align="center"><a href="javascript:change_member(<?=$rs[$i]['C_CODE']?>)" ><font color="<?=$style?>"><?=$rs[$i]['C_ATEL']?></font></a></td>
		<td class="adcon" align="center"><a href="javascript:change_member(<?=$rs[$i]['C_CODE']?>)" ><font color="<?=$style?>"><?=$rs[$i]['C_NAME']?></font></a></td>
		<td class="adcon" align="center"><a href="javascript:change_member(<?=$rs[$i]['C_CODE']?>)" ><font color="<?=$style?>"><?=$rs[$i]['C_HAND']?></font></a></td>
		<td class="adcon" align="center"><a href="javascript:change_member(<?=$rs[$i]['C_CODE']?>)" ><font color="<?=$style?>"><?=$rs[$i]['C_AREG']?></font></a></td>
		<td class="adcon" align="center"><a href="javascript:change_member(<?=$rs[$i]['C_CODE']?>)" ><font color="<?=$style?>"><?=$C_STATE?></font></a></td>

	</tr>
	<?
			$listno--;

		}
		$url = "&menu=1&sub_menu=8&searchSel=$ss&searchText=$st&searDate=$sdate&searDate2=$edate&div=$div&jik2_key=$jik2_key";
	?>
	</table>

	<table width="100%">

	<tr>
		<td width="100%" height="50" class="style14"><?=paging($total_cnt,$pagelistcount,$start,$pagecount,$url)?></td>
	</tr>
	</table>

	<script language="JavaScript">

	function mem_db(idx,mode,start)
	{
		if(mode == "up")
		{
			location.href = "mem_db.php?idx="+idx+"&start="+start+"&mode="+mode;
		}
		else if(mode == "del")
		{
			if(confirm("삭제하시겠습니까"))
			{
				location.href = "mem_db.php?idx="+idx+"&start="+start+"&mode="+mode;
			}
		}
	}

	function sell_add(strID,type)
	{
		location.href = "main.php?menu=2&sub_menu=2&id="+strID;
	}

	function memShow(idx)
	{
		window.open("mem_show.php?idx="+idx,"","top=100,left=300,width=400,height=600");
	}

	function change_member(idx)
	{
		location.href='main.php?menu=1&sub_menu=8&in_menu=1&div=<?=$div?>&idx='+idx+"&starts="+document.searchmember.starts.value;
	}
	function change_member2(idx)
	{
		alert("해당 회원 수정권한이 존재하지 않습니다.");
		return false;
	}

	</script>
		</form>
	</td>
	</tr>
</table>
	</td>
</tr>
</table>
	</td></tr>
</table>
<!-- /전체테이블 -->