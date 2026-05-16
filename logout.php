<?
session_start();
unset($_SESSION);
session_destroy();
?>
<script>
	location.href="./login.php"
</script>