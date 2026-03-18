<div id="logo">

</div>

<div id="main-inputs">
	
	<?php
		
		if ($hiba == 1) {
			echo "<span class='hibas-span'>A jelszavak nem egyeznek!</span><br /><br />";
		} else if ($hiba == 2) {
			echo "<span class='hibas-span'>A felhasználónév nem lett kitöltve!</span><br /><br />";
		} else if ($hiba == 3) {
			echo "<span class='hibas-span'>Nem helyes a megadott e-mail cím!</span><br /><br />";
		} else if ($hiba == 4) {
			echo "<span class='hibas-span'>Van már ilyen nevű felhasználó!</span><br /><br />";
		} else if ($hiba == 5) {
			echo "<span class='hibas-span'>A választott csapatoknak különbözőnek kell lenniük!</span><br /><br />";
		} else if ($hiba == 6) {
			echo "<span class='hibas-span'>Már regisztráltak ezzel az e-mail címmel!</span><br /><br />";
		}
		
	?>
	<?php include_once("$vforms/reg-form.tpl") ?>
	
</div>