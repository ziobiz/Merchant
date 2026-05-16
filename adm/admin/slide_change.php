<script language="javascript">
function saveid()
{
	var frm = document.idchange;
	
	if (frm.id.value == "")
	{
		alert('센터이름을 입력하세요');
		frm.id.focus();
	}
	else
	{
		frm.submit();
	}
}

function delete_center(idsx)
{
	location.href = "delete_slide.php?idxs="+idsx;	
}
</script>
		
<br>
<?
$date = date("Y-m-d");
	$idx = $_GET['idx'];	
	$sql_id = "select * from slide where idx = '$idx'";
	$db->get($sql_id,$rs,$rn);
  

?>
<form action="slide_change_ok.php" method="post" name="idchange" enctype="multipart/form-data">
<input type="hidden" name="idx" value="<?=$idx?>">
<input type="hidden" name="old_attachment" value="<?=$rs[0]["file"]?>">
<input type="hidden" name="old_m_file" value="<?=$rs[0]["m_file"]?>">
<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
  <tr>
    <td width="600">
<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
  <tr>
    <td colspan="2" class="style2" align="center">배너 정보 수정</td>
    </tr>
  <tr>
    <td width="15%" class="adcon" >등록일</td>
    <td width="85%" class="style6">&nbsp;&nbsp;<input name="regDate" type="text" id="date" size="12" value="<?=$rs["0"]["regDate"]?>">
    <!-- <img src="images/date.jpg" alt="날짜 선택" onClick="openCalendar(document.all('date'));" height="50" align="absmiddle"> --></td>
  </tr>
  <tr>
    <td class="adcon">타이틀</td>
    <td class="style6">&nbsp;&nbsp;<input type="text" name="title" size="50" maxlength="50" value="<?=$rs[0]["title"]?>"></td>
    </tr>
  <tr>
  <tr>
    <td width="15%" class="adcon" >배너 시작일</td>
    <td width="85%" class="style6">&nbsp;&nbsp;<input name="ex_date1" type="date" id="ex_date1" size="12" value="<?=$rs[0]["ex_date1"]?>">
    <!-- <img src="images/date.jpg" alt="날짜 선택" onClick="openCalendar(document.all('date'));" height="50" align="absmiddle"> --></td>
  </tr>
  <tr>
    <td width="15%" class="adcon" >배너 종료일</td>
    <td width="85%" class="style6">&nbsp;&nbsp;<input name="ex_date2" type="date" id="ex_date2" size="12" value="<?=$rs[0]["ex_date2"]?>">
    <!-- <img src="images/date.jpg" alt="날짜 선택" onClick="openCalendar(document.all('date'));" height="50" align="absmiddle"> --></td>
  </tr>   
  <tr>
    <td class="adcon">PC이미지</td>
    <td class="style6">&nbsp;&nbsp;<input type="file" name="file" size="50" maxlength="50" value="<?=$rs[0]["file"]?>">
  <?if($rs[0]["file"] != ""){?>
    <img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?=$rs[0]['file']?>" alt="" srcset="" style="width:175px;">
    <?}?>
  </td>
  </tr>
  <tr>
    <td class="adcon">MOBILE이미지</td>
    <td class="style6">&nbsp;&nbsp;<input type="file" name="m_file" size="50" maxlength="50" value="<?=$rs[0]["m_file"]?>">
  <?if($rs[0]["file"] != ""){?>
    <img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?=$rs[0]['m_file']?>" alt="" srcset="" style="width:175px;">
    <?}?>
  </td>
  </tr>
<tr>    
    <td class="adcon">구분</td>
    <td class="style6">&nbsp;&nbsp;
      <select name="gubun" id="gubun">
        <option value="0" <?=$rs[0]['gubun'] == "0" ? "  selected" : ""?>>탑배너</option>
        <option value="1" <?=$rs[0]['gubun'] == "1" ? "  selected" : ""?>>중간배너</option>
        <option value="2" <?=$rs[0]['gubun'] == "2" ? "  selected" : ""?>>하단배너</option>
      </select>

    </td>
  </tr>
  <tr>
    <td class="adcon">링크주소</td>
    <td class="style6">&nbsp;&nbsp;<input type="text" name="link" size="80" maxlength="80" value="<?=$rs[0]["link"]?>"></td>
    </tr>
  <tr>  
  <tr>
    <td class="adcon">정보(하단배너 출력)</td>
    <td class="style6">&nbsp;&nbsp;<input type="text" name="info" size="50" maxlength="50" value="<?=$rs[0]["info"]?>"></td>
    </tr>
  <tr>      
  <tr>
    <td class="adcon">정렬순서 (낮을수록 앞에 나옴)</td>
    <td class="style6">&nbsp;&nbsp;<input type="text" name="ord" size="50" maxlength="50" value="<?=$rs[0]["ord"]?>"></td>
    </tr>
  <tr> 

  <tr>    
    <td class="adcon">배너 클릭시 이동하는 방법</td>
    <td class="style6">&nbsp;&nbsp;
      <select name="target" id="target">
        <option value="0"  <?=$rs[0]['target'] == "0" ? "  selected" : ""?>  >현재창</option>
        <option value="1"  <?=$rs[0]['target'] == "1" ? "  selected" : ""?>  >새창</option>
      </select>
    </td>
  </tr>

  <tr>
    <td colspan="2" align="center"><br><input type="button" name="pradd" value="등록" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="saveid()"> &nbsp; <input type="button" name="pradd" value="삭제" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="delete_center(<?=$idx?>)"></td>
    </tr>
</table>

    </td>
  </tr>
</table>
</form>
