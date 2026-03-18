<div id="logo">

</div>

<div id="main-inputs">
	
	<?php
		if (isset($codeerror)) {
			if ($codeerror == false) {
				echo "<span class='succeed-span'>Sikeresen hozzáadva!</span><br /><br />";
			} else if ($codeerror == 1) {
				echo "<span class='hibas-span'>Ez a kód már fel lett használva</span><br /><br />";
			} else if ($codeerror == 2) {
				echo "<span class='hibas-span'>A kód nem helyes!</span><br /><br />";
			}
		}
	?>
	
	<?php include_once("$vforms/add-credits.tpl"); ?>
	
</div>