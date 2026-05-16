<?
	include "../lib/basic_class.php";
	include "../lib/config.php";
	include "../lib/common.php";


$id 	= strtolower($_GET['id']);    
$type   = $_GET['type'];  

  	$db->get("select * from $member_table where C_ID='$id'", $custs, $custn);
	$code = $custs[0]['C_CODE'];
	$name = explode("^^",$custs[0]['C_NAME']);
	$name = $name[0].$name[1];
if ($custn == 0)
{
	echo "0";
		
}
else
{

	if ($type == "c")
	{

		if($custn < 1){
			echo("0");
		}else{
			echo $name;
		}
	}else if($type == "h"){
		
		$db->get("select * from $member_table where C_H_CODE='$code'", $custs, $custn);
		// echo $custn;
		if($custn<2){
			echo $name;
		}else{
			echo 0;
		}

	}
	else
	{
	  	$db->get("select * from $board_type where c_code='$code'", $hs, $hn);
		$up_code = $hs[0]['idx'];
	  	$db->get("select * from $board_type where c_up_code='$up_code'", $hs, $hn);
		
		
		if ($hn < 2) echo "1";
		else echo "2";
		
	}
	
}
?>
