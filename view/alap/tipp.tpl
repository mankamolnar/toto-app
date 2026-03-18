<?php
	$view->addCss("all");
	$view->addJs("jquery.1.11.0.min");
	
	include_once("$vroot/sitebase/1html.tpl");
	if (isset($_POST['tipp-vendeg'])) {
		include_once("$vmodul/tipp/megtett-tet.tpl");
	} else {
		include_once("$vmodul/tipp/index.tpl");
	}
	include_once("$vroot/sitebase/2html.tpl");
	
?>