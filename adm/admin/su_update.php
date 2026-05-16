<?
	include "com.php";


	$c_bfee		= trim($_POST['c_bfee']);
	$c_cfee		= trim($_POST['c_cfee']);
	$c_jfee		= trim($_POST['c_jfee']);
	$c_dfee		= trim($_POST['c_dfee']);
	$c_gfee		= trim($_POST['c_gfee']);
	$c_durl		= trim($_POST['c_durl']);
	$c_gurl		= trim($_POST['c_gurl']);
	$c_email1		= trim($_POST['c_email1']);
	$c_email2		= trim($_POST['c_email2']);
	$c_email3		= trim($_POST['c_email3']);
	$c_durlb		= trim($_POST['c_durlb']);
	$c_gurlb		= trim($_POST['c_gurlb']);
	$c_durlc		= trim($_POST['c_durlc']);
	$c_gurlc		= trim($_POST['c_gurlc']);
	$c_admintel		= trim($_POST['c_admintel']);
	$c_sendfee		= trim($_POST['c_sendfee']);

	$wfee		= trim($_POST['wfee']);
	$su_bank		= trim($_POST['su_bank']);
	$su_bank		= trim($_POST['su_bank']);
	// $pfee		= trim($_POST['pfee']);
	$wlimit		= trim($_POST['wlimit']);
	//$wplimit		= trim($_POST['wplimit']);


	$sql = "
	c_durl='$c_durl',
	c_admintel='$c_admintel',
	c_gurl='$c_gurl',
	c_durlb='$c_durlb',
	c_gurlb='$c_gurlb',
	c_durlc='$c_durlc',
	c_gurlc='$c_gurlc',
	c_bfee='$c_bfee',
	c_cfee='$c_cfee',
	c_jfee='$c_jfee',
	c_gfee='$c_gfee',
	c_email1='$c_email1',
	c_email2='$c_email2',
	c_email3='$c_email3',
	c_dfee='$c_dfee',
	c_sendfee='$c_sendfee'
	where idx='1'";



	$db->update($su_list, $sql);


	js("alert('update.');location.replace('main.php?menu=4&sub_menu=3');");

?>