<div id="logo">

</div>

<div id="main-inputs">
	
	<span class="input-text">Mérkőzés adatai</span><br />
	<table>
		<tr>
			<td><b>Hazai csapat</b></td>
			<td><b>Vendég csapat</b></td>
			<td><b>Csoport</b></td>
			<td><b>Mérkőzés kezdete</b></td>
		</tr>
		
		<tr>
			<td><?=$meccs['csapat-hazai-nev']?></td>
			<td><?=$meccs['csapat-vendeg-nev']?></td>
			<td><?=$meccs['csoport-nev']?></td>
			<td><?=$meccs['datum']?></td>
		</tr>
		
	</table><br /><br />
	
	<?php 
		
		echo '<span class="input-text">Tedd meg tipped!</span><br />';
		if ($tipp == false) {
			if ($user->credit >= 3) {
				include_once("$vforms/add-tipp.tpl");
			} else {
				echo "<b>Nincs elég kredited!</b>";
			}
		} else {
			echo "<b>".$tipp['hazai-pont']."-".$tipp['vendeg-pont']."</b>";
		}
		
	?>
	
	<br /><br />
	<a href="/merkozesek">&lt;&lt; Vissza a mérkőzésekhez</a>
	<br /><br />
	<a href="/">&lt;&lt; Vissza a főoldalra</a>
	
</div>