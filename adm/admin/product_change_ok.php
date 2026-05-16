<?
// phpinfo();exit;
  ini_set("upload_max_filesize","30M");
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );
// print_r($_POST);exit;

	include "com.php";
	// phpinfo();exit;


// 	error_reporting( E_ALL );
//   ini_set( "display_errors", 1 );

	function fileUpload($val,$old){

		$file_dir = $_SERVER["DOCUMENT_ROOT"]."/upload";
		if(!is_dir($file_dir))
		{
			@mkdir($file_dir);
		}
		else
		{
			`chmod -R 707 $file_dir`;
		}


		$fileupdate = "";
			if(empty($_FILES[$val]['name']))
			{
				return "";
			}
			else
			{
				$filename = $_FILES[$val]['name'];
				$randNum = rand(1000,9999);
				$fileNameSecond = date("YmdHismm");

				$file_size = $_FILES[$val]['size'];

				$file_max_size = 20*1024*1024;

				if($file_size > $file_max_size)
				{
					js("alert('그림크기는 20MByte 를 초과할수 없습니다');history.back()");
					exit;
				}

				$file_name = $_FILES[$val]['name'];
				$file_name = $_FILES[$val]['name'];

				$file_ext = substr(strrchr($file_name,"."),1,strlen(strrchr($file_name,".")));

				if(strtolower($file_ext) != "jpg" && strtolower($file_ext) != "png" && strtolower($file_ext) != "gif" && strtolower($file_ext) != "bmp" && strtolower($file_ext) != "jpeg")
				{
					js("alert('그림은 jpg,jpeg,gif,bmp,png 만 가능합니다');history.back()");
				}

				$imgShort = $file_dir."/".$fileNameSecond.$randNum.".".$file_ext;
				if(file_exists($imgShort))
				{
					unlink($imgShort);
				}
				else
				{
					copy($_FILES[$val]['tmp_name'],$imgShort);
					unlink($_FILES[$val]['tmp_name']);
					if($old != ""){
						unlink($file_dir."/".$old);
					}
					return $fileNameSecond.$randNum.".".$file_ext;

				}
			}


	}

	$idx = $_POST["idx"];

	$code1 = $_POST['code1'];
	$code2 = $_POST['code2'];
	$code3 = $_POST['code3'];
	$div = $_POST['div'];
	$fullcode = $_POST['fullcode'];
	$old_attachment = $_POST["old_attachment"];
	$old_attachment1 = $_POST["old_attachment1"];
	$old_attachment2 = $_POST["old_attachment2"];
	$old_attachment3 = $_POST["old_attachment3"];
	$old_attachment4 = $_POST["old_attachment4"];
	$old_attachment5 = $_POST["old_attachment5"];
	$old_attachment6 = $_POST["old_attachment6"];
	$old_attachment7 = $_POST["old_attachment7"];
	$old_attachment8 = $_POST["old_attachment8"];
	$old_attachment9 = $_POST["old_attachment9"];
	$old_attachment10 = $_POST["old_attachment10"];
	$old_attachment11 = $_POST["old_attachment11"];
	$old_attachment12 = $_POST["old_attachment12"];
	$old_attachment13 = $_POST["old_attachment13"];
	$old_attachment14 = $_POST["old_attachment14"];



	$del_attachment = $_POST["del_attachment"];
	$del_attachment1 = $_POST["del_attachment1"];
	$del_attachment2 = $_POST["del_attachment2"];
	$del_attachment3 = $_POST["del_attachment3"];
	$del_attachment4 = $_POST["del_attachment4"];
	$del_attachment5 = $_POST["del_attachment5"];
	$del_attachment6 = $_POST["del_attachment6"];
	$del_attachment7 = $_POST["del_attachment7"];
	$del_attachment8 = $_POST["del_attachment8"];
	$del_attachment9 = $_POST["del_attachment9"];
	$del_attachment10 = $_POST["del_attachment10"];
	$del_attachment11 = $_POST["del_attachment11"];
	$del_attachment12 = $_POST["del_attachment12"];
	$del_attachment13 = $_POST["del_attachment13"];
	$del_attachment14 = $_POST["del_attachment14"];


	$jaego = $_POST["jaego"];
	$lot = $_POST["lot"];
	$video = $_POST["video"];
	$pv10 = $_POST["pv10"];
	$pv20 = $_POST["pv20"];
	$pv30 = $_POST["pv30"];
	$c_set = $_POST["c_set"];
	$jikview = $_POST["jikview"];
	// $real_set = explode(",",$_POST["real_set"]);
	// $real_count = explode(",",$_POST["real_count"]);
if ($c_set == 1) {
    $real_count=$_POST["real_count"];
    $set_product=$real_count;
}
	// print_r($real_set);
	// echo "<br>";
	// print_r($real_count);

	// // exit;
	// $set_product="";
	// for($i=0;$i<count($real_set);$i++){
	// 	if($i ==0){
	// 		$set_product=$real_set[$i]."//".$real_count[$i];
	// 	}else{
	// 		$set_product=$real_set[$i]."//".$real_count[$i]."^&^".$set_product;
	// 	}

	// }
	// echo "<br>";
	// print_r($set_product);
	// exit;




	$db->get("select * from product where code1='$code1' and code2='$code2' and code3='$code3' order by code desc", $prs, $prn);
	// var_dump($ordering); exit;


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

	$db->get("ANALYZE TABLE `product`;",$rs,$rn);
	$db->get("SELECT AUTO_INCREMENT FROM information_schema.tables WHERE table_name = 'product' AND table_schema = DATABASE( ) ;",$ls,$ln);
	$ai = $ls[0]["AUTO_INCREMENT"]-1;
	$default=10000;
	$fullcode = $default+$ai;


	$db->get("select * from $cate where code1='$code1'", $prs1, $prn1);
	$db->get("select * from $cate where code2='$code2'", $prs2, $prn1);
	$db->get("select * from $cate where  code3='$code3'", $prs3, $prn1);
	$cate_name = $prs1[0]['cate1'];

	$file_dir = $_SERVER["DOCUMENT_ROOT"]."/upload";
	if($_FILES["attachment"]['tmp_name'] == ""){
		if($del_attachment == 1){
			$pr_img="";

			if($old_attachment != ""){
				@unlink($file_dir."/".$old_attachment);
			}
		}else{
			$pr_img=$old_attachment;
		}

	}else{
		$pr_img = fileUpload("attachment",$old_attachment);
	}


	if($_FILES["attachment1"]['tmp_name'] == ""){
		if($del_attachment1 == 1){
			$img1="";

			if($old_attachment1 != ""){

				@unlink($file_dir."/".$old_attachment1);
			}
		}else{
			$img1=$old_attachment1;
		}

	}else{
		$img1 = fileUpload("attachment1",$old_attachment1);
	}
	if($_FILES["attachment2"]['tmp_name'] == ""){
		if($del_attachment2 == 1){
			$img2="";

			if($old_attachment2 != ""){
				@unlink($file_dir."/".$old_attachment2);
			}
		}else{
			$img2=$old_attachment2;
		}

	}else{
		$img2 = fileUpload("attachment2",$old_attachment2);
	}
	if($_FILES["attachment3"]['tmp_name'] == ""){
		if($del_attachment3 == 1){
			$img3="";

			if($old_attachment3 != ""){
				@unlink($file_dir."/".$old_attachment3);
			}
		}else{
			$img3=$old_attachment3;
		}

	}else{
		$img3 = fileUpload("attachment3",$old_attachment3);
	}
	if($_FILES["attachment4"]['tmp_name'] == ""){
		if($del_attachment4 == 1){
			$img4="";

			if($old_attachment4 != ""){
				@unlink($file_dir."/".$old_attachment4);
			}
		}else{
			$img4=$old_attachment4;
		}

	}else{
		$img4 = fileUpload("attachment4",$old_attachment4);
	}
	if($_FILES["attachment5"]['tmp_name'] == ""){
		if($del_attachment5 == 1){
			$img5="";

			if($old_attachment5 != ""){
				@unlink($file_dir."/".$old_attachment5);
			}
		}else{
			$img5=$old_attachment5;
		}

	}else{
		$img5 = fileUpload("attachment5",$old_attachment5);
	}
	if($_FILES["attachment6"]['tmp_name'] == ""){
		if($del_attachment6 == 1){
			$img6="";

			if($old_attachment6 != ""){
				@unlink($file_dir."/".$old_attachment6);
			}
		}else{
			$img6=$old_attachment6;
		}

	}else{
		$img6 = fileUpload("attachment6",$old_attachment6);
	}

	if($_FILES["attachment7"]['tmp_name'] == ""){
		if($del_attachment7 == 1){
			$img7="";

			if($old_attachment7 != ""){
				@unlink($file_dir."/".$old_attachment7);
			}
		}else{
			$img7=$old_attachment7;
		}

	}else{
		$img7 = fileUpload("attachment7",$old_attachment7);
	}

	if($_FILES["attachment8"]['tmp_name'] == ""){
		if($del_attachment8 == 1){
			$img8="";

			if($old_attachment8 != ""){
				@unlink($file_dir."/".$old_attachment8);
			}
		}else{
			$img8=$old_attachment8;
		}

	}else{
		$img8 = fileUpload("attachment8",$old_attachment8);
	}
	if($_FILES["attachment9"]['tmp_name'] == ""){
		if($del_attachment9 == 1){
			$img9="";

			if($old_attachment9 != ""){
				@unlink($file_dir."/".$old_attachment9);
			}
		}else{
			$img9=$old_attachment9;
		}

	}else{
		$img9 = fileUpload("attachment9",$old_attachment9);
	}
	if($_FILES["attachment10"]['tmp_name'] == ""){
		if($del_attachment10 == 1){
			$img10="";

			if($old_attachment10 != ""){
				@unlink($file_dir."/".$old_attachment10);
			}
		}else{
			$img10=$old_attachment10;
		}

	}else{
		$img10 = fileUpload("attachment10",$old_attachment10);
	}
	if($_FILES["attachment11"]['tmp_name'] == ""){
		if($del_attachment11 == 1){
			$img11="";

			if($old_attachment11 != ""){
				@unlink($file_dir."/".$old_attachment11);
			}
		}else{
			$img11=$old_attachment11;
		}

	}else{
		$img11 = fileUpload("attachment11",$old_attachment11);
	}
	if($_FILES["attachment12"]['tmp_name'] == ""){
		if($del_attachment12 == 1){
			$img12="";

			if($old_attachment12 != ""){
				@unlink($file_dir."/".$old_attachment12);
			}
		}else{
			$img12=$old_attachment12;
		}

	}else{
		$img12 = fileUpload("attachment12",$old_attachment12);
	}
	if($_FILES["attachment13"]['tmp_name'] == ""){
		if($del_attachment13 == 1){
			$img13="";

			if($old_attachment13 != ""){
				@unlink($file_dir."/".$old_attachment13);
			}
		}else{
			$img13=$old_attachment13;
		}

	}else{
		$img13 = fileUpload("attachment13",$old_attachment13);
	}
	if($_FILES["attachment14"]['tmp_name'] == ""){
		if($del_attachment14 == 1){
			$img14="";

			if($old_attachment14 != ""){
				@unlink($file_dir."/".$old_attachment14);
			}
		}else{
			$img14=$old_attachment14;
		}

	}else{
		$img14 = fileUpload("attachment14",$old_attachment14);
	}



	$optTitle1 = $_POST["optTitle1"];
	$optName1 = $_POST["optName1"];
	$optPrice1 = $_POST["optPrice1"];
	$optTitle2 = $_POST["optTitle2"];
	$optName2 = $_POST["optName2"];
	$optPrice2 = $_POST["optPrice2"];
	$optTitle3 = $_POST["optTitle3"];
	$optName3 = $_POST["optName3"];
	$optPrice3 = $_POST["optPrice3"];
	$sold_out = $_POST["sold_out"];
	$tag1 = $_POST["tag1"];
	$tag2 = $_POST["tag2"];
	$tag3 = $_POST["tag3"];
	$tag4 = $_POST["tag4"];
	$c_tag = $_POST["c_tag"];
	$pv = $_POST["pv"];
	if($optTitle1 != ""){
		$opt1 = $optTitle1."//".$optName1."//".$optPrice1;
	}else{
		$opt2="";
	}
	if($optTitle2 != ""){
		$opt2 = $optTitle2."//".$optName2."//".$optPrice2;
	}else{
		$opt2="";
	}
	if($optTitle3 != ""){
		$opt3 = $optTitle3."//".$optName3."//".$optPrice3;
	}else{
		$opt2="";
	}


	// echo $pv;echo "asD";exit;
	$upsql = "

				code1		='$code1',
				code2		='$code2',
				code3		='$code3',
				categoty		='$cate_name',
				company		='$_POST[company]',
				pname		='$_POST[pr_name]',
				info		='$_POST[inform]',
				cont	='$_POST[pr_content]',
				price	='$_POST[pr_amount]',
				prices	='$_POST[prices]',
				pv	='$pv',
				dprice	='$_POST[dprice]',

				c_tag    = '$c_tag',
				opt1    = '$opt1',
				opt2    = '$opt2',
				opt3    = '$opt3',
				c_set    = '$c_set',
				jaego    = '$jaego',
				set_product    = '$set_product',
				pv10='$pv10',
				pv20='$pv20',
				pv30='$pv30',
				pr_img='$pr_img',
				img1='$img1',
				img2='$img2',
				img3='$img3',
				img4='$img4',
				img5='$img5',
				img6='$img6',
				img6='$img6',
				img7='$img7',
				img8='$img8',
				img9='$img9',
				img10='$img10',
				img11='$img11',
				img12='$img12',
				img13='$img13',
				img14='$img14',
				tag1='$tag1',
				tag2='$tag2',
				tag3='$tag3',
				tag4='$tag4',
				video='$video',
				jikview='$jikview',
				lot='$lot',
				sold_out    = '$sold_out',
				`div`    = '$div'";




		$upsql .= " where idx='$idx'";
		// echo $upsql;exit;
		if ($db->update('product', $upsql))
		{
		// exit;
		$tools->alertJavaGo('업데이트 되었습니다.', 'main.php?menu=6&sub_menu=3');
		}
?>