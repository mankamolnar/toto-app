<form action="/add-credits" method="post">
	<input type="hidden" name="postKocsma" value="<?=$sitebase->kocsma['ID']?>" />
	
	<span class="input-text">Kód:</span><br />
	<input type="text" name="code" autocomplete="off" />
	<br /><br />
	
	<input type="submit" value="Kredit hozzáadása!" />
	<br /><br />
	
	<a href="/">&lt;&lt; Vissza főoldalra!</a>
</form>