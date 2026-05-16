<?


// phpinfo();exit;
?>
<script type="text/javascript">
	function code_select() {

		var frm = document.pr_add;
		frm.prcode1.value = frm.code1.value;

		frm.action = "main.php?menu=6&sub_menu=3&in_menu=2";
		frm.submit();
	}

	function code_select2() {

		var frm = document.pr_add;
		frm.prcode1.value = frm.code1.value;
		frm.prcode2.value = frm.code2.value;

		frm.action = "main.php?menu=6&sub_menu=3&in_menu=2";
		frm.submit();
	}

	function code_select3() {

		var frm = document.pr_add;
		frm.prcode1.value = frm.code1.value;
		frm.prcode2.value = frm.code2.value;
		frm.prcode3.value = frm.code3.value;

		frm.action = "main.php?menu=6&sub_menu=3&in_menu=2";
		frm.submit();
	}
</script>

<style>
	.area {
		background-attachment: local;
		background-image:
			linear-gradient(to right, white 10px, transparent 10px),
			linear-gradient(to left, white 10px, transparent 10px),
			repeating-linear-gradient(white, white 30px, #ccc 30px, #ccc 31px, white 31px);
		line-height: 31px;
		padding: 8px 10px;
	}
</style>
<?
$idx = $_REQUEST["idx"];
$sql_pr = "select * from product where idx = '$idx'";
$db->get($sql_pr, $rs, $rn);

$opt1 = explode("//", $rs[0]["opt1"]);
$opt2 = explode("//", $rs[0]["opt2"]);
$opt3 = explode("//", $rs[0]["opt3"]);

if ($_POST['code1'] == "") {
	$code1 = $rs[0]['code1'];
} else {
	$code1 = $_POST['code1'];
}

if ($_POST['code2'] == "") {
	$code2 = $rs[0]['code2'];
} else {
	$code2 = $_POST['code2'];
}

if ($_POST['code3'] == "") {
	$code3 = $rs[0]['code3'];
} else {
	$code3 = $_POST['code3'];
}


if ($code1 != "") {
	$addedsql .= " and code1 like '%$code1%'";
}
if ($code2 != "") {
	$addedsql .= " and code2 like '%$code2%'";
}
if ($code3 != "") {
	$addedsql .= " and code3 like '%$code3%'";
}

$sql = "select * from $cate where 1=1 $addedsql order by c_order asc, code1 desc, idx desc";
$db->get($sql, $cates, $caten);

$img_src = $rs[0]["pr_img"];

//if ($rs[0][img1] != "") $img1 = explode("/",$rs[0][img1]);
//if ($rs[0][img2] != "") $img2 = explode("/",$rs[0][img2]);
//if ($rs[0][img3] != "") $img3 = explode("/",$rs[0][img3]);
//if ($rs[0][img4] != "") $img4 = explode("/",$rs[0][img4]);
//if ($rs[0][img5] != "") $img5 = explode("/",$rs[0][img5]);
//if ($rs[0][img6] != "") $img6 = explode("/",$rs[0][img6]);
if ($rs[0]["img1"] != "") $img1 = $rs[0]["img1"];
if ($rs[0]["img2"] != "") $img2 = $rs[0]["img2"];
if ($rs[0]["img3"] != "") $img3 = $rs[0]["img3"];
if ($rs[0]["img4"] != "") $img4 = $rs[0]["img4"];
if ($rs[0]["img5"] != "") $img5 = $rs[0]["img5"];
if ($rs[0]["img6"] != "") $img6 = $rs[0]["img6"];
if ($rs[0]["img7"] != "") $img7 = $rs[0]["img7"];
if ($rs[0]["img8"] != "") $img8 = $rs[0]["img8"];
if ($rs[0]["img9"] != "") $img9 = $rs[0]["img9"];
if ($rs[0]["img10"] != "") $img10 = $rs[0]["img10"];
if ($rs[0]["img11"] != "") $img11 = $rs[0]["img11"];
if ($rs[0]["img12"] != "") $img12 = $rs[0]["img12"];
if ($rs[0]["img13"] != "") $img13 = $rs[0]["img13"];
if ($rs[0]["img14"] != "") $img14 = $rs[0]["img14"];

?>

<form name="pr_add" action="product_change_ok.php" method="POST" enctype="multipart/form-data">
	<input type="hidden" name="idx" value="<?= $idx ?>">
	<input type="hidden" name="fullcode" value="<?= $rs[0]['code'] ?>">
	<input type="hidden" name="prcode1" value="">
	<input type="hidden" name="prcode2" value="">
	<input type="hidden" name="prcode3" value="">


	<input type="hidden" name="old_attachment" value="<?= $rs[0]["pr_img"] ?>">
	<input type="hidden" name="old_attachment1" value="<?= $rs[0]["img1"] ?>">
	<input type="hidden" name="old_attachment2" value="<?= $rs[0]["img2"] ?>">
	<input type="hidden" name="old_attachment3" value="<?= $rs[0]["img3"] ?>">
	<input type="hidden" name="old_attachment4" value="<?= $rs[0]["img4"] ?>">
	<input type="hidden" name="old_attachment5" value="<?= $rs[0]["img5"] ?>">
	<input type="hidden" name="old_attachment6" value="<?= $rs[0]["img6"] ?>">
	<input type="hidden" name="old_attachment7" value="<?= $rs[0]["img7"] ?>">
	<input type="hidden" name="old_attachment8" value="<?= $rs[0]["img8"] ?>">
	<input type="hidden" name="old_attachment9" value="<?= $rs[0]["img9"] ?>">
	<input type="hidden" name="old_attachment10" value="<?= $rs[0]["img10"] ?>">
	<input type="hidden" name="old_attachment11" value="<?= $rs[0]["img11"] ?>">
	<input type="hidden" name="old_attachment12" value="<?= $rs[0]["img12"] ?>">
	<input type="hidden" name="old_attachment13" value="<?= $rs[0]["img13"] ?>">
	<input type="hidden" name="old_attachment14" value="<?= $rs[0]["img14"] ?>">
	<!--input type="hidden" name="pr_type" value="<?= $rs[0]["pr_type"] ?>"-->

	<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
		<tr>
			<td align="center">
				<!-- 제일 위 내용-->
				<table id="ecom-products" class="table table-bordered table-striped table-vcenter">

					<tr>
						<td colspan="2"><b>제품정보 수정</b></td>
					</tr>

					<tr>
						<td class="adcon" width="15%">제품 카테고리</td>
						<td class="style6" width="85%">

							기존 등록된 상품의 제품분류 : <?= $rs[0]['categoty'] ?><br><br>

							<? $db->get("select code1,cate1,c_div from $cate where   a_key='$a_key' group by code1", $codes, $coden); ?>
							<span style="width:200px;display:inline-block;">
								<select class="phone_select select-chosen" name='code1' onchange="code_select()">
									<option value=''>선택</option>
									<?
									for ($i = 0; $i < count($codes); $i++) {
										$pro_code = $codes[$i]['code1'];
										$c_div = $codes[$i]['c_div'];
										$tt="";
										// if($c_div ==1){$tt="(소비자몰)";}
										if ($pro_code == $rs[0]['code1']) { ?>
											<option value='<?= $pro_code ?>' <? if ($code1 == $pro_code) { ?>selected<? } ?>><?= $codes[$i]['cate1'] ?><?=$tt?></option>
										<? } else { ?>
											<option value='<?= $pro_code ?>' <? if ($code1 == $pro_code) { ?>selected<? } ?>><?= $codes[$i]['cate1'] ?><?=$tt?></option>
										<? } ?>
									<? } ?>
								</select>
							</span>
							<? if ($code1 != "") { ?>
								<? $db->get("select code2,cate2 from $cate where code1='$code1' group by code2", $codes2, $coden2); ?>
								<span style="width:200px;display:inline-block;">
									<select class="phone_select select-chosen" name='code2' onchange="code_select2()">
										<option value=''>선택</option>
										<?
										for ($i = 0; $i < count($codes2); $i++) {
											$pro_code2 = $codes2[$i]['code2']; ?>
											<option value='<?= $pro_code2 ?>' <? if ($code2 == $pro_code2) { ?>selected<? } ?>><?= $codes2[$i]['cate2'] ?></option>
										<? } ?>
									</select>
								</span>
							<? }

							if ($code1 != "" && $code2 != "") { ?>
								<? $db->get("select code3,cate3 from $cate where code1='$code1' and code2='$code2' group by code3", $codes3, $coden3); ?>
								<span style="width:200px;display:inline-block;">
									<select class="phone_select select-chosen" name='code3' onchange="code_select3()">
										<option value=''>선택</option>
										<?
										for ($i = 0; $i < count($codes3); $i++) {
											$pro_code3 = $codes3[$i]['code3']; ?>
											<option value='<?= $pro_code3 ?>' <? if ($code3 == $pro_code3) { ?>selected<? } ?>><?= $codes3[$i]['cate3'] ?></option>
										<? } ?>
									</select>
								</span>
							<? } ?>
						</td>
					</tr>

					<tr>
						<td class="adcon">제조사</td>
						<td class="style6"><input type="text" name="company" size="50" value="<?= $rs[0]["company"] ?>"></td>
					</tr>
					<!-- <tr><td  class="adcon">등록자 ID</td>
	<td class="style6"><?= $rs[0]["c_userid"] ?></td></tr> -->
					<tr>
						<td class="adcon">제품상태</td>
						<td class="style6">

							<select class="phone_select" name='div'>
								<option value='0' <? if ($rs[0]["div"] == "0") { ?>selected<? } ?>>미등록</option>
								<option value='1' <? if ($rs[0]["div"] == "1") { ?>selected<? } ?>>등록</option>
							</select>
						</td>
					</tr>
					<tr>
						<td class="adcon">제품태그</td>
						<td class="style6">
							<!-- <input type="checkbox" value="1" name="tag1" <?= $rs[0]['tag1'] == "1" ? " checked " : "" ?>>베스트&nbsp;&nbsp; -->
							<input type="checkbox" value="1" name="tag2" <?= $rs[0]['tag2'] == "1" ? " checked " : "" ?>>신제품&nbsp;&nbsp;
							<input type="checkbox" value="1" name="tag3" <?= $rs[0]['tag3'] == "1" ? " checked " : "" ?>>추천&nbsp;&nbsp;
						</td>
					</tr>
					<!-- <tr>
						<td class="adcon">대량주문상품</td>
						<td class="style6">

							<input type="checkbox" value="1" name="lot" <?= $rs[0]['lot'] == "1" ? " checked " : "" ?>>대랑주문상품 등록
						</td>
					</tr> -->

					<tr>
						<td class="adcon">제품명</td>
						<td class="style6"><input type="text" name="pr_name" size="50" value="<?= $rs[0]["pname"] ?>"></td>
					</tr>

					<tr>
						<td class="adcon">판매원가</td>
						<td class="style6"><input type="text" name="pr_amount" size="50" value="<?= $rs[0]['price'] ?>"></td>
					</tr>
					<tr>
						<td class="adcon">BP 금액</td>
						<td class="style6"><input type="text" name="pv" size="50" value="<?= $rs[0]['pv'] ?>"></td>
					</tr>
					<!-- <tr>
							<td class="adcon">PV 10% 금액</td>
							<td class="style6"><input type="text" name="pv10" size="50" value="<?= $rs[0]['pv10'] ?>"></td>
						</tr>
						<tr>
							<td class="adcon">PV 20% 금액</td>
							<td class="style6"><input type="text" name="pv20" size="50" value="<?= $rs[0]['pv20'] ?>"></td>
						</tr>
						<tr>
							<td class="adcon">PV 30% 금액</td>
							<td class="style6"><input type="text" name="pv30" size="50" value="<?= $rs[0]['pv30'] ?>"></td>
						</tr>
					<tr> -->
					<tr>
						<td class="adcon">실제판매금액</td>
						<td class="style6"><input type="text" name="prices" size="50" value="<?= $rs[0]['prices'] ?>"></td>
					</tr>
					<tr>
						<td class="adcon">재고</td>
						<td class="style6"><input type="text" name="jaego" size="50" value="<?= $rs[0]['jaego'] ?>"></td>
					</tr>
					<input type="hidden" name="real_set" id="real_set">
		<input type="hidden" name="real_count" id="real_count">
					<tr>
						<td class="adcon">해당 직급부터 확인가능</td>
						<td class="style6">
							<select name="jikview" id="jikview">
								<option <?=$rs[0]["jikview"] == "0" ? " selected " : " " ?> value="0">전체</option>
								<option <?=$rs[0]["jikview"] == "1" ? " selected " : " " ?> value="1">브론즈</option>
								<option <?=$rs[0]["jikview"] == "2" ? " selected " : " " ?> value="2">실버</option>
								<option <?=$rs[0]["jikview"] == "3" ? " selected " : " " ?> value="3">골드</option>
								<option <?=$rs[0]["jikview"] == "4" ? " selected " : " " ?> value="4">SM</option>
							</select>
						</td>
					</tr>
					<tr>
						<td class="adcon">세트상품</td>
						<td class="style6">

							<label><input type="checkbox" value="1" name="c_set" id="c_set" <?= $rs[0]['c_set'] == "1" ? " checked " : "" ?>>세트상품 등록</label>
						</td>
					</tr>
					<tr>
						<td class="adcon">세트 묶음 상품등록</td>
						<td class="style6" id="settd" style="<?if($rs[0]['set_product'] == "" ){?>display:none;<?}?>">
						<?
$sql = "select * from product  order by code desc";

$db->get($sql,$pros,$pron);

$set_product = explode("^&^",$rs[0]["set_product"]);
// print_r($set_product);
?>


	<select  multiple name="set_product" id="set_product" class="pro select-chosen" style="display: inline-block;width:30%;">

	<? foreach ($pros as $key => $value) {
		if ($value["prices"] > 0 && $value["prices"] < $value["price"]) {
			$price=$value["prices"];
		}else{
			$price=$value["price"];
		}
		$sel="";
		foreach ($set_product as $k => $v) {
			$vv=explode("//",$v);

			if($value['code'] == $vv[0]){
				$sel="selected";
				break;
			}else{
				$sel="";
			}
		}
		?>
		<option <?=$sel?>  value="<?=$value['code']?>" valid.pr_img=<?=$value['pr_img']?> valid.price="<?=$price?>"><?=$value['pname']?>(<?=number_format($price)?>)</option>
	<?}?>
					</td>
					</tr>


					<!--tr><td  class="adcon">할인가</td> <td class="style6"><input type="text" name="pr_point" size="50" value="<?= $rs[0]['prices'] ?>"></td></tr-->

					<!-- <tr><td  class="adcon">코인 최대 가능 금액</td> <td class="style6"><input type="text" name="pv_point" size="50" value="<?= $rs[0]['pv'] ?>"></td></tr> -->


					<tr>
						<td class="adcon">제품정보</td>
						<td class="style6"><input type="text" name="inform" size="50" value="<?= $rs[0]['info'] ?>"></td>
					</tr>
					<tr>
						<td class="adcon">yotube주소</td>
						<td class="style6"><input type="text" name="video" size="50" value="<?= $rs[0]['video'] ?>">
						<br>ex)https://youtu.be/<span style="color:#ff0000;font-weight: bold;">UAtDdcrhk9A</span> , https://www.youtube.com/watch?v=<span style="color:#ff0000;font-weight: bold;">UAtDdcrhk9A</span> <b>※ 빨간색 부분만 입력해주세요</b>
					</td>
					</tr>
					<tr>
						<td class="adcon">제품태그<br>( <strong style="font-size:20px;">,</strong>로 구분해주세요 ex:일소현상,가뭄예방,~~~,@@@)</td>
						<td class="style6"><input type="text" name="c_tag" size="50" value="<?= $rs[0]['c_tag'] ?>"></td>
					</tr>
					<tr>
						<td class="adcon">옵션</td>
						<td class="style6">
							<div style="width:30%;display: inline-block;">
								<input type="text" name="optTitle1" id="" value="<?= $opt1[0] ?>">옵션타이틀<br><br>
								<textarea class="area" name="optName1" id="" cols="30" rows="10"><?= ($opt1[1]) ?></textarea><br>옵션명<br>
								<textarea class="area" name="optPrice1" id="" cols="30" rows="10"><?= ($opt1[2]) ?></textarea><br>옵션가격
							</div>
							<div style="width:30%;display: inline-block;">
								<input type="text" name="optTitle2" id="" value="<?= $opt2[0] ?>">옵션타이틀<br><br>
								<textarea class="area" name="optName2" id="" cols="30" rows="10"><?= ($opt2[1]) ?></textarea><br>옵션명<br>
								<textarea class="area" name="optPrice2" id="" cols="30" rows="10"><?= ($opt2[2]) ?></textarea><br>옵션가격
							</div>
							<div style="width:30%;display: inline-block;">
								<input type="text" name="optTitle3" id="" value="<?= $opt3[0] ?>">옵션타이틀<br><br>
								<textarea class="area" name="optName3" id="" cols="30" rows="10"><?= ($opt3[1]) ?></textarea><br>옵션명<br>
								<textarea class="area" name="optPrice3" id="" cols="30" rows="10"><?= ($opt3[2]) ?></textarea><br>옵션가격
							</div>
						</td>
					</tr>
					<tr>
						<td class="adcon">제품내용</td>
						<td class="style6"> <textarea id="content" name="pr_content" style="width:98%;height:150px"><?= $rs[0]["cont"] ?></textarea>

							<script type="text/javascript">
								var editor = CKEDITOR.replace('content', {
									enterMode: 2
								});

								CKFinder.setupCKEditor(editor, '/ckfinder/')
							</script>
						</td>
					</tr>

					<!--
    <tr><td class="adcon">목록이미지</td>
	<td class="style6"><input name="attachment" type="file" id="attachment" style="width:212px;" value="" size="25" class="input, texte"/-->
					<!--input type="button" value="삭제" width="120" onclick="del_pr_mypage(0)"-->
					<!--br> 컨텐츠 목록에 들어갈 이미지 입니다. 크기는 width:168px height:173px 사이즈 300KB 미만 <img src="<?= "." . $img_src ?>" width="168px" height="173px"></tr>

    <tr>
      <td class="adcon">상세이미지</td>
      <td class="style6"><input name="attachment1" type="file" id="attachment1" style="width:212px;" value="" size="25" class="input, texte"/-->
					<!--input type="button" value="삭제" width="120" onclick="del_pr_mypage(1)"-->
					<!--br> 컨텐츠 상세 설명입니다. width : 300px 파일 이름 : <?= $img1[2] ?></tr>

    <tr><td class="adcon">컨텐츠</td> <td class="style6"><input name="attachment2" type="file" id="attachment2" style="width:212px;" value="" size="25" class="input, texte"/-->
					<!--input type="button" value="삭제" width="120" onclick="del_pr_mypage(2)"-->
					<!--br> 컨텐츠 상세 설명입니다. width : 300px 파일 이름 : <?= $img2[2] ?></tr>

	<tr><td class="adcon">컨텐츠</td> <td class="style6"><input name="attachment3" type="file" id="attachment3" style="width:212px;" value="" size="25" class="input, texte"/-->
					<!--input type="button" value="삭제" width="120" onclick="del_pr_mypage(2)"-->
					<!--br> 컨텐츠 상세 설명입니다. width : 300px 파일 이름 : <?= $img3[2] ?></tr>

	<tr><td class="adcon">컨텐츠</td> <td class="style6"><input name="attachment4" type="file" id="attachment4" style="width:212px;" value="" size="25" class="input, texte"/-->
					<!--input type="button" value="삭제" width="120" onclick="del_pr_mypage(2)"-->
					<!--br> 컨텐츠 상세 설명입니다. width : 300px 파일 이름 : <?= $img4[2] ?></tr>

	<tr><td class="adcon">컨텐츠</td> <td class="style6"><input name="attachment5" type="file" id="attachment5" style="width:212px;" value="" size="25" class="input, texte"/-->
					<!--input type="button" value="삭제" width="120" onclick="del_pr_mypage(2)"-->
					<!--br> 컨텐츠 상세 설명입니다. width : 300px 파일 이름 : <?= $img5[2] ?></tr>

	<tr><td class="adcon">컨텐츠</td> <td class="style6"><input name="attachment6" type="file" id="attachment6" style="width:212px;" value="" size="25" class="input, texte"/-->
					<!--input type="button" value="삭제" width="120" onclick="del_pr_mypage(2)"-->
					<!--br> 컨텐츠 상세 설명입니다. width : 300px 파일 이름 : <?= $img6[2] ?></tr>
-->


					<tr>
						<td class="adcon">목록이미지</td>
						<td class="style6">
							<input name="attachment" type="file" id="attachment" value="<?= $img_src ?>" size="100">
							<?if($rs[0]["pr_img"] != ""){?>
								<label><input type="checkbox" value="1" name="del_attachment">삭제</label>(*체크 후 수정시 등록된 이미지가 삭제됩니다)
								<br>
								<img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["pr_img"] ?>" width="70" height="50" style="cursor:pointer;" onclick=window.open('<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["pr_img"] ?>')>
								<?}?>
								컨텐츠 목록에 들어갈 이미지 입니다.
						</td>
					</tr>
					<tr>
						<td class="adcon">제품이미지1</td>
						<td class="style6">
							<input name="attachment2" type="file" id="attachment2" value="<?= $img2 ?>" size="100">
							<?if($rs[0]["img2"] != ""){?>
								<label><input type="checkbox" value="1" name="del_attachment2">삭제</label>(*체크 후 수정시 등록된 이미지가 삭제됩니다)
								<br>
								<img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img2"] ?>" width="70" height="50"style="cursor:pointer;" onclick=window.open('<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img2"] ?>')>
								<?}?>
							추가 이미지입니다.
						</td>
					</tr>

					<tr>
						<td class="adcon">제품이미지2</td>
						<td class="style6">
							<input name="attachment3" type="file" id="attachment3" value="<?= $img3 ?>" size="100">
							<?if($rs[0]["img3"] != ""){?>
								<label><input type="checkbox" value="1" name="del_attachment3">삭제</label>(*체크 후 수정시 등록된 이미지가 삭제됩니다)
								<br>
								<img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img3"] ?>" width="70" height="50"style="cursor:pointer;" onclick=window.open('<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img3"] ?>')>
								<?}?>
							추가 이미지입니다.
						</td>
					</tr>

					<tr>
						<td class="adcon">제품이미지3</td>
						<td class="style6">
							<input name="attachment4" type="file" id="attachment4" value="<?= $img4 ?>" size="100">
							<?if($rs[0]["img4"] != ""){?>
								<label><input type="checkbox" value="1" name="del_attachment4">삭제</label>(*체크 후 수정시 등록된 이미지가 삭제됩니다)
								<br>
								<img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img4"] ?>" width="70" height="50"style="cursor:pointer;" onclick=window.open('<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img4"] ?>')>
								<?}?>
							추가 이미지입니다.
						</td>
					</tr>
					<tr>
						<td class="adcon">상세이미지</td>
						<td class="style6">
							<input name="attachment1" type="file" id="attachment1" value="<?= $img1 ?>" size="100">
							<?if($rs[0]["img1"] != ""){?>
								<label><input type="checkbox" value="1" name="del_attachment1">삭제</label>(*체크 후 수정시 등록된 이미지가 삭제됩니다)
								<br>
								<img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img1"] ?>" width="70" height="50"style="cursor:pointer;" onclick=window.open('<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img1"] ?>')>
								<?}?>
							컨텐츠 상세 설명입니다.
						</td>
					</tr>



					<tr>
						<td class="adcon">상세이미지2</td>
						<td class="style6">
							<input name="attachment5" type="file" id="attachment5" value="<?= $img5 ?>" size="100">
							<?if($rs[0]["img5"] != ""){?>
								<label><input type="checkbox" value="1" name="del_attachment5">삭제</label>(*체크 후 수정시 등록된 이미지가 삭제됩니다)
								<br>
								<img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img5"] ?>" width="70" height="50"style="cursor:pointer;" onclick=window.open('<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img5"] ?>')>
								<?}?>
							추가 이미지입니다.
						</td>
					</tr>

					<tr>
						<td class="adcon">상세이미지3</td>
						<td class="style6">
							<input name="attachment6" type="file" id="attachment6" value="<?= $img6 ?>" size="100">
							<?if($rs[0]["img6"] != ""){?>
								<label><input type="checkbox" value="1" name="del_attachment6">삭제</label>(*체크 후 수정시 등록된 이미지가 삭제됩니다)
								<br>
								<img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img6"] ?>" width="70" height="50"style="cursor:pointer;" onclick=window.open('<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img6"] ?>')>
								<?}?>
							추가 이미지입니다.
						</td>
					</tr>

					<tr>
						<td class="adcon">상세이미지4</td>
						<td class="style6">
							<input name="attachment8" type="file" id="attachment8" value="<?= $img8 ?>" size="100">
							<?if($rs[0]["img8"] != ""){?>
								<label><input type="checkbox" value="1" name="del_attachment8">삭제</label>(*체크 후 수정시 등록된 이미지가 삭제됩니다)
								<br>
								<img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img8"] ?>" width="70" height="50"style="cursor:pointer;" onclick=window.open('<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img8"] ?>')>
								<?}?>
							추가 이미지입니다.
						</td>
					</tr>
					<tr>
						<td class="adcon">상세이미지5</td>
						<td class="style6">
							<input name="attachment9" type="file" id="attachment9" value="<?= $img9 ?>" size="100">
							<?if($rs[0]["img9"] != ""){?>
								<label><input type="checkbox" value="1" name="del_attachment9">삭제</label>(*체크 후 수정시 등록된 이미지가 삭제됩니다)
								<br>
								<img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img9"] ?>" width="70" height="50"style="cursor:pointer;" onclick=window.open('<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img9"] ?>')>
								<?}?>
							추가 이미지입니다.
						</td>
					</tr>
					<tr>
						<td class="adcon">상세이미지6</td>
						<td class="style6">
							<input name="attachment10" type="file" id="attachment10" value="<?= $img10 ?>" size="100">
							<?if($rs[0]["img10"] != ""){?>
								<label><input type="checkbox" value="1" name="del_attachment10">삭제</label>(*체크 후 수정시 등록된 이미지가 삭제됩니다)
								<br>
								<img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img10"] ?>" width="70" height="50"style="cursor:pointer;" onclick=window.open('<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img10"] ?>')>
								<?}?>
							추가 이미지입니다.
						</td>
					</tr>
					<tr>
						<td class="adcon">상세이미지7</td>
						<td class="style6">
							<input name="attachment11" type="file" id="attachment11" value="<?= $img11 ?>" size="110">
							<?if($rs[0]["img11"] != ""){?>
								<label><input type="checkbox" value="1" name="del_attachment11">삭제</label>(*체크 후 수정시 등록된 이미지가 삭제됩니다)
								<br>
								<img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img11"] ?>" width="70" height="50"style="cursor:pointer;" onclick=window.open('<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img11"] ?>')>
								<?}?>
							추가 이미지입니다.
						</td>
					</tr>
					<tr>
						<td class="adcon">상세이미지8</td>
						<td class="style6">
							<input name="attachment12" type="file" id="attachment12" value="<?= $img12 ?>" size="120">
							<?if($rs[0]["img12"] != ""){?>
								<label><input type="checkbox" value="1" name="del_attachment12">삭제</label>(*체크 후 수정시 등록된 이미지가 삭제됩니다)
								<br>
								<img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img12"] ?>" width="70" height="50"style="cursor:pointer;" onclick=window.open('<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img12"] ?>')>
								<?}?>
							추가 이미지입니다.
						</td>
					</tr>
					<tr>
						<td class="adcon">상세이미지9</td>
						<td class="style6">
							<input name="attachment13" type="file" id="attachment13" value="<?= $img13 ?>" size="130">
							<?if($rs[0]["img13"] != ""){?>
								<label><input type="checkbox" value="1" name="del_attachment13">삭제</label>(*체크 후 수정시 등록된 이미지가 삭제됩니다)
								<br>
								<img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img13"] ?>" width="70" height="50"style="cursor:pointer;" onclick=window.open('<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img13"] ?>')>
								<?}?>
							추가 이미지입니다.
						</td>
					</tr>
					<tr>
						<td class="adcon">상세이미지10</td>
						<td class="style6">
							<input name="attachment14" type="file" id="attachment14" value="<?= $img14 ?>" size="140">
							<?if($rs[0]["img14"] != ""){?>
								<label><input type="checkbox" value="1" name="del_attachment14">삭제</label>(*체크 후 수정시 등록된 이미지가 삭제됩니다)
								<br>
								<img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img14"] ?>" width="70" height="50"style="cursor:pointer;" onclick=window.open('<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img14"] ?>')>
								<?}?>
							추가 이미지입니다.
						</td>
					</tr>

					<tr>
						<td class="adcon">정보고시</td>
						<td class="style6">
							<input name="attachment7" type="file" id="attachment7" value="<?= $img7 ?>" size="100">
							<?if($rs[0]["img7"] != ""){?>
								<label><input type="checkbox" value="1" name="del_attachment7">삭제</label>(*체크 후 수정시 등록된 이미지가 삭제됩니다)
								<br>
								<img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img7"] ?>" width="70" height="50"style="cursor:pointer;" onclick=window.open('<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $rs[0]["img7"] ?>')>
								<?}?>
							추가 이미지입니다.
						</td>
					</tr>
					<!-- <tr><td class="adcon">제품상태</td>
	<td class="style6">
		<select name="div" id="div">
			<option <?= $rs[0]["div"] == 0 ? "selected" : "" ?> value="0">미등록</option>
			<option <?= $rs[0]["div"] == 1 ? "selected" : "" ?> value="1">등록</option>
		</select>
	</td></tr> -->
					<tr>
						<td class="adcon">일시품절</td>
						<td class="style6">
							<select name="sold_out" id="sold_out">
								<option <?= $rs[0]["sold_out"] == 0 ? " selected " : "" ?> value="0">정상</option>
								<option <?= $rs[0]["sold_out"] == 1 ? " selected " : "" ?> value="1">일시품절</option>
							</select>
						</td>
					</tr>

					<tr>
						<td colspan="2" align="center"> <br><input type="button" style="height:25px; width:200px; color:#FFFFFF; background-color:#6699CC;cursor:pointer; font-weight:bold" onclick="saveok();" value="제품수정" border="1"></td>
					</tr>
				</table>
				<!-- 탑끝-->

			</td>
		</tr>
	</table><br>
	</td>
	</tr>
	</table>
	<script language="javascript">
		$(document).ready(function () {
			var set_product = <?=json_encode(explode("^&^",$rs[0]['set_product']))?>;

			if(set_product.length >0){
				$(".search-choice").each(function (index, element) {
					var set=set_product[index].split("//");
					// console.log(set);
						if($(this).find("span > input").length ==0){
							$(this).find("span").append("<input class='count' valid.code='"+set[0]+"'  id='count"+set[0]+"' value='"+set[1]+"' type='text' name='count[]' style='color:#000;height:30px;'>");
						}
					});
				}
			$("#c_set").on("click", function () {

				if($("#c_set").is(":checked") == true){
					$("#settd").show();
					// // alert("1");
					// $("#set_product").removeAttr("disabled");
					// $("#set_product").trigger("chosen:updated");
					// $(".search-choice").each(function (index, element) {
					// 	if($(this).find("span > input").length ==0){
					// 		$(this).find("span").append("<input class='count' id='count"+$(this).val()+"' type='text' name='count[]' style='color:#000;height:30px;'>");
					// 	}
					// });

				}else{
					$("#settd").hide();
					// $("#set_product").prop("disabled",true);
					// $("#set_product").trigger("chosen:updated");

					// $(".search-choice").each(function (index, element) {
					// 	if($(this).find("span > input").length ==0){
					// 		$(this).find("span").append("<input class='count' id='count"+$(this).val()+"' type='text' name='count[]' style='color:#000;height:30px;'>");
					// 	}
					// });
				}

			});
			var selected;
			$(".pro").on("change", function () {
				var val = $("#set_product").chosen().val();;
				// console.log(val);
				$.each(val	, function (i, v) {
					 if($("#count"+v).length == 0){
						val = v;
						return false;
					 }
				});
				// alert(val);

				if($("#count"+val).length == 0){
					$(".search-choice:last").attr("valid.code",val);
					$(".search-choice:last > span").append("<input class='count' valid.code='"+val+"' id='count"+val+"' type='text' name='count[]' style='color:#000;height:30px;'>");
				}
			});
			$(".count").on("click", function (event) {
				event.stopPropagation();

			});
		});
		function saveok()

		{
			var frm = document.pr_add;
			var preview = "<?= $rs[0]['pr_img'] ?>";
			var real_set = $("#set_product").chosen().val();
			var real_count="";
			var cc=0;
			$.each(real_set, function (index, vvv) {
				 var v = $("#count"+vvv).val();

				 if(v == undefined || v == "" || v == 0){
					// return false;
				 }else{
					if(cc == 0){
						real_count=real_count+vvv+"//"+v;
					}else{

						real_count=real_count+"^&^"+vvv+"//"+v;
					}
					cc++;
				 }
			});
			// var real_count="";
			// var cc=0;
			// $(".count").each(function (index, element) {
			// 	var v = $(this).val();
			// 	var vvv = $(this).attr("valid.code");

			// 	 if(v == undefined || v == "" || v == 0){
			// 		// return false;
			// 	 }else{
			// 		if(cc == 0){
			// 			real_count=real_count+vvv+"//"+v;
			// 		}else{

			// 			real_count=real_count+"^&^"+vvv+"//"+v;
			// 		}
			// 		cc++;
			// 	}

			// });
			$("#real_set").val(real_set);
			$("#real_count").val(real_count);
			// return false;

			// var chk=true;
			// $(".count").each(function (index, element) {
			// 	if($(this).val() == "" || $(this).val() == undefined){
			// 		alert("수량을 입력해주세요");
			// 		$(this).focus();
			// 		chk=false;
			// 		return false;
			// 	}
			// 	if(index == 0){
			// 		real_count=real_count+$(this).val();
			// 	}else{
			// 		real_count=real_count+","+$(this).val();
			// 	}


			// });
			// if(chk == false){
			// 	return false;
			// }
			// $("#real_set").val(real_set);
			// $("#real_count").val(real_count);
			// return false;
			if (frm.code1.value == "") {
				alert('분류번호를 입력하세요.');
				frm.code1.focus();
			}
			// else if (frm.code2.value == "")
			// {
			// 	alert('분류번호를 입력하세요.');
			// 	frm.code2.focus();
			// }
			// else if (frm.code3.value == "")
			// {
			// 	alert('분류번호를 입력하세요.');
			// 	frm.code3.focus();
			// }
			/*
			else if (frm.company.value == "")
			{
				alert('제품회사를 입력하세요.');
				frm.company.focus();
			}
			*/
			else if (frm.pr_name.value == "") {
				alert('제품이름을 입력하세요.');
				frm.pr_name.focus();
			} else if (frm.pr_amount.value == "") {
				alert('단가를 입력하세요.');
				frm.pr_amount.focus();
			}
			else if (frm.pv.value == "")
			{
				alert('PV 금액을 입력하세요.');
				frm.pv.focus();
			}
			/*
			else if (frm.inform.value == "")
			{
				alert('제품정보를 입력하세요.');
				frm.inform.focus();
			}
			else if (frm.pr_content.value == "")
			{
				alert('제품내용을 입력하세요.');
				frm.pr_content.focus();
			}
			*/
			// else if (frm.attachment.value == "" && preview =="")
			// {
			// 	alert('목록이미지를 업로드 해주세요.');
			// 	frm.attachment.focus();
			// }
			else {
				frm.submit();
			}
		}
		/*
		function select_type()
		{
			var frm = document.pr_add;
			if (frm.pr_type.value == "" || frm.pr_type.value == 0)  frm.pr_type.value = 1;
			else frm.pr_type.value = 0;
		}

		function del_pr_mypage(type){
			var frm = document.pr_add;

			location.href="delete_pr_mypage.php?idx="+frm.idx.value+"&type="+type;
		}*/
	</script>

</form>