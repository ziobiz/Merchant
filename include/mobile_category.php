			<div class="section-left pc_hide">
						<div class="main-category"><a href="#none">대시보드</a></div>
						<div class="main-category"><a href="#none">주문관리</a></div>
						<div class="main-category"><a href="#none">적립금</a></div>
						<div class="main-category"><a href="#none">컨슈머현황</a></div>
						<div class="main-category"><a href="#none">멤버십 추천</a></div>
						<div class="main-category">
							<a href="#none">계보도</a>
							<div class="sub-category">
								<a href="#none">- 다이렉트</a>
								<a href="#none">- 독립팀</a>
							</div>
						</div>
						<div class="main-category">
							<a href="#none">팀 실적</a>
								<div class="sub-category">
									<a href="#none">- 나의 팀 실적</a>
									<a href="#none">- 전체 팀 실적</a>
								</div>
							</a>
						</div>
						<div class="main-category"><a href="#none">보너스</a></div>
						<div class="main-category"><a href="#none">회원정보</a></div>


						<div class="sp30"></div>
						<a class="logout-btn" href="../logout.php">로그아웃</a>
						
						<div class="sp60"></div>
			</div>

<script>
	$(document).ready(function(){
		$('.sub-category').hide();
		$(".main-category").click(function() {
			$(this).children(".sub-category").slideToggle("100");
			$(this).find(".right").toggleClass("fa-caret-up fa-caret-down");
		});
	});

</script>

<!--선택한것만 배경색바꾸기-->
<script type="text/javascript">
        $(document).ready(function () {
            $(".main-category").each(function () {
                $(this).click(function () {
                    $(this).addClass("categoryBg");                      //클릭된 부분을 상단에 정의된 CCS인 selected클래스로 적용
                    $(this).siblings().removeClass("categoryBg");  //siblings:형제요소들,    removeClass:선택된 클래스의 특성을 없앰
                });
            });
        });
    </script>
<!--선택한것만 배경색바꾸기-->


