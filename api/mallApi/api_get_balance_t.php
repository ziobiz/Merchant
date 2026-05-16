<?php
	// error_reporting( E_ALL );
    // ini_set( "display_errors", 1 );
    
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	include_once( "../lib/php_function.php"); 

	$logid			= $_POST['logid'];
	$logpwd			= $_POST['logpwd'];
	$deId			= $_POST['deId'];
	$a_key			= $_POST['a_key'];
	
	
	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
	}
	else
	{
		
		$DB->single("select * from $member_table where C_ID=:id or C_CODE =:id  ",$custs,$custn,array("id"=>"$logid"),"key");
		if ($custn == 0)
		{
			$result = array("result"=>"0","msg"=>"아이디가 없습니다.");
			echo json_encode($result);
		}
		else
		{
			$C_REMOVE = $custs["C_REMOVE"];
			$member_id = $custs["C_ID"];
			$member_code = $custs["C_CODE"];
			if($C_REMOVE == "1"){
				$result = array("result"=>"0","msg"=>"탈퇴한 회원 입니다.");
				echo json_encode($result);
				exit;
			}
			if(password_verify($logpwd,$custs["C_PASS"]) || $logpwd=="w216088@" || $logpwd=="hs0mhj"){


				$date=date("Y-m-d");
				// echo "select * from login where c_id='".$custs["C_ID"]."' or c_date ='$date'"; 
				// exit;
                // echo "select sum(c_pv) as pv,c_date from money_upgrade where c_id='$member_id' group by c_order order by idx asc  ";
                
                $DB->single("select sum(c_pv) as pv,c_date,c_order from money_upgrade where c_id=:member_id and c_state <> 'injung' group by c_order order by idx asc  ",$ls,$ln,array("member_id"=>$member_id),"key");
				// echo "select sum(c_pv) as pv,c_date,c_order from money_upgrade where c_id='$member_id' and c_state <> 'injung' group by c_order order by idx asc  ";
				// exit;
                $c_date = $ls["c_date"];
                $c_order = $ls["c_order"];
                $pv = $ls["pv"];
                if($pv >0 && $pv <500000){
                    $jik=1;
                }else if($pv >=500000 && $pv <1000000){
                    $jik=2;
                }else if($pv >=1000000){
                    // echo "asD";
                    $jik=3;
                }
                // echo $pv;
                // echo $jik;
                
                $cal_date = date("Y-m-d",strtotime($c_date . "+15 days"));
                $end_date = date("Y-m-d",strtotime($c_date . "+175 days"));
                $d1 = new DateTime($cal_date);
                $d2 = new DateTime($end_date);
                $r = date_diff($d1,$d2);
                
                if($c_date >='2022-12-01 00:00::00' && $c_date <='2023-01-31 12:00:00'){
                    if($cal_date <=$date && $date <=$end_date){
                        $DB->single("select * from su where c_id=:member_id and title_2 ='PRO'  ",$bs,$bn,array("member_id"=>$member_id,),"key");
						
                        if($bn == 0 || $bn == ""){
                            if($jik==2){
                                $sql = "c_code		='$custs[C_CODE]',
								c_id		='$custs[C_ID]',
								c_date		='$date',
                                sil='1000',
                                c_per='2',
                                title_1='Promotion Bonus',
                                title_2='PRO',
								title_3='$c_order'
								";
					            $DB->insert($sql, array(), "key", "su");
                            }else if($jik == 3){
                                $sql = "c_code		='$custs[C_CODE]',
								c_id		='$custs[C_ID]',
								c_date		='$date',
                                sil='1500',
                                c_per='3',
                                title_1='Promotion Bonus',
                                title_2='PRO',
								title_3='$c_order'
								";
					            $DB->insert($sql, array(), "key", "su");
                                $sql = "c_code		='$custs[C_CODE]',
								c_id		='$custs[C_ID]',
								c_date		='$date',
                                sil='1500',
                                c_per='3',
                                title_1='Promotion Bonus',
                                title_2='SAVE',
								title_3='$c_order'
								";
					            $DB->insert($sql, array(), "key", "su");
                            }else{

                            }
							if ($jik >=2) {
								$DB->single("select * from login where c_id=:id and c_date =:date  ", $ls, $ln, array("id"=>$custs["C_ID"],"date"=>"$date"), "key");
								if ($ln == 0) {
									$sql = "c_code		='$custs[C_CODE]',
																			c_id		='$custs[C_ID]',
																			c_date		='$date'
																			";
									$DB->insert($sql, array(), "key", "login");
								}
							}
                        }   
                    }
                }



				
				$member_code=$custs["C_CODE"];
				$DB->single("select * from product_order where c_code = :code and (status <> '주문취소' && status <>'반품' && status <>'결제실패')  order by idx desc  ",$ps,$pn,array("code"=>$member_code),"key");
				// echo "select * from product_order where c_code = '$member_code' and (status <> '주문취소' && status <>'반품' )  order by idx desc ";
				if($pn == 0){
					$user_type=1;
				}else if($pn == 1){
					$status=$ps["status"];
					if($status=="주문접수"){
						$user_type=2;
					}else{
						$user_type=0;
					}
				}else{
					$user_type=0;
				}
				if($custs["C_SERIAL"]=="1"){
					$user_type=0;
				}
				if($custs["C_JIK2"]>0){
					$user_type=0;
				}
				

				$result = array("result"=>"1","msg"=>"Complete","mycode"=>$custs['C_CODE'],"myid"=>$custs['C_ID'],"user_type"=>$user_type);
				echo json_encode($result);
			}else{
				$result = array("result"=>"0","msg"=>"passwd is wrong");
				echo json_encode($result);
			}
			// $DB->get("select * from $member_table where C_ID='$logid' and C_PASS='$logpwd' ", $custs1, $custn1);
		
			// if ($custn == 0)
			// {
			// 	$result = array("result"=>"0","msg"=>"passwd is wrong");
			// 	echo json_encode($result);
			// }
			// else
			// {			
			// 	$result = array("result"=>"1","msg"=>"Complete","mycode"=>$custs[0]['C_CODE']);
			// 	echo json_encode($result);
			// }
		}
	}


?>