<?php
	
	// 0. SZÜKSÉGES CLASSOK ÉS ADATOK
	include_once("modul/classes/class_sorsjegy.php");
	$nyeremeny = $sitebase->nyeremenyek();
	
	// 1. SORSJEGYEK GENERÁLÁSA
	$sorsjegyek = array();
	for ($i = 0; $i < $_POST["osszes-sorsjegy"]; $i++) {
		
		//egy véletlen sorsjegy generálása
		$tmpsorsjegy = "";
		$tmptsorsjegy = "";
		for ($j = 0; $j < 5; $j++) {
			
			//betu vagy szam legyen a következő karakter
			$bvsz = rand(0,9);
			if ($bvsz%2 == 0) {
				$tmpsorsjegy .= $sitebase->randomLetter();
				
			} else {
				$tmpsorsjegy .= $sitebase->randomNumber();
			}
			
		}
		$tmptsorsjegy = sha1($tmpsorsjegy);
		
		//ha nincs még ilyen sorsjegy
		if (!isset($sorsjegyek[$tmptsorsjegy])) {
			$sorsjegyek[$tmptsorsjegy][0] = $tmpsorsjegy;
			$sorsjegyek[$tmptsorsjegy][1] = 0;
			
		//ha van már ilyen
		} else {
			$i--;
			
		}
		
	}
	
	// 2. NYEREMÉNYEK SZÉTOSZTÁSA
	$sorsjegyKeys = array_keys($sorsjegyek);
	for ($i = 0; $i < count($nyeremeny); $i++) {
		for ($j = 0; $j < $nyeremeny[$i]['db']; $j++) {
			
			//kiválasztja melyik nyeri az ajcsit
			$tmpwin = rand(0, count($sorsjegyKeys));
			
			//ha ő még nem nyert
			if ($sorsjegyek[$sorsjegyKeys[$tmpwin]][1] == 0) {
				$sorsjegyek[$sorsjegyKeys[$tmpwin]][1] = $nyeremeny[$i]["ID"];
			
			//ha ehhez már tartozik nyeremeny
			} else {
				$j--;
			}
			
		}
	}
	
	// 3. FELTÖLTÉS ADATBÁZISBA
	foreach ($sorsjegyek as $key => $value) {
		mysql_query("INSERT INTO `".$mysql->db."`.`sorsjegyek` (`ID`, `jegy`, `hasznalt`, `nyeremeny`, `letrehozas`, `felhasznalt`) VALUES (NULL, '".$key."', '0', '".$value[1]."', CURRENT_TIMESTAMP, NULL);");
	}
	
	// 4. KIÍRÁS A KÉPERNYŐRE
	echo "<table>
			<tr>";
			
	$i = 1;
	foreach ($sorsjegyek as $key => $val) {
		echo "<td>".$val[0]."</td>";
		if ($i % 6 == 0) {
			echo "</tr><tr>";
		}
		$i++;
	}/**/
	echo "</tr></table>";
	//include_once("$vroot/admin.tpl");
	
?>