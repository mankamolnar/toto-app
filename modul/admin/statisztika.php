<?php
	
	//kocsmák lekérése
	$pubs = array();
	$query = mysql_query("SELECT * FROM `kocsma`;");
	while ($result = mysql_fetch_assoc($query)) {
		$pubs[] = $result;
	}
	
	//ha van lekérés megcsinálja
	if (preg_match("/^(\d{4})-(\d{2})-(\d{2}) (\d{2}):(\d{2}):(\d{2})$/",$_POST['datetol']) && preg_match("/^(\d{4})-(\d{2})-(\d{2}) (\d{2}):(\d{2}):(\d{2})$/",$_POST['dateig'])) {
		
		//nyeremények lekérése
		$nyeremenyek = $sitebase->nyeremenyek();
		
		$query = mysql_query("SELECT * 
		FROM  `sorsjegyek` 
		WHERE  `felhasznalt` 
		BETWEEN  '".$_POST['datetol']."'
		AND  '".$_POST['dateig']."'
		AND  `hasznalt` =".$_POST['kocsma']."
		ORDER BY  `sorsjegyek`.`felhasznalt` DESC;");
		$results = array();
		while ($result = mysql_fetch_assoc($query)) {
			$results[] = $result;
		}
		
	}
	
	include_once("$vroot/admin.tpl");
	
?>