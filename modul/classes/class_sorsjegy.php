<?php
class sorsjegy {
	
	//class properties
	public $ID;
	public $sorsjegy;
	public $tsorsjegy;
	public $nyeremeny;
	public $hasznalt;
	
	//konstruktor
	public function __construct($sorsjegy) {
		$this->sorsjegy = strtolower($sorsjegy);
		$this->tsorsjegy = sha1(strtolower($sorsjegy));
		
		//sorsjegy lekérése adatbázisból, ha nincs akkor falsera állít mindent
		$tmp = $this->getSorsjegy();
		if ($tmp != false) {
			
			$this->ID = $tmp['ID'];
			$this->nyeremeny["ID"] = $tmp['nyeremeny'];
			$this->hasznalt = $tmp['hasznalt'];
			$this->getNyeremeny();
			
		} else {
			$this->ID = false;
			$this->nyeremeny["ID"] = false;
			$this->hasznalt = false;
			
		}
	}
	
	//sorsjegy lekérése az adatbázisból és returnölése
	public function getSorsjegy() {
		
		//még nem használt sorsjegy ellenőrzése
		$query = mysql_query("SELECT * FROM sorsjegyek WHERE `sorsjegyek`.`jegy` LIKE '".$this->tsorsjegy."' AND `sorsjegyek`.`hasznalt` = 0;");
		$result = mysql_fetch_assoc($query);
		
		//ha nincs használatlan bármilyet lekér
		if (!is_array($result)) {
			$query = mysql_query("SELECT * FROM sorsjegyek WHERE `sorsjegyek`.`jegy` LIKE '".$this->tsorsjegy."';");
			$result = mysql_fetch_assoc($query);
		}
		
		return $result;
	}
	
	//nyeremény lekérése
	public function getNyeremeny() {
		if ($this->nyeremeny['ID'] !== false && $this->nyeremeny["ID"] != 0) {
			$query = mysql_query("SELECT * FROM `nyeremeny` WHERE `ID` LIKE '".$this->nyeremeny['ID']."';");
			$this->nyeremeny = mysql_fetch_assoc($query);
		}
	}
	
	//használttá tétel
	public function makeItHasznalt($kocsmaid = 0) {
		global $mysql,$sitebase;
		mysql_query("UPDATE  `".$mysql->db."`.`sorsjegyek` SET  `hasznalt` =  '".$kocsmaid."', `felhasznalt` =  '".date("Y-m-d H:i:s")."' WHERE  `sorsjegyek`.`ID` =".$this->ID.";");
	}
	
}
?>