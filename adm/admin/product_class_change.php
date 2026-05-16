<?
	$idx = $_REQUEST[idx];	
	$sql_pr = "select * from $cate where idx = '$idx'";
	$db->get($sql_pr,$rs,$rn);
?>
<script type="text/javascript">

	function code_select(){

		var frm = document.pr_add;
		frm.prcode1.value = frm.class1.value;

		frm.action = "main.php?menu=5&sub_menu=5&in_menu=2";
		frm.submit();
	}

	function code_select2(){

		var frm = document.pr_add;
		frm.prcode1.value = frm.class1.value;
		frm.prcode2.value = frm.class2.value;

		frm.action = "main.php?menu=5&sub_menu=5&in_menu=2";
		frm.submit();
	}

	function code_select3(){

		var frm = document.pr_add;
		frm.prcode1.value = frm.class1.value;
		frm.prcode2.value = frm.class2.value;
		frm.prcode3.value = frm.class3.value;

		frm.action = "main.php?menu=5&sub_menu=5&in_menu=2";
		frm.submit();
	}

</script>
<?
	if($_POST['class1'] == "") {
		$code1 = $rs[0]['code1'];
	}else{
		 $code1 = $_POST['class1'];
	}

	if($_POST['class2'] == "") {
		$code2 = $rs[0]['code2'];
	}else{
		 $code2 = $_POST['class2'];
	}

	if($_POST['class3'] == "") {
		$code3 = $rs[0]['code3'];
	}else{
		 $code3 = $_POST['class3'];
	}

if($code1 != "") {$addedsql .=" and code1 like '%$code1%'";}
if($code2 != "") {$addedsql .=" and code2 like '%$code2%'";}
if($code3 != "") {$addedsql .=" and code3 like '%$code3%'";}

$sql = "select * from $cate where 1=1 $addedsql order by c_order asc, code1 desc, idx desc";
$db->get($sql,$cates,$caten);


	$sql1 = "SELECT distinct cate1,code1 FROM $cate where code1='$code1'";
	$db->get($sql1,$cates1,$caten1);

	$sql2 = "SELECT distinct cate2,code2 FROM $cate where code1='$code1' and code2='$code2'";
	$db->get($sql2,$cates2,$caten2);

	$sql3 = "SELECT distinct cate3,code3 FROM $cate where code1='$code1' and code2='$code2' and code3='$code3'";
	$db->get($sql3,$cates3,$caten3);

?>
<form name="pr_add" action="product_class_change_ok.php" method="post">
<input type="hidden" name="idx" value="<?=$idx?>">
<input type="hidden" name="prcode1" value="">
<input type="hidden" name="prcode2" value="">
<input type="hidden" name="prcode3" value="">

<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
<tr><td align="center">
    	<!-- 제일 위 내용-->
    <table id="ecom-products" class="table table-bordered table-striped table-vcenter">

	<tr><td colspan='2'><b>상품분류 수정</b>&nbsp;&nbsp;&nbsp;기존 분류번호 <?=$rs[0]['code1']?> - <?=$rs[0]['code2']?> - <?=$rs[0]['code3']?></td></tr>

	<tr><td  class="adcon" width="15%">대분류번호</td>
	<td class="style6" width="85%"><!--input type="text" name="class1" size="50" placeholder="분류번호를 입력하세요."></td></tr-->
	<? $db->get("select code1 from $cate group by code1", $codes, $coden); ?>

	<select class="phone_select" name='class1' onchange="code_select()">
		<option value=''>선택</option>
		<?
			for($i=0;$i<count($codes);$i++)
			{
				$pro_code = $codes[$i]['code1'];?>
				<option value='<?=$pro_code?>'<?if($code1==$pro_code){?>selected<?}?>><?=$pro_code?></option>
		<?}
		$pro_code = $pro_code+1;
		if((int)($pro_code) <10) {$pro_code= "0".$pro_code;}
		?>
		<option value='<?=$pro_code?>'<?if($code1==$pro_code){?>selected<?}?>><?=$pro_code?></option>
	</select>
	<!--/td></tr>

	<tr><td  class="adcon">대분류항목</td>
	<td class="style6"-->&nbsp;&nbsp;&nbsp;
	<input type="text" name="pr_name1" size="50" placeholder="대분류항목을 입력하세요." value="<?=$cates1[0]['cate1']?>"></td></tr>

	<? if($code1 != "" && $cca=="12312312") { ?>
	<tr><td  class="adcon">중분류번호</td> 
	<td class="style6"><!--input type="text" name="class2" size="50" placeholder="분류번호를 입력하세요."></td></tr-->
	<? $db->get("select code2 from $cate where code1='$code1' group by code2", $codes2, $coden2); ?>

	<select class="phone_select" name='class2' onchange="code_select2()">
		<option value='00'<?if($code2=="00"){?>selected<?}?>>선택</option>
		<?	
			for($i=0;$i<count($codes2);$i++)
			{
				$pro_code2 = $codes2[$i]['code2'];?>
				<option value='<?=$pro_code2?>'<?if($code2==$pro_code2){?>selected<?}?>><?=$pro_code2?></option>
		<?}
		$pro_code2 = $pro_code2+1;
		if((int)($pro_code2) <10) {$pro_code2= "0".$pro_code2;}
		?>
		<option value='<?=$pro_code2?>'<?if($code2==$pro_code2){?>selected<?}?>><?=$pro_code2?></option>
	</select>
	<!--tr><td  class="adcon">중분류항목</td> 
	<td class="style6"-->&nbsp;&nbsp;&nbsp;
	<input type="text" name="pr_name2" size="50" placeholder="중분류항목을 입력하세요." value="<?=$cates2[0]['cate2']?>"></td></tr>
	<?}
	
	if($code1 != "" && $code2 != "" && $cca=="12312312") {?>
    <tr><td class="adcon">소분류번호</td> 
	<td class="style6"><!--input type="text" name="class3" size="50" placeholder="분류번호를 입력하세요."></td></tr-->
	<? $db->get("select code3 from $cate where code1='$code1' and code2='$code2' group by code3", $codes3, $coden3); ?>

	<select class="phone_select" name='class3' onchange="code_select3()">
		<option value='00'<?if($code3=="00"){?>selected<?}?>>선택</option>
		<?
			for($i=0;$i<count($codes3);$i++)
			{
				$pro_code3 = $codes3[$i]['code3'];?>
				<option value='<?=$pro_code3?>'<?if($code3==$pro_code3){?>selected<?}?>><?=$pro_code3?></option>
		<?}
		$pro_code3 = $pro_code3+1;
		if((int)($pro_code3) <10) {$pro_code3= "0".$pro_code3;}
		?>
		<option value='<?=$pro_code3?>'<?if($code3==$pro_code3){?>selected<?}?>><?=$pro_code3?></option>
	</select>
	<!--tr><td  class="adcon">소분류항목</td> 
	<td class="style6"-->&nbsp;&nbsp;&nbsp;
	<input type="text" name="pr_name3" size="50" placeholder="소분류항목을 입력하세요." value="<?=$cates3[0]['cate3']?>"></td></tr>
	<?}?>
    <!--tr><td  class="adcon" width="15%">대분류번호</td> 
	<td class="style6" width="85%"><input type="text" name="class1" size="50" value="<?=$rs[0][code1]?>"></td></tr>

	<tr><td  class="adcon">대분류항목</td> 
	<td class="style6"><input type="text" name="pr_name1" size="50" value="<?=$rs[0][cate1]?>"></td></tr>

	<tr><td  class="adcon">중분류번호</td> 
	<td class="style6"><input type="text" name="class2" size="50" value="<?=$rs[0][code2]?>"></td></tr>

	<tr><td  class="adcon">중분류항목</td> 
	<td class="style6"><input type="text" name="pr_name2" size="50" value="<?=$rs[0][cate2]?>"></td></tr>

    <tr><td class="adcon">소분류번호</td> 
	<td class="style6"><input type="text" name="class3" size="50" value="<?=$rs[0][code3]?>"></td></tr>

	<tr><td  class="adcon">소분류항목</td> 
	<td class="style6"><input type="text" name="pr_name3" size="50" value="<?=$rs[0][cate3]?>"></td></tr-->

	<tr><td  class="adcon">항목번호</td> 
	<td class="style6"><input type="text" name="pr_num" size="50" value="<?=$rs[0][c_order]?>"></td></tr>

	<tr><td colspan="2" align="center" > <br><input type="button" style="height:25px; width:200px; color:#FFFFFF; background-color:#6699CC;cursor:pointer; font-weight:bold" onclick="saveok();" value="분류 수정" border="1"></td>
    </tr>
    </table>
   	  <!-- 탑끝-->

</td></tr>
</table><br>
    </td>
  </tr>
</table>
<script language="javascript">

function saveok()

	{
		var frm = document.pr_add;

		if (frm.class1.value == "")
		{
			alert('제품 대분류번호를 입력해주세요.');
			frm.class1.focus();
		}
		else if (frm.pr_name1.value == "")
		{
			alert('제품 대분류항목을 입력해주세요.');
			frm.pr_name1.focus();
		}
		else if (frm.class2.value == "")
		{
			alert('제품 중분류번호를 입력해주세요.');
			frm.class2.focus();
		}
		/*else if (frm.pr_name2.value == "")
		{
			alert('제품 중분류항목을 입력해주세요.');
			frm.pr_name2.focus();
		}*/
		else if (frm.class3.value == "")
		{
			alert('제품 소분류번호를 입력해주세요.');
			frm.class3.focus();
		}
		/*else if (frm.pr_name3.value == "")
		{
			alert('제품 소분류항목을 입력해주세요.');
			frm.pr_name3.focus();
		}*/
		else if (frm.pr_num.value == "")
		{
			alert('제품 분류순서를 입력해주세요.');
			frm.pr_num.focus();
		}
		else{frm.submit();}
	}
</script>

</form>