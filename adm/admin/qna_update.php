<?
	include "com.php";
	
	$idx = $_POST[idx];
	$start = $_POST[start];
	$mtext = $_POST[mtext];


	$answer = addslashes($_POST[answer]);
	

	$date = date("Y-m-d H:i:s");

	$btype = $_POST[btype];

	if ( $btype == 1)
	{
		$boards = "board";
	}
	if ( $btype == 2)
	{
		$boards = "board_h";
	}
	if ( $btype == 3)
	{
		$boards = "board_g";
	}
	if ( $btype == 4)
	{
		$boards = "board_q";
	}


	$sql = "update $qna_list set c_answer = '$answer', c_answer_date = '$date' where idx = '$idx' ";
	//print $sql;
	$db->result($sql);
	js("alert('입력되었습니다.');location.href = 'main.php?menu=1&sub_menu=2&gubun=$gubun&idx=$idx&gubun=$gubun'");
?>