//properties
var clickedin = new Array();
clickedin["s1"] = 0;
clickedin["s2"] = 0;
clickedin["s3"] = 0;
clickedin["s4"] = 0;
clickedin["s5"] = 0;
var idozito = "";
var ftimer = 0;

//check all clicked in
function checkclicks() {
	if (clickedin["s1"] == 1 && clickedin["s2"] == 1 && clickedin["s3"] == 1 && clickedin["s4"] == 1 && clickedin["s5"] == 1) {
		idozito = setInterval(function () {ftimer++; newLayer();}, 1000);
	}
}

//add new layer to screen
function newLayer() {
	if (ftimer == 5) {
		$(".facelayer").show();
	}
	
}

$(document).ready(function() {
	
	//megnézi van-e nyeremény
	if ($("#answer").length == 1) {
		
		//Akkor fut le ha van ilyen kaparós sorsjegy és még nem használt
		if ($("#answer").val().indexOf(";") != -1) {
			
			//ha van nyeremény
			var answer = $("#answer").val().split(";");
			if (answer[1] != 0) {
				
				//összes nyeremény tömbösítése, megnyert nyeremény változóba,
				var nyeremenyek = $("#nyeremenyek").val().split(";");
				var nyeremeny = $("#nyeremeny").val();
				
				//felhasznált tömbbe gyűjti h melyik a nyertes (felhasznalt[i][0] = 1) és hogy melyik hanyszor lett használva (felhasznalt[i][1] = j)
				var felhasznalt = new Array();
				for (var i = 0; i < nyeremenyek.length; i++) {
					
					felhasznalt[i] = new Array();
					
					//nyertes
					if (nyeremenyek[i] == nyeremeny) {
						felhasznalt[i][0] = 1;
						felhasznalt[i][1] = 3;
						
					//nem nyertes
					} else {
						felhasznalt[i][0] = 0;
						felhasznalt[i][1] = 0;
						
					}
					
				}
				
				//másik két rublika random generálása
				for (i = 0; i < 2; i++) {
					
					var tmp = Math.floor(Math.random() * felhasznalt.length);
					if (felhasznalt[tmp][1] < 2) {
						felhasznalt[tmp][1]++;
						
					} else {
						i--;
						
					}
					
				}
				
				//kaparo dobozok feltérképezése
				var i = 1;
				var boxes = new Array();
				while ($("#s"+i).length == 1) {
					boxes[i-1] = 0;
					i++;
				}
				
				//képek behelyezése a dobozokba
				for (i = 1; i <= boxes.length; i++) {
					var tmp = Math.floor(Math.random() * felhasznalt.length);
					if (felhasznalt[tmp][1] > 0) {
						felhasznalt[tmp][1]--;
						
						$('#s'+i).wScratchPad({
							bg: 'img/'+nyeremenyek[tmp],
							fg: 'img/scratch-surface.png',
							size: 10
						});
						
					} else {
						i--;
					}
				}
			
			//ha nincs nyeremény
			} else {
				
				//összes nyeremény tömbösítése, megnyert nyeremény változóba,
				var nyeremenyek = $("#nyeremenyek").val().split(";");
				
				//felhasznált tömbbe gyűjti h melyik a nyertes (felhasznalt[i][0] = 1) és hogy melyik hanyszor lett használva (felhasznalt[i][1] = j)
				var felhasznalt = new Array();
				for (var i = 0; i < nyeremenyek.length; i++) {
					
					felhasznalt[i] = new Array();
					felhasznalt[i][0] = 0;
					felhasznalt[i][1] = 0;
				
				}
				
				//másik két rublika random generálása
				for (i = 0; i < 5; i++) {
					
					var tmp = Math.floor(Math.random() * felhasznalt.length);
					if (felhasznalt[tmp][1] < 2) {
						felhasznalt[tmp][1]++;
						
					} else {
						i--;
						
					}
					
				}
				
				//kaparo dobozok feltérképezése
				var i = 1;
				var boxes = new Array();
				while ($("#s"+i).length == 1) {
					boxes[i-1] = 0;
					i++;
				}
				
				//képek behelyezése a dobozokba
				for (i = 1; i <= boxes.length; i++) {
					var tmp = Math.floor(Math.random() * felhasznalt.length);
					if (felhasznalt[tmp][1] > 0) {
						felhasznalt[tmp][1]--;
						
						$('#s'+i).wScratchPad({
							bg: 'img/'+nyeremenyek[tmp],
							fg: 'img/scratch-surface.png',
							size: 10
						});
						
					} else {
						i--;
					}
				}
				
			}
		}
	}
});