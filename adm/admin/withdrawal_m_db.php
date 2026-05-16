<? 
//error_reporting( E_ALL );
//ini_set( "display_errors", 1 );

include "com.php";

	$mode	= $_POST['mode'];
	$start	= $_POST['start'];
	$idx = $_POST['sidx'];
	$ethselect = $_POST['ethselect'];

	$txid = $_POST['txid_c'];



	$db->get("select * from $with_list where idx='$idx'", $datas, $datan);

	$sendBtc_amount	= $datas[0]['c_total'];
	$sendBtc_fee	= $datas[0]['c_fee'];
	$sendAddress	= $datas[0]['c_addr'];
	$sendType = $datas[0]['c_type'];
	
	$c_qty = $datas[0]['c_qty'];

	$sendBtc_d=$sendBtc_amount-$sendBtc_fee;
 
	if($c_qty>0 || $c_qty!=''){
		$sendBtc=$c_qty;
	
	}	

	// echo $sendBtc;exit;

	//gas 가격
	


	if($mode == "1")
	{

		$date = date("Y-m-d H:i:s");
		$sql = "c_txid='$txid',c_e_date='$date',c_state='Complete' where idx='$idx'";
		$db->update($with_list, $sql);
		// exit;
		js("alert('출금 완료.');location.replace('main.php?menu=3&sub_menu=1&start=$start&ethselect_pr=$ethselect')");
	}else if($mode == "2")
	{
		
			

			$date = date("Y-m-d H:i:s");

			$sql = "c_e_date='$date',c_state='Cancel' where idx='$idx'";
			$db->update($with_list, $sql);

			js("alert('삭제되었습니다');location.replace('main.php?menu=3&sub_menu=1&start=$start&ethselect_pr=$ethselect')");
			

	}
	else if($mode == "3")
	{
		
		
			$date = date("Y-m-d H:i:s");
			$sql = "c_txid='".$txid."',c_e_date='$date',c_state='Complete' where idx='$idx'";

			
	
			$db->update($with_list, $sql);
			js("alert('Complete11.');location.replace('main.php?menu=3&sub_menu=1&start=$start&ethselect_pr=$ethselect')");
	}
?>