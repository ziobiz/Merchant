<script src="calendar.js"></script>
<!-- 전체테이블 -->
<script>
function su_payment()
{
	var frm = document.searchmember;

	if (frm.searchText.value == "")
	{
		alert("수당 지급일을 선택해주세요");
	}
	else if (frm.total_cnt.value == "" || frm.total_cnt.value == 0)
	{
		alert("지급할 데이터가 없습니다.");
	}
	else
	{
		frm.action = "su_payment.php";
		frm.submit();
	}
}
</script>

<table border="0" cellpadding="0" cellspacing="0" width="100%">
<tr>
	<td style="padding-left:10">
	<!-- 중간공간-->
	<!-- /중간공간-->

	<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
		<tr>
			<td>
				<?
					$ss = $_REQUEST['searchSel'];$st = $_REQUEST['searchText']; $st2 =$_REQUEST['searchText2'];
					$check_id=$_REQUEST['userid'];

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
				?>
				<form action="?menu=5&sub_menu=3" method="post" name="searchmember"  id="form">
				<input type='hidden' name='total_cnt' value='<?=$rn?>'>
				<input type='hidden' name='start' value="<?=$_REQUEST['start']?>">

				<table cellpadding="0" cellspacing="0">
				<tr>
					<td>검색일 범위 <input type="text" name="searchText" value="<?=$_REQUEST['searchText']?>" onclick="fnPopUpCalendar(searchText,searchText,'yyyy-mm-dd')" > 부터 <input type="text" name="searchText2" value="<?=$_REQUEST['searchText2']?>" onclick="fnPopUpCalendar(searchText2,searchText2,'yyyy-mm-dd')" > 까지</td>
					<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<select name="searchSel">
							<option value="id" <? if($ss == "id")echo"selected";?>>ID</option>
							<option value="payid" <? if($ss == "payid")echo"selected";?>>PayID</option>
						</select>
					</td>
					<td><input type='text' name='userid' value='<?=$_REQUEST['userid']?>'></td>
					<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="button" value="search" onClick="searchForm()">&nbsp;
				   <input type="button" name="pradd" value="EXCELL" style="height:25px; width:80px; color:#FFFFFF; background-color:#339933;cursor:pointer;font-weight:bold" onClick="excell_out('sudang')"></td>
				   <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;★검색범위를 지정하지 않으시면, <b>오늘 기준</b>으로 자동 검색됩니다.</td>
				</tr>
				<!--
				<tr><td colspan="4">&nbsp;</td></tr>
				<tr><td colspan="4">&nbsp;</td></tr>
				<tr>
					<td colspan="4">적립금 증가액 등록
					<input type="date" name="cccdate2" id="cccdate2" value="<?=date("Y-m-d")?>">날짜 <input type="number" name="cccsil2" id="cccsil2" placeholder="증가할 금액" >금액 <input type="text" name="cccid2" id="cccid2" placeholder="아이디"> 아이디
					<input type="text" name="ccctext2" id="ccctext2" placeholder="내용"> 내용
					<input type="button" name="pradd" id="plusBtn" value="증가 등록" style="height:25px; width:80px; color:#FFFFFF; background-color:#339933;cursor:pointer;font-weight:bold" >
					</td>
				</tr>
				<tr><td colspan="4">&nbsp;</td></tr>
				<tr><td colspan="4">&nbsp;</td></tr>
				<tr>
					<td colspan="4">적립금 차감액 등록
					<input type="date" name="cccdate" id="cccdate" value="<?=date("Y-m-d")?>">날짜 <input type="number" name="cccsil" id="cccsil" placeholder="차감할 금액" >금액 <input type="text" name="cccid" id="cccid" placeholder="아이디"> 아이디
					<input type="text" name="ccctext" id="ccctext" placeholder="내용"> 내용
					<input type="button" name="pradd" id="minusBtn" value="차감 등록" style="height:25px; width:80px; color:#FFFFFF; background-color:#ff0000;cursor:pointer;font-weight:bold" >
					</td>
				</tr>
			-->
				</table><br>
				<script language="JavaScript">

					function searchForm()
					{
						document.searchmember.submit();
					}

				</script>

				<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
				<tr>
					<td height="30" width="10%"  class="adcon">No.</td>
					<td width="20%"  class="adcon">지급일</td>
					<td width="25%"  class="adcon">아이디</td>
					<td width="25%"  class="adcon">회원명</td>
					<td width="25%" class="adcon">내용</td>
					<td width="20%" class="adcon">금액</td>
				</tr>
				<?
					$start = $_REQUEST['start'];
					if(empty($start)) $start = 1;

					$pagelistcount = 20;
					$pagecount = 10;
					$listno = $rn;

//					for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$rn; $i++)
					for($i=0; $i<$rn; $i++)
					{
						$code = $rs[$i]['c_code'];
						//$totals = 0;
						$all_total = $all_total + $rs[$i]['sil'];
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
						$db->get("select C_NAME from cust_member where c_code='$code'", $custs, $custn);
						// print_r($custs);
				?>
				<tr <?=$MINUS?>>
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
					$url = "&menu=5&sub_menu=3&searchSel=$ss&searchText=$st&searchText2=$st2&searchid=$check_id";
				?>
					<tr>
					<td colspan='4'>합계</td>
					<td><?=number_format($all_total,2)?></td>
					</tr>
				</table>
				<!--<table width="930">
				<tr>
					<td height="50" align="center" class="style14"><?=paging($rn,$pagelistcount,$start,$pagecount,$url)?></td>
				</tr>
				</table>-->
				</form>
			</td>
		</tr>
		</td>
	</tr>
	</table>
	</td></tr>
</table>

<script>
	function delete_minus(idx){
		if(!confirm("확인을 누르시면 해당 내역을 삭제합니다")){
			return false;
		}
		location.href="./delete_minus.php?idx="+idx;

	}
	$("#minusBtn").on("click", function () {
		var cccdate = $("#cccdate").val();
		var cccsil = $("#cccsil").val();
		var cccid = $("#cccid").val();

		if(cccdate == "" || cccdate == undefined){
			alert("날짜를 선택하세요");
			$("#cccdate").focus();
			return false;

		}
		if(cccsil == "" || cccsil == undefined){
			alert("차감 금액을 입력하세요");
			$("#cccsil").focus();
			return false;

		}
		if(cccid == "" || cccid == undefined){
			alert("아이디를 입력하세요");
			$("#cccid").focus();
			return false;
		}
		$.ajax({
			type: "POST",
			url: "./global_minus.php",
			data: $("#form").serialize(),
			dataType: "json",
			success: function (response) {
				if(response.result == 1){
					alert(response.msg);
					location.reload();
					return false;
				}else{
					alert(response.msg);
					return false;
				}
			}
		});
	});

	$("#plusBtn").on("click", function () {
		var cccdate = $("#cccdate2").val();
		var cccsil = $("#cccsil2").val();
		var cccid = $("#cccid2").val();

		if(cccdate == "" || cccdate == undefined){
			alert("날짜를 선택하세요");
			$("#cccdate").focus();
			return false;

		}
		if(cccsil == "" || cccsil == undefined){
			alert("증감 금액을 입력하세요");
			$("#cccsil").focus();
			return false;

		}
		if(cccid == "" || cccid == undefined){
			alert("아이디를 입력하세요");
			$("#cccid").focus();
			return false;
		}
		$.ajax({
			type: "POST",
			url: "./global_plus.php",
			data: $("#form").serialize(),
			dataType: "json",
			success: function (response) {
				if(response.result == 1){
					alert(response.msg);
					location.reload();
					return false;
				}else{
					alert(response.msg);
					return false;
				}
			}
		});
	});
</script>
<!-- /전체테이블 -->