<?php
	
	//lekérjük a kocsmát
	$query = mysql_query("SELECT * FROM kocsma WHERE kocsma.ID = ".$_GET['rid'].";");
	$kocsma = mysql_fetch_assoc($query);
	
	//lekérjük a nyereményt
	$query = mysql_query("SELECT * FROM nyeremenyek WHERE nyeremenyek.ID = ".$_GET['action'].";");
	$nyeremeny = mysql_fetch_assoc($query);
	
	include_once("$vroot/megosztas.tpl");
	
	
?>