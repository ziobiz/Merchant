<?
	$idx = $_REQUEST[idx];
	$sql_pr = "select * from product_order where idx = '$idx'";
	$db->get($sql_pr,$rs,$rn);
?>
<script src="https://t1.daumcdn.net/mapjsapi/bundle/postcode/prod/postcode.v2.js"></script>
<script>
    function sample6_execDaumPostcode(type=1) {
        new daum.Postcode({
            oncomplete: function(data) {
                // 팝업에서 검색결과 항목을 클릭했을때 실행할 코드를 작성하는 부분.

                // 각 주소의 노출 규칙에 따라 주소를 조합한다.
                // 내려오는 변수가 값이 없는 경우엔 공백('')값을 가지므로, 이를 참고하여 분기 한다.
                var addr = ''; // 주소 변수
                var extraAddr = ''; // 참고항목 변수

                //사용자가 선택한 주소 타입에 따라 해당 주소 값을 가져온다.
                if (data.userSelectedType === 'R') { // 사용자가 도로명 주소를 선택했을 경우
                    addr = data.roadAddress;
                } else { // 사용자가 지번 주소를 선택했을 경우(J)
                    addr = data.jibunAddress;
                }

                // 사용자가 선택한 주소가 도로명 타입일때 참고항목을 조합한다.
                if(data.userSelectedType === 'R'){
                    // 법정동명이 있을 경우 추가한다. (법정리는 제외)
                    // 법정동의 경우 마지막 문자가 "동/로/가"로 끝난다.
                    if(data.bname !== '' && /[동|로|가]$/g.test(data.bname)){
                        extraAddr += data.bname;
                    }
                    // 건물명이 있고, 공동주택일 경우 추가한다.
                    if(data.buildingName !== '' && data.apartment === 'Y'){
                        extraAddr += (extraAddr !== '' ? ', ' + data.buildingName : data.buildingName);
                    }
                    // 표시할 참고항목이 있을 경우, 괄호까지 추가한 최종 문자열을 만든다.
                    if(extraAddr !== ''){
                        extraAddr = ' (' + extraAddr + ')';
                    }
                    // 조합된 참고항목을 해당 필드에 넣는다.
                    document.getElementById("baddr").value = extraAddr;

                } else {
                    document.getElementById("baddr").value = '';
                }
				console.log(data);
				if(type ==1){
                // 우편번호와 주소 정보를 해당 필드에 넣는다.
					document.getElementById('buy_zip').value = data.zonecode;
					document.getElementById("buy_addr").value = addr;
					// 커서를 상세주소 필드로 이동한다.
					document.getElementById("buy_addr2").focus();
				}else{
					document.getElementById('r_zip').value = data.zonecode;
					document.getElementById("r_addr").value = addr;
					// 커서를 상세주소 필드로 이동한다.
					document.getElementById("r_addr2").focus();
				}
            }
        }).open();
    }
</script>
<script type="text/javascript">

	function code_select(){

		var frm = document.pr_add;
		frm.prcode1.value = frm.code1.value;

		frm.action = "main.php?menu=6&sub_menu=2&in_menu=2";
		frm.submit();
	}

	function code_select2(){

		var frm = document.pr_add;
		frm.prcode1.value = frm.code1.value;
		frm.prcode2.value = frm.code2.value;

		frm.action = "main.php?menu=6&sub_menu=2&in_menu=2";
		frm.submit();
	}

	function code_select3(){

		var frm = document.pr_add;
		frm.prcode1.value = frm.code1.value;
		frm.prcode2.value = frm.code2.value;
		frm.prcode3.value = frm.code3.value;

		frm.action = "main.php?menu=6&sub_menu=2&in_menu=2";
		frm.submit();
	}
/*
	function code_select4(){

		var frm = document.pr_add;
		frm.prcode1.value = frm.code1.value;
		frm.prcode2.value = frm.code2.value;
		frm.prcode3.value = frm.code3.value;
		frm.prcode4.value = frm.code4.value;

		frm.action = "main.php?menu=6&sub_menu=2&in_menu=2";
		frm.submit();
	}
*/
</script>
<?
	if($_POST['code1'] == "") {
		$code1 = $rs[0]['code1'];
	}else{
		 $code1 = $_POST['code1'];
	}

	if($_POST['code2'] == "") {
		$code2 = $rs[0]['code2'];
	}else{
		 $code2 = $_POST['code2'];
	}

	if($_POST['code3'] == "") {
		$code3 = $rs[0]['code3'];
	}else{
		 $code3 = $_POST['code3'];
	}
/*
	if($_POST['code4'] == "") {
		$ordering = $rs[0]['code4'];
	}else{
		 $ordering = $_POST['code4'];
	}
*/
if($code1 != "") {$addedsql .=" and code1='$code1'";}
if($code2 != "") {$addedsql .=" and code2='$code2'";}
if($code3 != "") {$addedsql .=" and code3='$code3'";}
//if($ordering != "") {$addedsql .=" and c_order='$ordering'";}

$sql = "select * from $cate where 1=1 $addedsql order by c_order asc, code1 desc, idx desc";
$db->get($sql,$cates,$caten);

$ordering = $cates[0]['c_order'];

$fullcode = $code1.$code2.$code3;
$order_code = $rs[0]["order_code"];
$sql = "select a.*,b.pname,b.pr_img,b.c_set,b.set_product from product_buy as a left join product as b on a.code = b.code where a.c_order='$order_code'  order by a.idx desc";

$db->get($sql,$pros,$pron);

?>

<div class="block full">
<form name="pr_add" action="delivery_list_change_ok.php" method="post" enctype="multipart/form-data">
<input type="hidden" name="pr_type" value="">
<input type="hidden" name="prcode1" value="">
<input type="hidden" name="prcode2" value="">
<input type="hidden" name="prcode3" value="">
<input type="hidden" name="prcode4" value="">
<input type="hidden" name="fullcode" value="<?=$fullcode?>">
<input type="hidden" name="idx" value="<?=$idx?>">
<table id="ecom-products" class="table table-bordered table-striped table-vcenter" >
<tr><td align="center">
    <table id="ecom-products" class="table table-bordered table-striped table-vcenter" style="width:49%;display:inline-block;height: 700px;">

	<tr><td colspan="2"><b>주문 수정</b></td></tr>

	<? $mem_code = $rs[0]['c_code'];
		if($rs[0]['payment_type'] =="1"){
			$payment_type="카드결제";
		}else if($rs[0]['payment_type'] =="2"){
			$payment_type="가상계좌";
		}else if($rs[0]['payment_type'] =="3"){
			$payment_type="선결제";
		}else if($rs[0]['payment_type'] =="4"){
			$payment_type="MTV";
		}else if($rs[0]['payment_type'] =="11"){
			$payment_type="대신결제";
		}
	?>
	<? $db->get("select *  from $member_table where C_CODE = '$mem_code'", $custs, $custn); ?>

    <tr><td  class="adcon" width="15%">주문일</td>
	<td class="style6" width="85%"><input type="text" name="c_date" size="50" value="<?=$rs[0]['c_date']?>"></td></tr>

	<tr><td  class="adcon">회원ID</td>
	<td class="style6"><input type="text" name="c_id" size="50" value="<?=$custs[0]['C_ID']?>"></td></tr>

	<tr><td  class="adcon">상품분류</td>
	<td class="style6">
	기존 주문 상품의 제품분류 : <?=$cates[0]['cate1']?> - <?=$cates[0]['cate2']?> - <?=$cates[0]['cate3']?>
	<br>




	<tr><td  class="adcon">총금액</td>
	<td class="style6"><?=$rs[0]['totalPrice']?></td></tr>
	<!-- <tr><td  class="adcon">JP 총금액</td>
	<td class="style6"><?=$rs[0]['totalJp']?></td></tr> -->

	<tr><td  class="adcon">주문수량</td>
	<td class="style6"><?=$rs[0]['count']?></td></tr>

	<!-- <tr><td  class="adcon">사용 포인트</td>
	<td class="style6"><input type="text" name="c_usepoint" size="50" value="<?=$rs[0]['c_usepoint']?>"></td></tr> -->
	<tr><td  class="adcon">구매자명</td>
	<td class="style6"><input type="text" name="buy_name" id="buy_name" size="50" value="<?=$rs[0]['buy_name']?>"></td></tr>



	<tr><td  class="adcon">구매자우편번호</td>
	<td class="style6"><input type="text" name="buy_zip" id="buy_zip" size="20" value="<?=$rs[0]['buy_zip']?>" id="buy_zip" readonly>
	<input type="button" value="우편번호 검색" onclick="sample6_execDaumPostcode()"></td></tr>

	<tr><td  class="adcon">구매자 주소 </td>
	<td class="style6"><input type="text" name="buy_addr" size="70" value="<?=$rs[0]['buy_addr']?>" id="buy_addr" style="width:30%;">&nbsp; 상세주소:&nbsp;<input type="text" name="buy_addr2" size="70" value="<?=$rs[0]['buy_addr2']?>" id="buy_addr2" style="width:40%;"></td></tr>

	<tr><td  class="adcon">구매자번호</td>
	<td class="style6"><input type="text" name="buy_tel" size="50" value="<?=$rs[0]['buy_tel']?>"></td></tr>

	<tr><td  class="adcon">받는사람 우편번호</td>
	<td class="style6"><input type="text" name="r_zip" id="r_zip" size="20" value="<?=$rs[0]['r_zip']?>" id="r_zip" readonly>
	<input type="button" value="우편번호 검색" onclick="sample6_execDaumPostcode(2)"></td></tr>

	<tr><td  class="adcon">받는사람 주소 </td>
	<td class="style6"><input type="text" name="r_addr" size="70" value="<?=$rs[0]['r_addr']?>" id="r_addr" style="width:30%;">&nbsp; 상세주소:&nbsp;<input type="text" name="r_addr2" size="70" value="<?=$rs[0]['r_addr2']?>" id="r_addr2" style="width:40%;"></td></tr>

	<tr><td  class="adcon">받는사람번호</td>
	<td class="style6"><input type="text" name="r_tel" size="50" value="<?=$rs[0]['r_tel']?>"></td></tr>

	<tr><td  class="adcon">메모</td>
	<td class="style6"><input type="text" name="r_msg" size="70" value="<?=$rs[0]['r_msg']?>"></td></tr>

	<!-- <tr><td  class="adcon">지불코인</td>
	<td class="style6">
		<select name="coins">
			<option value="" >Select</option>
			<option value="edcq"<?if($rs[0]['c_coin'] == "edcq")echo"selected";?>>EDCQ</option>
		</select>
	</td></tr> -->

	<tr><td  class="adcon">상태</td>
	<td class="style6">
		<input type="hidden" name="old_status" value="<?=$rs[0]['status']?>">
		<select name="status">
			<option value="주문접수"<?if($rs[0]['status'] == "주문접수")echo" selected ";?>>주문접수</option>
			<option value="결제완료"<?if($rs[0]['status'] == "결제완료")echo" selected ";?>>결제완료</option>
			<option value="출고중"<?if($rs[0]['status'] == "출고중")echo" selected ";?>>출고중</option>
			<option value="출고완료"<?if($rs[0]['status'] == "출고완료")echo" selected ";?>>출고완료</option>
			<option value="직접수령"<?if($rs[0]['status'] == "직접수령")echo" selected ";?>>직접수령</option>
			<option value="배송완료"<?if($rs[0]['status'] == "배송완료")echo" selected ";?>>배송완료</option>
			<option value="주문취소"<?if($rs[0]['status'] == "주문취소")echo" selected ";?>>주문취소</option>
			<option value="전체반품"<?if($rs[0]['status'] == "전체반품")echo" selected ";?>>전체반품</option>
			<option value="일부반품"<?if($rs[0]['status'] == "일부반품")echo" selected ";?>>일부반품</option>
		</select>
		※ 기존 상태에서 변경이되면 품목 주문상태 모두 일괄로 수정됩니다
	</td></tr>
	<!-- <tr><td  class="adcon">옵션1(옵션명//가격)</td>
	<td class="style6"><?=$rs[0]['optVal1']?></td></tr>
	<tr><td  class="adcon">옵션2(옵션명//가격)</td>
	<td class="style6"><?=$rs[0]['optVal2']?></td></tr>
	<tr><td  class="adcon">옵션3(옵션명//가격)</td>
	<td class="style6"><?=$rs[0]['optVal3']?></td></tr>		 -->


    </table>
   	  <!-- 탑끝-->
		 <table id="ecom-products" class="table table-bordered table-striped table-vcenter" style="width:49%;display:inline-block;height: 700px;">

<tr><td colspan="2"><b>주문 수정</b></td></tr>


<tr><td  class="adcon" width="15%">주문 번호</td>
<td class="style6" width="85%"><?=$rs[0]['order_code']?></td></tr>
<input type="hidden" name="payment_type" value="<?=$rs[0]["payment_type"]?>">
<tr><td  class="adcon">결제종류</td>
<td class="style6"><?=$payment_type?></td></tr>
<?if($rs[0]["payment_type"] == 1){?>
<tr><td  class="adcon">카드번호</td>
<td class="style6"><input type="text" name="c_card" size="50" value="<?=$rs[0]['c_card']?>"></td></tr>
<tr><td  class="adcon">카드 유효기간</td>
<td class="style6"><input type="text" name="c_year" size="5" value="<?=$rs[0]['c_year']?>">년<input type="text" name="c_month" size="5" value="<?=$rs[0]['c_month']?>">월</td></tr>
<tr><td  class="adcon">할부개월</td>
<td class="style6"><input type="text" name="c_mon" size="50" value="<?=$rs[0]['c_mon']?>"></td></tr>
<tr><td  class="adcon">생년월일/사업자</td>
<td class="style6"><input type="text" name="c_birth" size="50" value="<?=$rs[0]['c_birth']?>"></td></tr>
<?}?>
<?if($rs[0]["payment_type"] == 2){?>
<tr><td  class="adcon">가상계좌 은행</td>
<td class="style6">
	<select class="QA_select" name="v_bank" id="v_bank">
		<option <?=$rs[0]["v_bank" == "003" ? " selected " : "" ]?>value="003" >기업은행</option>
		<option <?=$rs[0]["v_bank" == "004" ? " selected " : "" ]?>value="004">국민은행</option>
		<option <?=$rs[0]["v_bank" == "005" ? " selected " : "" ]?>value="005">외환은행</option>
		<option <?=$rs[0]["v_bank" == "011" ? " selected " : "" ]?>value="011">농협은행</option>
		<option <?=$rs[0]["v_bank" == "020" ? " selected " : "" ]?>value="020">우리은행</option>
		<option <?=$rs[0]["v_bank" == "023" ? " selected " : "" ]?>value="023">SC제일은행</option>
		<option <?=$rs[0]["v_bank" == "032" ? " selected " : "" ]?>value="032">부산은행</option>
		<option <?=$rs[0]["v_bank" == "034" ? " selected " : "" ]?>value="034">광주은행</option>
		<option <?=$rs[0]["v_bank" == "071" ? " selected " : "" ]?>value="071">우체국</option>
		<option <?=$rs[0]["v_bank" == "088" ? " selected " : "" ]?>value="088">신한은행</option>
		<option <?=$rs[0]["v_bank" == "089" ? " selected " : "" ]?>value="089">케이뱅크</option>
	</select>
</td></tr>
<tr><td  class="adcon">현금영수증용도구분</td>
<td class="style6">
	<input type="radio" name="v_type" <?=$rs[0]['v_type'] == "1" ? "checked" : ""?> value="1">개인소득공제용
	<input type="radio" name="v_type" <?=$rs[0]['v_type'] == "2" ? "checked" : ""?> value="2">사업자지출증증빙용
	<input type="radio" name="v_type" <?=$rs[0]['v_type'] == "3" ? "checked" : ""?> value="3">개인소득공제용
</td></tr>

<?}?>
<tr><td colspan="2" align="center">상품정보</td></tr>
<?
	$k=0;
	foreach ($pros as $key => $value) {
if ($value["c_set"] == 0) {
    ?>
		<tr>
			<td colspan="2">
				<div style="display: inline-block;width:30%;">
					<img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?=$value['pr_img']?>" style="max-width:50px">
					<?=$value["pname"]?>
				</div>
				<div style="display: inline-block;width:30%;text-align:center;">
					금액 : <?=number_format($value['price'])?>원 수량 :<?=number_format($value['su'])?>개  총금액 <?=number_format($value['price']*$value['su'])?>원<br>
					<!-- JP : <?=number_format($value['prices'])?>JP 수량 :<?=number_format($value['su'])?>개 총JP <?=number_format($value['prices']*$value["su"])?>JP -->
				</div>
				<div style="display: inline-block;width:30%;text-align:center;">
					주문 상태 :
					<select name="status<?=$value['idx']?>" id="status<?=$value['idx']?>">
						<option value="주문접수"<?if ($value['status'] == "주문접수") {
						    echo" selected ";
						}?>>주문접수</option>
						<option value="결제완료"<?if ($value['status'] == "결제완료") {
						    echo" selected ";
						}?>>결제완료</option>
						<option value="출고중"<?if ($value['status'] == "출고중") {
						    echo" selected ";
						}?>>출고중</option>
						<option value="출고완료"<?if ($value['status'] == "출고완료") {
						    echo" selected ";
						}?>>출고완료</option>
						<option value="직접수령"<?if ($value['status'] == "직접수령") {
						    echo" selected ";
						}?>>직접수령</option>
						<option value="배송완료"<?if ($value['status'] == "배송완료") {
						    echo" selected ";
						}?>>배송완료</option>
						<option value="주문취소"<?if ($value['status'] == "주문취소") {
						    echo" selected ";
						}?>>주문취소</option>
						<option value="전체반품"<?if ($value['status'] == "전체반품") {
						    echo" selected ";
						}?>>전체반품</option>
						<option value="일부반품"<?if ($value['status'] == "일부반품") {
						    echo" selected ";
						}?>>일부반품</option>
					</select>
				</div>
				<input type="hidden" name="p_idx<?=$k?>" value="<?=$value['idx']?>">
			</td>
		</tr>
	<?$k++;
}else{

	$set_product = explode("^&^",$value["set_product"]);
	$set_count = count($set_product);
	?>
	<tr>
			<td colspan="2">
			<div style="float:left;width:70%;border: 2px solid #03a9f4;">
				<div style="display: inline-block;width:50%;">
					<img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?=$value['pr_img']?>" style="max-width:50px">
					<?=$value["pname"]?>
				</div>
				<div style="display: inline-block;width:50%;text-align:center;float:left;">
					금액 : <?=number_format($value['price'])?>원 수량 :<?=number_format($su)?>개  총금액 <?=number_format($value['price']*$su)?>원<br>
					<!-- JP : <?=number_format($value['prices'])?>JP 수량 :<?=number_format($su)?>개 총JP <?=number_format($value['prices']*$value["su"])?>JP -->
				</div>
			</div>
	<?
	foreach ($set_product as $k => $v) {
		$v = explode("//",$v);
		$code = $v[0];
		$su = $v[1];
		$s = "select * from product where 1=1 and code='$code' order by idx desc";

		$db->get($s,$ps,$pn);

		if($k==$set_count-1){
			$st="border-left: 1px solid #1e607d;border-right: 1px solid #1e607d;border-bottom: 1px solid #1e607d;";
		}else{
			$st="border-left: 1px solid #1e607d;border-right: 1px solid #1e607d;";
		}
		?>



			<div style="float:left;width:70%;<?=$st?>">
				<div style="display: inline-block;width:50%;">
					<img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?=$ps[0]['pr_img']?>" style="max-width:50px">
					<?=$ps[0]["pname"]?>
				</div>
				<div style="display: inline-block;width:50%;text-align:center;float:left;">
					금액 : <?=number_format($ps[0]['price'])?>원 수량 :<?=number_format($su)?>개  총금액 <?=number_format($ps[0]['price']*$su)?>원<br>
					<!-- JP : <?=number_format($ps[0]['prices'])?>JP 수량 :<?=number_format($su)?>개 총JP <?=number_format($ps[0]['prices']*$ps[0]["su"])?>JP -->
				</div>
			</div>
				<?}?>
				<div >
				<div style="display: inline-block;width:30%;text-align:center;">
					주문 상태 :
					<select name="status<?=$ps[0]['idx']?>" id="status<?=$ps[0]['idx']?>">
						<option value="주문접수"<?if ($ps[0]['status'] == "주문접수") {
						    echo" selected ";
						}?>>주문접수</option>
						<option value="결제완료"<?if ($ps[0]['status'] == "결제완료") {
						    echo" selected ";
						}?>>결제완료</option>
						<option value="출고중"<?if ($ps[0]['status'] == "출고중") {
						    echo" selected ";
						}?>>출고중</option>
						<option value="출고완료"<?if ($ps[0]['status'] == "출고완료") {
						    echo" selected ";
						}?>>출고완료</option>
						<option value="직접수령"<?if ($ps[0]['status'] == "직접수령") {
						    echo" selected ";
						}?>>직접수령</option>
						<option value="배송완료"<?if ($ps[0]['status'] == "배송완료") {
						    echo" selected ";
						}?>>배송완료</option>
						<option value="주문취소"<?if ($ps[0]['status'] == "주문취소") {
						    echo" selected ";
						}?>>주문취소</option>
						<option value="전체반품"<?if ($ps[0]['status'] == "전체반품") {
						    echo" selected ";
						}?>>전체반품</option>
						<option value="일부반품"<?if ($ps[0]['status'] == "일부반품") {
						    echo" selected ";
						}?>>일부반품</option>
					</select>
				</div>
				</div>
			</td>
		</tr>

	<input type="hidden" name="p_idx<?=$k?>" value="<?=$ps[0]['idx']?>">
	<?


}
}
?>
<input type="hidden" name="p_total" value="<?=$k?>">
<input type="hidden" name="order_code" value="<?=$order_code?>">
<tr><td  class="adcon">배송완료날짜</td>
<td class="style6"><input type="text" name="ddate" size="50" value="<?=$rs[0]['ddate']?>"></td></tr>

<tr><td  class="adcon">배송회사</td>
<td class="style6">
	<select class="QA_select" name="c_delcom" id="c_delcom">
		<option value=""  <?=$rs[0]["c_delcom"] == "" ? "selected "  : ""?> >미선택</option>
		<option <?=$rs[0]["c_delcom"] == "CJ대한통운" ? "selected "  : ""?>value="CJ대한통운" >CJ대한통운</option>
		<option <?=$rs[0]["c_delcom"] == "롯데택배" ? "selected "  : ""?>value="롯데택배">롯데택배</option>
		<option <?=$rs[0]["c_delcom"] == "한진택배" ? "selected "  : ""?>value="한진택배">한진택배</option>
		<option <?=$rs[0]["c_delcom"] == "우체국택배" ? "selected "  : ""?>value="우체국택배">우체국택배</option>
		<option <?=$rs[0]["c_delcom"] == "로젠택배" ? "selected "  : ""?>value="로젠택배">로젠택배</option>
	</select>
</td></tr>
<tr><td  class="adcon">운송장번호</td>
<td class="style6"><input type="text" name="c_delnum" size="50" value="<?=$rs[0]['c_delnum']?>"></td></tr>
</table>
</td></tr>
</table><br>
<table style="width:100%;">
<tr><td colspan="2" align="center" > <br><input type="button" style="height:25px; width:200px; color:#FFFFFF; background-color:#6699CC;cursor:pointer; font-weight:bold" onclick="saveok();" value="주문정보 수정" border="1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="button" style="height:25px; width:200px; color:#FFFFFF; background-color:#E71F14;cursor:pointer; font-weight:bold" onclick="del_order(<?=$idx?>);" value="삭제" border="1"></td>
    </tr>
</table>
    </td>
  </tr>
</table>
<script language="javascript">

function saveok()
{
	var frm = document.pr_add;


		frm.submit();

}

function del_order(value)
	{
		if(confirm("해당 주문을 취소하시겠습니까?"))
		{
			location.href = "product_list_delete.php?idx="+value;
		}
	}
</script>

</form>