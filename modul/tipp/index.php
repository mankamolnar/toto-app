<?php
	
	//ha be van jelentkezve a felhasználó
	if (!is_null($user) && isset($user->ID) && is_numeric($user->ID)) {
		
		//volt-e tipp már ehhez a mérkőzéshez
		$tipp = $user->getTipp($_GET['action']);
		
		//tipp megtétele!
		if (isset($_POST['tipp-hazai'])) {
			if ($tipp == false && $user->credit >= 3) {
				$user->addTipp($sitebase->kocsma['ID'], $_GET['action'], $_POST['tipp-hazai'], $_POST['tipp-vendeg']);
				$user->creditTo($user->credit-3);
			}
		}
		
		$meccs = $sitebase->getMeccs(addslashes($_GET['action']));
		include_once("$vroot/tipp.tpl");
		
	//ha nincs bejelentkezve
	} else {
		
		include_once("$vroot/fooldal.tpl");
		
	}
	
	
	
?>