<?
// 여기 주석 풀고
@session_start();
// 여기 주석 풀고

// echo "asd";

// 여기도 주석 풀고
if ($_SESSION['member_id'] == "" )
{

   $tools->alertJavaGo('로그인 해주세요',"/login.php");
   exit;
}

// 여기도 주석 풀고