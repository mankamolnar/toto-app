<div id="logo">

</div>

<div id="main-inputs">
	
	<span class="input-text">Mérkőzések</span><br /><br />
	
	<table>
		<tr>
			<td><b>Hazai csapat</b></td>
			<td><b>Vendég csapat</b></td>
			<td><b>Csoport</b></td>
			<td><b>Mérkőzés kezdete</b></td>
			<td></td>
		</tr>
		
		<?php
		
			for ($i = 0; $i < count($merkozesek); $i++) {
				
				echo "
					<tr>
						<td>".$merkozesek[$i]['csapat-hazai-nev']."</td>
						<td>".$merkozesek[$i]['csapat-vendeg-nev']."</td>
						<td>".$merkozesek[$i]['csoport-nev']."</td>
						<td>".$merkozesek[$i]['datum']."</td>
						<td><a href='/tipp/".$merkozesek[$i]['ID']."'>Tippelj!</a></td>
					</tr>
				";
				
			}
		
		?>
	</table><br /><br />
	
	<a href="/">&lt;&lt; Vissza a főoldalra</a>
	
</div>