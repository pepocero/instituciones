
var alumno = '';
var carrera = '';


//TABLA ALUMNOS
var table = new Tabulator("#tablaAlumnos", {
    ajaxURL: "../ajax/alumnos_finales_aprobados.php", //ajax URL
    //autoColumns:true,
    layout:"fitColumns",
    selectable:true,
    selectableRangeMode:"click",
    pagination:"local",
    paginationSize:10,
    paginationSizeSelector:[10, 25, 50, 100],
    columns:[
        {title:"Nombre", field:"nombre", formatter:"html", headerFilter:true, headerFilterPlaceholder:"Buscar por nombre"},
        {title:"Apellido", field:"apellido", formatter:"html", headerFilter:true, headerFilterPlaceholder:"Buscar por apellido"},
        {title:"Dni", field:"dni", headerFilter:true, headerFilterPlaceholder:"Buscar por DNI"},
        // {title:"Materia", field:"materia", formatter:"html"},
        // {title:"Carrera", field:"carrera", formatter:"html"},
        // {title:"Nota Final", field:"final", width:120},

        
    ],

});


table.on("rowClick", function(e, row){
    //e - the click event object
    //row - row component
    alumno = row.getData().id; 

        $('#id').val(alumno);

       	var xmlhttp = new XMLHttpRequest();
    	xmlhttp.onreadystatechange = function() {
      		if (this.readyState == 4 && this.status == 200) {        

        	const sample = this.responseText; //ACA GUARDO LA RESPUESTA EN LA VARIABLE SAMPLE  
        	var substr = sample.substring(sample.indexOf('<aca>'));//ESTO ELIMINA TODO EL TEXTO ANTERIOR AL TAG aca
        	document.getElementById("carreras").innerHTML = substr; //ESTO IMPRIME EL RESULTADO EN HTML
      		}
    	};
   	 	xmlhttp.open("GET","../xmlhttp/analitico_carreras.php?id="+alumno,true);
    	xmlhttp.send();
});


function showMateria(str){


	$('#carrera').val(str);

    document.getElementById("enviar").submit();

		// var xmlhttp = new XMLHttpRequest();
  //   	xmlhttp.onreadystatechange = function() {
  //     		if (this.readyState == 4 && this.status == 200) {        

  //     		const sample = this.responseText; //ACA GUARDO LA RESPUESTA EN LA VARIABLE SAMPLE  
  //       	var substr = sample.substring(sample.indexOf('<aca>'));//ESTO ELIMINA TODO EL TEXTO ANTERIOR AL TAG aca
  //       	document.getElementById("txtHint").innerHTML = substr; //ESTO IMPRIME EL RESULTADO EN HTML

  //       	document.getElementById('imprimir').style.display = 'block';
  //     		}
  //   	};
  //  	 	xmlhttp.open("GET","../xmlhttp/xmlhttp_certificados_analitico.php?id="+alumno+"&carrera="+str,true);
  //   	xmlhttp.send();

}
