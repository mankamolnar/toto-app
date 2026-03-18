<?php
class siteBase {
	
	//class properties
	public $probalkozasok;
	public $kocsma;
	public $tiltva;
	
	//konstruktor
	public function __construct() { 
		$this->probalkozasok = 0;
		$this->kocsma = false;
		$this->tiltva = 0;
	}
	
	
	/* 1. CSAPATOK */
	
	
	//csapatok lekérése
	public function getCsapatok($onlyActive = 1) {
		
		if ($onlyActive) {
			$query = mysql_query("SELECT * FROM csapat WHERE active = 1;");
		} else {
			$query = mysql_query("SELECT * FROM csapat;");
		}
		
		$return = array();
		while ($result = mysql_fetch_assoc($query)) {
			$return[] = $result;
		}
		
		return $return;
	}
	
	
	/* 2. CSOPORTOK */
	
	
	//csoportok lekérése
	public function getCsoportok($active = 1) {
		$return = array();
		
		if ($active == 1) {
			$query = mysql_query("Select * FROM csoport where active = 1;");
			
		} else {
			$query = mysql_query("SELECT * FROM `csoport`;");	
			
		}
		
		while ($result = mysql_fetch_assoc($query)) {
			$return[] = $result;
		}
		return $return;
	}
	
	//csoport módosítás
	public function setCsoport($id = false, $name = false, $price = false, $active = false) {
		if (is_numeric($id)) {
			mysql_query("UPDATE csoport SET `nev` = '$name', `credit-price` = $price, `active` = $active WHERE `ID` = $id;");
		}
	}
	
	//új csoport létrehozása
	public function newCsoport($name, $price) {
		mysql_query("INSERT INTO csoport (`ID`, `nev`, `credit-price`, `active`) values (NULL, '$name', '$price', '1');");
		return mysql_insert_id();
	}
	
	
	/* 3. TIPPEK */
	
	
	//tippek lekérése meccs szerint
	public function getTippByMeccs($id) {
		$query = mysql_query("
			SELECT 
			`tippek`.`ID`, `tippek`.`UID`, 
			`tippek`.`PID`, `tippek`.`MID`, 
			`tippek`.`hazai-pont`, `tippek`.`vendeg-pont`,
			`felhasznalo`.`nev`, `felhasznalo`.`csapat1`, 
			`felhasznalo`.`csapat2`, `meccs`.`csapat-hazai`,
			`meccs`.`csapat-vendeg`

			FROM `tippek`

			LEFT JOIN `felhasznalo`
			ON `felhasznalo`.`ID` = `tippek`.`UID`

			LEFT JOIN `meccs`
			ON `meccs`.`ID` = `tippek`.`MID`
						
			WHERE `tippek`.`MID` = $id;
		");
		$tippek = array();
		while ($result = mysql_fetch_assoc($query)) {
			$tippek[] = $result;
		}
		return $tippek;
	}
	
	
	/* 4. MECCSEK */
	
	
	//Lezáratlan meccsek lekérése
	public function getOpenMeccs() {
		global $user;
		
		$return = array();
		$query = mysql_query("
			SELECT `meccs`.`ID` as `ID`,
			`meccs`.`csapat-hazai` as `csapat-hazai-ID`,
			`csapat-hazai-tbl`.`nev` as `csapat-hazai-nev`,
			`meccs`.`csapat-vendeg` as `csapat-vendeg-ID`,
			`csapat-vendeg-tbl`.`nev` as `csapat-vendeg-nev`,
			`csoport`.`ID` as `csoport-ID`,
			`csoport`.`nev` as `csoport-nev`,
			`meccs`.`datum`,
			`tippek`.`ID` as `tipp-ID`
			FROM `meccs` 

			LEFT JOIN `csapat` as `csapat-hazai-tbl`
			ON `csapat-hazai-tbl`.`ID` = `meccs`.`csapat-hazai`

			LEFT JOIN `csapat` as `csapat-vendeg-tbl`
			ON `csapat-vendeg-tbl`.`ID` = `meccs`.`csapat-vendeg`

			LEFT JOIN `csoport`
			ON `csoport`.`ID` = `meccs`.`csoport`

			LEFT JOIN `tippek`
			ON `tippek`.`MID` = `meccs`.`ID`
			AND `tippek`.`UID` = ".$user->ID."

			WHERE `meccs`.`lezart` = 0
			GROUP BY `meccs`.`ID`
			ORDER BY `meccs`.`datum` ASC;
		");
		while ($result = mysql_fetch_assoc($query)) {
			$return[] = $result;
		}
		
		return $return;
		
	}
	
	//Lezáratlan meccsek lekérése
	public function getOpenMeccsByDate() {
		global $user;
		
		$return = array();
		$query = mysql_query("
			SELECT `meccs`.`ID` as `ID`,
			`meccs`.`csapat-hazai` as `csapat-hazai-ID`,
			`csapat-hazai-tbl`.`nev` as `csapat-hazai-nev`,
			`meccs`.`csapat-vendeg` as `csapat-vendeg-ID`,
			`csapat-vendeg-tbl`.`nev` as `csapat-vendeg-nev`,
			`csoport`.`ID` as `csoport-ID`,
			`csoport`.`nev` as `csoport-nev`,
			`csoport`.`credit-price`,
			`meccs`.`datum`,
			`tippek`.`ID` as `tipp-ID`
			FROM `meccs` 

			LEFT JOIN `csapat` as `csapat-hazai-tbl`
			ON `csapat-hazai-tbl`.`ID` = `meccs`.`csapat-hazai`

			LEFT JOIN `csapat` as `csapat-vendeg-tbl`
			ON `csapat-vendeg-tbl`.`ID` = `meccs`.`csapat-vendeg`

			LEFT JOIN `csoport`
			ON `csoport`.`ID` = `meccs`.`csoport`

			LEFT JOIN `tippek`
			ON `tippek`.`MID` = `meccs`.`ID`
			AND `tippek`.`UID` = ".$user->ID."

			WHERE `meccs`.`lezart` = 0
			AND `meccs`.`datum` > '".date("Y-m-d H:i:s")."'
			GROUP BY `meccs`.`ID`
			ORDER BY `meccs`.`datum` ASC;
		");
		while ($result = mysql_fetch_assoc($query)) {
			$return[] = $result;
		}
		
		return $return;
		
	}
	
	//Lezárt meccsek lekérése
	public function getClosedMeccs() {
		
		$return = array();
		$query = mysql_query("
			SELECT `meccs`.`ID` as `ID`,
			`meccs`.`csapat-hazai` as `csapat-hazai-ID`,
			`csapat-hazai-tbl`.`nev` as `csapat-hazai-nev`,
			`meccs`.`gol-hazai`,
			`meccs`.`csapat-vendeg` as `csapat-vendeg-ID`,
			`csapat-vendeg-tbl`.`nev` as `csapat-vendeg-nev`,
			`meccs`.`gol-vendeg`,
			`csoport`.`ID` as `csoport-ID`,
			`csoport`.`nev` as `csoport-nev`,
			`meccs`.`datum`
			FROM `meccs` 

			LEFT JOIN `csapat` as `csapat-hazai-tbl`
			ON `csapat-hazai-tbl`.`ID` = `meccs`.`csapat-hazai`

			LEFT JOIN `csapat` as `csapat-vendeg-tbl`
			ON `csapat-vendeg-tbl`.`ID` = `meccs`.`csapat-vendeg`

			LEFT JOIN `csoport`
			ON `csoport`.`ID` = `meccs`.`csoport`

			WHERE `meccs`.`lezart` = 1
			ORDER BY `meccs`.`datum` ASC;
		");
		while ($result = mysql_fetch_assoc($query)) {
			$return[] = $result;
		}
		
		return $return;
		
	}
	
	//konkrét meccs lekérése
	public function getMeccs($id = 0) {
		
		//ha nincs megadva ID
		if (addslashes($id) == 0) {
			return false;
			
		} else {
			
			$query = mysql_query("
				SELECT `meccs`.`ID` as `ID`,
				`meccs`.`csapat-hazai` as `csapat-hazai-ID`,
				`csapat-hazai-tbl`.`nev` as `csapat-hazai-nev`,
				`meccs`.`csapat-vendeg` as `csapat-vendeg-ID`,
				`csapat-vendeg-tbl`.`nev` as `csapat-vendeg-nev`,
				`csoport`.`ID` as `csoport-ID`,
				`csoport`.`nev` as `csoport-nev`,
				`csoport`.`credit-price` as `credit-price`,
				`meccs`.`datum`
				FROM `meccs` 

				LEFT JOIN `csapat` as `csapat-hazai-tbl`
				ON `csapat-hazai-tbl`.`ID` = `meccs`.`csapat-hazai`

				LEFT JOIN `csapat` as `csapat-vendeg-tbl`
				ON `csapat-vendeg-tbl`.`ID` = `meccs`.`csapat-vendeg`

				LEFT JOIN `csoport`
				ON `csoport`.`ID` = `meccs`.`csoport`

				WHERE `meccs`.`ID` = ".mysql_real_escape_string($id).";
			");
			$result = mysql_fetch_assoc($query);
			return $result;
			
		}
		
	}
	
	//új meccs felvitele
	public function addMeccs($csapat1, $csapat2, $csoport, $datum) {
		global $mysql;
		
		if ($csapat1 != "" && $csapat2 != "" && $csoport != "" && $datum != "") {
			mysql_query("INSERT INTO `".$mysql->db."`.`meccs` (`ID`, `csapat-hazai`, `csapat-vendeg`, `gol-hazai`, `gol-vendeg`, `datum`, `csoport`, `lezart`) VALUES (NULL, '".$csapat1."', '".$csapat2."', '0', '0', '".$datum."', '".$csoport."', '0');");
			return mysql_insert_id();
		} else {
			return false;
		}
	}
	
	//meccs törlés
	public function deleteMeccs($id) {
		global $mysql;
		
		mysql_query("DELETE FROM `".$mysql->db."`.`meccs` WHERE `meccs`.`ID` = ".$id.";");
	}
	
	//eredmény beállítása
	public function setMeccsEredmeny($id, $hazai, $vendeg) {
		global $mysql;
		mysql_query("UPDATE  `".$mysql->db."`.`meccs` SET  `gol-hazai` =  '".$hazai."', `gol-vendeg` =  '".$vendeg."', `lezart` =  '1' WHERE  `meccs`.`ID` =$id;");
	}
	
	
	/* 5. FELHASZNÁLÓK */
	
	
	//felhasználó zászlóinak lekérése img tagben
	public function getUserFlagsImg($uid) {
		$return = "";
		
		//felhasználó lekérése
		$query = mysql_query("SELECT * FROM `felhasznalo` WHERE `ID` = $uid;");
		$user = mysql_fetch_assoc($query);
		
		//ha van beállítva csapat
		if ($user['csapat1'] != 0) {
			$query = mysql_query("SELECT * FROM `csapat` WHERE `ID` = ".$user['csapat1'].";");
			$result = mysql_fetch_assoc($query);
			$return .= "<img src='/img/flags/".$result['flag']."' /> ";
		}
		
		if ($user['csapat2'] != 0) {
			$query = mysql_query("SELECT * FROM `csapat` WHERE `ID` = ".$user['csapat2'].";");
			$result = mysql_fetch_assoc($query);
			$return .= "<img src='/img/flags/".$result['flag']."' />";
		}
		
		return $return;
		
	}
	
	//helyezés lekérése
	public function getHelyezes() {
		
		$query = mysql_query("SELECT `felhasznalo`.`ID`, `felhasznalo`.`nev`, `felhasznalo`.`pont` FROM `felhasznalo` ORDER BY `pont` DESC;");
		$return = array();
		while ($result = mysql_fetch_assoc($query)) {
			$return[] = $result;
		}
		
		return $return;
		
	}
	
	//pontok hozzáadása felhasználóhoz
	public function addPointsToUser($id, $points) {
		mysql_query("UPDATE `felhasznalo` SET `pont`=`pont`+".$points." WHERE `ID` = ".$id.";");
	}
	
	//lekéri az összes felhasználót. Megadható h csak actív v összes legyen
	public function getAllUsers($inactive = 1) {
		
		if ($inactive == 1) {
			$sql = "WHERE `active` = 0";
		}
		
		$results = array();
		$query = mysql_query("SELECT * FROM felhasznalo $sql ;");
		while ($result = mysql_fetch_assoc($query)) {
			$results[] = $result;
		}
		
		return $results;
	}
	
	//activate user
	public function activateUser($UID) {
		global $mysql;
		
		if (is_numeric($UID)) {
			mysql_query("UPDATE `".$mysql->db."`.`felhasznalo` SET  `active` =  '1' WHERE  `felhasznalo`.`ID` =".$UID.";");
		}
	}
	
	
	/* 6. NYEREMÉNYEK */
	
	
	//nyeremények lekérése
	public function nyeremenyek() {
		
		$return = array();
		$query = mysql_query("SELECT * FROM `nyeremeny`;");
		while ($result = mysql_fetch_assoc($query)) {
			$return[] = $result;
		}
		
		return $return;
	}
	
	
	/* 7. SYSTEM */
	
	
	//kocsma jelszó ellenőrzése
	public function checkPub($jelszo) {
		$query = mysql_query("SELECT * FROM kocsma WHERE `kocsma`.`pass` LIKE '".sha1($jelszo)."';");
		$result = mysql_fetch_assoc($query);
		
		$this->kocsma = $result;
		$this->save();
	}
	
	//értékek lekérése a weboldalOptions mysql táblából
	public function getWoptions($option) {
		
		//escapeelés és lekérés
		$escaped = mysql_real_escape_string($option);
		$return = false;
		if ($escaped != FALSE && $option != "") {
			
			//ha egy ilyen van
			$query = mysql_query("SELECT * FROM weboldalOptions WHERE name LIKE '$escaped';");
			$result = mysql_fetch_assoc($query);
			$return = $result;
			
			//ha több ilyen rekord is van
			$i = 1;
			while ($result = mysql_fetch_assoc($query)) {
				
				//result átalakítása
				if ($i == 1) {
					$tmp = $return;
					unset($return);
					$return[0] = $tmp;
				}
				
				$return[$i] = $result;
				
				$i++;
			}
		}
		
		return $return;
	}
	
	//véletlenszerű betű
	public function randomLetter($hossz = 1) {
		
		//angol abc
		$betuk = array();
		$betuk[0] = "a";
		$betuk[1] = "b";
		$betuk[2] = "c";
		$betuk[3] = "d";
		$betuk[4] = "e";
		$betuk[5] = "f";
		$betuk[6] = "g";
		$betuk[7] = "h";
		$betuk[8] = "i";
		$betuk[9] = "j";
		$betuk[10] = "k";
		$betuk[11] = "l";
		$betuk[12] = "m";
		$betuk[13] = "n";
		$betuk[14] = "p";
		$betuk[15] = "q";
		$betuk[16] = "r";
		$betuk[17] = "s";
		$betuk[18] = "t";
		$betuk[19] = "u";
		$betuk[20] = "v";
		$betuk[21] = "w";
		$betuk[22] = "x";
		$betuk[23] = "y";
		$betuk[24] = "z";
		
		//teljes return string
		$string = "";
		
		//sor generálás
		for ($i = 0; $i < $hossz; $i++) {
			
			//véletlen generálások
			$betu = rand(0,25);
			//$meret = rand(0,1);
			
			//véletlen generált betű kiválasztása
			$return = $betuk[$betu];
			
			//nagybetűssé alakítás
			/*if ($meret == 1) {
				$return = strtoupper($return);
			}*/
			
			$string .= $return;
			
		}
		
		return $string;
	}
	
	//véletlenszerű számsor
	public function randomNumber($hossz = 1) {
		
		$return = "";
		for ($i = 0; $i < $hossz; $i++) {
			$return = $return."".rand(1,9);
		}
		return $return;
	}
	
	//szöveg ékezettelenítése
	public function ekezettelen($string) {
		$string = addslashes($string);
		$string = strtolower($string);
		
		$mit = array("á","é","í","ö","ő","ó","ü","ű","ú");
		$mire = array("a", "e","i","o","o","o","u","u","u");
		
		$string = str_replace($mit, $mire, $string);
		
		return $string;
	}

	//sorszám betűvé pl. 0->a, 1->b stb
	public function numToLet($num) {
		$betuk = array();
		$betuk[0] = "a";
		$betuk[1] = "b";
		$betuk[2] = "c";
		$betuk[3] = "d";
		$betuk[4] = "e";
		$betuk[5] = "f";
		$betuk[6] = "g";
		$betuk[7] = "h";
		$betuk[8] = "i";
		$betuk[9] = "j";
		$betuk[10] = "k";
		$betuk[11] = "l";
		$betuk[12] = "m";
		$betuk[13] = "n";
		$betuk[14] = "o";
		$betuk[15] = "p";
		$betuk[16] = "q";
		$betuk[17] = "r";
		$betuk[18] = "s";
		$betuk[19] = "t";
		$betuk[20] = "u";
		$betuk[21] = "v";
		$betuk[22] = "w";
		$betuk[23] = "x";
		$betuk[24] = "y";
		$betuk[25] = "z";
		
		return $betuk[$num];
	}

	//szám megformázása
	public function format_price($price) {
		return number_format($price,0,'.',' ');
	}
	
	//mentés sessionbe
	public function save() {
		global $_S;
		$_S['sitebase'] = serialize($this);
	}
}
?>