<script language="JavaScript">
function change_pr(idx) {
    location.replace('main.php?menu=6&sub_menu=4&in_menu=2&idx=' + idx);
}

function del_pr(value) {
    if (confirm("삭제하시겠습니까?")) {
        location.href = "product_class_delete.php?idx=" + value;
    }
}

function pr_ig_add(idx) {
    location.replace('main.php?menu=6&sub_menu=1&in_menu=3&idx=' + idx);
}

function searchForm() {
    document.productfrm.submit();
}


function pr_add() {
    location.replace('main.php?menu=6&sub_menu=4&in_menu=1');
}


function showPopup(idx) {
    window.open('main.php?menu=6&sub_menu=1&in_menu=6&idx=' + idx, "제품성분", "width=700, height=500, left=100, top=50");
}
</script>
<style>
table {
    width: 100%;
    border: 1px solid #444444;
    border-collapse: collapse;
}

#mi th,
td {
    padding: 1%;
    border: 1px solid #444444;
}
</style>
<!-- All Products Block -->
<div class="block full">



    <?
$code1_idx = $_GET["code1_idx"];
$code2_idx = $_GET["code2_idx"];
$code3_idx = $_GET["code3_idx"];
$url="&code1_idx=$code1_idx&code2_idx=$code2_idx&code3_idx=$code3_idx";
// cate1_text
// idx1
// code1_text_old
// cate1_text_old

if($_SESSION["level"] == 9){
    $addQuery="and C_DIV='1'";
}
$db->get("select max(code1) as cc from cate where a_key='$a_key' $addQuery  ",$cs,$cn);
if($cs[0]["cc"] == ""){
	$cs[0]["cc"]=0;
}

$max_code = str_pad($cs[0]["cc"]+1,2,0,STR_PAD_LEFT);

$db->get("select max(code2) as cc from cate  where code1='$code1_idx'",$cs,$cn);
if($cs[0]["cc"] == ""){
	$cs[0]["cc"]=0;
}
$max_code2 = str_pad($cs[0]["cc"]+1,2,0,STR_PAD_LEFT);
$db->get("select max(code3) as cc from cate  where code1='$code1_idx' and code2='$code2_idx'",$cs,$cn);
if($cs[0]["cc"] == ""){
	$cs[0]["cc"]=0;
}
$max_code3 = str_pad($cs[0]["cc"]+1,2,0,STR_PAD_LEFT);

if(	$code1_idx != ""){


	$db->get("select *,code1 as cc,view as view1_text from cate  where code1='$code1_idx' $addQuery ",$cs,$cn);
	$max_code = str_pad($cs[0]["cc"],2,0,STR_PAD_LEFT);
	$cate1_text = $cs[0]["cate1"];
	$idx1 = $cs[0]["idx"];
	$code1_text_old = $cs[0]["code1"];
	$cate1_text_old = $cs[0]["cate1"];
	$view1_text = $cs[0]["view1_text"];
	$c_div = $cs[0]["c_div"];

	$db->get("select *,code2 as cc from cate where code1='$code1_idx' and code2 <>''  group by code2 order by code2",$cs2,$cn2);
	if(	$code2_idx != ""){
		$db->get("select *,code2 as cc,view as view2_text from cate  where code1='$code1_idx' and code2='$code2_idx' ",$cs,$cn);
		$max_code2 = str_pad($cs[0]["cc"],2,0,STR_PAD_LEFT);
		$cate2_text = $cs[0]["cate2"];
		$idx2 = $cs[0]["idx"];
		$code2_text_old = $cs[0]["code2"];
		$cate2_text_old = $cs[0]["cate2"];
        $view2_text = $cs[0]["view2_text"];

		$db->get("select *,code3 as cc from cate where code1='$code1_idx' and code2='$code2_idx' and code3 <>''  group by code3 order by code3",$cs3,$cn3);
		if(	$code3_idx != ""){
			$db->get("select *,code3 as cc from cate  where  code1='$code1_idx' and code2='$code2_idx' and code3='$code3_idx' ",$cs,$cn);
			$max_code3 = str_pad($cs[0]["cc"],2,0,STR_PAD_LEFT);
			$cate3_text = $cs[0]["cate3"];
			$idx3 = $cs[0]["idx"];
			$code3_text_old = $cs[0]["code3"];
			$cate3_text_old = $cs[0]["cate3"];



		}
	}

}
$db->get("select * from cate where a_key='$a_key'  $addQuery  group by code1 order by code1",$cs,$cn);

?>
    <form action="?menu=6&sub_menu=4" method="post" name="form" id="form">
        <div style="margin-bottom:15px;">
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <input type="button" value="초기 화면" onclick="location.href='?menu=6&sub_menu=4'" style="margin-right:15px;">
            <input type="button" value="첫분류선택 화면"
                onclick="location.href='?menu=6&sub_menu=4&code1_idx=<?=$code1_idx?>'">


        </div>
        <div>
            <div style="display:inline-block;width:680px;margin-right:1%;">
                <table id="mi">
                    <tr>
                        <td style="text-align: center;">분류번호</td>
                        <td style="text-align: center;">타이틀</td>
                        <td style="text-align: center;">뷰</td>
                        <!-- <td style="text-align: center;">소비자몰</td> -->
                        <td style="text-align: center;">수정/삭제</td>
                    </tr>
                    <?foreach ($cs as $key => $value) {?>
                    <tr>
                        <td><?=$value["code1"]?></td>
                        <td><?=$value["cate1"]?></td>
                        <td><?=$value["view"] == 1 ? "V" : "X"?></td>
                        <!-- <td><?=$value["c_div"] == 1 ? "V" : "X"?></td> -->
                        <td>
                            <input type="button" value="선택"
                                onclick="location.href='?menu=6&sub_menu=4&code1_idx=<?=$value['code1']?>'"
                                valid.idx="<?=$value['idx']?>" valid.idx="<?=$value['idx']?>"
                                valid.name="<?=$value['cate1']?>" valid.code="<?=$value['code1']?>" class="">
                            <input type="button" value="삭제" class="del1" valid.idx="<?=$value['idx']?>">
                        </td>
                    </tr>
                    <?}?>
                    <tr>
                        <td>
                            <input type="text" name="code1_text" id="code1_text" value="<?=$max_code?>">

                        </td>
                        <td>
                            <input type="text" name="cate1_text" id="cate1_text" placeholder="카테고리 이름"
                                value="<?=$cate1_text?>">
                            <input type="hidden" name="idx1" id="idx1" value="<?=$idx1?>">
                            <input type="hidden" name="code1_text_old" id="code1_text_old" value="<?=$code1_text_old?>">
                            <input type="hidden" name="cate1_text_old" id="cate1_text_old" value="<?=$cate1_text_old?>">
                        </td>
                        <td>
                            <input type="checkbox" name="view1_text" id="view1_text" value="1" <?=$view1_text == 1 ? " checked " : " "?>>

                        </td>
                        <!-- <td>
                            <input type="checkbox" name="c_div" id="c_div" value="1" <?=$c_div == 1 || $_SESSION['level']==9 ? " checked " : " "?>>

                        </td> -->
                        <td>
                            <input type="button" value="수정" class="mod1">
                            <input type="button" value="추가" class="add1">
                        </td>
                    </tr>
                </table>
            </div>
            <div style="display:inline-block;width:680px;margin-right:1%;">
                <table>
                    <tr>
                        <td style="text-align: center;">분류번호</td>
                        <td style="text-align: center;">타이틀</td>
                        <td style="text-align: center;">뷰</td>
                        <td style="text-align: center;">수정/삭제</td>
                    </tr>
                    <?foreach ($cs2 as $key => $value) {?>
                    <tr>
                        <td><?=$value["code2"]?></td>
                        <td><?=$value["cate2"]?></td>
                        <td><?=$value["view"] == 1 ? "V" : "X"?></td>
                        <td>
                            <input type="button" value="선택"
                                onclick="location.href='?menu=6&sub_menu=4&code1_idx=<?=$code1_idx?>&code2_idx=<?=$value['code2']?>'"
                                valid.idx="<?=$value['idx']?>" valid.idx="<?=$value['idx']?>"
                                valid.name="<?=$value['cate2']?>" valid.code="<?=$value['code2']?>" class="">
                            <input type="button" value="삭제" class="del2" valid.idx="<?=$value['idx']?>">
                        </td>
                    </tr>
                    <?}?>
                    <tr>
                        <td>
                            <input type="text" name="code2_text" id="code2_text" value="<?=$max_code2?>">

                        </td>
                        <td>
                            <input type="text" name="cate2_text" id="cate2_text" placeholder="카테고리 이름"
                                value="<?=$cate2_text?>">
                            <input type="hidden" name="idx2" id="idx2" value="<?=$idx2?>">
                            <input type="hidden" name="code2_text_old" id="code2_text_old" value="<?=$code2_text_old?>">
                            <input type="hidden" name="cate2_text_old" id="cate2_text_old" value="<?=$cate2_text_old?>">
                        </td>
                        <td>
                            <input type="checkbox" name="view2_text" id="view2_text" value="1" <?=$view2_text == 1 ? " checked " : " "?>>

                        </td>
                        <td>

                            <input type="button" value="수정" class="mod2">
                            <input type="button" value="추가" class="add2">
                        </td>
                    </tr>
                </table>
            </div>
            <!-- <div style="display:inline-block;width:30%;">
							<table>
								<tr>
									<td style="text-align: center;">분류번호</td><td style="text-align: center;">타이틀</td><td style="text-align: center;">수정/삭제</td>
								</tr>
								<?foreach ($cs3 as $key => $value) {?>
									<tr>
										<td><?=$value["code3"]?></td>
										<td><?=$value["cate3"]?></td>
										<td>
											<input type="button" value="선택" onclick="location.href='?menu=6&sub_menu=4&code1_idx=<?=$code1_idx?>&code2_idx=<?=$code2_idx?>&code3_idx=<?=$value['code3']?>'" valid.idx="<?=$value['idx']?>" valid.idx="<?=$value['idx']?>" valid.name="<?=$value['cate3']?>"  valid.code="<?=$value['code3']?>" class="">
											<input type="button" value="삭제" class="del3" valid.idx="<?=$value['idx']?>">
										</td>
									</tr>
								<?}?>
								<tr>
									<td>
										<input type="text" name="code3_text" id="code3_text"  value="<?=$max_code3?>">

									</td>
									<td >
										<input type="text" name="cate3_text" id="cate3_text" placeholder="카테고리 이름" value="<?=$cate3_text?>">
										<input type="hidden" name="idx3" id="idx3" value="<?=$idx3?>">
										<input type="hidden" name="code3_text_old" id="code3_text_old" value="<?=$code3_text_old?>">
										<input type="hidden" name="cate3_text_old" id="cate3_text_old" value="<?=$cate3_text_old?>">
									</td>

									<td>
										<input type="button" value="수정" class="mod3">
										<input type="button" value="추가" class="add3">
									</td>
								</tr>
							</table>
						</div> -->
        </div>
    </form>
    <!-- END All Products Block -->
</div>
<!-- END Page Content -->


<script>
$(document).ready(function() {
    // mod1
    // add1
    $(".del1").on("click", function() {
        var idx = $(this).attr("valid.idx");
        if (idx == "" || idx == undefined) {
            alert("에러");
            return false;
        }
        $.ajax({
            type: "POST",
            url: "./product_classDo.php",
            data: {
                "idx": idx,
                "type": "del1"
            },
            dataType: "json",
            success: function(response) {
                alert(response.msg);
                if (response.result == "1") {
                    location.reload();
                } else {
                    return false;
                }
            }
        });

    });
    $(".del2").on("click", function() {
        var idx = $(this).attr("valid.idx");

        if (idx == "" || idx == undefined) {
            alert("에러");
            return false;
        }

        $.ajax({
            type: "POST",
            url: "./product_classDo.php",
            data: {
                "idx": idx,
                "type": "del2"
            },
            dataType: "json",
            success: function(response) {
                alert(response.msg);
                if (response.result == "1") {
                    location.reload();
                } else {
                    return false;
                }
            }
        });

    });
    $(".del3").on("click", function() {
        var idx = $(this).attr("valid.idx");

        if (idx == "" || idx == undefined) {
            alert("에러");
            return false;
        }

        $.ajax({
            type: "POST",
            url: "./product_classDo.php",
            data: {
                "idx": idx,
                "type": "del3"
            },
            dataType: "json",
            success: function(response) {
                alert(response.msg);
                if (response.result == "1") {
                    location.reload();
                } else {
                    return false;
                }
            }
        });

    });
    $(".add1").on("click", function() {
        var code1_text = $("#code1_text").val();
        var cate1_text = $("#cate1_text").val();
        var view1_text = $("#view1_text").is(":checked");
        // var c_div = $("#c_div").is(":checked");
        if(view1_text){
            view1_text=1;
        }else{
            view1_text=0;
        }
        // if(c_div){
        //     c_div=1;
        // }else{
        //     c_div=0;
        // }
        if (code1_text == "" || code1_text == undefined) {
            alert("코드를 입력해주세요.");
            $("#code1_text").focus();
            return false;
        }
        if (cate1_text == "" || cate1_text == undefined) {
            alert("타이틀을 입력해주세요.");
            $("#cate1_text").focus();
            return false;
        }
        $.ajax({
            type: "POST",
            url: "./product_classDo.php",
            data: {
                "cate1_text": cate1_text,
                "code1_text": code1_text,
                "view1_text": view1_text,
                // "c_div": c_div,
                "type": "add1"
            },
            dataType: "json",
            success: function(response) {
                alert(response.msg);
                if (response.result == "1") {
                    location.reload();
                } else {
                    return false;
                }
            }
        });

    });
    $(".add2").on("click", function() {
        var code1_text = $("#code1_text").val();
        var cate1_text = $("#cate1_text").val();
        var view2_text = $("#view2_text").is(":checked");
        if(view2_text){
            view2_text=1;
        }else{
            view2_text=0;
        }
        if (code1_text == "" || code1_text == undefined) {
            alert("첫번째 분류를 선택해주세요");
            return false;
        }
        if (cate1_text == "" || cate1_text == undefined) {
            alert("첫번째 분류를 선택해주세요");
            return false;
        }
        var code2_text = $("#code2_text").val();
        var cate2_text = $("#cate2_text").val();
        if (code2_text == "" || code2_text == undefined) {
            alert("두번째 코드를 입력해주세요.");
            $("#code2_text").focus();
            return false;
        }
        if (cate2_text == "" || cate2_text == undefined) {
            alert("두번째 타이틀을 입력해주세요.");
            $("#cate2_text").focus();
            return false;
        }
        $.ajax({
            type: "POST",
            url: "./product_classDo.php",
            data: {
                "cate1_text": cate1_text,
                "code1_text": code1_text,
                "cate2_text": cate2_text,
                "code2_text": code2_text,
                "view2_text": view2_text,
                "type": "add2"
            },
            dataType: "json",
            success: function(response) {
                alert(response.msg);
                if (response.result == "1") {
                    location.reload();
                } else {
                    return false;
                }
            }
        });

    });
    $(".add3").on("click", function() {
        var code1_text = $("#code1_text").val();
        var cate1_text = $("#cate1_text").val();
        if (code1_text == "" || code1_text == undefined) {
            alert("첫번째 분류를 선택해주세요");
            return false;
        }
        if (cate1_text == "" || cate1_text == undefined) {
            alert("첫번째 분류를 선택해주세요");
            return false;
        }
        var code2_text = $("#code2_text").val();
        var cate2_text = $("#cate2_text").val();
        if (code2_text == "" || code2_text == undefined) {
            alert("두번째 분류를 선택해주세요");
            return false;
        }
        if (cate2_text == "" || cate2_text == undefined) {
            alert("두번째 분류를 선택해주세요");
            return false;
        }
        var code3_text = $("#code3_text").val();
        var cate3_text = $("#cate3_text").val();
        if (code3_text == "" || code3_text == undefined) {
            alert("세번째 코드를 입력해주세요.");
            $("#code3_text").focus();
            return false;
        }
        if (cate3_text == "" || cate3_text == undefined) {
            alert("세번째 타이틀을 입력해주세요.");
            $("#cate3_text").focus();
            return false;
        }
        $.ajax({
            type: "POST",
            url: "./product_classDo.php",
            data: {
                "cate1_text": cate1_text,
                "code1_text": code1_text,
                "cate2_text": cate2_text,
                "code2_text": code2_text,
                "cate3_text": cate3_text,
                "code3_text": code3_text,
                "type": "add3"
            },
            dataType: "json",
            success: function(response) {
                alert(response.msg);
                if (response.result == "1") {
                    location.reload();
                } else {
                    return false;
                }
            }
        });

    });
    $(".mod1").on("click", function() {
        var code1_text = $("#code1_text").val();
        var cate1_text = $("#cate1_text").val();
        var cate1_text_old = $("#cate1_text_old").val();
        var code1_text_old = $("#code1_text_old").val();
        var idx1 = $("#idx1").val();
        var view1_text = $("#view1_text").is(":checked");
        if(view1_text){
            view1_text=1;
        }else{
            view1_text=0;
        }
        // var c_div = $("#c_div").is(":checked");
        // if(c_div){
        //     c_div=1;
        // }else{
        //     c_div=0;
        // }

        if (code1_text == "" || code1_text == undefined) {
            alert("코드를 입력해주세요.");
            return false;
        }
        if (cate1_text == "" || cate1_text == undefined) {
            alert("타이틀을 입력해주세요.");
            return false;
        }
        if (idx1 == "" || idx1 == undefined) {
            alert("수정할 분류를 선택버튼을 눌러 선택해주세요.");
            return false;
        }
        $.ajax({
            type: "POST",
            url: "./product_classDo.php",
            data: {
                "cate1_text": cate1_text,
                "code1_text": code1_text,
                "cate1_text_old": cate1_text_old,
                "code1_text_old": code1_text_old,
                "view1_text": view1_text,
                // "c_div": c_div,
                "type": "mod1",
                "idx1": idx1
            },
            dataType: "json",
            success: function(response) {
                alert(response.msg);
                if (response.result == "1") {
                    location.reload();
                } else {
                    return false;
                }
            }
        });

    });
    $(".mod2").on("click", function() {
        var code1_text = $("#code1_text").val();
        var cate1_text = $("#cate1_text").val();
        var cate1_text_old = $("#cate1_text_old").val();
        var code1_text_old = $("#code1_text_old").val();

        var code2_text = $("#code2_text").val();
        var cate2_text = $("#cate2_text").val();
        var cate2_text_old = $("#cate2_text_old").val();
        var code2_text_old = $("#code2_text_old").val();
        var idx2 = $("#idx2").val();
        var view2_text = $("#view2_text").is(":checked");
        if(view2_text){
            view2_text=1;
        }else{
            view2_text=0;
        }
        if (code1_text == "" || code1_text == undefined) {
            alert("첫번째 분류를 선택하세요");
            return false;
        }
        if (cate1_text == "" || cate1_text == undefined) {
            alert("첫번째 분류를 선택하세요");
            return false;
        }
        if (code2_text == "" || code2_text == undefined) {
            alert("코드를 입력해주세요.");
            $("#code2_text").focus();
            return false;
        }
        if (cate2_text == "" || cate2_text == undefined) {
            alert("타이틀을 입력해주세요.");
            $("#cate2_text").focus();
            return false;
        }
        if (idx2 == "" || idx2 == undefined) {
            alert("수정할 분류를 선택버튼을 눌러 선택해주세요.");
            return false;
        }
        $.ajax({
            type: "POST",
            url: "./product_classDo.php",
            data: {
                "cate1_text": cate1_text,
                "code1_text": code1_text,
                "cate1_text_old": cate1_text_old,
                "code1_text_old": code1_text_old,
                "cate2_text": cate2_text,
                "code2_text": code2_text,
                "cate2_text_old": cate2_text_old,
                "code2_text_old": code2_text_old,
                "view2_text": view2_text,
                "type": "mod2",
                "idx2": idx2
            },
            dataType: "json",
            success: function(response) {
                alert(response.msg);
                if (response.result == "1") {
                    location.reload();
                } else {
                    return false;
                }
            }
        });

    });
    $(".mod3").on("click", function() {
        var code1_text = $("#code1_text").val();
        var cate1_text = $("#cate1_text").val();
        var cate1_text_old = $("#cate1_text_old").val();
        var code1_text_old = $("#code1_text_old").val();

        var code2_text = $("#code2_text").val();
        var cate2_text = $("#cate2_text").val();
        var cate2_text_old = $("#cate2_text_old").val();
        var code2_text_old = $("#code2_text_old").val();

        var code3_text = $("#code3_text").val();
        var cate3_text = $("#cate3_text").val();
        var cate3_text_old = $("#cate3_text_old").val();
        var code3_text_old = $("#code3_text_old").val();


        var idx3 = $("#idx3").val();
        if (code1_text == "" || code1_text == undefined) {
            alert("첫번째 분류를 선택하세요");
            return false;
        }
        if (cate1_text == "" || cate1_text == undefined) {
            alert("첫번째 분류를 선택하세요");
            return false;
        }
        if (code2_text == "" || code2_text == undefined) {
            alert("두번째 분류를 선택하세요");
            return false;
        }
        if (cate2_text == "" || cate2_text == undefined) {
            alert("두번째 분류를 선택하세요");
            return false;
        }
        if (code3_text == "" || code3_text == undefined) {
            alert("코드를 입력해주세요.");
            $("#code3_text").focus();
            return false;
        }
        if (cate3_text == "" || cate3_text == undefined) {
            alert("타이틀을 입력해주세요.");
            $("#cate3_text").focus();
            return false;
        }
        if (idx3 == "" || idx3 == undefined) {
            alert("수정할 분류를 선택버튼을 눌러 선택해주세요.");
            return false;
        }
        $.ajax({
            type: "POST",
            url: "./product_classDo.php",
            data: {
                "cate1_text": cate1_text,
                "code1_text": code1_text,
                "cate1_text_old": cate1_text_old,
                "code1_text_old": code1_text_old,
                "cate2_text": cate2_text,
                "code2_text": code2_text,
                "cate2_text_old": cate2_text_old,
                "code2_text_old": code2_text_old,
                "cate3_text": cate3_text,
                "code3_text": code3_text,
                "cate3_text_old": cate3_text_old,
                "code3_text_old": code3_text_old,
                "type": "mod3",
                "idx3": idx3
            },
            dataType: "json",
            success: function(response) {
                alert(response.msg);
                if (response.result == "1") {
                    location.reload();
                } else {
                    return false;
                }
            }
        });

    });
    $(".ca1").on("click", function() {
        var code = $(this).attr("valid.code");
        var name = $(this).attr("valid.name");
        var idx = $(this).attr("valid.idx");
        $("#cate1_text").val(name);
        $("#cate1_text_old").val(name);
        $("#code1_text").val(code);
        $("#code1_text_old").val(code);
        $("#idx1").val(idx);
    });



});
</script>