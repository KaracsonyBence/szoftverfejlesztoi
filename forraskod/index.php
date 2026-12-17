<?php
	include_once 'config.php';
?>
<!DOCTYPE HTML>
<html lang="<?php echo $lng['lang_code'];?>">
<head>
	<meta charset="UTF-8">
	<title>Activity Web Edition</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="style.css?<?php echo time();?>" />
	<script src="https://code.jquery.com/jquery-4.0.0.min.js"></script>
</head>
<body>
	<?php
		if(isset($_GET['p'])) {
			$p = $_GET['p'];
		} else $p = 'game';
		include_once $p .'.php';
	?>
	<div id="alertBox" style="display: none;">
		<h1 id="alertBoxHeader"></h1>
		<h3 id="alertBoxContent"></h3>
		<button class="secondary-button">OK</button>
	</div>
	<script>
		$(document).ready(function() {
			setTimeout(function() { 
		        $('#msg-box').fadeOut();
		    }, 2000);
		});
		function alertBox(header,content) {
			$('#alertBoxHeader').html(header);
			$('#alertBoxContent').html(content);
			$('#alertBox').show();
			$('#alertBox').on('click',function () {$('#alertBox').hide()});
		}
	</script>
</body>
</html>