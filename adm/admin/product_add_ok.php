<?
session_start();
	include "../lib/basic_class.php";
	include "../lib/config.php";
	include "../lib/common.php";
	// print_r($_SESSION);
	// echo "asD";exit;
	// error_reporting( E_ALL );
	// ini_set( "display_errors", 1 );
	function fileUpload($val,$old){

		$file_dir = $_SERVER["DOCUMENT_ROOT"]."/upload";
		// echo $file_dir;exit;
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


	if($_FILES["attachment"]['tmp_name'] == ""){
		$pr_img=$old_attachment;
	}else{
		$pr_img = fileUpload("attachment",$old_attachment);
	}

	if($_FILES["attachment1"]['tmp_name'] == ""){
		$img1=$old_attachment1;
	}else{
		$img1 = fileUpload("attachment1",$old_attachment1);
	}
	if($_FILES["attachment2"]['tmp_name'] == ""){
		$img2=$old_attachment2;
	}else{
		$img2 = fileUpload("attachment2",$old_attachment2);
	}
	if($_FILES["attachment3"]['tmp_name'] == ""){
		$img3=$old_attachment3;
	}else{
		$img3 = fileUpload("attachment3",$old_attachment3);
	}
	if($_FILES["attachment4"]['tmp_name'] == ""){
		$img4=$old_attachment4;
	}else{
		$img4 = fileUpload("attachment4",$old_attachment4);
	}
	if($_FILES["attachment5"]['tmp_name'] == ""){
		$img5=$old_attachment5;
	}else{
		$img5 = fileUpload("attachment5",$old_attachment5);
	}
	if($_FILES["attachment6"]['tmp_name'] == ""){
		$img6=$old_attachment6;
	}else{
		$img6 = fileUpload("attachment6",$old_attachment6);
	}
	if($_FILES["attachment7"]['tmp_name'] == ""){
		$img7=$old_attachment7;
	}else{
		$img7 = fileUpload("attachment7",$old_attachment7);
	}

	if($_FILES["attachment8"]['tmp_name'] == ""){
		$img8=$old_attachment8;
	}else{
		$img8 = fileUpload("attachment8",$old_attachment8);
	}
	if($_FILES["attachment9"]['tmp_name'] == ""){
		$img9=$old_attachment9;
	}else{
		$img9 = fileUpload("attachment9",$old_attachment9);
	}
	if($_FILES["attachment10"]['tmp_name'] == ""){
		$img10=$old_attachment10;
	}else{
		$img10 = fileUpload("attachment10",$old_attachment10);
	}
	if($_FILES["attachment11"]['tmp_name'] == ""){
		$img11=$old_attachment11;
	}else{
		$img11 = fileUpload("attachment11",$old_attachment11);
	}
	if($_FILES["attachment12"]['tmp_name'] == ""){
		$img12=$old_attachment12;
	}else{
		$img12 = fileUpload("attachment12",$old_attachment12);
	}
	if($_FILES["attachment13"]['tmp_name'] == ""){
		$img13=$old_attachment13;
	}else{
		$img13 = fileUpload("attachment13",$old_attachment13);
	}
	if($_FILES["attachment14"]['tmp_name'] == ""){
		$img14=$old_attachment14;
	}else{
		$img14 = fileUpload("attachment14",$old_attachment14);
	}


	$c_set = $_POST["c_set"];
	// $real_set = explode(",",$_POST["real_set"]);
	// $real_count = explode(",",$_POST["real_count"]);
if ($c_set == 1) {
    $real_count=$_POST["real_count"];
    $set_product=$real_count;
}





	$savepath = $_POST['attachment'];

	$default=10000;
	$t="T";
	$code1 = $_POST['code1'];
	$code2 = $_POST['code2'];
	$code3 = $_POST['code3'];
	if($code2 != ""){
		$addQuery=$addQuery."and code2 = '$code2' ";
		$default=20000;
		$t="F";
	}
	if($code3 != ""){
		$addQuery=$addQuery."and code3 = '$code3' ";
		$default=30000;
		$t="G";
	}


	$db->get("select * from $product where code1='$code1' and code2='$code2' order by idx desc", $prs, $prn);
	$ff=$prs[0]["idx"];
	if($prn == 0){
		$fullcode=$t.($default);
	}else{
		$fullcode=$t.($default+$ff);
	}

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
	$ai = $ls[0]["AUTO_INCREMENT"];
	$default=10000;
	$fullcode = $default+$ai;
	// $fullcode = $code1.$code2.$code3.$ordering;


	$optTitle1 = $_POST["optTitle1"];
	$optName1 = $_POST["optName1"];
	$optPrice1 = $_POST["optPrice1"];
	$optTitle2 = $_POST["optTitle2"];
	$optName2 = $_POST["optName2"];
	$optPrice2 = $_POST["optPrice2"];
	$optTitle3 = $_POST["optTitle3"];
	$optName3 = $_POST["optName3"];
	$optPrice3 = $_POST["optPrice3"];
	$lot = $_POST["lot"];
	$div = $_POST["div"];
	$tag1 = $_POST["tag1"];
	$tag2 = $_POST["tag2"];
	$tag3 = $_POST["tag3"];
	$tag4 = $_POST["tag4"];
	$pv = $_POST["pv"];
	$pv10 = $_POST["pv10"];
	$pv20 = $_POST["pv20"];
	$pv30 = $_POST["pv30"];
	$c_tag = $_POST["c_tag"];
	$video = $_POST["video"];
	$jikview = $_POST["jikview"];


	if($optTitle1 != ""){
		$opt1 = $optTitle1."//".$optName1."//".$optPrice1;
	}else{
		$otp1="";
	}
	if($optTitle2 != ""){
		$opt2 = $optTitle2."//".$optName2."//".$optPrice2;
	}else{
		$opt2="";
	}
	if($optTitle3 != ""){
		$opt3 = $optTitle3."//".$optName3."//".$optPrice3;
	}else{
		$opt3="";
	}


	$db->get("select * from $cate where code1='$code1'", $prs1, $prn1);
	$cate_name = $prs1[0]['cate1'];

	$upsql = "	code		='".$fullcode."',
				code1		='".$_POST["code1"]."',
				code2		='".$_POST["code2"]."',
				code3		='".$_POST["code3"]."',
				categoty	='".$cate_name."',
				c_tag	='".$c_tag."',
				date			='".date("Y-m-d H:i:s")."',
				company	='".$_POST["company"]."',
				pname		='".$_POST["pr_name"]."',
				info			='".$_POST["inform"]."',
				cont			='".$_POST["pr_content"]."',
				price			='".$_POST["amount"]."',
				prices			='".$_POST["prices"]."',
				pv				='".$_POST["pv"]."',
				pv10    = '$pv10',
				pv20    = '$pv20',
				pv30    = '$pv30',
				c_set    = '$c_set',
				set_product    = '$set_product',
				pr_img='$pr_img',
				img1='$img1',
				img2='$img2',
				img3='$img3',
				img4='$img4',
				img5='$img5',
				img6='$img6',
				img7='$img7',
				img8='$img8',
				img9='$img9',
				img10='$img10',
				img11='$img11',
				img12='$img12',
				img13='$img13',
				img14='$img14',

				opt1    = '$opt1',
				opt2    = '$opt2',
				opt3    = '$opt3',
				lot    = '$lot',
				tag1    = '$tag1',
				tag2    = '$tag2',
				tag3    = '$tag3',
				tag4    = '$tag4',
				video    = '$video',
				sold_out    = '$sold_out',
				jikview    = '$jikview',
				a_key='".$_SESSION['a_key']."',
				`div`    = '$div'


				";
// echo $upsql;
// exit;
	if ($db->insert('product', $upsql)){
		$tools->alertJavaGo('등록되었습니다.', 'main.php?menu=6&sub_menu=3');
	}

?>