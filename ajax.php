<?php
	
	//** CONFIG **
	include_once("conf/index.php");
	include_once("modul/classes/class_sorsjegy.php");
	
	$teszt = new sorsjegy("");
	$teszt->addEmail($_POST['pub'], $_POST['email'], $_POST['name'], $_POST['birthday']);
	
	//mysql kapcsolat zárása
	$mysql->close();
	
	
?>