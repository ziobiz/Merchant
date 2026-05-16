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
                    // document.getElementById("baddr").value = extraAddr;

                } else {
                    // document.getElementById("baddr").value = '';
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

		frm.action = "main.php?menu=6&sub_menu=1&in_menu=2";
		frm.submit();
	}

	function code_select2(){

		var frm = document.pr_add;
		frm.prcode1.value = frm.code1.value;
		frm.prcode2.value = frm.code2.value;

		frm.action = "main.php?menu=6&sub_menu=1&in_menu=2";
		frm.submit();
	}

	function code_select3(){

		var frm = document.pr_add;
		frm.prcode1.value = frm.code1.value;
		frm.prcode2.value = frm.code2.value;
		frm.prcode3.value = frm.code3.value;

		frm.action = "main.php?menu=6&sub_menu=1&in_menu=2";
		frm.submit();
	}
/*
	function code_select4(){

		var frm = document.pr_add;
		frm.prcode1.value = frm.code1.value;
		frm.prcode2.value = frm.code2.value;
		frm.prcode3.value = frm.code3.value;
		frm.prcode4.value = frm.code4.value;

		frm.action = "main.php?menu=6&sub_menu=1&in_menu=2";
		frm.submit();
	}
*/
    //콤마찍기
    function comma(str) {
        str = String(str);
        return str.replace(/(\d)(?=(?:\d{3})+(?!\d))/g, '$1,');
    }

    //콤마풀기
    function uncomma(str) {
        str = String(str);
        return str.replace(/[^\d]+/g, '');
    }

</script>
<style>
	.aass >tbody{
		display: table;
    	width: 800px;
	}
	.chosen-container {width:100% !important;margin-bottom:10px;}
</style>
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
$sql = "select a.*,b.pname,b.pr_img from product_buy as a left join product as b on a.code = b.code where a.c_order='$order_code'  order by a.idx desc";

$db->get($sql,$pros,$pron);

?>

<div class="block full">
<form name="pr_add" action="product_list_addok.php" method="post" enctype="multipart/form-data">
<input type="hidden" name="pr_type" value="">
<input type="hidden" name="prcode1" value="">
<input type="hidden" name="prcode2" value="">
<input type="hidden" name="prcode3" value="">
<input type="hidden" name="prcode4" value="">
<input type="hidden" name="fullcode" value="<?=$fullcode?>">
<input type="hidden" name="idx" value="<?=$idx?>">
<table id="ecom-products" class="table table-bordered table-striped table-vcenter" >
<tr><td align="center">
    <table id="ecom-products" class="table table-bordered table-striped table-vcenter" style="width:49%;display:inline-block;height: 1200px;">

	<tr><td colspan="2"><b>주문 수정</b></td></tr>

	<? $mem_code = $rs[0]['c_code'];
		if($rs[0]['payment_type'] =="1"){
			$payment_type="카드결제";
		}else if($rs[0]['payment_type'] =="2"){
			$payment_type="가상계좌";
		}else if($rs[0]['payment_type'] =="3"){
			$payment_type="선결제";
		}else if($rs[0]['payment_type'] =="4"){
			$payment_type="포인트결제";
		}else if($rs[0]['payment_type'] =="5"){
			$payment_type="계좌이체";
		}else if($rs[0]['payment_type'] =="11"){
			$payment_type="대신결제";
		}
	?>
	<?

	$db->get("select *  from $member_table order by C_CODE ASC", $custs, $custn);

	?>

    <tr><td  class="adcon" width="15%">주문일</td>
	<td class="style6" width="85%"><input type="text" name="c_date" size="50" value="<?=date("Y-m-d H:i:s")?>"></td></tr>
	<tr><td  class="adcon" width="15%">정산일</td>
	<td class="style6" width="85%"><input type="text" name="c_caldate" size="50" value="<?=date("Y-m-d H:i:s")?>"></td></tr>

	<tr><td  class="adcon">회원ID</td>
	<td class="style6">
	<select class="phone_select " name='C_ID' id="C_ID" >
		<option value="">선택하세요</option>
		<?foreach ($custs as $key => $value) {
			if($value["C_DIV"] == 0){
				$C_DIV="멤버십";
			}else{
				$C_DIV="icopay";
			}
			?>
			<option valid.C_ZIP="<?=$value['C_ZIP']?>" valid.C_ADDR="<?=$value['C_ADDR']?>" valid.C_ADDR2="<?=$value['C_ADDR2']?>" value="<?=$value['C_ID']?>" valid.C_NAME='<?=$value["C_NAME"]?>' valid.C_HAND='<?=$value["C_HAND"]?>'>
			<?=$value["C_ID"]?>(<?=$value["C_NAME"]?> 생일:<?=$value["C_BIRTH"]?> 번호:<?=$value["C_HAND"]?> 추천:<?=$value["C_C_CODE"]?> 타입:<?=$C_DIV?>)
		</option>
		<?}?>
	</select>
</td></tr>

	<!-- <tr><td  class="adcon">상품분류</td>
	<td class="style6">
	기존 주문 상품의 제품분류 : <?=$cates[0]['cate1']?> - <?=$cates[0]['cate2']?> - <?=$cates[0]['cate3']?>
	<br> -->


	<tr><td  class="adcon">구매자명</td>
	<td class="style6"><input type="text" name="buy_name" id="buy_name" size="50" value="<?=$rs[0]['buy_name']?>"></td></tr>



	<tr><td  class="adcon">구매자우편번호</td>
	<td class="style6"><input type="text" name="buy_zip" id="buy_zip" size="20" value="<?=$rs[0]['buy_zip']?>" id="buy_zip" readonly>
	<input type="button" value="우편번호 검색" onclick="sample6_execDaumPostcode()"></td></tr>

	<tr><td  class="adcon">구매자 주소 </td>
	<td class="style6"><input type="text" name="buy_addr" size="70" value="<?=$rs[0]['buy_addr']?>" id="buy_addr" style="width:30%;">&nbsp; 상세주소:&nbsp;<input type="text" name="buy_addr2" size="70" value="<?=$rs[0]['buy_addr2']?>" id="buy_addr2" style="width:40%;"></td></tr>

	<tr><td  class="adcon">구매자번호</td>
	<td class="style6"><input type="text" name="buy_tel" id="buy_tel" size="50" value="<?=$rs[0]['buy_tel']?>"></td></tr>
	<tr><td  class="adcon">받는사람 이름</td>
	<td class="style6"><input type="text" name="r_name" id="r_name" size="50" value="<?=$rs[0]['r_name']?>"></td></tr>
	<tr><td  class="adcon">받는사람 우편번호</td>
	<td class="style6"><input type="text" name="r_zip" id="r_zip" size="20" value="<?=$rs[0]['r_zip']?>" id="r_zip" readonly>
	<input type="button" value="우편번호 검색" onclick="sample6_execDaumPostcode(2)">
			&nbsp;<label><input type="radio" name="same" id="same" value="1">주소 동일</labe>
</td></tr>



	<tr><td  class="adcon">받는사람 주소 </td>
	<td class="style6"><input type="text" name="r_addr" size="70" value="<?=$rs[0]['r_addr']?>" id="r_addr" style="width:30%;">&nbsp; 상세주소:&nbsp;<input type="text" name="r_addr2" size="70" value="<?=$rs[0]['r_addr2']?>" id="r_addr2" style="width:40%;"></td></tr>

	<tr><td  class="adcon">받는사람번호</td>
	<td class="style6"><input type="text" name="r_tel" id="r_tel" size="50" value="<?=$rs[0]['r_tel']?>"></td></tr>

	<tr><td  class="adcon">메모</td>
	<td class="style6"><textarea name="r_msg" id="r_msg" cols=80 rows=5><?=$rs[0]["r_msg"]?></textarea></td></tr>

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
		 <table id="ecom-products" class="table table-bordered table-striped table-vcenter aass" style="width:49%;display:inline-block;height: 1200px;">

<tr><td colspan="2"><b>주문 수정</b></td></tr>


<!-- <tr><td  class="adcon" width="15%">주문 번호</td>
<td class="style6" width="85%"><?=$rs[0]['order_code']?></td></tr> -->
<!-- <input type="hidden" name="payment_type" value="<?=$rs[0]["payment_type"]?>"> -->
<tr><td  class="adcon">결제종류</td>
<td class="style6">
	<input type="radio" name="payment_type" id="payment_type" value="1" checked>카드결제
	&nbsp;&nbsp;<input type="radio" name="payment_type" id="payment_type" value="5" >계좌이체
	<!-- &nbsp;&nbsp;<input type="radio" name="payment_type" id="payment_type" value="2" >가상계좌 -->
	&nbsp;&nbsp;<input type="radio" name="payment_type" id="payment_type" value="4" >포인트결제
	&nbsp;&nbsp;<input type="radio" name="payment_type" id="payment_type" value="99" >기타
	<br>
	<input type="text" name="payment_name">
</td></tr>

<tr><td colspan="2" align="center">상품정보</td></tr>
<tr>
	<td colspan="2">
<?
$sql = "select * from product  order by code desc";

$db->get($sql,$pros,$pron);
?>
<?for($i=1;$i<=10;$i++){?>
	<div id="primg<?=$i?>" style="width:25px;height:25px;display:inline-block;"></div>
	<span style="width:400px;display: inline-block;">
	<select name="pro<?=$i?>" id="pro<?=$i?>" valid.i=<?=$i?> class="pro select-chosen" style="display: inline-block;width:100%;">
	<option value="">선택하세요</option>
	<? foreach ($pros as $key => $value) {
		if ($value["prices"] > 0 && $value["prices"] < $value["price"]) {
			$price=$value["prices"];
		}else{
			$price=$value["price"];
		}
			$pv = $value["pv"];
		?>
		<option value="<?=$value['code']?>" valid.code1='<?=$value['code1']?>' valid.code2='<?=$value['code2']?>' valid.code3='<?=$value['code3']?>' valid.code3=<?=$value['pr_img']?> valid.price="<?=$price?>" valid.pv="<?=$pv?>"><?=$value['pname']?>(<?=number_format($price)?>)</option>
	<?}?>
</select>
	</span>
수량 :
<input type="number" valid.i="<?=$i?>" name="count<?=$i?>" id="count<?=$i?>" class="count" value="1" style="width:45px;"align=center>
금액 :
<input type="text" valid.i="<?=$i?>" name="total<?=$i?>" id="total<?=$i?>" class="total" readonly style="width:75px;">
BP :
<input type="text" valid.i="<?=$i?>" name="pv_total<?=$i?>" id="pv_total<?=$i?>" class="pv_total" readonly style="width:75px;">
<input type="hidden" valid.i="<?=$i?>" name="pv<?=$i?>" id="pv<?=$i?>" class="pv" readonly style="width:75px;">
<input type="hidden" valid.i="<?=$i?>" name="price<?=$i?>" id="price<?=$i?>" class="price" readonly style="width:75px;">
<input type="hidden" valid.i="<?=$i?>" name="code1<?=$i?>" id="code1<?=$i?>" class="code1" readonly style="width:75px;">
<input type="hidden" valid.i="<?=$i?>" name="code2<?=$i?>" id="code2<?=$i?>" class="code2" readonly style="width:75px;">
<input type="hidden" valid.i="<?=$i?>" name="code3<?=$i?>" id="code3<?=$i?>" class="code3" readonly style="width:75px;">
<br>
<?}?>
	</td>
</tr>

<input type="hidden" name="p_total" value="<?=$k?>">
<input type="hidden" name="order_code" value="<?=$order_code?>">
<tr><td  class="adcon" colspan="2" style="font-weight: bold;" align="center">총 수량 :<span id="text_total1">0</span> 총 금액 :<span id="text_total2">0</span> 총 BP : <span id="text_total3">0</span></td>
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
<tr><td colspan="2" align="center" > <br><input type="button" style="height:25px; width:200px; color:#FFFFFF; background-color:#6699CC;cursor:pointer; font-weight:bold" onclick="saveok();" value="주문정보 등록" border="1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<!-- <input type="button" style="height:25px; width:200px; color:#FFFFFF; background-color:#E71F14;cursor:pointer; font-weight:bold" onclick="del_order(<?=$idx?>);" value="삭제" border="1"> -->
</td>
    </tr>
</table>
    </td>
  </tr>
</table>
<script language="javascript">

function saveok()
{
	var frm = document.pr_add;
	if(frm.C_ID.value == "" || frm.C_ID.value == ""){
		alert("아이디를 선택하세요");
		frm.C_ID.focus();
		return false;
	}
	if(frm.buy_name.value == "" || frm.buy_name.value == ""){
		alert("구매자명을 입력 하세요");
		frm.buy_name.focus();
		return false;
	}
	if(frm.buy_zip.value == "" || frm.buy_zip.value == ""){
		alert("구매자 주소를 입력하세요");
		frm.buy_zip.focus();
		return false;
	}
	if(frm.buy_addr.value == "" || frm.buy_addr.value == ""){
		alert("구매자 주소를 입력하세요");
		frm.buy_addr.focus();
		return false;
	}
	if(frm.buy_addr2.value == "" || frm.buy_addr2.value == ""){
		alert("구매자 주소를 입력하세요");
		frm.buy_addr2.focus();
		return false;
	}
	if(frm.buy_tel.value == "" || frm.buy_tel.value == ""){
		alert("구매자 번호를 입력하세요");
		frm.buy_tel.focus();
		return false;
	}
	if(frm.r_name.value == "" || frm.r_name.value == ""){
		alert("받는사람 이름을 입력하세요");
		frm.r_name.focus();
		return false;
	}
	if(frm.r_zip.value == "" || frm.r_zip.value == ""){
		alert("받는사람 주소를 입력하세요");
		frm.r_zip.focus();
		return false;
	}
	if(frm.r_addr.value == "" || frm.r_addr.value == ""){
		alert("받는사람 주소를 입력하세요");
		frm.r_addr.focus();
		return false;
	}
	if(frm.r_addr2.value == "" || frm.r_addr2.value == ""){
		alert("받는사람 주소를 입력하세요");
		frm.r_addr2.focus();
		return false;
	}
	if(frm.r_tel.value == "" || frm.r_tel.value == ""){
		alert("받는사람 번호를 입력하세요");
		frm.r_tel.focus();
		return false;
	}
	var chk=true;
	for(var i=1; i<=10;i++){
		if($("#pro"+i).val() != "" && $("#pro"+i).val() != undefined){
			if($("#count"+i).val() == "" || $("#count"+i).val() == undefined || $("#count"+i).val() == 0){
				alert("수량을 입력하세요");
				$("#count"+i).focus();
				chk = false;
				break;
			}
		}
	}
	if(chk==false){
		return false;
	}
	// buy_name
	// buy_zip
	// buy_addr
	// buy_addr2
	// buy_tel
	// r_zip
	// r_addr
	// r_addr2
	// r_tel
	// pro
	// count
		frm.submit();

}

function del_order(value)
	{
		if(confirm("해당 주문을 취소하시겠습니까?"))
		{
			location.href = "product_list_delete.php?idx="+value;
		}
	}
	$(document).ready(function () {
		$("#C_ID").chosen({
    disable_search_threshold: 10,
	search_contains:true,
    no_results_text: "내역이 없습니다",
    width: "95%"
  });
		$("#C_ID").on("change", function () {

			$("#buy_name").val($("#C_ID option:selected").attr("valid.C_NAME"));
			$("#buy_zip").val($("#C_ID option:selected").attr("valid.C_ZIP"));
			$("#buy_addr").val($("#C_ID option:selected").attr("valid.C_ADDR"));
			$("#buy_addr2").val($("#C_ID option:selected").attr("valid.C_ADDR2"));
			$("#buy_tel").val($("#C_ID option:selected").attr("valid.C_HAND"));
		});
		$(".pro").on("change", function () {
			var i =$(this).attr("valid.i");
			cal(i);


			// $("#C_ID option:selected").attr("valid.C_NAME")
		});
		$(".count").on("keyup change", function () {
			var i =$(this).attr("valid.i");
			cal(i);

		});


var text_cal = function(){
	var total1=0;
	var total2=0;
	var total3=0;
	for( k=1;  k<=10; k++){
		var t_total = parseFloat(uncomma($("#total"+k).val()));
		if(t_total == "" || t_total == undefined || isNaN(t_total)){
			continue;
		}
		var t_count = parseFloat(uncomma($("#count"+k).val()));
		var t_pv_total = parseFloat(uncomma($("#pv_total"+k).val()));
		total1 = total1+t_count;
		total2 = total2+t_total;
		total3		 = total3+t_pv_total;
	}
	$("#text_total1").text(comma(total1));
	$("#text_total2").text(comma(total2));
	$("#text_total3").text(comma(total3));
}
		var cal = function(i){
			var price = $("#pro"+i+" option:selected").attr("valid.price");
			var pv = $("#pro"+i+" option:selected").attr("valid.pv");
			var code1 = $("#pro"+i+" option:selected").attr("valid.code1");
			var code2 = $("#pro"+i+" option:selected").attr("valid.code2");
			var code3 = $("#pro"+i+" option:selected").attr("valid.code3");
			var count = $("#count"+i).val();
			if(price * count > 0 && !isNaN(price*count)){
				total = price*count;
			}else{
				total=0;
			}
			if(pv * count > 0 && !isNaN(pv*count)){
				pv_total = pv*count;
			}else{
				pv_total=0;
			}
			$("#total"+i).val(comma(total))
			$("#pv_total"+i).val(comma(pv_total))
			$("#price"+i).val(price)
			$("#pv"+i).val(pv)
			$("#code1"+i).val(code1)
			$("#code2"+i).val(code2)
			$("#code3"+i).val(code3)
			text_cal();
		}
		$("#same").on("click", function () {
			$("#r_name").val($("#buy_name").val());
			$("#r_zip").val($("#buy_zip").val());
			$("#r_addr").val($("#buy_addr").val());
			$("#r_addr2").val($("#buy_addr2").val());
			$("#r_tel").val($("#buy_tel").val());
		});

	});

</script>

</form>