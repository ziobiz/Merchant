<?
	include "com.php";

	$user_id	= strtolower($_POST['user_id']);
	$total	= $_POST['total'];
	$txid	= $_POST['txid'];
	$iidx	= $_POST['iidx'];
	$coins = $_POST['coins'];
	$c_state = $_POST['c_state'];

	$db->get("select * from $member_table where C_ID='$user_id'", $rs, $rn);

	if ($rn ==0)
	{js("alert('회원ID를 확인하세요.');location.replace('main.php?menu=3&sub_menu=4');");}
	else
	{
		$code = $rs[0]['C_CODE'];
		$date = $_POST['bdate'];
		$C_ETH = $rs[0]['C_ETH'];
		$C_ETH_PATH = $rs[0]['C_ETH_PATH'];
		$C_CTL = $rs[0]['C_CTL'];
		$C_CTL_PK = $rs[0]['C_CTL_PK'];
		



		


		$amount = $total;
		 if($c_state=="1" && $coins=="rtt"){
			
			

			if($amount>0){
						   
				

				$data = "fromaddress=".$C_CTL."&pr_key=".$C_CTL_PK."&toaddress=".$masterTronAd."&amount=".$amount."&contract=".$ctl_contract;


			
				$ch = curl_init();
				curl_setopt ($ch, CURLOPT_URL, $tron_token_send);
				curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
				curl_setopt ($ch, CURLOPT_POST, 1);
				curl_setopt ($ch, CURLOPT_POSTFIELDS, $data);
				curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
				curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
				$result = curl_exec ($ch);
				//echo $result;exit;
				curl_close ($ch);

				$charge_eth = json_decode($result,true);



				if ($charge_eth['txid'] == "" || $charge_eth['txid'] == "0")
				{
					$tools->alertJavaGo("Fail","main.php?menu=3&sub_menu=4");	
				}
				else
				{
					$date_now = date('Y-m-d H:i:s');

					//매출등록
					$sql = "e_date		='$date_now',
							c_qty		='$total',
							c_state		='$c_state',
							c_type		='$coins',
							c_txid      ='".$charge_eth['txid']."' where idx='$iidx'";

					$db->update($charge_list, $sql);

					js("alert('입금내역 수정을 완료하였습니다.');location.replace('main.php?menu=3&sub_menu=4');");
				}
			}else{
				$tools->alertJavaGo("fail","main.php?menu=3&sub_menu=4");	
			}
		}else{

			//매출등록
			$sql = "c_qty		='$total',
					c_type		='$coins',
					c_txid		='$txid',
					c_state		='$c_state'
					where idx='$iidx'";

			$db->update($charge_list, $sql);

			js("alert('입금내역 수정을 완료하였습니다.');location.replace('main.php?menu=3&sub_menu=4');");
		}
		
	}
?>