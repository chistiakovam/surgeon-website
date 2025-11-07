<!DOCTYPE html>
<html lang="en">
	<head>
		<link href='../css/design.css' rel='stylesheet' type='text/css'>
		<link href='images/shortcuticon.jpg' rel='shortcut icon' type='image/jpeg'>
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Belleza&family=Comfortaa:wght@300..700&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Manrope:wght@200..800&family=Poiret+One&display=swap" rel="stylesheet">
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
		<div class='education_work'>
			<div class='education'>
				<img src='images/education_logo.jpg' alt="Education Logo" rel= 'logo' type='image/jpg'>
				<br>
				<h3>Education</h3>
				<p>
					<ul>
						<li>1998 - graduated from the Yaroslavl State Medical Academy, 
						Medical Faculty</li>
						<li>1998 - 1999 - clinical internship in otorhinolaryngology
						at the department otorhinolaryngology, YAGMA</li>
						<li>2005 - primary specialization in oncology at the
						Department of Oncology, YSMA</li>
						<li>2009 - 2010 - clinical internship in surgery, at the Department
						of General Surgery, YSMA</li>
						<li>2020-2022 - clinical traineeship in plastic surgery, YSMU</li>
						<li>2023 - advanced training on the topic: "Reconstructive Plastic
						and Aesthetic Breast Surgery", Kazan</li>
					</ul>
				</p>
			</div>
			<div class='work'>
				<img src="images/work_logo.jpg" alt='Work Logo' rel= 'logo' type='image/jpg'>
				<h3>Work</h3>
				<p>
					<ul>
						<li>1999 - 2002 - worked as an otorhinolaryngologist in the 5th
						ENT department of the Emergency Care at hospital of N. V. Solovyov</li>
						<li>2002 - 2020 - otorhinolaryngologist, oncologist at the Yaroslavl Surgery center
						"Head-Neck" (on the basis of the MUZ MSCh OJSC "YaShZ"), since 2005 - on the 
						basis of the Yaroslavl regional clinical oncology hospital)</li>
						<li>2020 - Present - otorhinolaryngologist, plastic surgeon at LLC "Clinic Constant"</li>
					</ul>
				</p>
			</div>
		</div>
		<div class='experience_achievements'>
			<div class = 'experience'>
				<img src= 'images/experience-logo.jpg' alt='Experience Logo' rel= 'logo' type='image/jpg'>
				<h3>Professional Experience</h3>
				<p>Blepharoplasty, rhinoplasty, otoplasty, endoscopic forehead lift, temporal
				lifting, cheek-lifting, tightening of soft tissues of the face and neck with the SMAS technique, 
				correction of lips, platysmoplasty, mammoplasty (breast replacement,
				mastopexy, breast reduction), liposuction, lipofilling, removal
				neoplasms of the skin and soft tissues in the face and body, including plastic
				replacement of a defect</p>	
			</div>
			<div class = 'achievements'>
				<img src = 'images/achievements_logo.jpg' alt="Achievements Logo" rel= 'logo' type='image/jpg'>
				<h3>Achievements and Scientific Practices</h3>
				<p>
					<ul>
						<li>While working at the Yaroslavl Clinical Oncology Hospital, actively
					engaged in reconstructive surgical treatment of benign and
					malignant neoplasms of the head and neck organs, including plastic
					replacement of defects</li>
						<li>2006 - defended his PhD thesis (Moscow) on the topic "Application
					iodine-containing antiseptics on a biocompatible polymer basis in cancer surgery
					larynx"</li>
						<li>2016 - defended his doctoral dissertation (Moscow) on the topic “Possibilities 
					for treating wounds in reconstructive surgery of the face and neck"
					Laureate of the Governor's Prize for scientific work, Yaroslavl, 2009
					Laureate of the All-Russian Prize in Oncology, Moscow, 2011</li>
					</ul>
				</p>
			</div>
		</div>
		<div class = 'publications'>
			<img src = 'images/publications_logo.jpg' alt="Publications Logo" rel= 'logo' type='image/jpg'>
			<h3>Publications</h3>
			<p>93 printed works; co-author of 13 Russian patents for inventions 
			related to various methods of plastic surgery in the face and neck area; 
			co-author of chapters in 3 monographs.
			</p>
		</div>
		<br><br>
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