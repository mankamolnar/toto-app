<?php
class user {
	
	//class properties
	public $ID;
	public $nev;
	public $email;
	public $facebookID;
	public $profilkep;
	public $credit;
	public $pont;
	public $csapat1;
	public $csapat2;
	public $active;
	private $admin;
	
	//konstruktor
	public function __construct($nev, $jelszo, $onlyActive = 1) {
		
		//ha csak aktívot akar lekérni az app
		$sql = "";
		if ($onlyActive == 1) {
			$sql = "AND `active` = 1";
		}
		
		//lekérjük van-e ilyen felhasználó
		$query = mysql_query("SELECT * FROM `felhasznalo` WHERE `nev` LIKE '".mysql_real_escape_string($nev)."' AND `jelszo` LIKE '".sha1($jelszo)."' $sql ;");
		$result = mysql_fetch_assoc($query);
		
		//ha van felhasználó
		if (is_array($result)) {
			$this->ID = $result['ID'];
			$this->nev = $result['nev'];
			$this->email = $result['email'];
			$this->facebookID = $result['facebookID'];
			$this->profilkep = $result['profilkep'];
			$this->credit = $result['credit'];
			$this->pont = $result['pont'];
			$this->csapat1 = $result['csapat1'];
			$this->csapat2 = $result['csapat2'];
			$this->active = $result['active'];
			$this->admin = $result['admin'];
			
		} else {
			$this->ID = false;
			$this->nev = false;
			$this->email = false;
			$this->facebookID = false;
			$this->profilkep = false;
			$this->credit = false;
			$this->pont = false;
			$this->csapat1 = false;
			$this->csapat2 = false;
			$this->active = false;
			$this->admin = false;
			
		}
		
	}
	
	//kredit hozzáadása
	public function addCredit() {
		global $mysql;
		$this->credit++;
		mysql_query("UPDATE  `".$mysql->db."`.`felhasznalo` SET  `credit` =  '".$this->credit."' WHERE  `felhasznalo`.`ID` =".$this->ID.";");
		$this->save();
	}
	
	//kredit adott értékre
	public function creditTo($to) {
		global $mysql;
		$this->credit = $to;
		mysql_query("UPDATE  `".$mysql->db."`.`felhasznalo` SET  `credit` =  '".$this->credit."' WHERE  `felhasznalo`.`ID` =".$this->ID.";");
		$this->save();
	}
	
	//tipp megtétele
	public function addTipp($pid = 0, $mid = 0, $hazaiTipp = 0, $vendegTipp = 0) {
		global $mysql;
		mysql_query("INSERT INTO `".$mysql->db."`.`tippek` (`ID`, `UID`, `PID`, `MID`, `hazai-pont`, `vendeg-pont`, `tipp-ido`) VALUES (NULL, '".$this->ID."', '$pid', '$mid', '$hazaiTipp', '$vendegTipp', CURRENT_TIMESTAMP);");
	}
	
	//tipp lekérése meccs id alapján
	public function getTipp($mid = false) {
		if ($mid != false) {
			$query = mysql_query("SELECT * FROM `tippek` WHERE `UID` = ".$this->ID." AND `MID` = ".$mid.";");
			$result = mysql_fetch_assoc($query);
			
			if (is_array($result)) {
				return $result;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}
	
	//tipp történet lekérése
	public function tippTortenet() {
		$history = array();
		$query = mysql_query("
			SELECT 
			`tippek`.`hazai-pont` as `tipp-hazai`,
			`tippek`.`vendeg-pont` as `tipp-vendeg`,
			`tippek`.`tipp-ido`,
			`meccs`.`gol-hazai`,
			`meccs`.`gol-vendeg`,
			`meccs`.`datum` as `meccs-datum`,
			`csoport`.`nev` as `csoport-nev`,
			`meccs`.`lezart`,
			`hazai`.`nev` as `hazai-nev`,
			`vendeg`.`nev` as `vendeg-nev`

			FROM `tippek`

			LEFT JOIN `meccs`
			ON `meccs`.`ID` = `tippek`.`MID`

			LEFT JOIN `csapat` as `hazai`
			ON `hazai`.`ID` = `meccs`.`csapat-hazai`

			LEFT JOIN `csapat` as `vendeg`
			ON `vendeg`.`ID` = `meccs`.`csapat-vendeg`

			LEFT JOIN `csoport`
			ON `csoport`.`ID` = `meccs`.`csoport`

			WHERE `tippek`.`UID` = ".$this->ID."

			ORDER BY `meccs`.`datum` DESC;
		");
		while ($result = mysql_fetch_assoc($query)) {
			$history[] = $result;
		}
		return $history;
	}
	
	//zászlók lekérése
	public function getFlagsImg() {
		$return = "";
		
		$query = mysql_query("SELECT * FROM `csapat` WHERE `ID` = ".$this->csapat1.";");
		$result = mysql_fetch_assoc($query);
		$return = "<img src='/img/flags/".$result['flag']."' /> ";
		
		$query = mysql_query("SELECT * FROM `csapat` WHERE `ID` = ".$this->csapat2.";");
		$result = mysql_fetch_assoc($query);
		$return .= "<img src='/img/flags/".$result['flag']."' />";
		
		return $return;
	}
	
	//csapat beállítása felhasználóhoz
	public function setTeam($team1, $team2) {
		global $mysql;
		$error = false;
		
		//ha nincs felhasználó id megadva a classban akkor nem fut le a program és errort dob
		if ($this->ID !== false) {
			
			//ha egyezik a team1 és a team2 akkor error van és nem fut le
			if ($team1 == $team2) {
				$error = true;
				
			} else {
				mysql_query("UPDATE  `".$mysql->db."`.`felhasznalo` SET  `csapat1` =  '$team1', `csapat2` =  '$team2' WHERE `felhasznalo`.`ID` =".$this->ID.";");
				
			}
			
		} else {
			$error = true;
		}
		
		return $error;
	}
	
	//lekéri admin-e a felhasználó
	public function getAdmin() {
		return $this->admin;
	}
	
	//frissíti az adatbázisból az osztályba a változókat
	public function refresh() {
		if ($this->ID !== false) {
			
			//lekérjük a felhasználót
			$query = mysql_query("SELECT * FROM felhasznalo WHERE `ID` = ".$this->ID.";");
			$result = mysql_fetch_assoc($query);
			
			//betöltjük változókba
			$this->ID = $result['ID'];
			$this->nev = $result['nev'];
			$this->email = $result['email'];
			$this->facebookID = $result['facebookID'];
			$this->profilkep = $result['profilkep'];
			$this->credit = $result['credit'];
			$this->pont = $result['pont'];
			$this->csapat1 = $result['csapat1'];
			$this->csapat2 = $result['csapat2'];
			$this->admin = $result['admin'];
			
		}
	}
	
	//kijelentkezés
	public function logout() {
		$this->ID = false;
		$this->nev = false;
		$this->email = false;
		$this->facebookID = false;
		$this->profilkep = false;
		$this->credit = false;
		$this->pont = false;
		$this->csapat1 = false;
		$this->csapat2 = false;
		$this->admin = false;
		$this->save();
	}
	
	//mentés sessionbe
	public function save() {
		global $_S;
		$_S['user'] = serialize($this);
	}
	
}
?>