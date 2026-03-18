<?php
	
	//van bejelentkezett felhasználó
	if (!is_null($user) && isset($user->ID) && is_numeric($user->ID)) {
		
		$history = $user->tippTortenet();
		
		include_once("$vroot/tipp-tortenet.tpl");
		
	//nincs bejelentkezve
	} else {
		include_once("$vroot/fooldal.tpl");
		
	}
	
?>