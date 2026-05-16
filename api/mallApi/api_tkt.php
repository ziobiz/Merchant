<?php
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );
include_once("../lib/basic_class.php");
include_once("../lib/config.php");
include_once("../lib/common.php");
include_once("../lib/php_function.php");

$member_id		= $_POST['user_id'];
$deId			= $_POST['deId'];


if ($deId != $store_key) {
	$result = array("result" => "0", "msg" => "deId is wrong");
	echo json_encode($result);
} else {

	$DB->single("select * from $member_table where C_ID=:id  ", $custs, $custn, array("id" => $member_id), "key");
	$member_code	= $custs['C_CODE'];
	$name			= $custs["C_NAME"];
	$email			= $custs['C_EMAIL'];
	$rcount			= $custs['C_C_CNT'];
	$lowacc			= $custs['C_C_ACC'];
	$level			= $custs['C_JIK'];
	// $rank			= $custs['C_JIK2'];
	$hand			= $custs['C_HAND'];
	$C_USD			= $custs['C_USD'];


	// API
	$eth_addr="0xETH";
	
	$eth_bal="100";
	$tkt_bal="200";

	// API
	
	$result=array("eth_addr"=>$eth_addr,"eth_bal"=>$eth_bal,"tkt_bal"=>$tkt_bal);


	echo json_encode($result);
}
