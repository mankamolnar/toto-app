<?php
	
	//ha be van jelentkezve a felhasználó
	if (!is_null($user) && isset($user->ID) && is_numeric($user->ID)) {
		
		//Ha van beküldött kód
		if (isset($_POST['code'])) {
			
			//ellenőrizzük be van e lépve még a kocsmába és a felhasználóba
			if (isset($sitebase->kocsma['ID']) && is_numeric($sitebase->kocsma['ID'])) {
				
				//sorsjegy class behívása és kód lekérése
				include_once("modul/classes/class_sorsjegy.php");
				$kod = new sorsjegy(addslashes($_POST['code']));
				
				//ha van kód
				if ($kod->ID != false) {
					
					//ha még nem használt
					$codeerror = false;
					if ($kod->hasznalt == 0) {
						
						$user->addCredit();
						//$kod->makeItHasznalt($sitebase->kocsma['ID']);
					} else {
						$codeerror = 1;
					}
					
				//nincs ilyen kod
				} else {
					$codeerror = 2;
				}
				
				include_once("$vroot/add-credits.tpl");
				
			//nincs kocsmába belépve
			} else {
				include_once("$vroot/fooldal.tpl");
			}
			
		//nincs küldött kód
		} else {
			include_once("$vroot/add-credits.tpl");
			
		}
		
	//ha nincs bejelentkezve
	} else {
		include_once("$vroot/fooldal.tpl");
		
	}
	
	
	
?>