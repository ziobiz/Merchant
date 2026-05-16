<meta charset="utf-8">
<?
// session_start();
$file_name= "REALTIME 엑셀";
header( "Content-type: application/vnd.ms-excel" );
header( "Content-Disposition: attachment; filename=$file_name.xls" );
header( "Content-Description: PHP4 Generated Data" );
	include "../lib/basic_class.php";
	include "../lib/config.php";
	include "../lib/common.php";
	include "../lib/com_class.php";
	include "../lib/php_page.php";
	include "../lib/php_function.php";
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );


?>
<style>
    td {mso-number-format:'\@'}
</style>
<table cellpadding="0" cellspacing="0" width="100%" border="1">
<tr>
        <td colspan="1"></td>
    </tr>
    <tr>
        <td colspan="1"></td>
    </tr>
    <tr>
        <td colspan="1"></td>
    </tr>
    <tr>
        <td colspan="1"></td>
    </tr>
    <tr>
        <td>결제대행사</td>
        <td>위즈페이</td>
    </tr>
    <tr>
        <td colspan="14" align="center">업체정보</td>
        <td colspan="6" align="center">업체상세정보</td>
        <td colspan="13" align="center">결제한도설정</td>
        <td colspan="4" align="center">단말결제제한</td>
        <td colspan="4" align="center">WEB결제제한</td>
        <td colspan="3" align="center">지급한도설정</td>
        <td colspan="9" align="center">정산방법설정</td>
        <td colspan="16" align="center">결제대행사정보</td>
        <td colspan="1" align="center">기본상품정보</td>
        <td colspan="4" align="center">수수료</td>
    </tr>
    <tr>
        <td style="background-color: #59c15d;" align="center">상위업체명</td>
        <td style="background-color: #59c15d;" align="center">상위업체사업자번호</td>
        <td style="background-color: #59c15d;" align="center">업체구분</td>
        <td style="background-color: #59c15d;" align="center">업체명</td>
        <td style="background-color: #59c15d;" align="center">업체전화번호</td>
        <td style="background-color: #59c15d;" align="center">사업자구분</td>
        <td style="background-color: #59c15d;" align="center">사업자번호</td>
        <td style="background-color: #59c15d;" align="center">우편번호</td>
        <td style="background-color: #59c15d;" align="center">주소</td>
        <td style="background-color: #59c15d;" align="center">상세주소</td>
        <td style="background-color: #59c15d;" align="center">대표자명</td>
        <td style="background-color: #59c15d;" align="center">대표폰번호</td>
        <td style="background-color: #59c15d;" align="center">로그인ID</td>
        <td style="background-color: #59c15d;" align="center">비밀번호</td>

        <td style="background-color: #59c15d;" align="center">계좌은행</td>
        <td style="background-color: #59c15d;" align="center">계좌번호</td>
        <td style="background-color: #59c15d;" align="center">계좌주명</td>
        <td style="background-color: #59c15d;" align="center">이체수수료</td>
        <td style="background-color: #fff496;" align="center">결제취소</td>
        <td style="background-color: #c8edff;" align="center">간편결제사용</td>

        <td style="background-color: #fff496;" align="center">1회한도</td>
        <td style="background-color: #fff496;" align="center">일 한도</td>
        <td style="background-color: #fff496;" align="center">월 한도</td>
        <td style="background-color: #fff496;" align="center">연 한도</td>
        <td style="background-color: #fff496;" align="center">제한시간(시)</td>
        <td style="background-color: #fff496;" align="center">시간내결제금액</td>
        <td style="background-color: #e5e5e5;" align="center">이체구분</td>
        <td style="background-color: #fff496;" align="center">동일카드제한일(WEB)</td>
        <td style="background-color: #fff496;" align="center">동일카드제한 횟수(WEB)</td>
        <td style="background-color: #fff496;" align="center">동일카드 제한 금액(WEB)</td>
        <td style="background-color: #fff496;" align="center">동일카드제한일(단말)</td>
        <td style="background-color: #fff496;" align="center">동일카드제한 횟수(단말)</td>
        <td style="background-color: #fff496;" align="center">동일카드 제한 금액(단말)</td>

        <td style="background-color: #fff496;" align="center">개별설정사용여부</td>
        <td style="background-color: #fff496;" align="center">제한구분</td>
        <td style="background-color: #fff496;" align="center">제한시간(~부터)</td>
        <td style="background-color: #fff496;" align="center">제한시간(~까지)</td>

        <td style="background-color: #fff496;" align="center">개별설정사용여부</td>
        <td style="background-color: #fff496;" align="center">제한구분</td>
        <td style="background-color: #fff496;" align="center">제한시간(~부터)</td>
        <td style="background-color: #fff496;" align="center">제한시간(~까지)</td>

        <td style="background-color: #fff496;" align="center">일한도</td>

        <td style="background-color: #e5e5e5;" align="center">보류율(%)</td>
        <td style="background-color: #fff496;" align="center">보류기간(일)</td>
        <td style="background-color: #e5e5e5;" align="center">정산주기</td>
        <td style="background-color: #fff496;" align="center">정산시간</td>
        <td style="background-color: #e5e5e5;" align="center">이체주기</td>
        <td style="background-color: #e5e5e5;" align="center">이제시간선택</td>

        <td style="background-color: #fff496;" align="center">자동이체최소금액</td>
        <td style="background-color: #fff496;" align="center">지급보류여부</td>
        <td style="background-color: #e5e5e5;" align="center">정산제외</td>
        <td style="background-color: #e5e5e5;" align="center">정산제외대상</td>
        <td style="background-color: #e5e5e5;" align="center">정산개시시간</td>
        <td style="background-color: #fff496;" align="center">웹결제사용여부</td>
        <td style="background-color: #fff496;" align="center">터미널ID(단말)</td>
        <td style="background-color: #fff496;" align="center">온라인키(단말)</td>
        <td style="background-color: #fff496;" align="center">복호화키(단말)</td>
        <td style="background-color: #fff496;" align="center">할부사용(단말)</td>
        <td style="background-color: #fff496;" align="center">최대할부개월수(단말)</td>
        <td style="background-color: #fff496;" align="center">터미널ID(웹)</td>
        <td style="background-color: #fff496;" align="center">온라인키(웹)</td>
        <td style="background-color: #fff496;" align="center">복호화키(웹)</td>
        <td style="background-color: #fff496;" align="center">할부사용(웹)</td>
        <td style="background-color: #fff496;" align="center">최대할부개월수(웹)</td>

       <td style="background-color: #fff496;" align="center">터미널ID(단말&WEB)</td>
        <td style="background-color: #fff496;" align="center">온라인키(단말&WEB)</td>
        <td style="background-color: #fff496;" align="center">복호화키(단말&WEB)</td>
        <td style="background-color: #fff496;" align="center">할부사용(단말&WEB)</td>
        <td style="background-color: #fff496;" align="center">최대할부개월수(단말&WEB)</td>


        <td style="background-color: #fff496;" align="center">기본상품명</td>
        <td style="background-color: #fff496;" align="center">본사</td>
        <td style="background-color: #fff496;" align="center">총판</td>
        <td style="background-color: #fff496;" align="center">지사</td>
        <td style="background-color: #fff496;" align="center">대리점</td>

    </tr>
    <?
    $db->get("select * from $su_list", $infos, $infon);
    $chk = $_POST["chk"];
    foreach ($chk as $key => $value) {
        $member_code = $value;
        $sql = "select * from $member_table where 1=1 and C_CODE='$member_code' ";
        $db->get($sql,$rs,$rn);

        $C_C_CODE = $rs[0]["C_C_CODE"];

        $sql = "select * from $member_table where 1=1 and C_CODE='$C_C_CODE' ";
        $db->get($sql,$cs,$cn);

        $pagelistcount = $rn;
        $pagecount = 10;
        $listno = $rn-($pagelistcount*($start-1));


        if($rs[0]["C_ADIV"] == 0){
            $C_ADIV="법인";
        }else{
            $C_ADIV="개인";
        }

        $sql = "C_STATE 		= '3'

        where C_CODE='$member_code'";

        // $db->update('cust_member',$sql )

						?>

    <tr>
        <td style="background-color: #59c15d;" align="center"><?=$cs[0]["C_ANAME"]?></td>
        <td style="background-color: #59c15d;" align="center"><?=$cs[0]["C_AREG"]?></td>
        <td style="background-color: #59c15d;" align="center">가맹점</td>
        <td style="background-color: #59c15d;" align="center"><?=$rs[0]["C_ANAME"]?></td>
        <td style="background-color: #59c15d;" align="center"><?=$rs[0]["C_ATEL"]?></td>
        <td style="background-color: #59c15d;" align="center"><?=$C_ADIV?></td>
        <td style="background-color: #59c15d;" align="center"><?=$rs[0]["C_AREG"]?></td>
        <td style="background-color: #59c15d;" align="center"><?=$rs[0]["C_ZIP"]?></td>
        <td style="background-color: #59c15d;" align="center"><?=$rs[0]["C_ADDR"]?></td>
        <td style="background-color: #59c15d;" align="center"><?=$rs[0]["C_ADDR2"]?></td>
        <td style="background-color: #59c15d;" align="center"><?=$rs[0]["C_NAME"]?></td>
        <td style="background-color: #59c15d;" align="center"><?=$rs[0]["C_HAND"]?></td>
        <td style="background-color: #59c15d;" align="center"><?=$rs[0]["C_ID"]?></td>
        <td style="background-color: #59c15d;" align="center"><?=$rs[0]["C_PASSVIEW"]?></td>

        <td style="background-color: #59c15d;" align="center"><?=$rs[0]["C_BANK"]?></td>
        <td style="background-color: #59c15d;" align="center"><?=$rs[0]["C_BANKNUM"]?></td>
        <td style="background-color: #59c15d;" align="center"><?=$rs[0]["C_BANKNAME"]?></td>
        <td style="background-color: #59c15d;" align="center"><?=$infos[0]["c_sendfee"]?></td>
        <td style="background-color: #fff496;" align="center">사용</td>
        <td style="background-color: #c8edff;" align="center">Y</td>

        <td style="background-color: #fff496;" align="center">500000</td>
        <td style="background-color: #fff496;" align="center">0</td>
        <td style="background-color: #fff496;" align="center">0</td>
        <td style="background-color: #fff496;" align="center">0</td>
        <td style="background-color: #fff496;" align="center">0</td>
        <td style="background-color: #fff496;" align="center">0</td>
        <td style="background-color: #e5e5e5;" align="center">자동</td>
        <td style="background-color: #fff496;" align="center">0</td>
        <td style="background-color: #fff496;" align="center">0</td>
        <td style="background-color: #fff496;" align="center">0</td>
        <td style="background-color: #fff496;" align="center">0</td>
        <td style="background-color: #fff496;" align="center">0</td>
        <td style="background-color: #fff496;" align="center">0</td>

        <td style="background-color: #fff496;" align="center">N</td>
        <td style="background-color: #fff496;" align="center"></td>
        <td style="background-color: #fff496;" align="center"></td>
        <td style="background-color: #fff496;" align="center"></td>

        <td style="background-color: #fff496;" align="center">N</td>
        <td style="background-color: #fff496;" align="center"></td>
        <td style="background-color: #fff496;" align="center"></td>
        <td style="background-color: #fff496;" align="center"></td>

        <td style="background-color: #fff496;" align="center">0</td>
        
        <td style="background-color: #fff496;" align="center"></td>
        <td style="background-color: #fff496;" align="center"></td>
        <td style="background-color: #e5e5e5;" align="center">1분</td>
        <td style="background-color: #fff496;" align="center"></td>
        <td style="background-color: #e5e5e5;" align="center">1분</td>
        <td style="background-color: #fff496;" align="center"></td>

        <td style="background-color: #fff496;" align="center">0</td>
        <td style="background-color: #fff496;" align="center">지급</td>
        <td style="background-color: #e5e5e5;" align="center">미사용</td>
        <td style="background-color: #e5e5e5;" align="center"></td>
        <td style="background-color: #e5e5e5;" align="center"></td>
        <td style="background-color: #fff496;" align="center">사용</td>

        <td style="background-color: #fff496;" align="center"></td>
        <td style="background-color: #fff496;" align="center"></td>
        <td style="background-color: #fff496;" align="center"></td>
        <td style="background-color: #fff496;" align="center">미사용</td>
        <td style="background-color: #fff496;" align="center"></td>

        <td style="background-color: #fff496;" align="center"></td>
        <td style="background-color: #fff496;" align="center"></td>
        <td style="background-color: #fff496;" align="center"></td>
        <td style="background-color: #fff496;" align="center">미사용</td>
        <td style="background-color: #fff496;" align="center"></td>

       <td style="background-color: #fff496;" align="center">sp_onthe1m</td>
        <td style="background-color: #fff496;" align="center">ap5vF4yx4CBQH9gArk5mjgFbERRaq/1IEr9DM4eX2MCbyMLXsz++YVQwGSDFvmB5C3IEiXPL+fHv15xh2ywUPQ==</td>
        <td style="background-color: #fff496;" align="center"></td>
        <td style="background-color: #fff496;" align="center">미사용</td>
        <td style="background-color: #fff496;" align="center"></td>


        <td style="background-color: #fff496;" align="center"><?=$rs[0]["C_PRODUCT"]?></td>
        <td style="background-color: #fff496;" align="center"><?=$infos[0]["c_bfee"]?></td>
        <td style="background-color: #fff496;" align="center"><?=$infos[0]["c_cfee"]?></td>
        <td style="background-color: #fff496;" align="center"><?=$infos[0]["c_jfee"]?></td>
        <td style="background-color: #fff496;" align="center"><?=$infos[0]["c_dfee"]?></td>
    </tr>
    <?



						$listno--;
					}

				?>
</table>