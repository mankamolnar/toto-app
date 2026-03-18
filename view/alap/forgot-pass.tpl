<?php
	$view->addJs("jquery.1.11.0.min");
	$view->addCss("all");
	
	include_once("$vroot/sitebase/1html.tpl");
	
	if (isset($_POST['email'])) {
		
		if (!$error) {
			include_once("$vmodul/forgot-pass/sikeres.tpl");
		} else {
			include_once("$vmodul/forgot-pass/hibas.tpl");
		}
		
	} else {
		include_once("$vmodul/forgot-pass/index.tpl");
		
	}
	
	include_once("$vroot/sitebase/2html.tpl");
	
?>