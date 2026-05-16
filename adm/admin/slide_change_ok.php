<?
	include "com.php";


	
	$idx   =  $_POST["idx"];
	$title=   $_POST["title"]; 
	$regDate= $_POST["regDate"];
	$ex_date1=$_POST["ex_date1"];
	$ex_date2=$_POST["ex_date2"];
	$file=    $_POST["file"]; 
	$gubun=   $_POST["gubun"]; 
	$link=    $_POST["link"]; 
	$ord=     $_POST["ord"];
	$target=     $_POST["target"];
	$info=     $_POST["info"];
	$file_dir = $_SERVER["DOCUMENT_ROOT"]."/upload";
	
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
	
				$file_max_size = 5*1024*1024;
	
				if($file_size > $file_max_size)
				{
					js("alert('그림크기는 5MByte 를 초과할수 없습니다');history.back()");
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
	$old_attachment = $_POST["old_attachment"];
	$old_m_file = $_POST["old_m_file"];
	if($_FILES["file"]['tmp_name'] == ""){
		$file=$old_attachment;
	}else{
		$file = fileUpload("file",$old_attachment);
	}	
	if($_FILES["m_file"]['tmp_name'] == ""){
		$m_file=$old_m_file;
	}else{
		$m_file = fileUpload("m_file",$old_m_file);
	}	
	$upsql = "
	title='$title',regDate='$regDate',ex_date1='$ex_date1',ex_date2='$ex_date2',file='$file',m_file='$m_file',gubun='$gubun',link='$link',ord='$ord',target='$target',info='$info' where idx='$idx'	";

	//echo $upsql;
	$db->update('slide', $upsql);
	
	$tools->alertJavaGo('수정되었습니다.', 'main.php?menu=4&sub_menu=4');
?>