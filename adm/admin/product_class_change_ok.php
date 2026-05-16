<meta charset="utf-8">
<?
	include "com.php";	
	
	$idx = $_POST[idx];
	$pr_name = $_POST[pr_name1];
	$pr_name2 = $_POST[pr_name2];
	$pr_name3 = $_POST[pr_name3];
	$class1 = (int)($_POST[class1]);
	$class2 = (int)($_POST[class2]);
	$class3 = (int)($_POST[class3]);
	$pr_num = (int)($_POST[pr_num]);

	//var_dump($_POST);
	//var_dump($class1." ".$class2." ".$class3);exit;

	if($class1 == 0 || $class1 == "")
	{
		$tools->alertJavaGo('대분류번호를 작성해주세요.', 'main.php?menu=5&sub_menu=4');
		exit;
	}
	else if($class2 == "" && $class2 != 0)
	{
		$tools->alertJavaGo('중분류번호를 작성해주세요.', 'main.php?menu=5&sub_menu=4');
		exit;
	}
	else if($class3 == "" && $class3 != 0)
	{
		$tools->alertJavaGo('소분류번호를 작성해주세요.', 'main.php?menu=5&sub_menu=4');
		exit;
	}

	if($class1 <10) {$class1 = "0".$class1;}
	if($class2 <10) {$class2 = "0".$class2;}
	if($class3 <10) {$class3 = "0".$class3;}

	if($pr_num <10) {$pr_num = "00".$pr_num;}
	else if($pr_num >=10 && $pr_num <100) {$pr_num = "0".$pr_num;}

	//echo $class1." ".$class2." ".$class3;

	//$iidx = $idx;

	$db->get("select * from $cate where code1='$class1' and code2='$class2' and code3='$class3'", $codes, $coden);

	//echo $coden." ".$idx." ".$codes[0]['idx']; exit;

	// 추후 구분 2,3번도 열리면 윗줄의 코드로 바꿔줄 것
	if($coden > 0 && $codes[0][idx] != $idx)
	//if($coden > 1 && $rs[0][idx] != $idx)
	{
		$tools->alertJavaGo('분류번호를 확인해주세요.', 'main.php?menu=5&sub_menu=4');
	}
	else
	{

	$upsql = "cate1	='$pr_name', c_order = '$pr_num', cate2 = '$pr_name2', cate3 = '$pr_name3', code2 = '$class2', code3 = '$class3' where idx='$idx'";	

		if ($db->update($cate, $upsql))
		{
		$tools->alertJavaGo('수정되었습니다.', 'main.php?menu=5&sub_menu=4');
		}
	}
?>