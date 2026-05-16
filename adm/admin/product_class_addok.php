<?
	include "com.php";	

	$class1 = (int)($_POST['class1']);
	$class2 = (int)($_POST['class2']);
	$class3 = (int)($_POST['class3']);
	$pr_name1 = $_POST['pr_name1'];
	$pr_name2 = $_POST['pr_name2'];
	$pr_name3 = $_POST['pr_name3'];

	if($class1 == 0 || $class1 == "")
	{
		$tools->alertJavaGo('대분류번호를 작성해주세요.', 'main.php?menu=5&sub_menu=5');
		exit;
	}
	else if($class2 == "" && $class2 != 0)
	{
		$tools->alertJavaGo('중분류번호를 작성해주세요.', 'main.php?menu=5&sub_menu=5');
		exit;
	}
	else if($class3 == "" && $class3 != 0)
	{
		$tools->alertJavaGo('소분류번호를 작성해주세요.', 'main.php?menu=5&sub_menu=5');
		exit;
	}

	if($class1 <10) {$class1 = "0".$class1;}
	if($class2 <10) {$class2 = "0".$class2;}
	if($class3 <10) {$class3 = "0".$class3;}

	//if($class2 == "") {$class2 = "00";}
	//if($class3 == "") {$class3 = "00";}
	
	$db->get("select * from $cate where code1='$class1' and code2='$class2' and code3='$class3'", $codes, $coden);
	if($coden != 0)
	{
		$tools->alertJavaGo('분류번호를 확인해주세요.', 'main.php?menu=5&sub_menu=5');
	}
	else
	{
	$upsql = "code1		='$class1',
				code2		='$class2',
				code3		='$class3',
				cate1		='$pr_name1',
				cate2		='$pr_name2',
				cate3		='$pr_name3',
				a_key='".$_SESSION['a_key']."',
				c_order	='999'";

	if ($db->insert($cate, $upsql)){
		$tools->alertJavaGo('입력되었습니다.', 'main.php?menu=5&sub_menu=5');
	}
	}
?>