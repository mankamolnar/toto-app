<div class="facelayer" style="display:none;">
	<div class="facebook-text-header">LÁJKOLJ MINKET A FACEBOOKON</div>
	<input type="hidden" id="pubid" value="<?=$sitebase->kocsma['ID']?>" />
	<br /><br />
	
	<div id="pageplugin-box" style="display:none;">
		<div class="fb-page" data-href="<?=$sitebase->kocsma['facebook_page']?>" data-tabs="timeline" data-width="450" data-height="250" data-small-header="false" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true">
			<div class="fb-xfbml-parse-ignore">
				<blockquote cite="<?=$sitebase->kocsma['facebook_page']?>">
					<a href="<?=$sitebase->kocsma['facebook_page']?>"><?=$sitebase->kocsma['nev']?></a>
				</blockquote>
			</div>
		</div>
		<br /><br />
	</div>
	
	<div id="loginbutton-box">
		<fb:login-button scope="public_profile,email" data-size="xlarge" onlogin="onlogin();" data-auto-logout-link="true"></fb:login-button>
		<br /><br />
	</div>
	
	<div id="facebook-message"></div>
	
	<div class="linkContainer" id="backOnLayer">
		<a href="/fooldal" class="centerLink">Vissza a főoldalra</a>
	</div>
	
	<div id="close_pic" onclick="$('.facelayer').remove();"></div>
	
</div>