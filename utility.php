<?php
	$divGoal = "<div class='goals'>";
	$divInstruction = "<div class='instructions'>";
	$divContent = "<div class='content'>";
	$divMenu = "<div class='menu'>";
	
	$title = '<title>';
	$endTitle = '</title>';
	
	$divEnd = '</div>';
	$h1 = '<h1>';
	$h1End = '</h1>';
	
	$p = '<p>';
	$pEnd = '</p>';
	
	$b = '<b>';
	$bEnd = '</b>';
	
	$ol = '<ol>';
	$olEnd = '</ol>';
	
	$ul = '<ul>';
	$ulEnd = '</ul>';
	
	$li = '<li>';
	$liEnd = '</li>';
	
	$divFooter = "<div class='footer'>";
	$hr = '<hr>';
	
	$lineBreak = '<br>';
	$tab = '&emsp;';
	$space = '&nbsp;';
	$totalScore = 0;
	
	# emojis
	$smileyFace = '&#128519;';
	$clubs = '&clubs;';
	$liberty = '&#128509;';
	$pawn = '&#9823;';
	$cherries = '&#127826;';
	$apple = '&#127822;';
	$grape = '&#127815;';
	$mango = '&#129389;';
	$kiwi = '&#129373;';
	$watermelon = '&#127817;';
	$banana = '&#127820;';
	
	$table = '<table>';
	$endTable = '</table>';
	$row = '<tr>';
	$endRow = '</tr>';
	$data = '<td>';
	$endData = '</td>';
	
	function displayCopyrightInfo(){
		global $divFooter, $divEnd, $p, $pEnd, $hr;
		print $divFooter;
			print "$p Copyright &copy; 2024 Andrey Chistiakov. All Rights Reserved. $pEnd";
		print $divEnd;
	}	
	
	function displayMenu(){
		
		global $divMenu, $divEnd;
		print $divMenu;
			print "<a href='main.php'>Main</a>";
			print "<a href='about_physician.php'>About Physician</a>";
			print "<a href='before_and_after.php'>Before And After</a>";
			print "<a href='reviews.php'>Reviews</a>";
		print $divEnd;
	}
?>