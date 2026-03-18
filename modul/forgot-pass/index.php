<?php
	
	//ha van e-mail lekérjük van-e ilyen felhasználó
	if (isset($_POST['email'])) {
		
		//felhasználó lekérése email alapján
		$query = mysql_query("SELECT * FROM `felhasznalo` WHERE `felhasznalo`.`email` LIKE '".mysql_real_escape_string(addslashes($_POST['email']))."';");
		$result = mysql_fetch_assoc($query);
		
		//van-e eredmény
		$error = false;
		if (is_array($result)) {
			
			//új jelszó generálás
			$newpass = $sitebase->randomLetter(2).$sitebase->randomNumber(2).$sitebase->randomLetter(2);
			
			//jelszó módosítása az adatbázisban
			mysql_query("UPDATE  `".$mysql->db."`.`felhasznalo` SET  `jelszo` =  '".sha1($newpass)."' WHERE  `felhasznalo`.`ID` =".$result['ID'].";");
			
			//email elküldése
			mail($result['email'], "Foci Tippelős játék új jelszó!", "Kedves ".$result['nev']."!<br /><br />Új jelszavad: $newpass <br />Kérjük mielőbb változtasd meg!<br /><br />Üdv: Standapp.hu team!", $mailHead);
			
			
		} else {
			$error = true;
		}
		
	}
	
	include_once("$vroot/forgot-pass.tpl");
	
?>