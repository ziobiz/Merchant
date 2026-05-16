<?php
	    include "class.http.php";
		include "class.EmmaSMS.php";

		 function rand_code($nc) {
			$a='0123456789';
			 $l=strlen($a)-1; $r='';
			 while($nc-->0) $r.=$a{mt_rand(0,$l)};
			 return $r;
		 }


		$rand = rand_code(6);
		$sms_id = "icopay83";
		$sms_passwd = "re02468**!!";
		$sms_type = "L";
		$sms_to = $phone;
		$sms_from = "010-7777-0735";
		$sms_date = "0";
		$sms_msg = $message;

		$sms = new EmmaSMS();
		$sms->login($sms_id, $sms_passwd);
		$ret = $sms->send($sms_to, $sms_from, $sms_msg, $sms_date, $sms_type);

        //$sms_msg = json_decode($ret,true);

		echo $rand;

?>