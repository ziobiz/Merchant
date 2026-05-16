<script src="calendar.js"></script>

  <!-- All Products Content -->
	<div class="block full">

	<table cellpadding="0" cellspacing="0">
	<td>
	<form action="?menu=6&sub_menu=1" method="post" name="searchmember">
	<input type='hidden' name='starts' value='<?=$_REQUEST['start']?>'>
	<? $ss = $_REQUEST['searchSel'];$st = trim($_REQUEST['searchText']);
	$status = $_REQUEST["status"];
	if($status =="")$status="주문접수";
	$c_dis = $_REQUEST["c_dis"];
	$status_chk = $_REQUEST["status_chk"];
	?>
	<tr>
	<td>
		<select name="searchSel">
			<option value="" >Select</option>
			<option value="name" <?if($ss == "name")echo"selected";?>>회원명</option>
			<option value="c_id" <?if($ss == "c_id")echo"selected";?>>아이디</option>
			<option value="order_code" <?if($ss == "order_code")echo"selected";?>>주문번호</option>
			<option value="hand" <?if($ss == "hand")echo"selected";?>>연락처</option>
			<option value="c_card" <?if($ss == "c_card")echo"selected";?>>카드번호</option>
			<option value="tid" <?if($ss == "tid")echo"selected";?>>결제코드</option>
			<!--option value="id" <?if($ss == "id")echo"selected";?>>ID</option-->
			<!-- <option value="code" <?if($ss == "code")echo"selected";?>>제품코드</option> -->
			<!-- <option value="date" <?if($ss == "date")echo"selected";?>>주문일</option> -->
		</select>
	</td>
	<td><input type="text" name="searchText" value="<?=$_REQUEST['searchText']?>"></td>
	<td style="width:100%;">
	&nbsp;&nbsp;
	<?

		$order_type = htmlspecialchars(addslashes($_REQUEST['order_type']));
		if($order_type == ""){
			$order_type="";
		}

		if($_SESSION['level'] == 9 ){

			$order_type="1";
		}
	?>
	구분
	<select name="order_type" id="order_type">
		<?if($_SESSION['level'] == 9 ){?>
			<option value="1" selected>소비자몰</option>
		<?}else{?>
			<option value=""  <?=$order_type == "" ? " selected " : " "?>>전체</option>
			<option value="0" <?=$order_type == "0" ? " selected " : " "?>>사업자몰</option>
			<option value="1" <?=$order_type == "1" ? " selected " : " "?>>소비자몰</option>
		<?}?>
	</select>

	주문자<?=$c_dis?>
	<select name="c_dis" id="c_dis">

			<option value=""  <?=$c_dis == "" ? " selected " : " "?>>전체</option>
			<option value="1" <?=$c_dis == "1" ? " selected " : " "?>>관리자주문</option>
			<option value="0" <?=$c_dis == "0" ? " selected " : " "?>>회원주문</option>

	</select>


					날짜: <input type="text" name="searDate" value="<?=$_REQUEST['searDate']?>" onclick="fnPopUpCalendar(searDate,searDate,'yyyy-mm-dd')" style="width:150px;" readonly="readonly"> 부터 <input type="text" name="searDate2" value="<?=$_REQUEST['searDate2']?>" onclick="fnPopUpCalendar(searDate2,searDate2,'yyyy-mm-dd')" style="width:150px;" readonly="readonly">
					<input type="hidden" name="status" id="status" value="<?=$status?>">

					<input type="hidden" name="ss" value="<?=$ss?>">
					<input type="hidden" name="st" value="<?=$st?>">
					<!-- <input type="hidden" name="status" value="<?=$status?>"> -->
					<input type="hidden" name="c_dis_c" value="<?=$c_dis_c?>">
					<input type="hidden" name="status_chk" value="<?=$status_chk?>">
					<input type="hidden" name="date1" value="<?=$date1?>">
					<input type="hidden" name="date2" value="<?=$date2?>">
	<input type="button" value="search" onClick="searchForm()">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
	<input type="button" name="pradd" value="거래명세서" style="height:25px; width:80px; color:#FFFFFF; background-color:#339933;cursor:pointer;font-weight:bold" onclick="print()" >&nbsp;&nbsp;&nbsp;&nbsp;
	<input type="button" name="pradd" value="일괄체크" style="height:25px; width:80px; color:#FFFFFF; background-color:#339933;cursor:pointer;font-weight:bold" onclick="allcheck()" >&nbsp;&nbsp;&nbsp;&nbsp;
	<input type="button" name="pradd" value="EXCEL" style="height:25px; width:80px; color:#FFFFFF; background-color:#339933;cursor:pointer;font-weight:bold" onclick="product_excel()" >&nbsp;&nbsp;&nbsp;&nbsp;
	<select name="allstate" id="allstate" style="padding: 5px;">
	<option value="">선택해주세요</option>
		<?foreach ($del_array as $key => $value) {?>

			<option value="<?=$key?>"><?=$value?></option>
			<?}?>

	</select>
	&nbsp;&nbsp;&nbsp;&nbsp;
	<input type="button" name="pradd" value="일괄수정" style="height:25px; width:80px; color:#FFFFFF; background-color:#9c27b0;cursor:pointer;font-weight:bold" onclick="del_chn()" />&nbsp;&nbsp;&nbsp;&nbsp;
	<?if($_SESSION["level"] != 9){?>
	<input type="button" name="pradd" value="주문등록" style="height:25px; width:80px; color:#FFFFFF; background-color:#03AAF1;cursor:pointer;font-weight:bold" onclick="pr_add()" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
	<?}?>
	<!--
	검색결과 내 포인트 사용 총계 &nbsp;:&nbsp; <?=number_format($pv_sum)?> PV -->
	 </td>
	</tr>
	</table>

	<table>
	<tr>
		<td style="height:5px;"></td>
		</tr>
	<tr>
		<td>
		<input type="button" value="전체" <?=$status == "전체" ? "style='    background-color: #339933;color: #fff;''" : ""?>  onclick="$('#status').val('전체');searchForm();">&nbsp;&nbsp;
		<?foreach ($del_array as $key => $value) {?>

			<input type="button" value="<?=$value?>" <?=$status == $value ? "style='    background-color: #339933;color: #fff;''"  : ""?>  onclick="$('#status').val('<?=$value?>');searchForm();">&nbsp;&nbsp;
			<?}?>

			<input type="button" name="pradd" value="체크삭제" style="height:25px; width:80px; color:#FFFFFF; background-color:#03AAF1;cursor:pointer;font-weight:bold" onclick="chk_del()" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<input type="button" name="pradd" value="배송양식" style="height:25px; width:80px; color:#FFFFFF; background-color:#795548;cursor:pointer;font-weight:bold" onclick="del_excel()" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

		</td>
	</tr>
	</table>

	<script language="JavaScript">
	<!--
		function del_chn()
			{
				if(!confirm("해당 페이지 배송정보를 일괄 수정 하시겠습니까? 확인을 누르면 수정됩니다")){
					return false;
				}
				document.searchmember.target="_SELF";
				document.searchmember.action="./delivery_change_all.php?type=1&status=<?=$status?>";
				document.searchmember.submit();
			//   location.href = "main.php?menu=6&sub_menu=2&in_menu=1";
			}
		function chk_del()
			{

				if($(".print:checked").length == 0){
				alert("삭제할 내역을 체크해주세요");
				return false;
			}
				if(!confirm("체크한 주문내역을 삭제하시겠습니까? 삭제한 내역은 복구되지 않습니다.")){
					return false;
				}
				document.searchmember.target="_SELF";
				document.searchmember.action="./delivery_change_all_del.php?type=1";
				document.searchmember.submit();
			//   location.href = "main.php?menu=6&sub_menu=2&in_menu=1";
			}
		function searchForm()
		{
			// document.searchmember.target="_self";
			document.searchmember.target="_SELF";
			document.searchmember.action="?menu=6&sub_menu=1";
			document.searchmember.submit();
		}
		function product_excel(){
			// if($(".print:checked").length == 0){
			// 	alert("엑셀저장할 주문을 체크해주세요");
			// 	return false;
			// }
			document.searchmember.action="./product_list_excel.php";
			document.searchmember.target="_BLANK";
			document.searchmember.submit();
			return false;
		}
		function del_excel(){
			// if($(".print:checked").length == 0){
			// 	alert("엑셀저장할 주문을 체크해주세요");
			// 	return false;
			// }
			document.searchmember.action="./delivery_excel.php";
			document.searchmember.target="_BLANK";
			document.searchmember.submit();
			return false;
		}


		function del_excel11(){
			// if($(".print:checked").length == 0){
			// 	alert("엑셀저장할 주문을 체크해주세요");
			// 	return false;
			// }


			document.searchmember.action="./delivery11_excel.php";
			document.searchmember.target="_BLANK";
			document.searchmember.submit();
			return false;
		}
		function print(){
			if($(".print:checked").length == 0){
				alert("명세서를 출력할 주문을 체크해주세요");
				return false;
			}
			document.searchmember.action="./print.php";
			document.searchmember.target="print";
			document.searchmember.submit();
			return false;
		}
		var k=true;
		function allcheck(){
			if(k){
				$(".print").prop("checked",true);
				k=false;
			}else{
				$(".print").prop("checked",false);
				k=true;
			}

		}
	</script>

	<table id="ecom-products" class="table table-bordered table-striped table-vcenter">

	<tr>
		<td width="3%" align="center">선택</td>
		<td width="3%" align="center">No.</td>
		<td width="10%" align="center">주문일</td>
		<td width="10%">회원코드</td>
		<td width="7%">회원이름</td>
		<td width="5%">주문코드</td>
		<!--td width="10%">제품이름</td-->
		<td width="7%">제품총액</td>
		<td width="7%">배송비</td>
		<td width="7%">BP총액</td>
		<td width="7%">포인트 사용 금액</td>
		<td width="15%">받는사람 주소</td>
		<td width="10%">받는사람 연락처</td>
		<td width="10%">받는사람 이름</td>
		<td width="7%">상태</td>
		<td width="10%">결제방식</td>
		<!--td width="10%">메모</td-->
	</tr>
	<tr>
		<td width="5%" align="center"></td>
			<td width="10%" align="center"></td>
			<td width="5%"></td>
			<td width="5%"></td>
			<td width="5%"></td>
			<td width="7%"></td>
			<td width="7%"></td>
			<td width="7%"></td>
			<td width="10%">입금자명</td>
			<td width="10%">운송회사</td>
			<td width="10%">운송장번호</td>
			<td width="7%"  colspan="2">배송상태</td>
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
				case "code":$searchSql = " and code like '%$st%'";break;
				case "c_id":$searchSql = " and c_id like '%$st%'";break;
				case "order_code":$searchSql = " and order_code like '%$st%'";break;
				case "c_card":$searchSql = " and c_card like '%$st%'";break;
				case "tid":$searchSql = " and tid like '%$st%'";break;
				case "name":
					$name = $st;
					$db->get("select * from $member_table where C_NAME LIKE '%$name%'", $custs, $custn);
					$name_array = array();
					foreach ($custs as $key => $value) {
						$mem_code = $value['C_CODE'];
						array_push($name_array,$mem_code);
					}

					$name_array =implode("','",$name_array);

					$searchSql = "and C_CODE IN ('$name_array')";
				break;
				case "hand":
					$db->get("select * from $member_table where C_HAND='$st'  ", $cs, $cn);
					$c_code=$cs[0]["C_CODE"];
					$searchSql   = " and c_code like '%$c_code%'";
					break;
				case "date":$searchSql = " and c_date between '$date_s' and '$date_e'";break;
			}
		}
		$date1 = $_REQUEST['searDate'];
					$date2 = $_REQUEST['searDate2'];

					if ($date1 == "") $date1 = "2020-01-01";
					if ($date2 == "") $date2 = date("Y-m-t");
					$sdate =$date1." 00:00:00";
					$edate = $date2." 23:59:59";
					$searchSql .= "and C_DATE between '$sdate' and '$edate'";
		$start = $_REQUEST["start"];
		if(empty($start)) $start = 1;
		if($status != "전체"){
			$searchSql=$searchSql." and status='$status' ";
		}
		if($c_dis != ""){
			$searchSql=$searchSql." and c_dis='$c_dis' ";
		}



		$db->get("select * from product_order where 1=1  $searchSql     order by idx desc", $prs, $prn);

		$pagelistcount = 20;
		$pagecount = 10;
		$k=0;
		$listno = $prn-($pagelistcount*($start-1));
		for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$prn; $i++)
		{
			$member_code = $prs[$i]["c_code"];

			$db->get("select * from $member_table where C_CODE='$member_code'", $cs, $cn);
			if($prs[$i]['payment_type'] =="1"){
				$payment_type="카드결제";
			}else if($prs[$i]['payment_type'] =="2"){
				$payment_type="가상계좌";
			}else if($prs[$i]['payment_type'] =="3"){
				$payment_type="선결제";
			}else if($prs[$i]['payment_type'] =="4"){
				$payment_type="적립금결제";
			}else if($prs[$i]['payment_type'] =="5"){
				$payment_type="계좌이체";
			}else if($prs[$i]['payment_type'] =="11"){
				$payment_type="대신결제";
			}
	?>
	<tr>
		<td class="adcon" height="25" align="center"><input type="checkbox" class="print" name="print[]" value="<?=$prs[$i]['idx']?>" id=""></td>
		<td class="adcon" height="25" align="center"><?=$listno?></td>
		<td class="adcon" align="center"><a href="main.php?menu=6&sub_menu=1&in_menu=2&idx=<?=$prs[$i]['idx']?>" ><font color="#000000"><?=$prs[$i]['c_date']?></font></a></td>
		<td class="adcon"><a href="main.php?menu=6&sub_menu=1&in_menu=2&idx=<?=$prs[$i]['idx']?>" ><font color="#000000"><?=$prs[$i]['c_code']?></font></a></td>
		<td class="adcon"><?=$div?><?=$cs[0]['C_NAME']?></td>
		<td class="adcon"><?=$prs[$i]['order_code']?></td>
		<td class="adcon"><?=number_format($prs[$i]['totalPrice'])?></td>
		<td class="adcon"><?=number_format($prs[$i]['c_charge'])?></td>
		<td class="adcon"><?=number_format($prs[$i]['pv'])?></td>
		<td class="adcon"><?=number_format($prs[$i]['c_usepoint'])?></td>
		<td class="adcon">(<?=$prs[$i]['r_zip']?>) <?=$prs[$i]['r_addr']?> <?=$prs[$i]['r_addr2']?></td>
		<td class="adcon"><?=$prs[$i]['r_tel']?></td>

		<td class="adcon"><?=$prs[$i]['r_name']?></td>
		<td class="adcon"><?=$prs[$i]['status']?></td>
		<td class="adcon"><?=$payment_type?></td>
	</tr>
	<tr>
						  <td width="5%" align="center"></td>
							  <td width="10%" align="center"></td>
							  <td width="5%"></td>
							  <td width="5%"></td>
							  <td width="5%"></td>
							  <td width="7%" colspan=3><?=$prs[$i]['tid']?></td>
							  <td width="10%"><strong><?=$prs[$i]['in_name']?></strong></td>
							  <td width="10%">
								  <select class="QA_select" name="c_delcom<?=$prs[$i]['idx']?>" id="c_delcom">

									<option <?=$prs[$i]["c_delcom"] == "CJ대한통운" ? "selected "  : ""?>value="CJ대한통운" >CJ대한통운</option>
									<option <?=$prs[$i]["c_delcom"] == "롯데택배" ? "selected "  : ""?>value="롯데택배">롯데택배</option>
									<option <?=$prs[$i]["c_delcom"] == "한진택배" ? "selected "  : ""?>value="한진택배">한진택배</option>
									<option <?=$prs[$i]["c_delcom"] == "우체국택배" ? "selected "  : ""?>value="우체국택배">우체국택배</option>
									<option <?=$prs[$i]["c_delcom"] == "로젠택배" ? "selected "  : ""?>value="로젠택배">로젠택배</option>
								</select>
						    </td>
							  <td width="10%"><input type="text" name="c_delnum<?=$prs[$i]['idx']?>" size="30" value="<?=$prs[$i]['c_delnum']?>"></td>

							  <td width="7%" colspan="2">

								<select class="status_sel" name="status<?=$prs[$i]['idx']?>" id="status<?=$prs[$i]['idx']?>">
								  <?foreach ($del_array as $key => $value) {?>
									<option value="<?=$key?>"<?if($prs[$i]['status'] == "$key")echo" selected ";?>><?=$value?></option>
								  <?}?>

								</select>

							  </td>
						  </tr>
						  <input type="hidden" name="p_idx<?=$k?>" value="<?=$prs[$i]["idx"]?>">
						  <input type="hidden" name="old_status<?=$prs[$i]['idx']?>" value="<?=$prs[$i]["status"]?>">
						  <input type="hidden" name="order_code<?=$prs[$i]['idx']?>" value="<?=$prs[$i]["order_code"]?>">
	<?
	$k++;
			$listno--;
		}
		$url = "&menu=6&sub_menu=1&searchSel=$ss&searchText=$st&searDate=$sdate&searDate2=$edate
		&status=$status&c_dis=$c_dis&order_type=$order_type";

	?>
	</table>

	<input type="hidden" name="p_total" value="<?=$k?>">
	<table width="100%">
	<tr>
		<td width="100%" height="50" class="style14"><?=paging($prn,$pagelistcount,$start,$pagecount,$url)?></td>
	</tr>
	</table>

	<script language="JavaScript">
	$(document).ready(function () {
		$("#allstate").on("change", function () {
			var val =$(this).val();
			if(val == "" || val == undefined){
				return false;
			}
			$(".status_sel").val(val).prop("selected", true);
			// $(",status_sel")
		});
	});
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

	function pr_add()
	{
		location.href = "main.php?menu=6&sub_menu=1&in_menu=1";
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
		location.replace('main.php?menu=1&sub_menu=1&in_menu=1&idx='+idx+"&starts="+document.searchmember.starts.value);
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