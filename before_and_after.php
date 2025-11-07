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
		<div class = "patientDiv">
			<div class="slideshow-container">
				<div class= 'firstSlides'>
					<img src='images/Patients/Patient1/signed1.png' height='340' width='670'>
				</div>
				<div class='firstSlides'>
					<img src='images/Patients/Patient1/signed2.png' height='340' width= "670">
				</div>
				<div class='firstSlides'>
					<img src='images/Patients/Patient1/signed4.png' height='340' width= "670">
				</div>
				<div class='firstSlides'>
					<img src='images/Patients/Patient1/signed5.png' height='340' width= "670">
				</div>
				<div class='firstSlides'>
					<img src='images/Patients/Patient1/signed6.png' height='340' width= "670">
				</div>
				<a class='prev' onclick="plusSlides(-1,0)">&#10094;</a>
				<a class='next' onclick="plusSlides(1,0)">&#10095;</a>
			</div>
			<div class='patientText'>
					<p>Diagnosis: Post-traumatic deformation of the external nose and nasal septum with impaired
					breating
					<br>Operation: Open rhinoplasty, Septoplasty
					<br>1 month after surgery</p>
			</div>
		
			<br>
			<div style='text-align:center'>
					<span class = "dot" onclick="currentSlide(1)"></span>
					<span class = "dot" onclick="currentSlide(2)"></span>
					<span class = "dot" onclick="currentSlide(3)"></span>
					<span class = "dot" onclick="currentSlide(4)"></span>
					<span class = "dot" onclick="currentSLide(5)"></span>
			</div>
		</div>
		<div class = "patientDiv">
			<div class="slideshow-container">
				<div class= 'secondSlides'>
					<img src='images/Patients/Patient2/signed1.png' height='340' width='670'>
				</div>
				<div class='secondSlides'>
					<img src='images/Patients/Patient2/signed2.png' height='340' width= "670">
				</div>
				<div class='secondSlides'>
					<img src='images/Patients/Patient2/signed3.png' height='340' width= "670">
				</div>
				<div class='secondSlides'>
					<img src='images/Patients/Patient2/signed4.png' height='340' width= "670">
				</div>
				<div class='secondSlides'>
					<img src='images/Patients/Patient2/signed5.png' height='340' width= "670">
				</div>
				<div class='secondSlides'>
					<img src='images/Patients/Patient2/signed6.png' height='340' width= "670">
				</div>
				<a class='prev' onclick="plusSlides(-1,1)">&#10094;</a>
				<a class='next' onclick="plusSlides(1,1)">&#10095;</a>
			</div>
			<div class='patientText'>
				<p>Diagnosis: Deformation of the external nose and nasal septum with violation of nasal breathing
				<br>Operation: Rhinoseptoplasty
				<br>2 months after surgery</p>
			</div>
			<br>
			<div style='text-align:center'>
					<span class = "dot" onclick="currentSlide(1)"></span>
					<span class = "dot" onclick="currentSlide(2)"></span>
					<span class = "dot" onclick="currentSlide(3)"></span>
					<span class = "dot" onclick="currentSlide(4)"></span>
					<span class = "dot" onclick="currentSlide(5)"></span>
					<span class = "dot" onclick="currentSlide(6)"></span>
			</div>
		</div>
		<div class = "patientDiv">
			<div class="slideshow-container">
				<div class= 'thirdSlides'>
					<img src='images/Patients/Patient3/signed1.png' height='340' width='670'>
				</div>
				<div class='thirdSlides'>
					<img src='images/Patients/Patient3/signed2.png' height='340' width= "670">
				</div>
				<div class='thirdSlides'>
					<img src='images/Patients/Patient3/signed3.png' height='340' width= "670">
				</div>
				<div class='thirdSlides'>
					<img src='images/Patients/Patient3/signed4.png' height='340' width= "670">
				</div>
				<div class='thirdSlides'>
					<img src='images/Patients/Patient3/signed5.png' height='340' width= "670">
				</div>
				<div class='thirdSlides'>
					<img src='images/Patients/Patient3/signed6.png' height='340' width= "670">
				</div>
				<a class='prev' onclick="plusSlides(-1,2)">&#10094;</a>
				<a class='next' onclick="plusSlides(1,2)">&#10095;</a>
			</div>
			<div class='patientText'>
				<p>Diagnosis: Post-traumatic deformation of the external nose
				<br>Operation: Open rhinoplasty
				<br>3 months after surgery</p>
			</div>
			<br>
			<div style='text-align:center'>
					<span class = "dot" onclick="currentSlide(1)"></span>
					<span class = "dot" onclick="currentSlide(2)"></span>
					<span class = "dot" onclick="currentSlide(3)"></span>
					<span class = "dot" onclick="currentSlide(4)"></span>
					<span class = "dot" onclick="currentSlide(5)"></span>
					<span class = "dot" onclick="currentSlide(6)"></span>
			</div>
		</div>
		<div class="patientDiv">
			<div class= 'patientImage'>
				<img src='images/Patients/Patient4/signed1.png' alt='A picture of ... before and after ... operation' height='340' width= "670">
				<br>
			</div>
			<div class='patientText'>
				<p>Diagnosis: Post-traumatic deformation of the external nose
				<br>Operation: Open rhinoplasty
				<br>3 months after surgery</p>
			</div>
		</div>
		<script>
			let slideIndex = [1,1];
			let slideId = ["firstSlides", "secondSlides", "thirdSlides"]
			showSlides(1, 0);
			showSlides(1, 1);
			showSlides(1, 2);

			function plusSlides(n, no) {
			  showSlides(slideIndex[no] += n, no);
			}

			function showSlides(n, no) {
			  let i;
			  let x = document.getElementsByClassName(slideId[no]);
			  
			  if (n > x.length) {slideIndex[no] = 1}    
			  if (n < 1) {slideIndex[no] = x.length}
			  console.log('tester: ' + x.length);
			  for (i = 0; i < x.length; i++) {
				 console.log('test' + x[i]);
				 x[i].style.display = "none";  
			  }
			  x[slideIndex[no]-1].style.display = "block";  
			}
		</script>
		<?php
			displayCopyrightInfo();
		?>
	</body>
</html>