<?php
	
	//ha be van jelentkezve a felhasználó
	if (!is_null($user) && isset($user->ID) && is_numeric($user->ID)) {
		
		$merkozesek = $sitebase->getOpenMeccsByDate();
		include_once("$vroot/merkozesek.tpl");
		
	//ha nincs bejelentkezve
	} else {
		
		include_once("$vroot/fooldal.tpl");
		
	}
	
	
	
?>