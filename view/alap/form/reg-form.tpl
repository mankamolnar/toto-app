<form action="/register" method="post">
	<input type="hidden" name="postKocsma" value="<?=$sitebase->kocsma['ID']?>" />
	
	<span class="input-text">Felhasználónév:</span><br />
	<input type="text" name="username" value="<?=$_POST['username']?>" autocomplete="off" />
	<br /><br />
	
	<span class="input-text">Jelszó:</span><br />
	<input type="password" name="password" autocomplete="off" />
	<br /><br />
	
	<span class="input-text">Jelszó még egyszer:</span><br />
	<input type="password" name="password2" autocomplete="off" />
	<br /><br />
	
	<span class="input-text">E-mail:</span><br />
	<input type="text" name="email" value="<?=$_POST['email']?>" autocomplete="off" />
	<br /><br />
	
	<span class="input-text">Első választott csapatod:</span><br />
	<?=$view->lenyiloMenu("team1", $csapatok, "reg-select", $_POST['team1'])?>
	<br /><br />
	
	<span class="input-text">Második választott csapatod:</span><br />
	<?=$view->lenyiloMenu("team2", $csapatok, "reg-select", $_POST['team2'])?>
	<br /><br />
	
	<input type="submit" value="Regisztráció" /><br /><br />
	
	<a href="/">&lt;&lt; Vissza a főoldalra</a>
</form>