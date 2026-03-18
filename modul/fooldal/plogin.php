<?php
	
	if (isset($_POST['kocsmajelszo'])) {
		$sitebase->checkPub(addslashes($_POST['kocsmajelszo']));
		
	}
	
	include_once("$vroot/fooldal.tpl");
	
?>