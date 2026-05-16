<!-- 전체테이블 -->
<table border="0" cellpadding="0" cellspacing="0" width="100%">
<tr>
	<td style="padding-left:10">
	<!-- /중간공간-->
	<?
	$gubun = $board_array[$sub_menu];
	

	?>
		<div class="block full">
	<table cellpadding="0" cellspacing="0"width="100%">
	<tr>
		<td>
		<table cellpadding="0" cellspacing="0" width="100%">		
		<tr>
		<td>

	<form action="board_insert.php" method="post" enctype="multipart/form-data"  name="notivefrm">
    <input type="hidden" value="<?=$_GET["sub_menu"]?>" name="btype">
	
	
		<input type="hidden" name="gubun" value="<?=$gubun?>">
        <table id="ecom-products" class="table table-bordered table-striped table-vcenter">
          <tr>
            <td height="22" width="15%" align="left" class="atd">Title</td>
            <td width="85%" align="left" bgcolor="#FFFFFF"><input name="title" type="text" class="tbox" id="title" size="80" />
			<? //if($gubun=="notice"){?>
			&nbsp;&nbsp; <input type="checkbox" name="pop_up" id="pop_up" value="1" <?=$rs[0]["pop_up"] =="1" ? "chekced" : ""; ?> >팝업출력
			<? //}?>
			</td>
          </tr>
		  <? if($gubun=="notice" || $gubun =="magazine"){?>
		  <tr>
            <td height="22" width="15%" align="left" class="atd">LINK</td>
            <td width="85%" align="left" bgcolor="#FFFFFF"><input name="link" type="text" class="tbox" id="link" size="80" />
			
			
			</td>
		 </tr>
		<?}?>
		  

		  <?if($gubun =="1on1"){?>
			<tr>
            <td height="22" width="15%" align="left" class="atd">구분</td>
            <td width="85%" align="left" bgcolor="#FFFFFF">
				<select name="country" id="country">
					<option <?=$rs[0]["country"] =="회원가입" ? "selected" : "" ?> value="회원가입">회원가입</option>
					<option <?=$rs[0]["country"] =="주문등록" ? "selected" : "" ?> value="주문등록">주문등록</option>
					<option <?=$rs[0]["country"] =="입금/결제" ? "selected" : "" ?> value="입금/결제">입금/결제</option>
					<option <?=$rs[0]["country"] =="배송" ? "selected" : "" ?> value="배송">배송</option>
					<option <?=$rs[0]["country"] =="교환/반품/취소" ? "selected" : "" ?> value="교환/반품/취소">교환/반품/취소</option>
					<option <?=$rs[0]["country"] =="수당" ? "selected" : "" ?> value="수당">수당</option>
					<option <?=$rs[0]["country"] =="정보변경/탈퇴" ? "selected" : "" ?> value="정보변경/탈퇴">정보변경/탈퇴</option>
					<option <?=$rs[0]["country"] =="기타" ? "selected" : "" ?> value="기타">기타</option>
				</select>
				
			</td>
          </tr>
			<?}?>
			<?if($gubun =="magazine"){?>
			<tr>
            <td height="22" width="15%" align="left" class="atd">구분</td>
            <td width="85%" align="left" bgcolor="#FFFFFF">
			<input type="text" name="country" size="30">
				
			</td>
          </tr>
			<?}?>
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

			
			<? if( $gubun =="magazine"){?>
		  <tr>
            <td height="22" width="15%" align="left" class="atd">매거진 외부노출 내용</td>
            <td width="85%" align="left" bgcolor="#FFFFFF">
			<textarea  id="mtext" name="mtext" style="width:98%;height:150px"></textarea>
			
			</td>
		 </tr>
		 <?}?>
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
		  <tr>
			<td align="left" class="atd">file1</td>
			<td bgcolor="#ffffff">
		<table cellpadding="0" cellspacing="0">
			<tr>
				<td height="22" bgcolor="#ffffff">
				<input type="file" name="attachment"  size="15">
				</td>
				<td id="up_file1" style="padding-left:10px"></td>
			</tr>
		</table>
			</td>
			</tr>
			<tr>
			<td align="left" class="atd">file2</td>
			<td bgcolor="#ffffff">
		<table cellpadding="0" cellspacing="0">
			<tr>
				<td height="22" bgcolor="#ffffff">
				<input type="file" name="attachment1"  size="15">
				</td>
				<td id="up_file1" style="padding-left:10px"></td>
			</tr>
		</table>
			</td>
			</tr>
			<tr>
			<td align="left" class="atd">file3</td>
			<td bgcolor="#ffffff">
		<table cellpadding="0" cellspacing="0">
			<tr>
				<td height="22" bgcolor="#ffffff">
				<input type="file" name="attachment2"  size="15">
				</td>
				<td id="up_file1" style="padding-left:10px"></td>
			</tr>
		</table>
			</td>
			</tr>

      </table>

	  <table width="100%">
	  <tr>
		<td width="100%" align="right"><input type="button" value="write" onclick="check()">&nbsp;&nbsp;</td>	
	  </tr>
	  </table>

<script language="JavaScript">

function check()
{
	var df = document.notivefrm;
	oEditors.getById["detail"].exec("UPDATE_CONTENTS_FIELD", []);			
	if(!df.title.value)
	{
		alert("ENter Title");
		return false;
	}
	
	df.submit();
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
