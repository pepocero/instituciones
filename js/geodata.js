//Todo esto comentado es el codigo para usar las ciudades geodata
var selected = "";

//Al hacer clic en el boton de ciudad de nacimiento, se guarda el valor en la variable selected
	document.getElementById("ciudad_nacimiento").addEventListener("click", function(){
  		selected = "nacimiento";
	});

//Al hacer clic en el boton de ciudad de residencia, se guarda el valor en la variable selected
	document.getElementById("ciudad_residencia").addEventListener("click", function(){
  		selected = "residencia";
	});



	//Al hacer clic en el boton del modal se obtienen los datos y se los pone en inputs ocultos para enviarlos al servidor
	
	document.getElementById("button_geomodal").addEventListener("click", function(){	
		
		var country = document.getElementById("country");
		var province = document.getElementById("province");
		var region = document.getElementById("region");
		var city = document.getElementById("city");
		var ciudad = country.options[country.selectedIndex].text + " - " + province.options[province.selectedIndex].text + " - " + region.options[region.selectedIndex].text + " - " + city.options[city.selectedIndex].text;

		var b = document.getElementById("ciudad_nacimiento");
			//Si el boton apretado es el de nacimiento:
			if(selected == "nacimiento"){
				var b = document.getElementById("ciudad_nacimiento");
				b.innerText = b.textContent = ciudad;	
				$("#input_nac").val(ciudad);
			}	
			//Si el boton apretado es el de residencia:
			if(selected == "residencia"){
				var b = document.getElementById("ciudad_residencia");
				b.innerText = b.textContent = ciudad;	
				$("#input_resid").val(ciudad);
			}
		
		$('#exampleModal').modal('hide');
		//$('#input_nac').show();
		//$('#input_resid').show();
		//Acá vacio los datos del select
		document.getElementById("continent").selectedIndex = "0"; //Esto es para que seleccione el primer elemento del select
		document.getElementById("country").innerHTML ="";
		document.getElementById("province").innerHTML ="";
		document.getElementById("region").innerHTML ="";
		document.getElementById("city").innerHTML ="";
		
	});
	