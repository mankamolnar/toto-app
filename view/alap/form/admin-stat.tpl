<form action="/admin/statisztika" method="post">
	<b>Kocsma:</b><br />
	<select name="kocsma">
		
		<?php for ($i = 0; $i < count($pubs); $i++) { 
			if (isset($_POST['kocsma']) && $_POST['kocsma'] == $pubs[$i]['ID']) { $selected = "selected='selected'"; } else { $selected = ""; }
		?>
			<option value="<?=$pubs[$i]['ID']?>" <?=$selected?>><?=$pubs[$i]['nev']?></option>
		<?php } ?>
		
	</select>
	<br /><br />
	
	<b>Időszak:</b><br />
	<input type="text" name="datetol" value="<? if (isset($_POST['datetol'])) { echo $_POST['datetol']; } else { echo date("Y-m-d")." 00:00:00"; }?>" />-tól <input type="text" name="dateig" value="<? if (isset($_POST['dateig'])) { echo $_POST['dateig']; } else { echo date("Y-m-d")." 23:59:59"; }?>">-ig<br /><br />
	
	<input type="submit" value="Lekérés" />
	
	<?php if (isset($results)) { ?>
		<hr />
		<b>Összes felhasznált kupon:</b> <?=count($results)?><br /><br />
		
		<?php
			
			//Nyeremények lekérése
			for ($i = 0; $i < count($nyeremenyek); $i++) {
				echo "<b>".$nyeremenyek[$i]["nev"].":</b> ";
				
				$ossz = 0;
				for ($j = 0; $j < count($results); $j++) {
					if ($results[$j]["nyeremeny"] == $nyeremenyek[$i]["ID"]) {
						$ossz++;
					}
				}
				echo $ossz."<br />";
			}
		?>
		<br />
		
		<table cellspacing="5">
			<tr>
				<td>
					<b>ID</b>
				</td>
				<td>
					<b>Nyeremény volt-e</b>
				</td>
				<td>
					<b>Dátum</b>
				</td>
			</tr>
			
			<?php for ($i = 0; $i < count($results); $i++) { ?>
				<tr>
					<td><?=$results[$i]['ID']?></td>
					<td>
						<?php
						if ($results[$i]["nyeremeny"] > 0) {
							for ($j = 0; $j < count($nyeremenyek); $j++) {
								if ($nyeremenyek[$j]['ID'] == $results[$i]['nyeremeny']) {
									echo $nyeremenyek[$j]['nev'];
								}
							}
						} else {
							echo "nem";
						}
						?>
					</td>
					<td><?=$results[$i]["felhasznalt"]?></td>
				</tr>
			<?php } ?>
		</table>
		
	<?php } ?>
	<hr />
	<a href="/admin"><< vissza</a>
</form>