<?php
	
	//user class meghívása és felhasználó deklarálás
	if (isset($_POST['user']) && isset($_POST['pass'])) {
		$user = new user(addslashes($_POST['user']), addslashes($_POST['pass']));
		
		//sikeres mentés esetén tolja fel sessionbe sikertelen esetén nem csinál semmit
		if (!is_null($user) && isset($user->ID) && is_numeric($user->ID)) {
			$user->save();
		} else {
			$failedlogin = true;
		}
	}
	
	include_once("$vroot/fooldal.tpl");
	
?>