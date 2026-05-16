<?
include "com.php";
header("Pragma: no-cache");
header("Cache-Control: no-cache, must-revalidate");
?>

<!DOCTYPE html>
    <head>
        <meta charset="utf-8">

        <link rel="stylesheet" href="css/bootstrap.min.css">
        <link rel="stylesheet" href="css/plugins.css">
        <link rel="stylesheet" href="css/main.css">
        <link rel="stylesheet" href="../admin/js/vendor/jquery-ui.min.css">
        <link rel="stylesheet" href="../admin/js/vendor/jquery-ui.theme.css">
        <!-- <link rel="stylesheet" href="../admin/js/vendor/jquery-ui.structure.css"> -->
		<script type="text/javascript" language="javascript" src="../lib/common.js?v=a<?=date("m")?>1"></script>
		<script src="../admin/js/vendor/jquery.min.js"></script>
		<script src="../admin/js/vendor/bootstrap.min.js"></script>
		<script src="../admin/js/vendor/jquery-ui.min.js"></script>
		<script src="../admin/js/vendor/modernizr.min.js"></script>
		<script src="../admin/js/app.js"></script>
		<script src="../admin/js/plugins.js"></script>
    </head>

    <body>
        <div id="page-wrapper">


	<div id="page-container" class="sidebar-partial sidebar-visible-lg sidebar-no-animations">

	<div id="sidebar">

	<div id="sidebar-scroll">

	<div class="sidebar-content">


	<script language="javascript">

	function leftpage_check(topmenu, sub_menu)
	{
	var frm = document.topfrm;

	location.href = "?menu="+topmenu+"&sub_menu="+sub_menu;

	}
	</script>

<form name="topfrm" >
<input type="hidden" value="<?=$_SESSION["level"]?>" name="level">
</form>

<?
	$menu = is_set($_GET['menu'], -1);
	$sub_menu = is_set($_GET['sub_menu'], -1);
?>

	<!-- User Info -->
	<div class="sidebar-section sidebar-user clearfix sidebar-nav-mini-hide">
	<div class="sidebar-user-avatar">
	<a href="?menu=100&sub_menu=100">
	<img src="img/placeholders/avatars/avatar2.jpg" alt="avatar"></a>
	</div>

	<div class="sidebar-user-name">
	<?=$_SESSION['adminid']?>
	</div>




	<div class="sidebar-user-links">
	<?

	$sql = "select * from admanager where 1=1   order by idx desc";

	$db->get($sql,$rs,$rn);

	?>


	<?if($_SESSION["level"] == 10){?>
	<!-- <a href="main.php?menu=5&sub_menu=1" data-toggle="tooltip" data-placement="bottom" title="Profile"><i class="gi gi-user"></i></a> -->
	<!-- <a href="main.php?menu=5&sub_menu=1&in_menu=1&idx=<?=$rs[0]['idx']?>" class="enable-tooltip" data-placement="bottom" title="Settings" onclick="$('#modal-user-settings').modal('show');"><i class="gi gi-cogwheel"></i></a> -->
	<?}?>
	<a href="index.php" data-toggle="tooltip" data-placement="bottom" title="Logout"><i class="gi gi-exit"></i></a>
	</div>
	</div>
	<!-- END User Info -->


	<!-- Sidebar Navigation -->
	<ul class="sidebar-nav">
	<?
		$sql = "select * from left_menu where m_country='KR' order by idx";
		$db->get($sql,$l_menus,$l_menun);

		$title_sub_top = "";

		for ($i=0; $i< $l_menun; $i++)
		{
		$temp_menu = $l_menus[$i]['m_name'];
		if( ( $i ==2 || $i ==3  || $i ==5 | $i ==6))continue;
		if($_SESSION["level"] == 9 && ($i ==2 || $i ==3  || $i ==4 | $i ==5))continue;
		// if($i==3)continue;
	?>
	<li>
	<a href="#" class="sidebar-nav-menu open">
	<i class="fa fa-angle-left sidebar-nav-indicator sidebar-nav-mini-hide"></i>
	<i class="gi gi-shopping_cart sidebar-nav-icon"></i>
	<span class="sidebar-nav-mini-hide"><?=$temp_menu?></span>
	</a>
	<?
	$fold_menu = []; // folding in menu
	$style = (in_array($i+1, $fold_menu)) ? "style='display: none;'" : "style='display: block;'";?>
	<ul <?=$style?> >
	<?
	// fild count
	$fildn = 0;
	foreach($l_menus[$i] as $key => $value) {
		if (is_numeric($key)) continue;
		if (strpos($key, 'sub_menu_id') !== false) {
			if (!is_empty($value)) $fildn++;
		}
	}

	for($jj=0;$jj<$fildn;$jj++)
	{
		// if($_SESSION["level"] == 9 && $i ==2)continue;
		if($i==6 && $jj ==1)continue;
	$sub_menu_name = "sub_menu_id".($jj+1);
	$sub_title2	 = $l_menus[$i][$sub_menu_name];
	if( ($i ==0 ) && ($jj==1 ||$jj==2  || $jj==5))continue;


	if($_SESSION["level"] != 9 && ($i ==0  && $jj==7 ))continue;
	if (is_set($_GET['menu'],1) == $i && is_set($_GET['sub_menu'], 1) == $jj+1 ) $title_sub_top = $temp_menu." - ".$sub_title2;
	?>

	<li>
	<a href="javascript:leftpage_check(<?=$i?>,<?=$jj+1?>)"><?=$sub_title2?></a>
	</li>

	<?
		}
	?>
	</ul>
	</li>
	<?
		}
	?>
	</ul>

                        </div>

                    </div>

                </div>




	<div id="main-container">
		<header class="navbar navbar-default">
			<ul class="nav navbar-nav-custom">
				<li>
					<a href="javascript:void(0)" onclick="App.sidebar('toggle-sidebar');this.blur();">
						<i class="fa fa-bars fa-fw"></i>
					</a>
				</li>
			</ul>
		</header>

<?
  include "top.php";
 ?>

	</div>



	</body>
</html>