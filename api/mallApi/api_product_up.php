<?
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	

    $pr_img = trim($_POST["pr_img"]);
    $img1 = trim($_POST["img1"]);
    $img2 = trim($_POST["img2"]);
    $img3 = trim($_POST["img3"]);
    $img4 = trim($_POST["img4"]);
    $img5 = trim($_POST["img5"]);
    $code1 = trim($_POST["code1"]);
    $code2 = trim($_POST["code2"]);
    $code3 = trim($_POST["code3"]);
    $pname = trim($_POST["pname"]);
    $info = trim($_POST["info"]);
    $price = trim($_POST["price"]);
    $dprice = trim($_POST["dprice"]);
    $type = trim($_POST["type"]);
    $userid = trim($_POST["userid"]);
    $deId = trim($_POST["deId"]);
    $idx = trim($_POST["idx"]);
	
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
                $member_code=$custs["C_CODE"];
				if($type =="up"){

					$DB->get("select * from $product where code1='$code1' and code2='$code2' and code3='$code3'   order by code desc", $prs, $prn);

	
					if($prn=="0"){
						$ordering="001";
					}else{
						
						$ordering 			= 1+substr($prs[0]['code'], 6, 3);		
						$orderren=strlen($ordering);
				
						
						if($orderren=="1"){
							$ordering="00".$ordering;
						}else if($orderren=="2"){
							$ordering="0".$ordering;
						}
					}
					
				$fullcode = $code1.$code2.$code3.$ordering;
				$DB->get("select * from $cate where code1='$code1'  ", $prs1, $prn1);
				
				$DB->get("select * from $cate where code2='$code2'   ", $prs2, $prn1);
				
				$DB->get("select * from $cate where code3='$code3'  ", $prs3, $prn1);
				$cate_name = $prs1[0]['cate1']."--".$prs2[0]['cate2']."--".$prs3[0]['cate3'];
				
				$upsql = "	code		=:fullcode,
				code1		=:code1,
				code2		=:code2,
				code3		=:code3,
				categoty	=:cate_name,
				date			='".date("Y-m-d H:i:s")."',
				company	='',
				pname		=:pname,
				info			=:info,
				cont			=:info,
				price			=:price,
				dprice			=:dprice,
				pr_img=:pr_img,
				img1=:img1,
				img2=:img2,
				img3=:img3,
				img4=:img4,
				img5=:img5,
				img6=:img6,
				c_usercode=:member_code,
				c_userid=:userid,
				a_key='$a_key'				

				";
				$DB->insert($upsql,array("fullcode"=>$fullcode,"code1"=>$code1,"code2"=>$code2,"code3"=>$code3,"cate_name"=>$cate_name,"pname"=>$pname,"info"=>$info,"info"=>$info,"price"=>$price,"dprice"=>$dprice,"pr_img"=>$pr_img,"img1"=>$img1,"img2"=>$img2,"img3"=>$img3,"img4"=>$img4,"img5"=>$img5,"img6"=>$img6,"member_code"=>$member_code,"userid"=>$userid),"key","product");
					$result = array("result"=>"1","msg"=>"Product registration successful.");
					echo json_encode($result);
					exit;
				}else{
					$DB->get("select * from $product where idx=:idx", $prs, $prn,array("idx"=>$idx));
					if($prs["c_userid"] != $userid && $userid != "a11" ){
						$result = array("result"=>"1","msg"=>"You can only modify the products you registered.");
						echo json_encode($result);
						exit;
					}
					if($userid == "a11"){
						$div=1;
					}else{
						$div=0;
					}

					$DB->get("select * from $product where code1='$code1' and code2='$code2' and code3='$code3'   order by code desc", $prs, $prn);

	
					if($prn=="0"){
						$ordering="001";
					}else{
						
						$ordering 			= 1+substr($prs[0]['code'], 6, 3);		
						$orderren=strlen($ordering);
				
						
						if($orderren=="1"){
							$ordering="00".$ordering;
						}else if($orderren=="2"){
							$ordering="0".$ordering;
						}
					}
					
				$fullcode = $code1.$code2.$code3.$ordering;
				$DB->get("select * from $cate where code1='$code1'  ", $prs1, $prn1);
				
				$DB->get("select * from $cate where code2='$code2'   ", $prs2, $prn1);
				
				$DB->get("select * from $cate where code3='$code3'  ", $prs3, $prn1);
				$cate_name = $prs1[0]['cate1']."--".$prs2[0]['cate2']."--".$prs3[0]['cate3'];

				$upsql = "	code		=:fullcode,
				code1		=:code1,
				code2		=:code2,
				code3		=:code3,
				categoty	=:cate_name,
				date			='".date("Y-m-d H:i:s")."',
				company	='',
				pname		=:pname,
				info			=:info,
				cont			=:info,
				price			=:price,
				dprice			=:dprice,
				pr_img=:pr_img,
				img1=:img1,
				img2=:img2,
				img3=:img3,
				img4=:img4,
				img5=:img5,
				img6=:img6,
				a_key='$a_key',
				
				`div`='$div' where idx=:idx

				";
				$DB->update($upsql,array("fullcode"=>$fullcode,"code1"=>$code1,"code2"=>$code2,"code3"=>$code3,"cate_name"=>$cate_name,"pname"=>$pname,"info"=>$info,"info"=>$info,"price"=>$price,"dprice"=>$dprice,"pr_img"=>$pr_img,"img1"=>$img1,"img2"=>$img2,"img3"=>$img3,"img4"=>$img4,"img5"=>$img5,"img6"=>$img6,"idx"=>$idx),"key","product");

				$result = array("result"=>"1","msg"=>"Product update successful.");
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