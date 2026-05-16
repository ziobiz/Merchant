<?
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	include_once( "../lib/php_function.php");

	$Type	= $_POST['Type'];
	$deId	= $_POST['deId'];
	$user_id= $_POST['userid'];
	$date = $_POST["date"];
	$idx=$_POST["idx"];
	$name=$_POST["name"];
	$tel=$_POST["hand"];
	$zip=$_POST["zip"];
	$addr=$_POST["addr"];
	$addr2=$_POST["addr2"];
	$email=$_POST["email"];
	$Type=$_POST["type"];
	$order=$_POST["order"];
	// echo $Type;exit;
	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
	}
	else
	{

		$DB->single("select * from $member_table where C_ID=:id  ", $custs, $custn,array("id"=>$user_id),"key");
		$member_code = $custs['C_CODE'];



		$data_list = array();


		if ($Type == "reg")
		{
			$query ="
			name=:name, tel=:tel, zip=:zip, addr=:addr, addr2=:addr2, email=:email, user_code=:user_code, user_id=:user_id
			";
			$DB->insert($query,array("name"=>$name,"tel"=>$tel,"zip"=>$zip,"addr"=>$addr,"addr2"=>$addr2,"email"=>$email,"user_code"=>$member_code,"user_id"=>$user_id),"key","customers");

			$result = array("result"=>1,"msg"=>"소비자 등록 완료");
			echo json_encode($result,true);
			exit;


		}else if ($Type == "boardReg")
		{
			$userid = htmlspecialchars(addslashes($_POST["userid"]));
			$country = htmlspecialchars(addslashes($_POST["country"]));
			$title = htmlspecialchars(addslashes($_POST["title"]));
			$cont = htmlspecialchars(addslashes($_POST["cont"]));
			$file1 = htmlspecialchars(addslashes($_POST["file1"]));
			$file2 = htmlspecialchars(addslashes($_POST["file2"]));
			$file3 = htmlspecialchars(addslashes($_POST["file3"]));
			$type = htmlspecialchars(addslashes($_POST["type"]));
			$a_key = htmlspecialchars(addslashes($_POST["a_key"]));
			$gubun = htmlspecialchars(addslashes($_POST["gubun"]));
			$date= date("Y-m-d H:i:s");
			$query ="
			country='$country',
			gubun='$gubun',
			title='$title',
			mtext='$mtext',
			content='$cont',
			file1='$file1',
			file2='$file2',
			file3='$file3',
			writer='$userid',

			date='$date',
			c_popup='0',
			a_key='$a_key'

			";
			$DB->insert($query,array(),"key","board");

			$DB->single("ANALYZE TABLE `board`;",$rs,$rn);
			$DB->get("SELECT AUTO_INCREMENT FROM information_schema.tables WHERE table_name = 'board' AND table_schema = DATABASE( ) ;",$ls,$ln);
			$ai = $ls[0]["AUTO_INCREMENT"]-1;

			$sql = "idx2 = '$ai' where idx = '$ai'";

			$DB->update($sql,array("ai"=>$ai),"key","board");

			$result = array("result"=>1,"msg"=>"1:1문의 등록 완료");
			echo json_encode($result,true);
			exit;


		}else if($Type =="userview"){
			$code = $_POST["code"];

			$DB->get("select * from cust_member where C_CODE=:code  ",$rs,$rn,array("code"=>$code),"key");
			$C_C_CODE=$rs[0]["C_C_CODE"];
			$DB->get("select * from cust_member where C_CODE=:C_C_CODE  ",$ss,$sn,array("C_C_CODE"=>$C_C_CODE),"key");
			// print_r($ss);
			$result=$rs;
			$result[0]["C_C_NAME"]=$ss[0]["C_NAME"];
			echo json_encode($result);
			exit;
		}else if($Type =="promod"){
			$r_name = $_POST["r_name"];
			$r_tel1 = $_POST["r_tel1"];
			$r_tel2 = $_POST["r_tel2"];
			$r_tel3 = $_POST["r_tel3"];
			$r_zip = $_POST["r_zip"];
			$r_addr = $_POST["r_addr"];
			$r_addr2 = $_POST["r_addr2"];
			$r_msg = $_POST["r_msg"];
			$order_code = $_POST["order_code"];
			$r_tel=$r_tel1."-".$r_tel2."-".$r_tel3;

			$DB->get("select * from product_order where order_code=:order_code and c_code='$member_code'  ",$rs,$rn,array("order_code"=>$order_code),"key");
			if($rn == 0){
				$result = array("result"=>0,"msg"=>"주문서 정보가 확인되지않습니다");
				echo json_encode($result,true);
				exit;
			}
			if($rs[0]["status"] != "주문접수"){
				$result = array("result"=>0,"msg"=>"주문접수 상태에서만 배송지 변경이 가능합니다");
				echo json_encode($result,true);
				exit;
			}
			$DB->update("r_name=:r_name,r_tel=:r_tel,r_zip=:r_zip,r_addr=:r_addr,r_addr2=:r_addr2,r_msg=:r_msg where order_code=:order_code and c_code ='$member_code'",array("r_name"=>$r_name,"r_tel"=>$r_tel,"r_zip"=>$r_zip,"r_addr"=>$r_addr,"r_addr2"=>$r_addr2,"order_code"=>$order_code,"r_msg"=>$r_msg),"key","product_order");



			$result = array("result"=>1,"msg"=>"배송지 변경 완료");
				echo json_encode($result,true);
				exit;
		}
		else if($Type =="cancle"){


			$DB->get("select * from product_order where order_code=:order and c_code='$member_code'  ",$rs,$rn,array("order"=>$order),"key");
			if($rn == 0){
				$result = array("result"=>0,"msg"=>"주문서 정보가 확인되지않습니다");
				echo json_encode($result,true);
				exit;
			}
			if($rs[0]["status"] != "주문접수"){
				$result = array("result"=>0,"msg"=>"주문접수 상태에서만 취소가 가능합니다");
				echo json_encode($result,true);
				exit;
			}
			$DB->update("status='주문취소' where order_code=:order and c_code ='$member_code'",array("order"=>$order),"key","product_order");
			$DB->update("status='주문취소' where c_order=:order and c_code ='$member_code'",array("order"=>$order),"key","product_buy");



			$result = array("result"=>1,"msg"=>"주문상태 변경 완료");
				echo json_encode($result,true);
				exit;
		}
		else if ($Type == "rec")
		{
			$m_contury = $_POST["m_contury"];
			$direct = $_POST["direct"];
			$jik			 = $_POST["jik"];
			$C_C_CODE=$custs['C_C_CODE'];
			$DB->get("select * from $member_table where C_C_CODE=:member_code  ", $custs, $custn,array("member_code"=>$member_code),"key");
			$i=0;
			$result=array();
			foreach ($custs as $key => $value) {
				$C_C_CODE2=$value['C_CODE'];

				$result[$i] =$value;
				if($direct==1){continue;}
				$DB->get("select * from $member_table where C_C_CODE=:C_C_CODE2  ", $cs, $cn,array("C_C_CODE2"=>$C_C_CODE2),"key");
				foreach ($cs as $k => $v) {
					$i++;
					$result[$i] =$v;
					if($direct==2){continue;}

					$C_C_CODE3=$v['C_CODE'];
					$DB->get("select * from $member_table where C_C_CODE=:C_C_CODE3  ", $css, $cnn,array("C_C_CODE3"=>$C_C_CODE3),"key");
					foreach ($css as $kk => $vv) {
						$i++;
						$result[$i] =$vv;
						if($direct==3){continue;}
					}
				}
				$i++;

			}

			echo json_encode($result,true);
			exit;


		}
		else if($Type == "list"){
			// echo "Asd";
			$num= htmlspecialchars(addslashes($_POST["num"]));
			$sdate= htmlspecialchars(addslashes($_POST["sdate"]));
			$edate= htmlspecialchars(addslashes($_POST["edate"]));
			if($num != ""){
				$addLimit="limit ".$num;
			}


			$sql = "select * from customers where user_code ='$member_code' and (date >='$sdate' and date <='$edate')   order by idx desc $addLimit";

			$DB->get($sql, $sells, $selln,array(),"key");
			for($i=0;$i<$selln;$i++)
			{
				$shop_array[$i] = array($sells[$i]);
			}

			echo json_encode($shop_array);

		}else if($Type == "payList"){
			// echo "Asd";
			$num= htmlspecialchars(addslashes($_POST["num"]));
			$sdate= htmlspecialchars(addslashes($_POST["sdate"]));
			$edate= htmlspecialchars(addslashes($_POST["edate"]));
			$page= htmlspecialchars(addslashes($_POST["page"]));
			$key= htmlspecialchars(addslashes($_POST["key"]));

			if($page == ""){
				$page=1;
			}else{
				$page=$page;
			}
			if($key != ""){
				$addQuery=" and name LIKE '%$key%' ";
			}
			$sql = "select * from customers where user_code ='$member_code'   $addQuery  order by idx desc";

			$DB->get($sql, $ts, $tn,array(),"key");
			$total_record= $tn;
			$list = 3;
			$block_cnt = 5;
			$block_num = ceil($page / $block_cnt);
			$block_start = (($block_num - 1) * $block_cnt) + 1; // 블록의 시작 번호  ex) 1,6,11 ...
			$block_end = $block_start + $block_cnt - 1; // 블록의 마지막 번호 ex) 5,10,15 ...


			$total_page = ceil($total_record / $list);
			if($block_end > $total_page){
				$block_end = $total_page;
			}
			$total_block = ceil($total_page / $block_cnt);
			$page_start = ($page - 1) * $list;

				/* 게시글 정보 가져오기  */



			$sql = "select * from customers where user_code ='$member_code'   $addQuery  order by idx desc  LIMIT $page_start, $list";
			// echo $sql;
			$DB->get($sql, $sells, $selln,array(),"key");
			for($i=0;$i<$selln;$i++)
			{
				$shop_array["list"][$i] = $sells[$i];

			}
			$shop_array["total"]=$tn;
			$shop_array["page"]=$page;
			$shop_array["block_start"]=$block_start;
			$shop_array["block_end"]=$block_end;
			$shop_array["total_page"]=$total_page;

			echo json_encode($shop_array);

		}else if($Type == "delList"){
			// echo "Asd";
			$num= htmlspecialchars(addslashes($_POST["num"]));
			$sdate= htmlspecialchars(addslashes($_POST["sdate"]));
			$edate= htmlspecialchars(addslashes($_POST["edate"]));
			$page= htmlspecialchars(addslashes($_POST["page"]));
			$key= htmlspecialchars(addslashes($_POST["key"]));

			if($page == ""){
				$page=1;
			}else{
				$page=$page;
			}
			if($key != ""){
				$addQuery=" and name LIKE '%$key%' ";
			}
			$sql = "select * from product_order where c_code ='$member_code'   $addQuery  order by idx desc";

			$DB->get($sql, $ts, $tn,array(),"key");
			$total_record= $tn;
			$list = 3;
			$block_cnt = 5;
			$block_num = ceil($page / $block_cnt);
			$block_start = (($block_num - 1) * $block_cnt) + 1; // 블록의 시작 번호  ex) 1,6,11 ...
			$block_end = $block_start + $block_cnt - 1; // 블록의 마지막 번호 ex) 5,10,15 ...


			$total_page = ceil($total_record / $list);
			if($block_end > $total_page){
				$block_end = $total_page;
			}
			$total_block = ceil($total_page / $block_cnt);
			$page_start = ($page - 1) * $list;

				/* 게시글 정보 가져오기  */



			$sql = "select * from product_order where c_code ='$member_code'   $addQuery  order by idx desc  LIMIT $page_start, $list";
			// echo $sql;
			$DB->get($sql, $sells, $selln,array(),"key");
			for($i=0;$i<$selln;$i++)
			{
				$shop_array["list"][$i] = $sells[$i];

			}
			$shop_array["total"]=$tn;
			$shop_array["page"]=$page;
			$shop_array["block_start"]=$block_start;
			$shop_array["block_end"]=$block_end;
			$shop_array["total_page"]=$total_page;

			echo json_encode($shop_array);

		}


}




?>