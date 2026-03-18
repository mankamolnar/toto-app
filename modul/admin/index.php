<?php
	
	//FŐOLDAL
	if ($a == "") {
		include_once("$vroot/admin.tpl");
		
	//FŐOLDAL
	} else if ($a == "/") {
		include_once("$vroot/admin.tpl");
		
	//KÉRT MODUL BETÖLTÉSE
	} else if (file_exists("modul/admin/$a.php")) {
		include_once("modul/admin/$a.php");
		
	//HIBA 404
	} else if (!file_exists("modul/admin/$a.php")) {
		include_once("modul/404/index.php");
		
	}
	
?>