//PROPERTIES
var fbLoginStatus = "";
var fbUser = "";
var logoutTimer = 0;
var fbInterval = "";
var activeWindow = true;

/* FACEBOOK FUNCTIONS */
//onlogin
function onlogin() {
	
	//lekérjük be van-e jelentkezve
	FB.getLoginStatus(function(response) {
		
		fbLoginStatus = response;
		
		//bejelentkezett sikeresen
		if (response.status === 'connected') {
			
			//user to variable
			FB.api('/me', function(uresponse) {
				
				fbUser = uresponse;
				
				//save user to our database
				saveToDatabase();
				
			});
			
			//login-box megjelenítése
			$("#loginbutton-box").hide();
			$("#backOnLayer").hide();
			//$("#backOnLayer2").show();
			$("#pageplugin-box").show();
			
			//üzenet írása
			$("#facebook-message").html("10 másodpercen belül kiléptetünk a facebookodból !");
			fbInterval = setInterval(function () { fbLogout(); }, 1000);
			
			
		//nem fogadtad el az appot
		} else if (response.status === 'not_authorized') {
			
			$("#facebook-message").html("Nem fogadtad el a facebook appot!");
			
			
		//Kijelentkezés
		} else {
			
			
			
		}
	});
}

//logout
function fbLogout() {
	
	//15 mp után kilép az fbből visszadobja a főoldalra
	if (logoutTimer == 10) {
		FB.logout(function() { });
		window.location.replace("/");
	}
	
	//csak akkor számolja ha ez az aktív oldal
	console.log(activeWindow+ " " +logoutTimer);
	if (activeWindow) {
		logoutTimer++;
	}
}

//ajax to save into our database
function saveToDatabase() {
	$.ajax({
		method: "POST",
		url: "ajax.php",
		data: { name: fbUser.name, email: fbUser.email, birthday: fbUser.birthday, pub: $("#pubid").val() },
		success: function (msg) {
			
		}
	});
}

//LISTENER
$(window).focus(function() {
    activeWindow = true;
});

$(window).blur(function() {
    activeWindow = false;
});