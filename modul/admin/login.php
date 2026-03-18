<?php
	
	$password = addslashes($_POST['adminjelszo']);
	
	if ($password == "sj1992:P") {
		$_S['admin'] = 1;
		header("Location: /admin");
	} else {
		include_once("$vroot/admin.tpl");
	}
	
?>