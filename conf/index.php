<?php
	session_start();
	
	//szükséges classok betöltése
	include_once("class_mysql.php");
	include_once("modul/classes/class_sitebase.php");
	include_once("modul/classes/class_felhasznalo.php");
	include_once("modul/classes/class_view.php");
	
	//egyszerű változók
	$mysql = new mysql("server9.mysql-host.eu", "stanphu1_foci", "mmmmmm1992:P", "stanphu1_focitoto");
	$view = new view();
	
	//session változók
	$_S = &$_SESSION;
	if (!isset($_S['sitebase'])) { $_S['sitebase'] = serialize(new siteBase()); }
	$sitebase = unserialize($_S['sitebase']);
	if (isset($_S['user'])) { $user = unserialize($_S['user']); }
	
	//egyéb változók
	$m = $_GET['mod'];
	$a = $_GET['action'];
	$skin = "alap";
	$vroot = "view/$skin";
	$vmodul = "view/$skin/modul";
	$vpics = "/img/$skin";
	$vforms = "view/$skin/form";
	$mclass = "modul/classes";
	
	//email fejléc beállítás
	$mailHead .= "MIME-Version: 1.0\r\n";
	$mailHead .= "Content-type: text/html; charset=UTF-8\r\n";
	$mailHead .= "From: StandApp <info@standapp.hu>\r\n";
	$mailHead .= "X-Mailer: PHP/".phpversion();
	
	//meta tagek
	$title = $sitebase->getWoptions("title");
	$description = $sitebase->getWoptions("description");
	$bossmail = $sitebase->getWoptions("bossmail");
	
	//tiltás feloldása
	if ($sitebase->tiltva != 0 && $sitebase->tiltva < time()) {
		$sitebase->tiltva = 0;
	}
?>