<div id="logo">

</div>

<div id="main-inputs">
	
	<span class="input-text">Helyezésed</span>
	<br /><br />
	
	<table>
		<tr>
			<td><b>Helyezés</b></td>
			<td><b>Név</b></td>
			<td><b>Pont</b></td>
			<td><b>Választott csapata</b></td>
		</tr>
		
		<?php
			
			for ($i = 0; $i < count($helyezes); $i++) {
				
				$hely = $i+1;
				$nev = $helyezes[$i]['nev'];
				$pont = $helyezes[$i]['pont'];
				
				if ($helyezes[$i]['ID'] == $user->ID) {
					$hely = "<b>".$hely."</b>";
					$nev = "<b>".$nev."</b>";
					$pont = "<b>".$pont."</b>";
				}
				
				echo "
					<tr>
						<td>".$hely.".</td>
						<td>".$nev."</td>
						<td>".$pont."</td>
						<td>".$sitebase->getUserFlagsImg($helyezes[$i]['ID'])."</td>
					</tr>
				";
				
			}
		
		?>
	</table><br /><br />
	
	<a href="/">&lt;&lt; Vissza a főoldalra</a>
	
</div>