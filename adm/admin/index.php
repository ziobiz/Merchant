<?
	session_start();
	session_destroy();
    // echo password_hash("123456",PASSWORD_DEFAULT);
    // exit;
?>
<!DOCTYPE html>
<!--[if IE 9]>         <html class="no-js lt-ie10" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html class="no-js" lang="en"> <!--<![endif]-->
    <head>
        <meta charset="utf-8">

        <title>Login to Icopay  Admin Page</title>

        <meta name="description" content="ProUI is a Responsive Bootstrap Admin Template created by pixelcave and published on Themeforest.">
        <meta name="author" content="pixelcave">
        <meta name="robots" content="noindex, nofollow">

		<meta http-equiv=Content-Type content="text/html; charset=utf-8"></meta>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

        <link rel="stylesheet" href="../css_admin/bootstrap.min.css">
        <link rel="stylesheet" href="../css_admin/plugins.css">
        <link rel="stylesheet" href="../css_admin/main.css">
        <link rel="stylesheet" href="../css_admin/themes.css">
    </head>


<style>

body { width: 100%; height: 0; padding-top: calc(1500/2560*100%); background: url(images/login-bg2.jpg) top center ; }

.login-title { padding-top: 20px; background-color: #000; background: rgba(0, 0, 0, 0.7) !important; }
.login-title .logo { width:250px; height:auto; margin: 20px; }
.login-title .lock { width:200px; height:180px; margin: 20px; }

.login-title h1 { font-size: 32px; color: #ffffff; }
.login-title h1 small { font-size: 16px; color: #dddddd; }

.btn-primary {
    /* Permalink - use to edit and share this gradient: http://colorzilla.com/gradient-editor/#1bbae1+0,8283e8+50,5c5de8+51,565bd8+71,575cdb+100 */
     background: #1bbae1;
    /* Old browsers */
     background: -moz-linear-gradient(-45deg, #1bbae1 0%, #8283e8 50%, #5c5de8 51%, #565bd8 71%, #1bbae1 100%);
    /* FF3.6-15 */
     background: -webkit-linear-gradient(-45deg, #1bbae1 0%,#8283e8 50%,#5c5de8 51%,#565bd8 71%,#1bbae1 100%);
    /* Chrome10-25,Safari5.1-6 */
     background: linear-gradient(135deg, #1bbae1 0%,#8283e8 50%,#5c5de8 51%,#565bd8 71%,#1bbae1 100%);
    /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
     filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#1bbae1', endColorstr='#1bbae1',GradientType=1 );
    /* IE6-9 fallback on horizontal gradient */
     background-size: 400% 400%;
     -webkit-animation: AnimationName 3s ease infinite;
     -moz-animation: AnimationName 3s ease infinite;
     animation: AnimationName 3s ease infinite;
     -webkit-animation: AnimationName 3s ease infinite;
     -moz-animation: AnimationName 3s ease infinite;
     animation: AnimationName 3s ease infinite;
     border: medium none;
}


/* Small devices, Tablets (>767px) */
@media screen and (min-width: 768px) {

    /* General */
    #login-background { height: 400px; }
    #login-background > img { top: 0; }

    #login-container { width: 480px; top: 100px; margin-left: -240px; }
}
</style>

<script>
		function enter_key()
		{

				$("#logpwd").keydown(function(evt){
				if((evt.keyCode)&&(evt.keyCode==13)){
				}
				});


			if (window.event.keyCode == 13)
			{
				document.loginForm.submit();
			}

		}
</script>

    <body id="page-login" onload="document.forms.loginForm.id.focus();">


        <!-- Login Full Background -->
        <!-- For best results use an image with a resolution of 1280x1280 pixels (prefer a blurred image for smaller file size) -->
        <!--<img src="images/bg.jpg" alt="Login Full Background" class="animation-pulseSlow" style="max-width:100%; height:auto;">-->
        <!-- END Login Full Background -->



        <!-- Login Container -->
        <div id="login-container" class="animation-fadeIn">

		<div id="particles-js"></div>
            <!-- Login Title -->
            <div class="login-title text-center">
                <h1>
					<strong>Icopay </strong><br><br><br><br>
					<small>Please <strong>Login</strong></small>
				</h1>
            </div>
            <!-- END Login Title -->

            <!-- Login Block -->
            <div class="block push-bit">
                <!-- Login Form -->
                <form action="admin_login.php" method="post" id="loginForm" name='loginForm' class="form-horizontal form-bordered form-control-borderless">
                    <div class="form-group">
                        <div class="col-xs-12">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="gi gi-user"></i></span>
                                <input type="text" id="login-id" name="id" class="form-control input-lg" placeholder="id">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-xs-12">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="gi gi-keys"></i></span>
                                <input type="password" id="login-password" name="pass" class="form-control input-lg" placeholder="Password" Onkeydown='enter_key()'>
                            </div>
                        </div>
                    </div>

                    <div class="form-group form-actions">
                        <div class="col-xs-4">
                            <!--<label class="switch switch-primary" data-toggle="tooltip" title="Remember Me?">
                                <input type="checkbox" id="login-remember-me" name="login-remember-me" checked>
                                <span></span>
                            </label>-->
                        </div>
                        <div class="col-xs-8 text-right">
                            <button type="button" class="btn btn-sm btn-primary" onclick="loginForm.submit();"><i class="fa fa-angle-right"></i> Login</button>
                        </div>
                    </div>
                </form>
                <!-- END Login Form -->

            </div>
            <!-- END Login Block -->
        </div>
        <!-- END Login Container -->

        <!-- Modal Terms -->
        <div id="modal-terms" class="modal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title">Terms &amp; Conditions</h4>
                    </div>
                    <div class="modal-body">
                        <h4>Title</h4>

                    </div>
                </div>
            </div>
        </div>
        <!-- END Modal Terms -->

        <!-- jQuery, Bootstrap.js, jQuery plugins and Custom JS code -->
        <script src="../js/vendor/jquery.min.js"></script>
        <script src="../js/vendor/bootstrap.min.js"></script>
        <script src="../js/plugins.js"></script>
        <script src="../js/app.js"></script>

    </body>
</html>