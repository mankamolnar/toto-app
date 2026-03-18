<div id="logo">

</div>

<div id="main-inputs">
	
	<span class="input-text">Helló <?=$user->nev?>!</span><br />
	<?=$user->getFlagsImg()?><br />
	
	<b>Kreditjeid: <?=$user->credit?>!</b><br />
	<b>Pontjaid: <?=$user->pont?>!</b><br /><br />
	
	<a href="/helyezes">Helyezésed</a><br />
	<a href="/tipp-tortenet">Tipp történet</a><br />
	<a href="/logout">Kijelentkezés</a>
	
</div>