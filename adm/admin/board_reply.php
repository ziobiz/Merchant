<meta charset="utf-8">
<?

	include "com.php";

	$gubun = $_POST['gubun'];
	$title = $_POST['title'];
	$pop_up = $_POST["pop_up"];
	$writer = addslashes($_POST['writer']);
	$mtext = addslashes($_POST['mtext']);
	$board_country = $_POST["country"];
	$link = $_POST["link"];
	if(empty($writer))$writer = "admin";
	
	$content = addslashes($_POST['detail']);
	
	$btype = $_POST['btype'];
	$gubun = $board_array[$btype];

	$boards = "board";
	

	$date = date("Y-m-d H:i:s");
	$rand = rand(8,198);


	// $sql = "insert into $boards values('','$board_country','$gubun','$title','$mtext','$content','$fileQuery[0]','$filename[0]','$fileQuery[1]','$filename[1]','$fileQuery[2]','$filename[2]','$writer','0','0','$date','$pop_up')";
	
	// $db->result($sql);
	$sql = "country			='$board_country',
	gubun			='$gubun',
	title			='$title',
	mtext			='$mtext',
	content			='$content',
	file1			='$fileQuery[0]',
	filename1			='$filename[0]',
	file2		='$fileQuery[1]',
	filename2			='$filename[1]',
	file3		='$fileQuery[2]',
	filename3		='$filename[2]',
	writer		='$writer',
	replay		='$replay',
	hit		='$hit',
	date		='$date',
	c_popup		='$pop_up',
	a_key='".$_SESSION['a_key']."',
	link		='$link'
	";
	$db->insert($boards, $sql);

	js("alert('입력되었습니다.');location.href = 'main.php?menu=0&sub_menu=$btype&gubun=$gubun'");
?>