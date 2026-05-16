<!-- 전체테이블 -->
<?
$QUERY_STRING = $_SERVER["QUERY_STRING"];
?>
<table border="0" cellpadding="0" cellspacing="0" width="100%">
<tr>
	<td style="padding-left:10">
	<?
		$gubun = $_REQUEST["gubun"];
		switch($gubun)
		{
			case "notice": $btitle = "Notice";break;
			case "test": $btitle = "Testimonalis";break;
			case "faq": $btitle = "FAQ's";break;
			case "free": $btitle = "Free Board";break;
			default : $btitle = "Notice";$gubun = "notice";break;
		}
	?>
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
		$btype = $_GET["sub_menu"];

		
			$boards = $notice;
		
			$gubun = $_GET["gubun"];
		$sql = "select * from $boards where gubun = '$gubun' and idx = '$_REQUEST[idx]'";
		
		$db->get($sql,$rs,$rn);
		
		if($_GET["mode"] == "reply"){
			$title = "[답변]";
			$country = $rs[0]["country"];
			$writer = "관리자";
			$content = "<br><br>"."===============질문내용===============".$rs[0]["content"];
			// $content = $rs[0]["content"];
		}else{
			$title = stripslashes($rs[0]['title']);
			$country = $rs[0]["country"];
			$writer = stripslashes($rs[0]['writer']);
			$content = $rs[0]["content"];
			$mtext = $rs[0]["mtext"];
		}
	?>

	<form action="board_update.php" method="post" enctype="multipart/form-data"  name="form1" ;>
      <input type="hidden" value="<?=$_GET["sub_menu"]?>" name="btype">

	<table>
	<tr>
		<td height="10"></td>
	</tr>
	</table>

	<input type="hidden" name="gubun" value="<?=$gubun?>">
	<input type="hidden" name="idx" value="<?=$rs[0]['idx']?>">
	<input type="hidden" name="start" value="<?=$start?>">
	<input type="hidden" name="mode" value="<?=$_GET["mode"]?>">

        <table id="ecom-products" class="table table-bordered table-striped table-vcenter">
          <tr>
            <td height="22" width="15%" align="left" class="atd">제목</td>
            <td align="left" width="85%" bgcolor="#FFFFFF"><input name="title" type="text" class="tbox" id="title" size="40" value="<?=$title?>"/>
			<?if($gubun !="1on1"){?>
			&nbsp;&nbsp; <input type="checkbox" name="pop_up" id="pop_up" value="1" <?=$rs[0]["c_popup"] =="1" ? " checked " : ""; ?> >팝업출력
			<?}?>
		</td>
          </tr>
		  <? if($gubun=="notice"){?>
		  <tr>
            <td height="22" width="15%" align="left" class="atd">LINK</td>
            <td width="85%" align="left" bgcolor="#FFFFFF"><input name="link" type="text" class="tbox" id="link" size="80"  value="<?=stripslashes($rs[0]['link'])?>" />
			
			
			</td>
		 </tr>
		<?}?>
		
			
			<tr>
            <td height="22" width="15%" align="left" class="atd">파일1</td>
            <td width="85%" align="left" bgcolor="#FFFFFF">
			<input type="file" name="attachment"  size="15" style="display:inline-block;">
			<?if($rs[0]['file1'] != ""){?>
					<label><input type="checkbox" name="del_attachment" id="" value="1">삭제</label>
					<?}?>
					<br>
			<input type="hidden" name="old_attachment" value="<?=$rs[0]["file1"]?>">
			<input type="hidden" name="old_attachment_name" value="<?=$rs[0]["filename1"]?>">
				<a href="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?=$rs[0]['file1']?>" target="_blank"><?=$rs[0]["filename1"]?><img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?=$rs[0]["file1"]?>" alt="" srcset="" style="max-width: 150px;max-height: 150px;" ></a>
			</td>
          </tr>
		 
		  <tr>
			  <td height="22" width="15%" align="left" class="atd">파일2</td>
			  <td width="85%" align="left" bgcolor="#FFFFFF">
				  <input type="file" name="attachment1"  size="15"style="display:inline-block;">
				  <?if($rs[0]['file2'] != ""){?>
					<label><input type="checkbox" name="del_attachment1" id="" value="1">삭제</label>
					<?}?>
					<br>
			<input type="hidden" name="old_attachment1" value="<?=$rs[0]["file2"]?>">
			<input type="hidden" name="old_attachment1_name" value="<?=$rs[0]["filename2"]?>">
				<a href="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?=$rs[0]['file2']?>" target="_blank"><?=$rs[0]["filename2"]?><img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?=$rs[0]["file2"]?>" alt="" srcset="" style="max-width: 150px;max-height: 150px;" ></a>
			</td>
          </tr>
			
			<tr>
            <td height="22" width="15%" align="left" class="atd">파일3</td>
            <td width="85%" align="left" bgcolor="#FFFFFF">
			<input type="file" name="attachment2"  size="15"style="display:inline-block;">
			<?if($rs[0]['file3'] != ""){?>
					<label><input type="checkbox" name="del_attachment2" id="" value="1">삭제</label>
					<?}?>
					<br>
			<input type="hidden" name="old_attachment2" value="<?=$rs[0]["file3"]?>">
			<input type="hidden" name="old_attachment2_name" value="<?=$rs[0]["filename3"]?>">
				<a href="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?=$rs[0]['file3']?>" target="_blank"><?=$rs[0]["filename3"]?><img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?=$rs[0]["file3"]?>" alt="" srcset="" style="max-width: 150px;max-height: 150px;" ></a>
			</td>
          </tr>
		  <?if($gubun =="1on1" || $gubun =="magazine"){?>
			<tr>
            <td height="22" width="15%" align="left" class="atd">구분</td>
            <td width="85%" align="left" bgcolor="#FFFFFF">
				<select name="country" id="country">
					<option <?=$country =="회원가입" ? "selected" : "" ?> value="회원가입">회원가입</option>
					<option <?=$country =="주문등록" ? "selected" : "" ?> value="주문등록">주문등록</option>
					<option <?=$country =="입금/결제" ? "selected" : "" ?> value="입금/결제">입금/결제</option>
					<option <?=$country =="배송" ? "selected" : "" ?> value="배송">배송</option>
					<option <?=$country =="교환/반품/취소" ? "selected" : "" ?> value="교환/반품/취소">교환/반품/취소</option>
					<option <?=$country =="수당" ? "selected" : "" ?> value="수당">수당</option>
					<option <?=$country =="정보변경/탈퇴" ? "selected" : "" ?> value="정보변경/탈퇴">정보변경/탈퇴</option>
					<option <?=$country =="기타" ? "selected" : "" ?> value="기타">기타</option>
				</select>
				
			</td>
          </tr>
		  <?}?>			
		  <?if($gubun =="magazine"){?>
			<tr>
            <td height="22" width="15%" align="left" class="atd">구분</td>
            <td width="85%" align="left" bgcolor="#FFFFFF">
			<input type="text" name="country" size="30" value="<?=$country?>">
				
			</td>
          </tr>
			<?}?>

          <tr>
            <td height="22" align="left" class="atd">작성자</td>
            <td align="left" bgcolor="#FFFFFF"><input name="writer" type="text" class="tbox" id="name" size="20" value="<?=$writer?>"/>
          </tr>
		  <? if( $gubun =="magazine"){?>
		  <tr>
            <td height="22" width="15%" align="left" class="atd">매거진 외부노출 내용</td>
            <td width="85%" align="left" bgcolor="#FFFFFF">
			<textarea  id="mtext" name="mtext" style="width:98%;height:150px"><?=stripslashes($mtext)?></textarea>
			
			</td>
		 </tr>
		 <?}?>
          <tr bgcolor="#ECF2F9">
            <td height="22" align="left" class="atd">Content</td>
            <td align="left" bgcolor="#FFFFFF"><script type="text/javascript" src="fckeditor/fckeditor.js"></script>
			<textarea  id="detail" name="detail" style="width:98%;height:150px"><?=stripslashes($content)?></textarea>
      
<script type="text/javascript">
	var oEditors = [];
	nhn.husky.EZCreator.createInIFrame ({
	oAppRef: oEditors,
	elPlaceHolder: "detail",
	sSkinURI: "se2/SmartEditor2Skin.html",
	fCreator: "createSEditor2"
	});
</script>	

	</td>
</tr>
</table>
	  <table width="100%">
		  <tr>
		  	
			<td width="100%" align="right">
				<?if($_GET["mode"] == "reply"){?>
			
			<input type="button" value="답변등록" onclick="check()">&nbsp;&nbsp;</td>
			<?}else{?>
				<?if($gubun =="1on1"){?>
				<input type="button" value="답변달기" onclick="reply()">&nbsp;&nbsp;
			<?}?>	
			<input type="button" value="수정" onclick="check()">&nbsp;&nbsp;</td>
				<?}?>
		  </tr>
	  </table>

<script language="JavaScript">
	  
	function check()
	{
		var df = document.form1;
		oEditors.getById["detail"].exec("UPDATE_CONTENTS_FIELD", []);			
		if(!df.title.value)
		{
			alert("ENter Title");
			return false;
		}
		
		df.submit();
	}
	function reply(){
		var url = "<?=$QUERY_STRING?>";
		location.href="?"+url+"&mode=reply";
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
