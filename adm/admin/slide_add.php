<script language="javascript">
function saveid()
{
	var frm = document.idchange;
	
	if (frm.regDate.value == "")
	{
		alert('등록일 입력하세요');
		frm.regDate.focus();
	}
	else if (frm.title.value == "")
	{
		alert('타이틀을 입력하세요');
		frm.title.focus();
	}
	else if (frm.ex_date1.value == "")
	{
		alert('유효기간 시작일 입력하세요');
		frm.ex_date1.focus();
	}
	else if (frm.ex_date2.value == "")
	{
		alert('유효기간 종료일 입력하세요');
		frm.ex_date2.focus();
	}
	else if (frm.file.value == "")
	{
		alert('이미지 파일을 업로드해주세요');
		frm.file.focus();
	}
	else if (frm.m_file.value == "")
	{
		alert('모바일 이미지 파일을 업로드해주세요');
		frm.m_file.focus();
	}
	// else if (frm.link.value == "")
	// {
	// 	alert('링크를 입력해주세요');
	// 	frm.link.focus();
	// }
	else if (frm.ord.value == "")
	{
		alert('정렬순서를 입력하세요');
		frm.ord.focus();
	}
	else {frm.submit();}
}
</script>
		
<br>
<?
$date = date("Y-m-d");
?>
<form action="slide_insert_ok.php" method="post" name="idchange" enctype="multipart/form-data">
<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
  <tr>
    <td width="600">
    <table id="ecom-products" class="table table-bordered table-striped table-vcenter">
  <tr>
    <td colspan="2" class="style2" align="center" width="999">배너 등록</td>
    </tr>

  <tr>
    <td width="15%" class="adcon" >등록일</td>
    <td width="85%" class="style6">&nbsp;&nbsp;<input name="regDate" type="text" id="date" size="12" value="<?=date("Y-m-d")?>">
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
    <td class="style6">&nbsp;&nbsp;<input type="file" name="file" size="50" maxlength="50" value="<?=$rs[0]["file"]?>"></td>
  </tr>
  <tr>
    <td class="adcon">MOBILE이미지</td>
    <td class="style6">&nbsp;&nbsp;<input type="file" name="m_file" size="50" maxlength="50" value="<?=$rs[0]["m_file"]?>"></td>
  </tr>
<tr>    
    <td class="adcon">구분</td>
    <td class="style6">&nbsp;&nbsp;
      <select name="gubun" id="gubun">
        <option value="0">탑배너</option>
        <option value="1">중간배너</option>
        <option value="2">하단배너</option>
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
        <option value="0">현재창</option>
        <option value="1">새창</option>
      </select>
    </td>
  </tr>
  <tr>
    <td colspan="2" align="center"><br><input type="button" name="pradd" value="등록" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="saveid()"></td>
    </tr>
</table>

    </td>
  </tr>
</table>
</form>
