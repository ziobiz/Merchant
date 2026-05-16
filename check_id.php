<?php

	include "com.php";

	$id 	= trim($_REQUEST['uid']);
	$recom01 	= trim($_REQUEST['recom01']);
	$t 	= trim($_REQUEST['t']);
	$recom02 	= trim($_REQUEST['recom02']);
	$recom03 	= trim($_REQUEST['recom03']);
	$div 	= trim($_REQUEST['div']);
	$type 	= trim($_REQUEST['type']);
	$data = "deId=e7bb77ca2517821473681d3e9fe132e54c21bdff0ef170596f0414032aac3dbc&userid=".$id."&recom01=".$recom01."&recom02=".$recom02."&recom03=".$recom03."&div=".$div."&type=".$type."&a_key=$a_key&t=$t";
	// echo $data;exit;
	// echo $api_check_id;exit;
	$ch = curl_init();
	curl_setopt ($ch, CURLOPT_URL, $api_check_id);
	curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
	curl_setopt ($ch, CURLOPT_POST, 1);
	curl_setopt ($ch, CURLOPT_POSTFIELDS, $data);
	curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
	curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
	$result = curl_exec ($ch);
	curl_close ($ch);
	echo $result;exit;
	$json_o = json_decode($result, true);
	echo $json_o['result'];
?>
