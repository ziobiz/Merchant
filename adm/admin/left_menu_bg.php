<style>
.style21 { font-size:10pt; text-align:left;   font:bold; color:#FFFFFF; vertical-align:middle; height="22px"; vertical-align:top; }
.style22 { font-size:11pt; text-align:center;   font:bold; color:#FFFFFF; }
.style23 { font-size:10pt; text-align:center;   font:bold; color:#333333}
td,a{font-family:Verdana, Arial, Helvetica, sans-serif font-size:10px}
A:link {color:#FFFFFF; text-decoration:none; font-size:9pt;}
A:visited {color:#FFFFFF; text-decoration:none; font-size:9pt;}
A:active {color:#FFFFFF; text-decoration:none; font-size:9pt;}
A:hover {color:#FFFFFF; text-decoration:underline; font-size:9pt;}
</style>
<script language="javascript">

function leftpage_check(topmenu, sub_menu)
{
	var frm = document.topfrm;
		

		location.href = "?menu="+topmenu+"&sub_menu="+sub_menu;

}
</script>

<table border="0" cellpadding="0" cellspacing="0">
<tr><td background="images/left_top_bg.jpg" width="200" height="30" align="center" class="style22"><b><?=$title_menu?></b></td></tr>
<tr><td height="10"></td></tr>
</table>
<table border="0" cellpadding="0" cellspacing="0" bgcolor="#4F7170" width="200" height="300">
<tr><td width="19">&nbsp;</td>
	<td width="181" height="30" class="style21" valign="top"> 
    	<table border="0" >
        <tr><td height="10"></td></tr>
    <?
		if ($sub_menu =="") $sub_menu = 1;
		
		$sub_menu_name = "sub_menu_id".$sub_menu;
	
		for($i=1; $i<12; $i++)
		{
			$field_name = $i;
			$sub_menu_name = "sub_menu_id".$field_name;

			echo "<tr><td valign='top' width='10'>";

			if ($l_menus[$menu][$sub_menu_name] != ""){
				echo "<img src='images/dot.jpg' boder=0>";
				
			}
			
			$sub_num = $i;
			echo "</td><td class='style8' valign='middle'>";
        	echo "<a href='javascript:leftpage_check($menu,$sub_num)'>";
			echo $l_menus[$menu][$sub_menu_name];//$trade;
			echo "</a>";
			echo "</td></tr>";
			echo "<tr><td  height='5'></td></tr>";
		}    
	?>
    	</table>
    </td>
</tr>
</table>