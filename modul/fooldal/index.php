<?php
	
	//van bejelentkezett felhasználó
	if (!is_null($user) && isset($user->ID) && is_numeric($user->ID)) {
		include_once("$vroot/fooldal.tpl");
		
	//nincs bejelentkezve
	} else {
		include_once("$vroot/fooldal.tpl");
		
	}
	
?>