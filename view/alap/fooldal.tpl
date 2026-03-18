<?php
	$view->addCss("all");
	$view->addJs("jquery.1.11.0.min");
	
	include_once("$vroot/sitebase/1html.tpl");
	
	if ($sitebase->tiltva == 0) {
		
		
		if (!is_null($user) && isset($user->ID) && is_numeric($user->ID)) {
			include_once("$vmodul/logined/index.tpl");
			
		} else {
			include_once("$vmodul/fooldal/index.tpl");
			
		}
		
		
	} else {
		include_once("$vmodul/fooldal/tiltva.tpl");
	}
	include_once("$vroot/sitebase/2html.tpl");
	
?>