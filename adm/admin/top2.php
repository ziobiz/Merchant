<script language="javascript">
function admin_logout()
{
		location.href = "admin_logout.php";
}

function page_check(pages)
{
	var frm = document.topfrm;
	
	if (pages < 3)
	{	
		location.href = "?menu="+pages+"&sub_menu=1"
	}
	else
	{
		if (frm.level.value < 10)
		{
			alert("권한이 없습니다.");	
		}	
		else
		{
		location.href = "?menu="+pages+"&sub_menu=1"
			
		}
		
	}
	
}
</script>

<link href="style.css" rel="stylesheet" media="all" />
<table border="0" background="images/fm_menu_bg.jpg" width="1200">
<tr >
<td width="17%" height="55"><a href="?menu=100&sub_menu=100"><img src="images/top_img.jpg" width="136" height="56" border="0" ></a></td>
<td width="13%" valign="bottom">&nbsp;</td>
<td width="62%" align="right" valign="top">
<table border="0" >
<tr><td><font color="#FFFFFF" style="font-size:12px"><b> Welcome to MANGO10</b></font></td><td width="50px">&nbsp;</td><td><input type="image"  src="images/logout.gif" border="0" onclick="admin_logout()"></td></tr>
</table>


</td>
<td width="8%"></td>
</tr>
<tr><td height="3" colspan="4" bgcolor="#569291"></td></tr>
</table>

<table border="0" cellspacing="0" cellpadding="0" width="100%">
<tr><td>
<div id="menu">
	<ul>
    	<? 
        	$count = sizeof($top_menu);
            
        	for ($i=0; $i< 3; $i++)
            {
				$temp_menu = $top_menu[$i];
        ?>
			<li><a href="javascript:page_check(<?=$i?>)" class="<?=$top_menu_pos[$i]?>" ><span><?=$temp_menu?></span></a></li>
		<?
        	}
        ?>	
	</ul>
</div>
</td></tr></table>
