<div class="facelayer" style="display:none;">
	<div class="facebook-text-header">OSZD MEG A BARÁTAIDDAL MIT NYERTÉL!</div>
	<input type="hidden" id="pubid" value="<?=$sitebase->kocsma['ID']?>" />
	<br /><br />
	
	<div id="pageplugin-box" style="display:none;">
		<div class="fb-share-button" data-href="http://sorsjegy.standapp.hu/megosztas/<?=$sorsjegy->nyeremeny['ID']?>/<?=$sitebase->kocsma['ID']?>" data-layout="button_count" data-mobile-iframe="true"></div>
		<br /><br />
	</div>
	
	<div id="loginbutton-box">
		<fb:login-button scope="public_profile,email" data-size="xlarge" onlogin="onlogin();"></fb:login-button>
		<br /><br />
	</div>
	
	<div class="linkContainer" id="backOnLayer">
		<a href="/fooldal" class="centerLink">Vissza a főoldalra</a>
	</div>
	
	<div id="facebook-message"></div>
	
	<div id="close_pic" onclick="$('.facelayer').remove();"></div>
</div>