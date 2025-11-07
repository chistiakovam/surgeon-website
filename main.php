<!DOCTYPE html>
<html lang="en">
	<head>
		<link href='../css/design.css' rel='stylesheet' type='text/css'>
		<link href='images/shortcuticon.jpg' rel='shortcut icon' type='image/jpeg'>
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Belleza&family=Comfortaa:wght@300..700&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Manrope:wght@200..800&family=Poiret+One&display=swap" rel="stylesheet">
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Belleza&family=Caudex:ital,wght@0,400;0,700;1,400;1,700&family=Comfortaa:wght@300..700&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Manrope:wght@200..800&family=Poiret+One&display=swap" rel="stylesheet">
		<title>
			Andrey Chistiakov | Rhinoplasty
		</title> 
		<?php 
			include 'utility.php';
		?>
	</head>
	<body>
		<div class = 'header'>
			<div class='banner'>
				<h1>Andrey Chistiakov</h1>
			</div>
			<div id="google_translate_element"></div>
		</div>
		<?php
			displayMenu();
		?>
		<div class='info'>
			<div class = 'mainpic'>
				<img src="images/doctor2.png" alt = 'Picture of the Doctor' width = '575' height = '880'>
			</div>
			<div class='maininfo'>
				<p>Hello! My name is Andrey Leonidovich.
				I work as a plastic surgeon and otolaryngologist at the Constanta Clinic.
				My area of interest is aesthetic and reconstructive surgeries in the face and body.
				You can make an appointment with me at the Constanta Clinic (Yaroslavl, Pobedy St., 15) or by calling +7(485)274-77-74</p>
			</div>
		</div>
		<?php
			displayCopyrightInfo();
		?>
		<script src="script.js"></script>
		<script type="text/javascript">
			function googleTranslateElementInit() {
				new google.translate.TranslateElement(
					{pageLanguage: 'en'},
					'google_translate_element'
				);
			} 
		</script>
		<script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
	</body>
</html>