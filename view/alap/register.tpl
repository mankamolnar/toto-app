<?php
	$view->addJs("jquery.1.11.0.min");
	$view->addCss("all");
	
	include_once("$vroot/sitebase/1html.tpl");
	
	if (isset($_POST['username'])) {
		
		if (!$hiba) {
			include_once("$vmodul/register/sikeres.tpl");
		} else {
			include_once("$vmodul/register/hibas.tpl");
		}
		
	} else {
		include_once("$vmodul/register/index.tpl");
		
	}
	
	include_once("$vroot/sitebase/2html.tpl");
	
?>