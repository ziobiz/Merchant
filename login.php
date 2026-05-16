<?

include "./include/get_balance.php";

$loginId = $_GET["loginId"];
$s = $_GET["s"];

// session_unset("member_id");


$pop = curl_c($api_history, "&Type=pop&sdate=$sdate&edate=$edate&userid=" . $_SESSION['member_code']);
$pop = json_decode($pop, true);

$notice = curl_c($api_history, "&Type=notice&gubun=notice");
$notice = json_decode($notice,true);
?>

<head>
    <title>ICOPAY 스마트 가맹등록</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="ICOPAY 가맹점 및 대리점 가입 신청">
	<meta name="keywords" content="ICOPAY,ICOPAY,icopay">
    <meta property="og:title" content="ICOPAY 가맹점 및 대리점 가입 신청">
	<meta property="og:image" content="./img/kakao.jpg?=v9">
	<meta property="og:image:width" content="800">
	<meta property="og:image:height" content="400">
	<meta property="og:url" content="">
	<meta property="og:site_name" content="ICOPAY 가맹점 및 대리점 가입 신청">
	<meta property="og:type" content="website">
    <link href="css/style.css?v=1" rel="stylesheet" media="screen and (min-width:1024px)">
    <link href="css/responsive.css?v=1" rel="stylesheet" type="text/css" media="screen and (max-width:1023px)">
    <link href="css/reset.css?12" rel="stylesheet">
	<link rel="stylesheet" href="./include/swiper.min.css" type="text/css" media="all" />
	<script src="./include/swiper.min.js"></script>
	<link rel="apple-touch-icon" sizes="57x57" href="./favicon/apple-icon-57x57.png">
	<link rel="apple-touch-icon" sizes="60x60" href="./favicon/apple-icon-60x60.png">
	<link rel="apple-touch-icon" sizes="72x72" href="./favicon/apple-icon-72x72.png">
	<link rel="apple-touch-icon" sizes="76x76" href="./favicon/apple-icon-76x76.png">
	<link rel="apple-touch-icon" sizes="114x114" href="./favicon/apple-icon-114x114.png">
	<link rel="apple-touch-icon" sizes="120x120" href="./favicon/apple-icon-120x120.png">
	<link rel="apple-touch-icon" sizes="144x144" href="./favicon/apple-icon-144x144.png">
	<link rel="apple-touch-icon" sizes="152x152" href="./favicon/apple-icon-152x152.png">
	<link rel="apple-touch-icon" sizes="180x180" href="./favicon/apple-icon-180x180.png">
	<link rel="icon" type="image/png" sizes="192x192"  href="./favicon/android-icon-192x192.png">
	<link rel="icon" type="image/png" sizes="32x32" href="./favicon/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="96x96" href="./favicon/favicon-96x96.png">
	<link rel="icon" type="image/png" sizes="16x16" href="./favicon/favicon-16x16.png">
    <script src="js/jquery-3.2.1.min.js"></script>
</head>

<script>

    function logok() {
        var frm = document.logfrm;

        if (frm.logid.value == "") {
            alert("<?=$login_alert1?>");
            frm.logid.focus();
        } else if (frm.logpwd.value == "") {
            alert("<?=$login_alert2?>");
            frm.logpwd.focus();
        } else {

			$.ajax({
				type: "POST",
				url: "./logok.php",
				data: $("#logfrm").serialize(),
				dataType: "json",
				success: function (response) {
					if(response.result==0){
						alert(response.msg);
					}else{
						location.reload();
						$(".icon04").prop("src","../img/icon04.png");
						$("#state"+response.C_STATE).prop("src","../img/icon05.png");
						if(response.C_STATE ==0){
							$(".item_1").hide();
							$(".item_2").show();
						}else{
							$(".item_1").hide();
							$(".item_2").show();
						}
					}
				}
			});
            // frm.action = "logok.php";
            // frm.submit();
        }
    }

</script>



<form name="notice_form" method="post">
<?
    $k=1;
foreach ($pop as $key => $value) {

    $idx = $value["idx"];
    if($k==1){
        $left="10%";
    }else if($k==2){
        $left="35%";
    }else if($k==3){
        $left="50%";
    }else if($k==4){
        $left="70%";
    }else{
        $left="10%";
    }
?>
    <div id="divpop<?= $idx ?>" class="divpop" style="    box-shadow: 5px 5px 10px #00000082;display: none;left:<?=$left?>;max-width: 450px;">
        <table border="0" cellspacing="0" cellpadding="0" background="#330099" align="center">
            <tr>
                <td align=center border=0 colspan="2"><a href="https://resod.co.kr/sub/community_file_view.php?idx=<?= $idx ?>">

                <?= nl2br($value["content"]) ?></a></td>
            </tr>

            <tr>
                <td align="right" bgcolor="#333333" width="100%" height="30" colspan="2" style="padding:0px;">
                    <input type="checkbox" name="chkbox<?= $idx ?>" id="todaycloseyn<?= $idx ?>" value="checkbox" onFocus="this.blur();" onClick="closeWin(<?= $idx ?>);">
                    <font color="#ffffff" style="font-size:12px;">하루 동안 이 창을 열지 않습니다.
                        <b onClick="closeWin(<?= $idx ?>);return false" style="cursor:pointer;">[닫기]</b>
                    </font>&nbsp;
                </td>
            </tr>
        </table>
    </div>
<? $k++;} ?>

</form>
<script>
    //쿠키설정
    function setCookie(name, value, expiredays) {
        var todayDate = new Date();
        todayDate.setDate(todayDate.getDate() + expiredays);
        document.cookie = name + '=' + escape(value) + '; path=/; expires=' + todayDate.toGMTString() + ';'
    }

    //쿠키 불러오기
    function getCookie(name) {
        var obj = name + "=";
        var x = 0;
        while (x <= document.cookie.length) {
            var y = (x + obj.length);
            if (document.cookie.substring(x, y) == obj) {
                if ((endOfCookie = document.cookie.indexOf(";", y)) == -1)
                    endOfCookie = document.cookie.length;
                return unescape(document.cookie.substring(y, endOfCookie));
            }
            x = document.cookie.indexOf(" ", x) + 1;

            if (x == 0) break;
        }
        return "";
    }

    //닫기 버튼 클릭시
    function closeWin(key) {

        if ($("#todaycloseyn" + key).prop("checked")) {
            setCookie('divpop' + key, 'Y', 1);
        }
        $("#divpop" + key + "").hide();
    }

    $(function() {

        <? foreach ($pop as $key => $value) {
        ?>

            if (getCookie("divpop<?= $value['idx'] ?>") != "Y") {

                $("#divpop<?= $value['idx'] ?>").show();
            }
        <?
        } ?>
    });
</script>
<div id="wrap" class="visual_Bg">



		<!--flex_area-->
		<div class="flex_area">
			<!--section01-->
			<div class="section01">
				<div class="swiper mySwiper notice-swiper">
					<img class="notice_mainIcon" src="../img/main_notice.png" />
					<ul class="swiper-wrapper">

						<?foreach ($notice as $key => $value) {?>
                    <li class="swiper-slide" onclick="location.href='../sub/notice_view.php?idx=<?=$value['idx']?>&board_gubun=notice'">
						<span class="notit"><?=$value["title"]?></span>
							<span class="date"><?=substr($value["date"],0,10)?></span>
                    </li>
                <?}?>
					</ul>
					<a href="./sub/notice.php" class="noitce_more">MORE</a>
				</div>
			</div>
			<!--//section01-->


				<form name='logfrm' id="logfrm" method='POST'>
				<!--login_Flex-->
				<div class="login_Flex">
					<!--login_area-->
					<div class="login_area">
						<img src="../img/logo.png" class="logo_img">
						<!--로그인 전-->
						<?if($_SESSION["member_id"] == ""){?>
							<div class="item_1" style="display:block;">
						<?}else{?>
							<div class="item_1" style="display:none;">
						<?}?>
							<div class="index_input mb-25">
								<p class="in_tit">아이디</p>
								<input type="text" class="input_login" name="logid" id='userid' value="<?=$loginId?>" placeholder="아이디를 입력해주세요.">
							</div>
							<div class="index_input">
								<p class="in_tit">비밀번호</p>
								<input type="password" class="input_login" name="logpwd" id='logpwd' placeholder="비밀번호를 입력해주세요.">
							</div>
							<div class="sp20"></div>
							<input type="button" class="button01" value="<?=$login_9?>" onclick="logok()">
							<p class="impo_txt">대리점 및 가맹점 신청을 먼저 진행하신 <br> 후에 로그인이 가능합니다.</p>
						</div>
						<!--//로그인 전-->

						<!--관리자 검토중-->
						<?if($_SESSION["member_id"] == ""){?>
							<div class="item_2" style="display:none;">
						<?}else{?>
							<div class="item_2" style="display:block;">
						<?}?>
							<div class="contnet">
								<div class="in">
									<?
									if($json_balance["C_DIV"] == "3"){
										$divName="지사";
									}else if($json_balance["C_DIV"] == "4"){
										$divName="대리점";
									}else if($json_balance["C_DIV"] == "5"){
										$divName="가맹점";
									}
									?>
									<p><span class="s1"><?=$json_balance['C_NAME']?></span> 님은</p> <span class="s2">
										<?if($json_balance["C_STATE"] == 0){?>
											<span class="s3">현재 <?=$divName?> 승인 검토중입니다</span>
										<?}else if($json_balance["C_STATE"] == 1){?>
											<span class="s3">승인이 거절되었습니다.</span>
											담당자가 귀하의 휴대전화로 연락을 드릴 것입니다.
											담당자 휴대번호는 <?=$json_balance['c_admintel']?> 입니다.
										<?}else if($json_balance["C_STATE"] == 2){?>
											<span class="s3"> <?=$divName?> 승인이 보류되었습니다.</span>
											담당자가 귀하의 휴대전화로 연락을 드릴 것입니다.
											담당자 휴대번호는 <?=$json_balance['c_admintel']?> 입니다.
										<?}else if($json_balance["C_STATE"] == 3){?>
											<span class="s3">현재 <?=$divName?>  승인 완료되었습니다.</span>
											신청한 ID/PW로 관리자 접속 가능합니다.

											<?if($json_balance["C_DIV"] == "4" || $json_balance["C_DIV"] == "3"){?>
												<?if($json_balance["C_TYPE"]=="A"){?>
													<br>관리자 : <a style=" color:#fffffff;  text-decoration: underline;" href="<?=$json_balance["c_durl"]?>" target="_blank" style="color:#fffffff;"><?=$json_balance["c_durl"]?></a>
												<?} else if($json_balance["C_TYPE"]=="B"){?>
													<br>관리자 : <a style=" color:#f60622;  text-decoration: underline;" href="<?=$json_balance["c_durlb"]?>" target="_blank" style="color:#f60622;"><?=$json_balance["c_durlb"]?></a>
												<?} else if($json_balance["C_TYPE"]=="C"){?>
													<br>관리자 : <a style=" color:#059e5f;  text-decoration: underline;" href="<?=$json_balance["c_durlc"]?>" target="_blank" style="color:#059e5f;"><?=$json_balance["c_durlc"]?></a>
												<?}?>


											<?}else{?>
												<?if($json_balance["C_TYPE"]=="A"){?>
													<br>관리자: <a style=" color:#fffffff;  text-decoration: underline;" href="<?=$json_balance["c_gurl"]?>" target="_blank" style="color:#fffffff;"><?=$json_balance["c_gurl"]?></a>
												<?} else if($json_balance["C_TYPE"]=="B"){?>
													<br>관리자: <a style=" color:#f60622;  text-decoration: underline;" href="<?=$json_balance["c_gurlb"]?>" target="_blank" style="color:#f60622;"><?=$json_balance["c_gurlb"]?></a>
												<?} else if($json_balance["C_TYPE"]=="C"){?>
													<br>관리자: <a style=" color:#059e5f;  text-decoration: underline;" href="<?=$json_balance["c_gurlc"]?>" target="_blank" style="color:#059e5f;"><?=$json_balance["c_gurlc"]?></a>
												<?}?>
<br>
                                                                                                <br>로그인 없이 결제가능, 아래 주소를 저장하세요!
                                                                                                <!--<br>하단주소 클릭 하십시오! -->
                                                                                                <br>수기결제: <a style=" color:#fffffff;  text-decoration: underline;"  href="<?=$json_balance["C_URL"]?>" target="_blank"><?=$json_balance["C_URL"]?></a>
												<br><span style="color:#ff0000;">주의: 수기결제의 가맹점명을 확인하십시오!</span>
                                                                                               <!-- <br>이용가이드: <a style=" color:#fffffff;  text-decoration: underline;"  href="https://icopay.net/login.php" target="_blank">이용가이드</a>-->
											<?}?>
										<?}?>
									</span>
								</div>
								<div class="guide">
									<ul>
										<li>
											<img <?=$json_balance['C_STATE'] == 0 ? "src='../img/icon05.png' " : " src='../img/icon04.png' "?> class="icon04" id="state0">
											<p>승인 검토중</p>
										</li>
										<li>
											<img <?=$json_balance['C_STATE'] == 1 ? "src='../img/icon05.png' " : " src='../img/icon04.png' "?> class="icon04" id="state1">
											<p>승인거절</p>
										</li>
										<li>
											<img <?=$json_balance['C_STATE'] == 2 ? "src='../img/icon05.png' " : " src='../img/icon04.png' "?> class="icon04" id="state2">
											<p>승인보류</p>
										</li>
										<li>
											<img <?=$json_balance['C_STATE'] == 3 ? "src='../img/icon05.png' " : " src='../img/icon04.png' "?> class="icon04" id="state3">
											<p>승인완료</p>
										</li>
									</ul>
								</div>

							</div>
							<div class="sp20"></div>
							<?if($json_balance['C_STATE'] == 0){?>
								<input type="button" class="button01 p_mb15 m_mb15" value="수정" onclick="location.href='./main/modi.php'">
							<?}else{?>
								<input type="button" class="button01 p_mb15 m_mb15" value="정보확인" onclick="location.href='./main/main.php'">
								<?}?>
								<br>


							<input type="button" class="button06" value="로그아웃" onclick="location.href='./logout.php'">
						</div>
						<!--//관리자 검토중-->

					</div>
					<!--//login_area-->

					<!--join_link-->
					<div class="join_link">
						<div class="join_item00 join_item03">
							<img src="../img/icon02_new.png" class="icon_img">
							<p class="tit">간편결제 등록</p>
							<p class="stit">ICO 간편결제 등록신청<br>소속대리점 정보를 알아야 등록됩니다.</p>
							<div class="buttonBox"><a href="./join3.php?div=6">간편결제 등록</a></div>
						</div>
						<div class="join_item00 join_item01">
							<img src="../img/icon01.png" class="icon_img">
							<p class="tit">가맹점 등록</p>
							<p class="stit">ICO 가맹점 등록신청<br>상위 대리점 정보를 알아야 등록됩니다.</p>
							<div class="buttonBox"><a href="./join2.php?div=5">가맹점등록</a></div>
						</div>
						<div class="join_item00 join_item02">
							<img src="../img/icon02.png" class="icon_img">
							<p class="tit">대리점 등록</p>
							<p class="stit">ICO 대리점 등록신청<br>상위 지사 정보를 알아야 등록됩니다.</p>
							<div class="buttonBox"><a href="./join.php?div=4">대리점등록</a></div>
						</div>



					</div>
					<!--//join_link-->


				</div>
				<!--//login_Flex-->


<BR>

 <!-- <tr>
                <td align="center" colspan="1" span style="font-size: 6pt"><span style="color: #dc2618"> "ICOPAY" & "ICOCARD"</span><span style="color: #fbf8f8"> (주)온더라인의 국내 및 해외 CARD & PAYMENT NETWORK의 상품명입니다. </span></td>
            </tr>
-->

			</form>

		</div>

		<!--//flex_area-->



</div><!-- / wrap end -->





<script>
     $(".input_login").on("keyup", function (e) {
        if(e.which == 13){
            logok();
        }
    });


    $(".lang_select_list").hide();
    $(document).ready(function() {
        $(".lang_select").click(function() {
            $(".lang_select_list").toggle();
        });
    });

</script>

<script>
		function local(params) {
			location.href="?lang="+params;
		}

		var swiper = new Swiper(".notice-swiper", {
		direction: "vertical",
		slidesPerView: 1,
		pagination: {
			el: ".swiper-pagination",
			clickable: true,
		},
		autoplay: {
			delay: 5000,
			disableOnInteraction: false,
		},
	});
	</script>