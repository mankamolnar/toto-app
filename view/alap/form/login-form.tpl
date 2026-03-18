<?php
	if (isset($failedlogin) && $failedlogin == true) {
		echo "<span class='hibas-span'>Sikertelen bejelentkezés!</span><br /><br />";
	}
?>

<form action="/login" method="post">
	<input type="hidden" name="postKocsma" value="<?=$sitebase->kocsma['ID']?>" />
	
	<span class="input-text">Felhasználónév:</span><br />
	<input type="text" name="user" autocomplete="off" />
	<br /><br />
	
	<span class="input-text">Jelszó:</span><br />
	<input type="password" name="pass" autocomplete="off" />
	<br /><br />
	
	<input type="submit" value="Bejelentkezés" />
	<br /><br />
	
	<a href="/forgot-pass">Elfelejtett jelszó</a>
</form>