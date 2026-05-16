<meta charset="utf-8">
<?
	

	include "com.php";
	$money = $_POST['cash'];
	$id  = trim($_POST['uid']);
	$db->get("select * from cust_member where C_ID='$id'",$rs, $rn);
	$code = $rs[0]['C_CODE'];
	$date = date("Y-m-d H:i:s");
	
	$type = $_POST['e_type'];
	
	if ($rn == 0)
	{
		echo("<script>alert('아이디가 없습니다.');location.replace('main.php?menu=4&sub_menu=2')</script>");
		
	}
	else
	{
		if ($type == "1")
		{
			// 입금
			$sql = "send_id			='GINAcompany',
					send_code		='000000',
					receive_id		='$id',
					receive_code	='$code',
					emoney			='$money',
					total			='$money',
					c_type			='$type',
					c_date			='$date'";
			$db->insert($emoney_list, $sql);
		}
		else 
		{
			$sql = "send_id			='$id',
					send_code		='$code',
					receive_id		='worldq',
					receive_code	='000000',
					emoney			='$money',
					total			='$money',
					c_type			='$type',
					c_date			='$date'";
			$db->insert($emoney_list, $sql);
		}

							
		echo("<script>alert('처리되었습니다..');location.replace('main.php?menu=4&sub_menu=1')</script>");
	}
?>	
