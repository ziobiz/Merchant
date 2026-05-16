<?
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	include_once( "../lib/php_function.php"); 

	$Type	= htmlspecialchars(addslashes($_POST['Type']));
	$user_id	=htmlspecialchars(addslashes( $_POST['userid']));
	$user_id	=htmlspecialchars(addslashes( $_POST['user_id']));
	$deId	= htmlspecialchars(addslashes($_POST['deId']));
	$name= htmlspecialchars(addslashes($_POST['name']));
	$zip= htmlspecialchars(addslashes($_POST['zip']));
	$addr= htmlspecialchars(addslashes($_POST['addr']));
	$addr2= htmlspecialchars(addslashes($_POST['addr2']));
	$phone= htmlspecialchars(addslashes($_POST['phone']));
	$su= htmlspecialchars(addslashes($_POST['su']));
	$idx= htmlspecialchars(addslashes($_POST['idx']));

	
	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
	}
	else
	{
		
		$DB->single("select * from $member_table where C_ID=:id", $custs, $custn,array("id"=>$user_id),"key");
		$member_code = $custs['C_CODE'];
		$C_ZIP=$custs["C_ZIP"];
		$DB->single("select * from $su_list", $infos, $infon, array(), "key");

		$c_tprice = $infos["c_tprice"];


		$data_list = array();
		
	
		if ($Type == "view")
		{
			$k = 0;
			$idx = $_POST["idx"];
			
			$sql = "select * from action where idx=:idx order by idx asc";
			$DB->get($sql, $sells, $selln,array("idx"=>$idx),"key");

			$sql = "select sum(c_price) as total from auctionList where pidx=:idx ";
			$DB->get($sql, $as, $an,array("idx"=>$idx),"key");
			$totalPrice =$as[0]["total"];

			for($i=0;$i<$selln;$i++)
			{
				$data_list[$k]=$sells[$i];
				$data_list[$k]["totalPrice"]=$totalPrice;
				$k++;
			}
			// $data_list["totalPrice"]=$totalPrice;

	
			echo json_encode($data_list);
		
		}else if ($Type == "auctionList")
		{
			$k = 0;
			$idx = $_POST["idx"];
			// echo "d";exit;
			$sql = "select a.*,b.pname from auctionList as a left join action as b on a.pidx=b.idx where a.c_code=:member_code ";
			// print_r($_POST);
			$DB->get($sql, $sells, $selln,array("member_code"=>$member_code),"key");
			

			for($i=0;$i<$selln;$i++)
			{
				$data_list[$k]=$sells[$i];
				
				$k++;
			}
			// $data_list["totalPrice"]=$totalPrice;

	
			echo json_encode($data_list);
		
		}else if($Type == "auction"){
			$sql = "select * from action where idx=:idx ";
			$DB->get($sql, $sells, $selln,array("idx"=>$idx),"key");
			if($selln == 0){
				$result = array("result"=>"0","msg"=>"Please try again.");
				echo json_encode($result);
				exit;
			}
			if($sells[0]["div"] == 0){
				$result = array("result"=>"0","msg"=>"It's a product waiting for registration.");
				echo json_encode($result);
				exit;
			}
			$c_tprice = $c_tprice;
			// print_r($sells);
			$c_price = $sells[0]["price"];
			$maxPrice = $sells[0]["maxPrice"];
			
			$idx = $sells[0]["idx"];
			$sql = "select sum(c_price) as total from auctionList where pidx=:idx ";
			$DB->get($sql, $as, $an,array("idx"=>$idx),"key");
			$totalPrice =$as[0]["total"];
			if($maxPrice == $totalPrice){
				$result = array("result"=>"0","msg"=>"The recruitment amount has been collected.");
				echo json_encode($result);
				exit;
			}
			
			if($maxPrice < $totalPrice+($c_price*$su)){
				$result = array("result"=>"0","msg"=>"The recruitment amount has exceeded.");
				echo json_encode($result);
				exit;
			}
			$k=0;
			
			for($i=0; $i<$su;$i++){
				
				$c_rand = sprintf('%06d',rand(000000,999999));

				
				$sql = "select sum(c_price) as total from auctionList where pidx=:idx ";
				$DB->get($sql, $as, $an,array("idx"=>$idx),"key");
				$totalPrice =$as[0]["total"];
				$c_qty = floor(($c_price/$c_tprice)*10000)/10000;
				if($maxPrice < $totalPrice+($c_price)){
					break;
				}
				
				$c_date = date("Y-m-d H:i:s");
				$DB->insert( "pidx=:idx,c_code=:member_code, c_userid=:user_id, c_price=:c_price, c_qty=:c_qty, c_coinprice=:c_tprice, c_rand=:c_rand, c_date=:c_date,c_zip=:zip,c_addr=:addr,c_addr2=:addr2,c_name=:name,c_phone=:phone",array( "idx"=>$idx, "member_code"=>$member_code, "user_id"=>$user_id, "c_price"=>$c_price, "c_qty"=>$c_qty, "c_tprice"=>$c_tprice, "c_rand"=>$c_rand, "c_date"=>$c_date,"zip"=>$zip,"addr"=>$addr,"addr2"=>$addr2,"name"=>$name,"phone"=>$phone),"key","auctionList");
				$k++;

			}
			if($C_ZIP == ""){

				$query="C_ZIP=:zip,C_ADDR=:addr,C_ADDR2=:addr2 where C_CODE = :member_code";
				$DB->update($query,array("zip"=>$zip,"addr"=>$addr,"addr2"=>$addr2,"member_code"=>$member_code),"key",$member_table);
			}
			$result = array("result"=>"1","msg"=>"A total of $k applications have been received.");
			echo json_encode($result);
			exit;
			// idx, pidx, c_code, c_userid, c_price, c_qty, c_coinprice, c_rand, c_date, c_div
		}

		
}




?>