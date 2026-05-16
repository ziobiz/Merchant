/*
 * 설명   : jQuery 메서드 모음
 * 사용처 : document.ready 구문에 실행함수 탑재
 */
(function ($, window, document, undefined) {
	$.fn.closest_descendent = function(filter) {
		var $found = $(),
			$currentSet = this; // Current place
		while ($currentSet.length) {
			$found = $currentSet.filter(filter);
			if ($found.length) break;  // At least one match: break loop
			// Get all children of the current set
			$currentSet = $currentSet.children();
		}
		return $found.first(); // Return first match of the collection
	} 
	$.fn.setTabMenu = function(){
		return this.each(function(){
			$('.ui-tab-menu a').on('click', this, function(e){
				var wrapTab = $(this).closest('.o-tab-menu');
				var tabMenu = $(this).closest('.ui-tab-menu');
				if(!$(this).closest('li').hasClass('on')){
					var show = $(this).attr('href');
					wrapTab.closest_descendent('.tab-on').removeClass('tab-on');
					wrapTab.find(show).addClass('tab-on');
					tabMenu.find('.on').removeClass('on');
					$(this).closest('li').addClass('on');
				}
				e.preventDefault();
			});
		});
	}
}(window.jQuery, window, document));

/*
 * 설명   : comUtil 메서드 모음
 */
var comUtil = window.comUtil || (function(){
	return {
		setCookie: function(name, value, expiredays){
			var today = new Date();
			today.setDate( today.getDate() + expiredays );
			document.cookie = name + "=" + escape( value ) + "; expires=" + today.toGMTString() + "; path=/";
		},
		getCookie: function(name){
			var dc = document.cookie;
			var prefix = name + "=";
			var begin = dc.indexOf("; " + prefix);
			if (begin == -1) {
				begin = dc.indexOf(prefix);
				if (begin != 0) { return null;}
			} else {
				begin += 2;
			}
			var end = document.cookie.indexOf(";", begin);
			if (end == -1) {
				end = dc.length;
			}
			return unescape(dc.substring(begin + prefix.length, end));
		},
		checkMobile: function(){
			var isMobile = false;
			var ua = navigator.userAgent.toLowerCase();
			var mobileDevice = new Array('iphone','ipod','ipad','android','blackberry','windows ce','nokia','webos','opera mini','sonyericsson','opera mobi','iemobile');
			for(var i=0;i<mobileDevice.length;i++){
				if(ua.indexOf(mobileDevice[i]) != -1){
					isMobile = true;
				}
			}
			return isMobile;
		},
		checkIos: function(){
			var iosDetect = false;
			var uaCheck = navigator.userAgent.toLowerCase();
			var iosDevice = new Array('iphone','ipod','ipad');
			for(var i=0;i<iosDevice.length;i++){
				if(uaCheck.indexOf(iosDevice[i]) != -1){
					iosDetect = true;
				}
			}
			return iosDetect;
		},
		checkAndroid: function(){
			var ua = navigator.userAgent.toLowerCase(),
			isAndroid;
			if(ua.indexOf('android') > -1) isAndroid = true;
			return isAndroid;
		},
		getURLParameter: function(sParam){
			var sPageURL = window.location.search.substring(1); 
			var sURLVariables = sPageURL.split('&'); 
			for (var i = 0; i < sURLVariables.length; i++) { 
				var sParameterName = sURLVariables[i].split('='); 
				if (sParameterName[0] == sParam) { 
					return sParameterName[1]; 
				} 
			} 
		},
		loadScript: function(src){
			var tag = document.createElement('script');
			tag.src = src;
			var firstScriptTag = document.getElementsByTagName('script')[0];
			firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
		},
		getIframeContent: function(id){
			var ifrm = document.getElementById(id);
			return ifrm.contentWindow || ifrm.contentDocument;
		},
		getRandomInt: function(min, max){
			return Math.floor(Math.random() * (max - min)) + min;
		},
		addComma: function(value){
			$(value).each(function(index){
				$(this).text($(this).text().split(/(?=(?:\d{3})+(?:\.|$))/g).join(','));
			});
		},
		getRatePer: function(min, max, value){
			var range = max - min;
			var tg = value - min;
			var per = tg / range;
			return per * 100;
		},
		getRateValue: function(min, max, per){
			var range = max - min;
			var tg = range * per;
			var value = tg + min;
			return value / 100;
		},
		inpuOnlyNumber: function(obj){
			$(obj).keydown(function(e){
			// Allow: backspace, delete, tab, escape, enter and .
			if ($.inArray(e.keyCode, [46, 8, 9, 27, 13, 110, 190]) !== -1 ||
				// Allow: Ctrl+A
				(e.keyCode == 65 && e.ctrlKey === true) || 
				// Allow: home, end, left, right
				(e.keyCode >= 35 && e.keyCode <= 39)) {

					// let it happen, don't do anything
					return;
			}

			// Ensure that it is a number and stop the keypress
			if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
				e.preventDefault();
			}
		});
		},
		checkIEVersion: function(nnnnn){
			var rv = -1;
			var rv2 = -1;
			if (navigator.appName == 'Microsoft Internet Explorer') {
				var ua = navigator.userAgent;
				var re = new RegExp("MSIE ([0-9]{1,}[\.0-9]{0,})");
				if (re.exec(ua) != null){
					rv = parseFloat(RegExp.$1);
					if(rv == 7){
						var trident = navigator.userAgent.match(/Trident\/(\d)/i);
						var re2 = new RegExp("([0-9]{1,}[\.0-9]{0,})");
						if (re2.exec(trident) != null){
							rv2 = parseFloat(RegExp.$1)
							if(rv2 == 4){rv = 8}
							else if(rv2 == 5){rv = 9}
							else{}
						}
					}
					$('html').addClass('ie'+rv);
				}
			} else if(navigator.appName == "Netscape"){                       
				/// in IE 11 the navigator.appVersion says 'trident'
				/// in Edge the navigator.appVersion does not say trident
				if(navigator.appVersion.indexOf('Trident') === -1){ 
					rv = 12; 
				} else {
					rv = 11;	
					$('html').addClass('ie'+rv);
				} 
			} 
		}
	}
}());


/*
 * 설명   : frontScript 메서드 모음
 * 사용처 : document.ready 구문에 실행함수 탑재
 */
var frontScript = window.frontScript || (function(){
	return {
		init: function(){			
			//common check
			frontScript.comCheck();
			
			//script
			frontScript.comContents();
		},
		comCheck: function(){
			// ios check
			//if(comUtil.checkIos() == false){ $("html").addClass("no-ios-device"); }  
			
			//mobile check
			if(comUtil.checkMobile() == true){ $("html").addClass("is-mobile"); }
			
			//ie check
			comUtil.checkIEVersion();												  
		},
		nsOption: function(){
			var option = {
				bouncescroll: false,
				autohidemode: false,
				background: '#162c49',
				cursorcolor: '#173457',
				cursorwidth: '10px',
				cursorborderradius: '3px',
				zindex: 1,
				cursorborder: '0'
			}
			return option;
		},
		comContents: function(){
			//custom scroll

			
			//tab(common)
			$('.o-tab-menu').setTabMenu();	
			
			//popup ajax
			if($('.ajax-popup-link').length > 0){
				$('.ajax-popup-link').magnificPopup({
					type: 'ajax',
					showCloseBtn: false,
					callbacks: {
						parseAjax: function(mfpResponse) {
							mfpResponse.data = $(mfpResponse.data).filter('.wrap-popup');
						},
						ajaxContentAdded: function() {
							//console.log('ajaxContentAdded = ', this.content);
						}
					}
				});
			}
			
			//popup close
			$(document).on('click', '.wrap-popup .popup-close', function (e) {
			  e.preventDefault();
			  $.magnificPopup.close();
			});
			
			//gnb open
			$('.header .btn-gnb').on('click', function(){
				if($('.header .btn-mypage.on').length>0) {
					$('.header .btn-mypage.on').trigger('click');
				}
				
				if(!$(this).hasClass('on')){
					$(this).addClass('on');
					$('.header .nh-gnb').addClass('on');
					$('.header .bg-hnav').addClass('on');
				}
				else{
					$(this).removeClass('on');
					$('.header .nh-gnb').removeClass('on');
					$('.header .bg-hnav').removeClass('on');
				}
			});
			
			//mypage open
			$('.header .btn-mypage').on('click', function(){
				if($('.header .btn-gnb.on').length>0) {
					$('.header .btn-gnb.on').trigger('click');
				}
				
				if(!$(this).hasClass('on')){
					$(this).addClass('on');
					$('.header .nh-mypage').addClass('on');
					$('.header .bg-hnav').addClass('on');
				}
				else{
					$(this).removeClass('on');
					$('.header .nh-mypage').removeClass('on');
					$('.header .bg-hnav').removeClass('on');
				}
			});
			
			//gnb bg click
			$('.header .bg-hnav').on('click', function(){
				$(this).removeClass('on');
				if($('.header .btn-gnb.on').length>0) {
					$('.header .btn-gnb.on').trigger('click');
				}
				if($('.header .btn-mypage.on').length>0) {
					$('.header .btn-mypage.on').trigger('click');
				}			
			});
			
			//gnb mobile sub open
			$('.nav-hm .mlist .area-over').on('click', function(e){
				var tg = $(this).next('.mlist-sub');
				if(tg.length>0){
					if($(this).hasClass('isOpen')){
						tg.slideUp('fast');
						$(this).removeClass('isOpen');
					}
					else{
						if($('.nav-hm .mlist .area-over.isOpen').length>0){
							$('.nav-hm .mlist .area-over.isOpen').next().slideUp('fast');
							$('.nav-hm .mlist .area-over.isOpen').removeClass('isOpen');
						}
						tg.slideDown('fast');
						$(this).addClass('isOpen');
					}
					e.preventDefault();
				}
			});
		}
	}	
}());

/*
 * document ready
 */
$(function(){	
	frontScript.init();
});
//입력한 문자열 전달
function inputNumberFormat(obj) {
	obj.value = comma(uncomma(obj.value));
}
  
//콤마찍기
function comma(str) {
	str = String(str);
	return str.replace(/(\d)(?=(?:\d{3})+(?!\d))/g, '$1,');
}

//콤마풀기
function uncomma(str) {
	str = String(str);
	return str.replace(/[^\d]+/g, '');
}