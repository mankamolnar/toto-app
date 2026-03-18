<?php
	
	//ha be van jelentkezve a felhasználó
	if (!is_null($user) && isset($user->ID) && is_numeric($user->ID)) {
		
		//meccs lekérése
		$helyezes = $sitebase->getHelyezes();
		include_once("$vroot/helyezes.tpl");
		
	//ha nincs bejelentkezve
	} else {
		
		include_once("$vroot/fooldal.tpl");
		
	}
	
	
	
?>