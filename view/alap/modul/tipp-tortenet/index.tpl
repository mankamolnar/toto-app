<div id="logo">

</div>

<div id="main-inputs">
	
	<span class="input-text">Tipp történet</span><br /><br />
	
	<?php
		for ($i = 0; $i < count($history); $i++) {
			
			if ($history[$i]['lezart'] == 0) {
				
				echo "
					<span class='input-text'>".$history[$i]['hazai-nev']." - ".$history[$i]['vendeg-nev']."</span><br />
					<table>
						<tr>
							<td><b>Meccs időpontja</b></td>
							<td><b>Csoport</b></td>
							<td><b>Tippfeladás időpontja</b></td>
							<td><b>Megtippelt eredmény</b></td>
						</tr>
						
						<tr>
							<td>".$history[$i]['meccs-datum']."</td>
							<td>".$history[$i]['csoport-nev']."</td>
							<td>".$history[$i]['tipp-ido']."</td>
							<td>".$history[$i]['tipp-hazai']."-".$history[$i]['tipp-vendeg']."</td>
						</tr>
						
					</table>
					<br /><br />
				";
				
			} else {
				echo "
					<span class='input-text'>".$history[$i]['hazai-nev']." - ".$history[$i]['vendeg-nev']."</span><br />
					<table>
						<tr>
							<td><b>Meccs időpontja</b></td>
							<td><b>Csoport</b></td>
							<td><b>Tippfeladás időpontja</b></td>
							<td><b>Megtippelt eredmény</b></td>
							<td><b>Valós eredmény</b></td>
						</tr>
						
						<tr>
							<td>".$history[$i]['meccs-datum']."</td>
							<td>".$history[$i]['csoport-nev']."</td>
							<td>".$history[$i]['tipp-ido']."</td>
							<td>".$history[$i]['tipp-hazai']."-".$history[$i]['tipp-vendeg']."</td>
							<td>".$history[$i]['gol-hazai']."-".$history[$i]['gol-vendeg']."</td>
						</tr>
						
					</table>
					<br /><br />
				";
			}
		}
	?>
	
	<a href="/">&lt;&lt; Vissza a főoldalra</a>
	
</div>