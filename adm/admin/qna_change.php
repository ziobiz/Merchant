<!-- 전체테이블 -->
<table border="0" cellpadding="0" cellspacing="0" width="100%">
<tr>
	<td style="padding-left:10">
	
	<div class="block full">
	
	<table cellpadding="0" cellspacing="0" width="100%">
	<tr>
		<td>
		<table>
			<tr>
				<td height="5"></td>
			</tr>
		</table>
			<table cellpadding="0" cellspacing="0" width="100%">
		
			<tr>
			<td>
	<?
		
	
		$sql = "select * from $qna_list where   idx = '$_REQUEST[idx]'";
		$db->get($sql,$rs,$rn);
		
		$content = $rs[0][content];
		$answer = $rs[0][c_answer];
	?>

	<form action="qna_update.php" method="post" enctype="multipart/form-data"  name="form1" ;>
      <input type="hidden" value="<?=$_GET[sub_menu]?>" name="btype">

	<table>
	<tr>
		<td height="10"></td>
	</tr>
	</table>

	<input type="hidden" name="gubun" value="<?=$gubun?>">
	<input type="hidden" name="idx" value="<?=$rs[0][idx]?>">
	<input type="hidden" name="start" value="<?=$start?>">

        <table id="ecom-products" class="table table-bordered table-striped table-vcenter">
          <tr>
            <td height="22" width="15%" align="left" class="atd">제목</td>
            <td align="left" width="85%" bgcolor="#FFFFFF"><?=stripslashes($rs[0][title])?></td>
          </tr>
          <tr>
            <td height="22" align="left" class="atd">작성자</td>
            <td align="left" bgcolor="#FFFFFF"><?=$rs[0][c_id]?></td>
          </tr>
          <tr bgcolor="#ECF2F9">
            <td height="22" align="left" class="atd">Content</td>
            <td align="left" bgcolor="#FFFFFF"><script type="text/javascript" src="fckeditor/fckeditor.js"></script>
			<textarea  id="detail" name="detail" style="width:98%;height:150px" readonly><?=stripslashes($content)?></textarea>   
		 </td>
		 <tr bgcolor="#ECF2F9">
            <td height="22" align="left" class="atd">Answer</td>
            <td align="left" bgcolor="#FFFFFF"><script type="text/javascript" src="fckeditor/fckeditor.js"></script>
			<textarea  id="detail" name="answer" style="width:98%;height:150px"><?=$answer?></textarea>   
		 </td>
</tr>
</table>
	  <table width="100%">
		  <tr>
			<td width="100%" align="right"><input type="button" value="UPDATE" onclick="check()">&nbsp;&nbsp;</td>
		  </tr>
	  </table>

<script language="JavaScript">
	  
	function check()
	{
		var df = document.form1;
			
		if(df.answer.value == "")
		{
			alert("답변을 입력해주세요.");
		}
		else
		{
		df.submit();
		}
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
