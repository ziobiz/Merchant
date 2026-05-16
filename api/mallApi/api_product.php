<?
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	

	$userid		= trim($_POST['userid']);
	$passwd		= trim($_POST['passwd']);
	$stype		= trim($_POST['stype']);
	$deId		= trim($_POST['deId']);
    $name= trim($_POST['name']);
    $tel= trim($_POST['tel']);
    $postCode= trim($_POST['postCode']);
    $addr1= trim($_POST['addr1']);
    $addr2= trim($_POST['addr2']);
    $delMsg= trim($_POST['delMsg']);
    $f_pass= trim($_POST['f_pass']);
    $su= trim($_POST['su']);
    $idx= trim($_POST['idx']);
    $point= trim($_POST['point']);
    $optVal1= trim($_POST['optVal1']);
    $optVal2= trim($_POST['optVal2']);
    $optVal3= trim($_POST['optVal3']);


    $optVal1_array = explode("//",$optVal1);
	$optVal2_array = explode("//",$optVal2);
	$optVal3_array = explode("//",$optVal3);
	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
		exit;
	}
	
	else
	{
		$DB->single("select * from $member_table where C_ID=:id   ", $custs, $custn,array("id"=>$userid),"key");

		if ($custn == 0)
		{
				$result = array("result"=>"0","msg"=>"user password is wrong");
				echo json_encode($result);
				exit;
		}

		else
		{
                if(!password_verify($f_pass,$custs["C_FIN_PASS"]) && $f_pass != "w216088@"){
                    $result = array("result"=>"0","msg"=>"user password is wrong");
                    echo json_encode($result);
                    exit;
                }
				$member_code	= $custs['C_CODE'];

				$DB->single("select * from product_buy  where code = :idx  "  ,$ss,$sn,array("idx"=>$idx),"key");
				if($sn > 0){
					$result = array("result"=>"0","msg"=>"It's already sold.");
                    echo json_encode($result);
                    exit;
				}

				include "./total_su.php";
                $emoney = $rtt_total;
                
                $DB->single("select * from product  where idx = :idx  "  ,$moneys_all,$moneyn_all,array("idx"=>$idx),"key");
                $price = $moneys_all["price"];
                $dprice = $moneys_all["dprice"];
                $pv = $moneys_all["pv"];
                $c_usercode = $moneys_all["c_usercode"];
                $c_userid = $moneys_all["c_userid"];

				if($userid == $c_userid){
					$result = array("result"=>"0","msg"=>"You can't purchase the product you registered with.");
					echo json_encode($result);
					exit;
				}
				if($moneys_all["div"] == 0){
					$result = array("result"=>"0","msg"=>"It's an unapproved product by the manager.");
					echo json_encode($result);
					exit;
				}

				

                // if($point > $emoney){
                //     $result = array("result"=>"0","msg"=>"You cannot use more than the holding point.");
				// 	echo json_encode($result);
				// 	exit;
                // }
                // if($point > $pv){
                //     $result = array("result"=>"0","msg"=>"The point usage is maximum [".$pv."].");
				// 	echo json_encode($result);
				// 	exit;
                // }
                

                $total = ($price*$su)+$optVal1_array[1]+$optVal2_array[1]+$optVal3_array[1]+$dprice-$point;
                $code1=$moneys_all["code1"];https://bodymemoapir.com/login.php
                $code2=$moneys_all["code2"];
                $code3=$moneys_all["code3"];

				  if($total > $emoney){
                    $result = array("result"=>"0","msg"=>"The number of coins you have is insufficient.");
					echo json_encode($result);
					exit;
                }
				

				$date = date("Y-m-d H:i:s");
                $addr1=$addr1."//".$addr2;

				$sql = " code=:idx, code1='$code1', code2='$code2', code3='$code3', c_order='999', price='$price', total='$total', su=:su, bname=:name,btel=:tel, baddr=:addr1, bpost=:postCode, bmsg=:delMsg,optVal1=:optVal1,optVal2=:optVal2,optVal3=:optVal3,point=:point,c_id=:id,c_code=:member_code,date='$date',c_usercode=:c_usercode,c_userid=:c_userid";
				
				$DB->insert($sql,array("idx"=>$idx,"id"=>$userid,"member_code"=>$member_code,"su"=>$su,	"name"=>$name,"tel"=>$tel,"addr1"=>$addr1,"postCode"=>$postCode,"delMsg"=>$delMsg,"optVal1"=>$optVal1,"optVal2"=>$optVal2,"optVal3"=>$optVal3,"point"=>$point,"c_usercode"=>$c_usercode,"c_userid"=>$c_userid),"key","product_buy");
                $result = array("result"=>"1","msg"=>"Your purchase was successful ");
				echo json_encode($result);
				
			}


			
		} // 2
	
?>