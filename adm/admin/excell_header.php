<?
// buy - 구매 내역 , trans - 출금내역
	if ($name == "cust")
	{
//		$dates  =  explode("/", $query);
//		$query  = "and C_DATE  between '$dates[0]' and '$dates[1]'";
		$top_msg = "회원정보";

	}
	
	if ($name == "sell")
	{
		if ($gu == "일반") $sell_table = "sell";
		if ($gu == "판매") $sell_table = "sell2";
		

		if ($query != ""){
			$sqls = explode("=", $query);
			$ss =$sqls[0];
			$st = $sqls[1];
			switch($ss)
			{
				case "jisa_only":$query = " and c_jisa like '%$st%' and c_deri=''";break;
				case "jisa":$query = " and c_jisa like '%$st%'";break;
				case "c_deri":$query = " and c_deri like '%$st%'";break;
				case "name":$query = " and i_sp_name like '%$st%'";break;
			}
		}
		$query2	= "and i_date  between '$dates[0]' and '$dates[1]'";
	
		$sql = "select * from $sell_table where 1=1 $query $query2 ";

//		$sql = "select * from $sell_table where 1=1 $query order by idx desc";


		$field=array("i_date", "c_jisa", "c_deri","c_name" ,"i_sp_name", "i_sp_jumin","i_gu", "i_product", "i_pr_name", "i_su","i_rate", "i_cash"," c_budam");
		$head=array("매출일", "지사", "대리점", "담당자","수급자이름", "주민번호","구분", "품목", "품명", "수량","요율","공급가액","부담금입금여부");
		$db->get($sql,$rs,$rn);
		$top_msg = "매출정보";
	}


	if ($name == "order")
	{
		$sql = "select * from order_list where 1=1 $searchSql order by idx desc";
		$field=array("o_date", "jisa", "c_deri", "c_name", "sp_name", "jumin", "c_addr", "c_com_date","c_state", "MEMO");
		$head=array("신청일", "지사", "대리점", "영업사원이름", "수급자이름", "수급자주민번호", "주소", "처리일자","처리결과","메모" );	
		$db->get($sql,$rs,$rn);
		$top_msg = "수급자정보";
	}

	if ($name == "sudang")
	{
		
		if ($query != ""){
			$sqls = explode("=", $query);
			$ss =$sqls[0];
			$st = $sqls[1];
			
			if (count($sqls) == 2)
			{
				switch($ss)
				{
					case "id":$query = " and c_id='".$st; break;
				}
				$sdate ='';
				
			} else
			{
				$sdate  =$s_date;
				$query = '';
			}
		} else
		{
			$sdate  =$s_date;
		}
		
		$searchSql	= $query;
		$top_msg = "수당정보 [".$sdate."]";
	}


?>