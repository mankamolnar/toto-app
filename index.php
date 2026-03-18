<?php
	
	//** CONFIG **
	include_once("conf/index.php");
	
	//** MODUL VÁLASZTÓ **//
	switch ($m) {
		case "":
			include_once("modul/fooldal/index.php");
			break;
		
		case "/":
			include_once("modul/fooldal/index.php");
			break;
		
		case file_exists("modul/$m/index.php"):
			include_once("modul/$m/index.php");
			break;
		
		case !file_exists("modul/$m/index.php"):
			include_once("modul/404/index.php");
			break;
		
		default:
			include_once("modul/fooldal/index.php");
	}
	
	//mysql kapcsolat zárása
	$mysql->close();
	
	
?>