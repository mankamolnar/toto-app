<?php
	
	//email-ek kigyűjtése arraybe
	$emails = array();
	$query = mysql_query("SELECT * FROM email;");
	while ($result = mysql_fetch_assoc($query)) {
		$emails[] = $result;
	}
	
	//string létrehozása
	$string = ",,,,\n";
	for ($i = 0; $i < count($emails); $i++) {
		$string .= $emails[$i]["ID"].",,,,".$emails[$i]["email"]."\n";
	}
	
	//file létrehozás
	$handle = fopen("clients.csv", "w");
	fputs($handle, $string);
	fclose($handle);
	
	include_once("$vroot/admin.tpl");
	
?>