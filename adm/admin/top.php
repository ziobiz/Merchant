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





<table border="0" cellspacing="0" cellpadding="0" width="100%">
<tr><td>

	<div id="page-content" style="max-height: 2000px;">

	<div class="content-header">




	<ul class="nav-horizontal text-center">
	<?
	// 메뉴 전체 메뉴 가져오기
	$sql = "select * from left_menu where m_country='KR' order by idx";
	$db->get($sql,$l_menus,$l_menun);

	for ($i=0; $i< $l_menun; $i++)
	{
	$temp_menu = $l_menus[$i]['m_name'];

	if($i=='0'){
		$menu_style="<i class='fa fa-bar-chart'></i>";
	}else if($i=='1'){
		$menu_style="<i class='gi gi-user'></i>";
	}else if($i=='2'){
		$menu_style="<i class='gi gi-shopping_cart'></i>";
	}else if($i=='3'){
		$menu_style="<i class='gi gi-shopping_bag'></i>";
	}else if($i=='4'){
		$menu_style="<i class='gi gi-pencil'></i>";
	}else if($i=='5'){
		$menu_style="<i class='fa fa-cogs'></i>";
	}else if($i=='6'){
		$menu_style="<i class='gi gi-charts'></i>";
	}
	if( ( $i ==2 || $i ==3  || $i ==5 | $i ==6))continue;
	if($_SESSION["level"]==9 && ($i ==2 || $i ==3 ||$i ==4 ||$i ==5) )continue;
	?>
	<?if($_SESSION['adminid']!="main"){?>
	<li>
		<a href="main.php?menu=<?=$i?>&sub_menu=1"><?=$menu_style?><?=$temp_menu?></a>
	</li>
	<?}?>
	<?
	}
	?>


	</ul>

	</div>

	<table cellpadding="0" cellspacing="0" width="100%">
	<tr>
		<td height="30" bgcolor="#394263" align="left" style="color:#ffffff"><b><?=$title_sub_top?></b></td>
	</tr>
	</table>

<? include "content.php"?>

</td></tr></table>
