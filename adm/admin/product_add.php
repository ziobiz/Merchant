<script type="text/javascript">
	function code_select() {

		var frm = document.pr_add;
		frm.prcode1.value = frm.code1.value;

		frm.action = "main.php?menu=6&sub_menu=3&in_menu=1";
		frm.submit();
	}

	function code_select2() {

		var frm = document.pr_add;
		frm.prcode1.value = frm.code1.value;
		frm.prcode2.value = frm.code2.value;

		frm.action = "main.php?menu=6&sub_menu=3&in_menu=1";
		frm.submit();
	}

	function code_select3() {

		var frm = document.pr_add;
		frm.prcode1.value = frm.code1.value;
		frm.prcode2.value = frm.code2.value;
		frm.prcode3.value = frm.code3.value;

		frm.action = "main.php?menu=6&sub_menu=3&in_menu=1";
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
$code1 = $_POST['code1'];
$code2 = $_POST['code2'];
$code3 = $_POST['code3'];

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

?>
<div class="block full">
	<form name="pr_add" action="product_add_ok.php" method="post" enctype="multipart/form-data">
		<input type="hidden" name="pr_type" value="">
		<input type="hidden" name="prcode1" value="">
		<input type="hidden" name="prcode2" value="">
		<input type="hidden" name="prcode3" value="">
		<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
			<tr>
				<td align="center">
					<!-- 제일 위 내용-->
					<table id="ecom-products" class="table table-bordered table-striped table-vcenter">

						<tr>
							<td colspan="2"><b>제품 등록</b></td>
						</tr>

						<tr>
							<td class="adcon" width="15%">제품 카테고리</td>
							<td class="style6" width="85%">
								<?
								if($_SESSION['level'] == 9){
									$db->get("select code1,cate1,c_div from $cate where   c_div='1' group by code1", $codes, $coden);
								}else{
									$db->get("select code1,cate1,c_div from $cate where   c_div='0' group by code1", $codes, $coden);
								}

								?>
								<span style="width:200px;display:inline-block;">
									<select class="phone_select select-chosen" name='code1' onchange="code_select()">
										<option value=''>선택</option>
										<?
										for ($i = 0; $i < count($codes); $i++) {
											$pro_code = $codes[$i]['code1'];
											// $c_div = $codes[$i]['c_div'];
											$tt="";
											// if($c_div ==1){$tt="(소비자몰)";}
											?>
											<option value='<?= $pro_code ?>' <? if ($code1 == $pro_code) { ?>selected<? } ?>><?= $codes[$i]['cate1'] ?><?=$tt?></option>
										<? } ?>
									</select>
								</span>
								<!--/td></tr-->

								<? if ($code1 != "") { ?>
									<!--tr><td  class="adcon">제품 구분번호(중)</td>
	<td class="style6"-->
									<? $db->get("select code2,cate2 from $cate where  code1='$code1'   group by code2", $codes2, $coden2); ?>
									<span style="width:200px;display:inline-block;">
										<select class="phone_select select-chosen" name='code2' onchange="code_select2()">
											<option value=''>선택</option>
											<?
											for ($i = 0; $i < count($codes2); $i++) {
												$pro_code2 = $codes2[$i]['code2'];
												$cate2 = $codes2[$i]['cate2'];
												if ($cate2 != "") {
													$cate2 = $cate2;
												} else {
													$cate2 = "분류없음";
												}

											?>
												<option value='<?= $pro_code2 ?>' <? if ($code2 == $pro_code2) { ?>selected<? } ?>><?= $cate2 ?></option>
											<? } ?>
										</select>
									</span>
									<!--/td></tr-->
								<? }

								if ($code1 != "" && $code2 != "") { ?>
									<!--tr><td  class="adcon">제품 구분번호(소)</td>
	<td class="style6"-->
									<? $db->get("select code3,cate3 from $cate where code1='$code1' and code2='$code2'   group by code3", $codes3, $coden3); ?>
									<span style="width:200px;display:inline-block;">
										<select class="phone_select select-chosen" name='code3' onchange="code_select3()">
											<option value=''>선택</option>
											<?
											for ($i = 0; $i < count($codes3); $i++) {
												$pro_code3 = $codes3[$i]['code3'];
												$cate3 = $codes3[$i]['cate3'];
												if ($cate3 != "") {
													$cate3 = $cate3;
												} else {
													$cate3 = "분류없음";
												}
											?>
												<option value='<?= $pro_code3 ?>' <? if ($code3 == $pro_code3) { ?>selected<? } ?>><?= $cate3 ?></option>
											<? } ?>
										</select>
									</span>
									<!--/td></tr-->
								<? }

								if ($code1 != "" && $code2 != "" && $code3 != "") { ?>
									<!--tr><td  class="adcon">카테고리</td>
	<td class="style6"-->
									<!--select class="phone_select" name='pr_cate'>
		<option value=''>선택</option>
		<?
									for ($i = 0; $i < count($cates); $i++) {
										$cate_name[$i] = $cates[$i]['cate1'] . "--" . $cates[$i]['cate2'] . "--" . $cates[$i]['cate3']; ?>
				<option value='<?= $cate_name[$i] ?>'><?= $cate_name[$i] ?></option>
		<? } ?>
	</select-->
								<? } ?>
							</td>
						</tr>

						<tr>
							<td class="adcon">제품회사</td>
							<td class="style6"><input type="text" name="company" size="50" placeholder="제조사를 입력하세요."></td>
						</tr>

						<tr>
							<td class="adcon">제품이름</td>
							<td class="style6"><input type="text" name="pr_name" size="50" placeholder="제품이름을 입력하세요."></td>
						</tr>

						<tr>
							<td class="adcon">판매원가</td>
							<td class="style6"><input type="text" name="amount" size="50"></td>
						</tr>
						<tr>
							<td class="adcon">PV 금액</td>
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
						</tr> -->
						<tr>
							<td class="adcon">실제판매금액</td>
							<td class="style6"><input type="text" name="prices" size="50"></td>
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
						<!-- <tr>
							<td class="adcon">쇼핑포인트 적립금액</td>
							<td class="style6"><input type="text" name="pv" size="50"></td>
						</tr> -->


						<!--tr ><td  class="adcon">할인가</td>
	<td class="style6"><input type="text" name="point" size="50" ></td></tr-->

						<!-- <tr ><td  class="adcon">포인트 최대 사용가능 금액</td>
	<td class="style6"><input type="text" name="point_pv" size="50" ></td></tr> -->

						<tr>
							<td class="adcon">제품정보</td>
							<td class="style6"><input type="text" name="inform" size="50"></td>
						</tr>
						<tr>
							<td class="adcon">yotube주소</td>
							<td class="style6"><input type="text" name="video" size="50">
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
								<div style="width:20%;display: inline-block;background-color: #c6c676;">
									<input type="text" name="" id="" readonly value="옵션명 예시">옵션타이틀<br><br>
									<textarea style="background-color:wheat" readonly class="area" name="" id="" cols="30" rows="10">옵션명1
옵션명2
옵션명3</textarea><br>옵션명<br>
									<textarea style="background-color:wheat" readonly class="area" name="" id="" cols="30" rows="10">옵션명1에 대한 가격
옵션명2에 대한 가격
옵션명3에 대한 가격
0으로 적을시 가격추가없음
</textarea><br>옵션가격
								</div>

								<div style="width:20%;display: inline-block;">
									<input type="text" name="optTitle1" id="">옵션타이틀<br><br>
									<textarea class="area" name="optName1" id="" cols="30" rows="10"></textarea><br>옵션명<br>
									<textarea class="area" name="optPrice1" id="" cols="30" rows="10"></textarea><br>옵션가격
								</div>
								<div style="width:20%;display: inline-block;">
									<input type="text" name="optTitle2" id="">옵션타이틀<br><br>
									<textarea class="area" name="optName2" id="" cols="30" rows="10"></textarea><br>옵션명<br>
									<textarea class="area" name="optPrice2" id="" cols="30" rows="10"></textarea><br>옵션가격
								</div>
								<div style="width:20%;display: inline-block;">
									<input type="text" name="optTitle3" id="">옵션타이틀<br><br>
									<textarea class="area" name="optName3" id="" cols="30" rows="10"></textarea><br>옵션명<br>
									<textarea class="area" name="optPrice3" id="" cols="30" rows="10"></textarea><br>옵션가격
								</div>
							</td>
						</tr>
						<tr>
							<td class="adcon">제품내용</td>
							<td class="style6">
								<textarea id="content" name="pr_content" style="width:98%;height:150px" placeholder="제품내용을 입력하세요."></textarea>

								<!-- 얘도 적용 안되고 있었음 -->

							</td>
						</tr>

						<!--tr><td class="adcon">목록이미지 </td>
	<td class="style6">
	<input name="attachment" type="file" id="attachment" style="width:400px;" value="" size="25" class="input, texte"/><br> 컨텐츠 목록에 들어갈 이미지 입니다. 크기는 width:168px / height:173px / 300KB 미만 </tr>

    <tr><td class="adcon">상세이미지</td>
	<td class="style6"><input name="attachment1" type="file" id="attachment1" style="width:400px;" value="" size="25" class="input, texte"/><br> 컨텐츠 상세 이미지입니다. width : 600px</tr>

    <tr><td class="adcon">컨텐츠1</td>
	<td class="style6"><input name="attachment2" type="file" id="attachment2" style="width:400px;" value="" size="25" class="input, texte"/><br> 올리실 컨텐츠를 선택하세요</tr>

	<tr><td class="adcon">컨텐츠2</td>
	<td class="style6"><input name="attachment3" type="file" id="attachment3" style="width:400px;" value="" size="25" class="input, texte"/><br> 올리실 컨텐츠를 선택하세요</tr>

	<tr><td class="adcon">컨텐츠3</td>
	<td class="style6"><input name="attachment4" type="file" id="attachment4" style="width:400px;" value="" size="25" class="input, texte"/><br> 올리실 컨텐츠를 선택하세요</tr>

	<tr><td class="adcon">컨텐츠4</td>
	<td class="style6"><input name="attachment5" type="file" id="attachment5" style="width:400px;" value="" size="25" class="input, texte"/><br> 올리실 컨텐츠를 선택하세요</tr>

	<tr><td class="adcon">컨텐츠5</td>
	<td class="style6"><input name="attachment6" type="file" id="attachment6" style="width:400px;" value="" size="25" class="input, texte"/><br> 올리실 컨텐츠를 선택하세요</tr-->

						<tr>
							<td class="adcon">목록이미지</td>
							<td class="style6"><input name="attachment" type="file" id="attachment" value="" size="100"></td>
						</tr>

						<tr>
							<td class="adcon">제품이미지1</td>
							<td class="style6"><input name="attachment2" type="file" id="attachment2" value="" size="100"></td>
						</tr>

						<tr>
							<td class="adcon">제품이미지2</td>
							<td class="style6"><input name="attachment3" type="file" id="attachment3" value="" size="100"></td>
						</tr>
						<tr>
							<td class="adcon">제품이미지3</td>
							<td class="style6"><input name="attachment4" type="file" id="attachment4" value="" size="100"></td>
						</tr>

						<tr>
							<td class="adcon">상세이미지</td>
							<td class="style6"><input name="attachment1" type="file" id="attachment1" value="" size="100"></td>
						</tr>



						<tr>
							<td class="adcon">상세이미지2</td>
							<td class="style6"><input name="attachment5" type="file" id="attachment5" value="" size="100"></td>
						</tr>

						<tr>
							<td class="adcon">상세이미지3</td>
							<td class="style6"><input name="attachment6" type="file" id="attachment6" value="" size="100"></td>
						</tr>
						<tr>
							<td class="adcon">상세이미지4</td>
							<td class="style6"><input name="attachment8" type="file" id="attachment8" value="" size="100"></td>
						</tr>
						<tr>
							<td class="adcon">상세이미지5</td>
							<td class="style6"><input name="attachment9" type="file" id="attachment9" value="" size="100"></td>
						</tr>
						<tr>
							<td class="adcon">상세이미지6</td>
							<td class="style6"><input name="attachment10" type="file" id="attachment10" value="" size="100"></td>
						</tr>
						<tr>
							<td class="adcon">상세이미지7</td>
							<td class="style6"><input name="attachment11" type="file" id="attachment11" value="" size="100"></td>
						</tr>
						<tr>
							<td class="adcon">상세이미지8</td>
							<td class="style6"><input name="attachment12" type="file" id="attachment12" value="" size="100"></td>
						</tr>
						<tr>
							<td class="adcon">상세이미지9</td>
							<td class="style6"><input name="attachment13" type="file" id="attachment13" value="" size="100"></td>
						</tr>
						<tr>
							<td class="adcon">상세이미지10</td>
							<td class="style6"><input name="attachment14" type="file" id="attachment14" value="" size="100"></td>
						</tr>

						<tr>
							<td class="adcon">정보고시</td>
							<td class="style6"><input name="attachment7" type="file" id="attachment7" value="" size="100"></td>
						</tr>
						<tr>
							<td class="adcon">제품상태</td>
							<td class="style6">
								<select name="div" id="div">
									<option value="1" selected>등록</option>
									<option value="0">미등록</option>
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
						<!-- <tr><td width="10%" class="adcon">대량주문상품</td>
	<td class="style6">

		<input type="checkbox" value="1" name="lot" <?= $rs[0]['lot'] == "1" ? "chekced" : "" ?>>대랑주문상품 등록
	</td></tr> -->
						<tr>
							<td class="adcon">일시품절</td>
							<td class="style6">
								<select name="sold_out" id="sold_out">
									<option value="0">정상</option>
									<option value="1">일시품절</option>
								</select>
							</td>
						</tr>

						<!-- 공지사항 작성 툴 적용안됨 -->
						<!--      <table id="ecom-products" class="table table-bordered table-striped table-vcenter">
          <tr>
            <td height="22" width="15%" align="left" class="atd">Title</td>
            <td width="85%" align="left" bgcolor="#FFFFFF"><input name="title" type="text" class="tbox" id="title" size="80" /></td>
          </tr>
		<tr>
			<td align="left" class="atd">writer</td>
			<td bgcolor="#ffffff">
		<table cellpadding="0" cellspacing="0">
			<tr>
				<td height="22" bgcolor="#ffffff">
				<input type="text" name="writer" size="15">
				</td>
				<td id="up_file1" style="padding-left:10px"></td>
			</tr>
		</table>
			</td>
			</tr>

          <tr bgcolor="#ECF2F9">
            <td height="22" align="left" class="atd">Content</td>
            <td align="left" bgcolor="#FFFFFF">
			<textarea  id="detail" name="detail" style="width:98%;height:150px"></textarea>

<script type="text/javascript">
	var oEditors = [];
	nhn.husky.EZCreator.createInIFrame({
		oAppRef: oEditors,
		elPlaceHolder: "detail",
		sSkinURI: "se2/SmartEditor2Skin.html",
		fCreator: "createSEditor2"
	});
</script>

            </td>
          </tr>
      </table>-->


						<tr>
							<td colspan="2" align="center"> <br><input type="button" style="height:25px; width:200px; color:#FFFFFF; background-color:#6699CC;cursor:pointer; font-weight:bold" onclick="saveok();" value="제품등록" border="1"></td>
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
			function saveok() {
				var frm = document.pr_add;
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
$("#real_set").val(real_set);
			$("#real_count").val(real_count);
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
				/*else if (frm.pr_cate.value == "")
				{
					alert('제품구분을 선택하세요.');
					frm.pr_cate.focus();
				}*/
				else if (frm.company.value == "") {
					alert('제품회사를 입력하세요.');
					frm.company.focus();
				} else if (frm.pr_name.value == "") {
					alert('제품이름을 입력하세요.');
					frm.pr_name.focus();
				} else if (frm.amount.value == "") {
					alert('단가를 입력하세요.');
					frm.amount.focus();
				}
				else if (frm.pv.value == "")
				{
					alert('pv금액을 입력하세요.');
					frm.pv.focus();
				}
				else if (frm.inform.value == "") {
					alert('제품정보를 입력하세요.');
					frm.inform.focus();
				} else if (frm.pr_content.value == "") {
					alert('제품내용을 입력하세요.');
					frm.pr_content.focus();
				} else if (frm.attachment.value == "") {
					alert('목록이미지를 입력하세요.');
					frm.attachment.focus();
				} else {
					frm.submit();
				}
			}
			/*
			function select_pr()
			{
				window.open("product_search2.php","order","top=100,left=200,width=370,height=500");

			}

			function select_type()
			{
				var frm = document.pr_add;

				if (frm.pr_type.value == "")  frm.pr_type.value = 1;
				else frm.pr_type.value = "";
			}*/
		</script>
		<script type="text/javascript">
			var editor = CKEDITOR.replace('content', {
				enterMode: 2
			});

			CKFinder.setupCKEditor(editor, '/ckfinder/')
		</script>
	</form>