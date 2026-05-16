<meta charset="utf-8">
<?

	include "com.php";

	$gubun = $_POST['gubun'];
	$title = $_POST['title'];
	$pop_up = $_POST["pop_up"];
	$writer = addslashes($_POST['writer']);
	$mtext = addslashes($_POST['mtext']);
	$board_country = $_POST["country"];
	$link = $_POST["link"];
	if(empty($writer))$writer = "admin";
	
	$content = addslashes($_POST['detail']);
	
	$btype = $_POST['btype'];
	$gubun = $board_array[$btype];

	$boards = $notice;
	

	$date = date("Y-m-d H:i:s");
	$rand = rand(8,198);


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
					// js("alert('그림은 jpg,jpeg,gif,bmp,png 만 가능합니다');history.back()");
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
					return array($fileNameSecond.$randNum.".".$file_ext,$_FILES[$val]['name']);
					
				}
			}
		

	}

	$old_attachment = $_POST["old_attachment"];
	$old_attachment1 = $_POST["old_attachment1"];
	$old_attachment2 = $_POST["old_attachment2"];

	$old_attachment_name = $_POST["old_attachment_name"];
	$old_attachment1_name = $_POST["old_attachment1_name"];
	$old_attachment2_name = $_POST["old_attachment2_name"];

	$del_attachment = $_POST["del_attachment"];
	$del_attachment1 = $_POST["del_attachment1"];
	$del_attachment2 = $_POST["del_attachment2"];



	if($_FILES["attachment"]['tmp_name'] == ""){
		if($del_attachment == 1){
			
			$file1="";
			$filename1="";
			if($old_attachment != ""){
				@unlink($file_dir."/".$old_attachment);
			}
		}else{
			$pr_img=$old_attachment;
			$file1=$old_attachment;
			$filename1=$old_attachment_name;
		}
		
	}else{
		$pr_img = fileUpload("attachment",$old_attachment);
		$file1=$pr_img[0];
		$filename1=$pr_img[1];
	}
	
	
	if($_FILES["attachment1"]['tmp_name'] == ""){
		if($del_attachment1 == 1){
			
			$file2="";
			$filename2="";
			if($old_attachment1 != ""){
				@unlink($file_dir."/".$old_attachment1);
			}
		}else{
			$pr_img=$old_attachment1;
			$file2=$old_attachment1;
			$filename2=$old_attachment1_name;
		}
		
	}else{
		$pr_img = fileUpload("attachment1",$old_attachment1);
		$file2=$pr_img[0];
		$filename2=$pr_img[1];
	}

	
	if($_FILES["attachment2"]['tmp_name'] == ""){
		if($del_attachment2 == 1){
			
			$file3="";
			$filename3="";
			if($old_attachment2 != ""){
				@unlink($file_dir."/".$old_attachment2);
			}
		}else{
			$pr_img=$old_attachment2;
			$file3=$old_attachment2;
			$filename3=$old_attachment2_name;
		}
		
	}else{
		$pr_img = fileUpload("attachment2",$old_attachment2);
		$file3=$pr_img[0];
		$filename3=$pr_img[1];
	}
// exit;
	// $sql = "insert into $boards values('','$board_country','$gubun','$title','$mtext','$content','$fileQuery[0]','$filename[0]','$fileQuery[1]','$filename[1]','$fileQuery[2]','$filename[2]','$writer','0','0','$date','$pop_up')";
	
	// $db->result($sql);
	$sql = "country			='$board_country',
	gubun			='$gubun',
	title			='$title',
	mtext			='$mtext',
	content			='$content',
	file1		='$file1',
	filename1		='$filename1',
	file2		='$file2',
	filename2		='$filename2',
	file3		='$file3',
	filename3		='$filename3',
	writer		='$writer',
	replay		='$replay',
	hit		='$hit',
	date		='$date',
	c_popup		='$pop_up',
	a_key='".$_SESSION['a_key']."',
	link		='$link'
	";
	$db->insert($boards, $sql);

	$db->get("ANALYZE TABLE `board`;",$rs,$rn);
	$db->get("SELECT AUTO_INCREMENT FROM information_schema.tables WHERE table_name = 'board' AND table_schema = DATABASE( ) ;",$ls,$ln);
	$ai = $ls[0]["AUTO_INCREMENT"]-1;
	
	$sql = "update $boards set idx2 = '$ai' where idx = '$ai'";
	
	$db->result($sql);



	js("alert('입력되었습니다.');location.href = 'main.php?menu=0&sub_menu=$btype&gubun=$gubun'");
?>