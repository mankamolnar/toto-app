<?php
	
	//csapatok lekérése és átalakítása lenyíló menü generátorhoz
	$tmp = $sitebase->getCsapatok();
	$csapatok = array();
	for ($i = 0; $i < count($tmp); $i++) {
		$csapatok[$i]['name'] = $tmp[$i]['nev'];
		$csapatok[$i]['value'] = $tmp[$i]['ID'];
	}
	
	//regisztráció végrehajtása
	if (isset($_POST['username'])) {
		
		//HIBÁK VIZSGÁLATA
		$hiba = false;
		
		//Jelszó egyezés illetve hogy ki lett-e töltve
		if (addslashes($_POST['password']) != addslashes($_POST['password2']) || ($_POST['password'] == "" || $_POST['password2'] == "") ) {
			$hiba = 1;
		}
		
		//Nem lett kitöltve felhasználónév
		if (addslashes($_POST['username']) == "") {
			$hiba = 2;
			
		//Van már ilyen felhasználó
		} else {
			$query = mysql_query("SELECT * FROM `felhasznalo` WHERE `nev` LIKE '".mysql_real_escape_string(addslashes($_POST['username']))."';");
			$result = mysql_fetch_assoc($query);
			if (is_array($result)) {
				$hiba = 4;
			}
		}
		
		//nem helyes email
		if (!filter_var(addslashes($_POST['email']), FILTER_VALIDATE_EMAIL)) {
			$hiba = 3;
			
		//létező e-mail
		} else {
			$query = mysql_query("SELECT * FROM `felhasznalo` WHERE `email` LIKE '".mysql_real_escape_string(addslashes($_POST['email']))."';");
			$eresult = mysql_fetch_assoc($query);
			
			if (is_array($eresult)) {
				$hiba = 6;
			}
		}
		
		//egyeznek a csapatok
		if (addslashes($_POST['team1']) == addslashes($_POST['team2'])) {
			$hiba = 5;
		}
		
		//ha nincs hiba adja hozzá az adatbázishoz
		if (!$hiba) {
			mysql_query("INSERT INTO `".$mysql->db."`.`felhasznalo` (`ID`, `nev`, `email`, `facebookID`, `profilkep`, `credit`, `pont`, `jelszo`, `csapat1`, `csapat2`, `admin`) VALUES (NULL, '".mysql_real_escape_string(addslashes($_POST['username']))."', '".mysql_real_escape_string(addslashes($_POST['email']))."', NULL, NULL, '0', '0', '".sha1(addslashes($_POST['password']))."', '".mysql_real_escape_string($_POST['team1'])."', '".mysql_real_escape_string($_POST['team2'])."', '0');");
		}
		
	}
	
	include_once("$vroot/register.tpl");
	
?>