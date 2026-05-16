<?
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );

	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	include_once( "../lib/php_function.php"); 

	
	$deId		= $_POST['deId'];
	$userid		= $_POST['userid'];

	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
	}
	else
	{
		

	
		

		$DB->single("select * from $member_table where C_CODE=:code   ", $rs, $rn,array("code"=>$userid),"key");

		



		$i = 0;
		$maketree = array();
		$textdata = array();
		$mymm_code = "";
		$check_my_pos = "a";

		
		$now = date('Y-m-d H:i:s',time());

        $sdate=date("Y-m-01 00:00:00");
        $edate=date("Y-m-t 23:59:59");

        $sdate2=date('Y-m-01 H:i:s',strtotime($now."-1 month"));
        $edate2=date('Y-m-t H:i:s',strtotime($now."-1 month"));

        $DB->single("select sum(totalPrice) as totalPrice,sum(totalJp) as totalJp from product_order where c_code = :code     ",$buys,$buyn,array("code"=> $userid),"key");
        $totalPrice=$buys["totalPrice"];
        $totalJp=$buys["totalJp"];

        $DB->single("select sum(totalPrice) as totalPrice,sum(totalJp) as totalJp from product_order where c_code = :code   and (c_date >='$sdate' and c_date <='$edate')",$p_buys,$p_buyn,array("code"=> $userid),"key");
        $p_totalPrice=$p_buys["totalPrice"];
        $p_totalJp=$p_buys["totalJp"];

        $DB->single("select sum(totalPrice) as totalPrice,sum(totalJp) as totalJp from product_order where c_code = :code   and (c_date >='$sdate2' and c_date <='$edate2')",$n_buys,$n_buyn,array("code"=> $userid),"key");
        
        $n_totalPrice=$n_buys["totalPrice"];
        $n_totalJp=$n_buys["totalJp"];
        if($totalPrice== "" || $totalPrice <=0){
            $totalPrice=0;
        }
        if($totalJp== "" || $totalJp <=0){
            $totalJp=0;
        }
        if($p_totalPrice== "" || $p_totalPrice <=0){
            $p_totalPrice=0;
        }
        if($p_totalJp== "" || $p_totalJp <=0){
            $p_totalJp=0;
        }
        if($n_totalPrice== "" || $n_totalPrice <=0){
            $n_totalPrice=0;
        }
        if($n_totalJp        == "" || $n_totalJp <=0){
            $n_totalJp=0;
        }
		$stype=0;
		
		$maketree2[0] = $rs['C_CODE'].",".$rs['C_ID'].",".$rs['C_C_CODE'].",".$rs['C_JIK'].",".$rs['C_DATE'].",".$rs['C_NAME'].",".$s_total.",".$stype.",0".",".$totalPrice.",".$totalJp.",".$p_totalPrice.",".$p_totalJp.",".$n_totalPrice.",".$n_totalJp.",".$rs['C_JIK2'];



		$pos = count($maketree2);
		$cnt = count($maketree2);
		$check_cnt = 0;
		$grade = 0;
		for ($j=0;$j<$cnt;$j++)
		{
			
			$temp = explode(",",$maketree2[$j]);
			
			$my_idx= $temp[0];
			$leg_step = $temp[8]+ 1;
		
			if ($my_idx != "")
			{
			
			$DB->get("select * from $member_table where C_C_CODE='$my_idx'  ",$updatas, $updatan);


				for ($ii=0;$ii<$updatan;$ii++)
				{
    
                    $DB->single("select sum(totalPrice) as totalPrice,sum(totalJp) as totalJp from product_order where c_code = :code      ",$buys,$buyn,array("code"=> $updatas[$ii]['C_CODE']),"key");
                    $totalPrice=$buys["totalPrice"];
                    $totalJp=$buys["totalJp"];
    
                    $DB->single("select sum(totalPrice) as totalPrice,sum(totalJp) as totalJp from product_order where c_code = :code    and (c_date >='$sdate' and c_date <='$edate')",$p_buys,$p_buyn,array("code"=> $updatas[$ii]['C_CODE']),"key");
                    $p_totalPrice=$p_buys["totalPrice"];
                    $p_totalJp=$p_buys["totalJp"];
    
                    $DB->single("select sum(totalPrice) as totalPrice,sum(totalJp) as totalJp from product_order where c_code = :code    and (c_date >='$sdate2' and c_date <='$edate2')",$n_buys,$n_buyn,array("code"=> $updatas[$ii]['C_CODE']),"key");
                    $n_totalPrice=$n_buys["totalPrice"];
                    $n_totalJp=$n_buys["totalJp"];
                    if($totalPrice== "" || $totalPrice <=0){
                        $totalPrice=0;
                    }
                    if($totalJp== "" || $totalJp <=0){
                        $totalJp=0;
                    }
                    if($p_totalPrice== "" || $p_totalPrice <=0){
                        $p_totalPrice=0;
                    }
                    if($p_totalJp== "" || $p_totalJp <=0){
                        $p_totalJp=0;
                    }
                    if($n_totalPrice== "" || $n_totalPrice <=0){
                        $n_totalPrice=0;
                    }
                    if($n_totalJp        == "" || $n_totalJp <=0){
                        $n_totalJp=0;
                    }
					$maketree2 [$pos] = $updatas[$ii]['C_CODE'].",".$updatas[$ii]['C_ID'].",".$updatas[$ii]['C_C_CODE'].",".$updatas[$ii]['C_JIK'].",".$updatas[$ii]['C_DATE'].",".$updatas[$ii]['C_NAME'].",".$s_total.",".$stype.",".$leg_step.",".$totalPrice.",".$totalJp.",".$p_totalPrice.",".$p_totalJp.",".$n_totalPrice.",".$n_totalJp.",".$updatas[$ii]['C_JIK2'];
					
	
					$pos++;	
			
				}
			}

			$cnt = count($maketree2);
					if ($leg_step == 6) break;
		}

		echo json_encode($maketree2);


	}


?>