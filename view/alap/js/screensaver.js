$(document).ready(function() {
	
	//properties
	var timer = 0;
	var interval;
	
	//időzító indítása
	interval = setInterval(function () {timer++;screensaver();}, 1000);
	
	//ha bármelyik gomb lenyomva timer = 0
	document.onkeypress=function(e) {
		timer = 0;
		screensaverOff();
	}
	
	//ha bárhova click timer = 0
	$("html").mousedown(function() {
		timer = 0;
		screensaverOff();
	});
	
	//ha egy perc tétlenség akkor jöjjön a screensaver
	function screensaver() {
		if (timer == 60) {
			var height = $(window).height();
			var width = "100%";//Math.floor(height*0.707)+"px"; //A4 mérethez
			
			$("body").append("<div class='screensaver'><div class='kep' style='width:"+width+";'></div></div>");
		}
	}
	
	//screensaver eltüntetése
	function screensaverOff() {
		if ($(".screensaver").length == 1) {
			$(".screensaver").remove();
		}
	}
});