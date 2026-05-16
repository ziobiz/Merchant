<style>
	li a {
		display: block;
	}
</style>



<?

if ($_SESSION["user_code"] != "") {
	$user_name = $_SESSION["user_name"];
	$member_code = $_SESSION["user_code"];
	$user_jisa = $_SESSION["user_jisa"];
} else {

	$user_name = $json_balance["name"];
	$member_code = $_SESSION["member_code"];
	$user_jisa = $json_balance["jisa"];
}

$REQUEST_URI = explode("/", $_SERVER["SCRIPT_NAME"]);
$REQUEST_URI = $REQUEST_URI[count($REQUEST_URI) - 1];

$cate = json_decode(curl_c($api_history, "&Type=cate&cate1=$cate1_se&cate2=$cate2_se&cate3=$cate3_se"), true);
// echo curl_c($api_history, "&Type=cate&cate1=$cate1_se&cate2=$cate2_se&cate3=$cate3_se");

$cate1 = $cate["cate1"];
$cate2 = $cate["cate2"];
$cate1_all = $cate["cate1_all"];
$cate2_all = $cate["cate2_all"];
$cate3 = $cate["cate3"];

// print_r($cate1);

?>

<!-- div -->

<!--pc-->


<script>
	    function copy_code() {

var tmpTextarea = document.createElement('textarea');
tmpTextarea.value = "//icopay.net/main/main.php?code=<?=$_SESSION['member_code']?>&invitation=<?= $_SESSION['member_id'] ?>";

document.body.appendChild(tmpTextarea);
tmpTextarea.select();
tmpTextarea.setSelectionRange(0, 9999);

document.execCommand('copy');
document.body.removeChild(tmpTextarea);
alert('복사완료');
}
</script>
<div class="top m_hide">
	<div class="inner top_inner">

        <div class="logo">
            <a href="/main/main.php"><img src="../img/logo.png?v=3" alt="로고"></a>
        </div>
        <!--rArea-->
        <div class="rArea">
            <div class="menuTab">

                <ul class="all_category">
                    <!--<li class="hover-pro"><a href="#none">회사소개</a></li-->
					<li class="hover-pro"><a href="../sub/ord_registration.php">전체</a>
					<?foreach ($cate1_all as $k => $v) {?>


                    <li class="hover-pro"><a href="../sub/ord_registration.php?cate1_se=<?=$v['code']?>"><?=$v['text']?></a>
					<!--sub_menu-->
					<div class="sub_menu sub-Area">
						<div class="depth2_inner">

						<div class="pre_menu">
										<ul class="depth_inner">

											<li>
												<a class="main_menu" href="/sub/ord_registration.php?cate1_se=<?=$v['code']?>">전체</a>
											</li>
										</ul>
									</div>
						<?foreach ($cate2_all as $key => $value) {
						    if ($value["code1"] != $v["code"]) {
						       continue;
						    }
						    // if($_SESSION["member_code"] == "" && $value["code"] == "02"){
						    // 	continue;
						    // }
						    ?>
									<div class="pre_menu">
										<ul class="depth_inner">

											<li>
												<a class="main_menu" href="/sub/ord_registration.php?cate1_se=<?=$value["code1"]?>&cate2_se=<?=$value["code"]?>"><?=$value["text"]?></a>
											</li>
										</ul>
									</div>
								<?}?>
						</div>
					</div>
					<!--//sub_menu-->
					</li>
					<?}?>

					<?if($_SESSION["member_id"] != ""){?><li class="hover-pro"><a href="../office/board/dashboard.php">오피스</a></li><?}?>
                    <li class="hover-pro"><a  href="../sub/community_notice.php?board_gubun=notice">고객센터</a>
						<div class="sub_menu sub-Area">
							<div class="depth2_inner">
								<div class="pre_menu">
									<ul class="depth_inner">
										<li>
												<a class="main_menu" href="../sub/community_notice.php?board_gubun=notice">공지사항</a>
										</li>
										<li>
												<a class="main_menu" href="../sub/community_inquiry.php?board_gubun=1on1">문의하기</a>
										</li>
										<li>
												<a class="main_menu" href="../sub/community_FAQ.php?board_gubun=FAQ">FAQ</a>
										</li>
									</ul>
								</div>
							</div>
						</div>
					</li>



				</ul>
            </div>

        </div>

		<!--//rArea-->
   		<div class="rArea02">
   			<div class="pc_lnb">
				<ul>
					<? if ($_SESSION["member_id"] == "") { ?>
						<a href="#none" class="searchOn">
							<li><img src="../img/searchIcon.png" /></li>
						</a>
						<a href="../sub/ord_cart.php" class="cartIconArea">
							<li>
								<img src="../img/cartIcon.png" />
								<span class="cartCount"><?= count($shopping_cart_cookie) ?></span>
							</li>
						</a>
						<a href="../sub/my_info.php" class="infoIconArea">
							<li><img src="../img/infoIcon.png" /></li>
						</a>
						<a href="../login.php">
							<li>로그인</li>
						</a>
						<a href="../join.php">
							<li>회원가입</li>
						</a>
					<? } else { ?>
						<a href="#none" class="searchOn">
							<li><img src="../img/searchIcon.png" /></li>
						</a>
						<a href="../sub/ord_cart.php" class="cartIconArea">
							<li>
								<img src="../img/cartIcon.png" />
								<span class="cartCount"><?= count($shopping_cart_cookie) ?></span>
							</li>
						</a>
						<a href="../sub/my_order.php" class="infoIconArea">
							<li>
								<img src="../img/infoIcon.png" />
								<?if($json_balance["C_DIV"] == 0){?>
								<!-- <span class="memberShip">M</span> -->
								<?}?>
							</li>
						</a>
						<a href="../logout.php">
							<li>로그아웃</li>
						</a>
					<? } ?>
					<!-- <a href="../sub/community_event.php" ><li>고객센터</li></a> -->
					<!-- 	<li><a href="./ord_cart.php"><img src="../images/shopping_basket_icon.png"></a></li> -->

				</ul>
			</div>
			<div class="searchClose"><img src="../img/close.png" /></div>
		</div>
    </div>
</div>
<!--//pc-->


<div class="searchArea">
	<div class="topsearch">
		<input type="text" name="searchin" value="" class="searchin" placeholder="검색어를 입력하세요." />
		<img src="../img/lnbsearch.png" style="cursor:pointer;" onclick="searchin();" />
	</div>
</div>


<!--모바일-->
<div class="nav-layer pc_hide"></div>
<div class="sp55 pc_hide"></div>

<div class="header pc_hide">
	<div class="header_inner parent pc_hide">
		<div class="logo">
			<a class="pc_hide" href="../main/main.php"><img src="../img/logo.png?v=3"></a>
		</div>

		<div class="lnbArea">
			<img class="searchOn" src="../img/searchIcon.png" />
			<div class="cartBox">
				<img onclick="location.href='../sub/ord_cart.php'" src="../img/cartIcon.png" />
				<span class="cartCount"><?= count($shopping_cart_cookie) ?></span>
			</div>
			<img class="nav_btn" src="../img/nav_btn.png" />
		</div>

		<img id="close" src="../img/close.png" />

		<div class="searchClose"><img src="../img/close.png" /></div>
	</div>
	<!--//모바일-->


	<!-- 모바일 메인에 보이는 메뉴 -->
	<div class="pc_hide">

		<ul class="m-gnb">

			<? if ($_SESSION["member_id"] == "") { ?>
				<div class="login-prev">
					<div class="infoIcon">
						<img src="../img/m-infoIcon.png" />
					</div>
					<a href="../login.php">로그인 <img src="../img/arrow-right.png" /></a>
					<br>
					<a href="../join.php">회원가입 <img src="../img/arrow-right.png" /></a>
				</div>
			<? } else { ?>
				<div class="login-next">
					<div class="next-top">
						<div class="infoIcon">
							<img src="../img/m-infoIcon.png" />
							<!-- 멤버십표시 -->
							<?if($json_balance["C_DIV"] == 0){?>
							<!-- <span>M</span> -->
							<?}?>
							<!-- //멤버십표시 -->
						</div>
						<div class="txtArea">
							<p class="p1"><?=$json_balance['name']?>님 안녕하세요.</p>
							<p class="p2">누적 구매금액 <?=number_format($json_balance['sell_sum']["total"])?>원</p>
							<p class="p2">누적 적립포인트 <?=number_format($json_balance['av_total'])?>P</p>
							<div class="copyLink"  onclick="copy_code();">추천링크 복사하기</div>
						</div>
					</div>
					<div class="next-bot">
						<div class="txtArea">
							<p class="p1">잔여 포인트</p>
							<p class="p2"><?=number_format($json_balance["su_total"])?>P</p>
						</div>

					</div>
				</div>
			<? } ?>
<!--  -->
<li class="hover-pro"><a class="main_menu" href="/sub/ord_registration.php">전체</a></li>
<?foreach ($cate1_all as $k => $v) {?>


<li class="hover-pro"><a href="#none"><?=$v['text']?></a>
<!--sub_menu-->
<div class="sub_menu sub-Area">
	<div class="depth2_inner">

	<div class="pre_menu">
					<ul class="depth_inner">

						<li>
							<a class="main_menu" href="/sub/ord_registration.php?cate1_se=<?=$v['code']?>">전체</a>
						</li>
					</ul>
				</div>
	<?foreach ($cate2_all as $key => $value) {
		if ($value["code1"] != $v["code"]) {
		   continue;
		}
		// if($_SESSION["member_code"] == "" && $value["code"] == "02"){
		// 	continue;
		// }
		?>
				<div class="pre_menu">
					<ul class="depth_inner">

						<li>
							<a class="main_menu" href="/sub/ord_registration.php?cate1_se=<?=$value["code1"]?>&cate2_se=<?=$value["code"]?>"><?=$value["text"]?></a>
						</li>
					</ul>
				</div>
			<?}?>
	</div>
</div>
<!--//sub_menu-->
</li>
<?}?>

<!--  -->





                    <?if($_SESSION["member_id"] != ""){?><li class="hover-pro"><a href="../office/board/dashboard.php">오피스</a></li><?}?>
                    <!-- <li class="hover-pro"><a href="../sub/magazine.php">매거진</a></li> -->

					<li class="hover-pro"><a  href="#none">고객센터<img src="../img/select.png" class="menu_icon"></a>
						<div class="sub_menu sub-Area">
							<div class="depth2_inner">
								<div class="pre_menu">
									<ul class="depth_inner">
									<li>
												<a class="main_menu" href="../sub/community_notice.php?board_gubun=notice">공지사항</a>
										</li>
										<li>
												<a class="main_menu" href="../sub/community_inquiry.php?board_gubun=1on1">문의하기</a>
										</li>
										<li>
												<a class="main_menu" href="../sub/community_FAQ.php?board_gubun=FAQ">FAQ</a>
										</li>
									</ul>
								</div>
							</div>
						</div>
					</li>

					<?if($_SESSION["member_id"] != ""){?>
						<li class="hover-pro"><a href="#none">마이페이지<img src="../img/select.png" class="menu_icon"></a>
						<div class="sub_menu sub-Area">
							<div class="depth2_inner">
								<div class="pre_menu">
									<ul class="depth_inner">
										<li>
												<a class="main_menu" href="../sub/my_order.php">주문내역</a>
										</li>
										<li>
												<a class="main_menu" href="../sub/my_point.php">포인트</a>
										</li>
										<li>
												<a class="main_menu" href="../sub/my_info.php">나의 정보</a>
										</li>
									</ul>
								</div>
							</div>
						</div>
						<li class="hover-pro"><a href="../logout.php">로그아웃</a>
					</li>
					<?}?>
		</ul>
	</div>
</div>
<!-- 모바일 메인에 보이는 메뉴 -->

<div class="clear"></div>






<input type="text" style="display:none;" name="reffer" id="reffer" value="//icopay.net/refer.php?userid=<?= Encrypt($_SESSION["member_code"]) ?>&username=<?= Encrypt($json_balance["name"]) ?>">
<script>
	$(".dropdown-content").hide();
	$(document).ready(function() {
		$(".dropdown").click(function() {
			$(".dropdown-content").show();
		});
		$(".close-lang").click(function() {
			$(".dropdown-content").hide();
		});
	});

	function copy_link() {

		var urlAddress = $('#reffer');
		var copyText = document.getElementById("reffer"); // 복사할 TEXT BOX ID
		urlAddress.css('display', 'block')
		copyText.select();
		document.execCommand("COPY");
		urlAddress.css('display', 'none')

		alert('주소가 복사되었습니다');
	}
	function searchin(){
		var searchin = $(".searchin").val();
		if(searchin == "" || searchin == undefined){
			alert("검색어를 입력하세요");
			return false;
		}
		location.href="../sub/ord_registration.php?p_title="+searchin;
	}
	$(document).ready(function() {
		$('.hover-pro').hover(function(){
			$('.sub_menu', this).stop().slideDown('fast');
		}, function(){
			$('.sub_menu', this).stop().slideUp('fast');
		});

		$('.hover-pro > a').click(function(){
			$('.sub_menu', this).stop().slideDown('fast');
		}, function(){
			$('.sub_menu', this).stop().slideUp('fast');
		});
	});

	$(document).on("click", ".nav_btn", function(){
		$(".m-gnb").slideDown("fast");
		$(".lnbArea").hide();
		$(".nav-layer").fadeIn();
		$("#close").show();
	});
	$(document).on("click", "#close", function(){
		$(".m-gnb").slideUp("fast");
		$(".lnbArea").show();
		$(".nav-layer").fadeOut();
		$("#close").hide();
	});

	$(document).on("click", ".nav-layer", function(){
		$(".m-gnb").slideUp("fast");
		$(".lnbArea").show();
		$(".nav-layer").fadeOut();
		$("#close").hide();
	});



	<?if($_SESSION["member_code"] !=""){?>
// 	(function() {
//     var w = window;
//     if (w.ChannelIO) {
//       return (window.console.error || window.console.log || function(){})('ChannelIO script included twice.');
//     }
//     var ch = function() {
//       ch.c(arguments);
//     };
//     ch.q = [];
//     ch.c = function(args) {
//       ch.q.push(args);
//     };
//     w.ChannelIO = ch;
//     function l() {
//       if (w.ChannelIOInitialized) {
//         return;
//       }
//       w.ChannelIOInitialized = true;
//       var s = document.createElement('script');
//       s.type = 'text/javascript';
//       s.async = true;
//       s.src = 'https://cdn.channel.io/plugin/ch-plugin-web.js';
//       s.charset = 'UTF-8';
//       var x = document.getElementsByTagName('script')[0];
//       x.parentNode.insertBefore(s, x);
//     }
//     if (document.readyState === 'complete') {
//       l();
//     } else if (window.attachEvent) {
//       window.attachEvent('onload', l);
//     } else {
//       window.addEventListener('DOMContentLoaded', l, false);
//       window.addEventListener('load', l, false);
//     }
//   })();

//   ChannelIO('boot', {
//     "pluginKey": "d0d907fe-ee17-4d47-84ca-5050c44385ed", //please fill with your plugin key
//     "memberId": "<?=$_SESSION['member_id']?>", //fill with user id
//     "profile": {
//       "name": "<?=$json_balance['name']?>", //fill with user name
//       "mobileNumber": "<?=$json_balance['hand']?>", //fill with user phone number
//     //   "CUSTOM_VALUE_1": "111", //any other custom meta data
//     //   "CUSTOM_VALUE_2": "222"
//     }
//   });
  <?}?>
</script>


<script>
$(document).on("click", ".searchOn", function(){
    $(".searchArea").slideDown("fast");
	$(".pc_lnb , .top .rArea, .lnbArea").hide();
	$(".searchClose").show();
});
$(document).on("click", ".searchClose", function(){
    $(".searchArea").slideUp("fast");
	$(".pc_lnb , .top .rArea, .lnbArea").show();
	$(".searchClose").hide();
});
</script>