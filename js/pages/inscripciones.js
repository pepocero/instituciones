
 // AL CARGAR LA PAGINA ESTO OCULTA EL BOTON ENVIAR DEL FORMULARIO  -----------------------------------------------------------------
 $( document ).ready(function() {
    $('#carrera').hide();
    $('#boton').hide();
    $('#botonInscribir').hide();
    $('#tabuMat').hide();
    $('#subir').hide();
});

// AL SELECCIONAR UNA FECHA SE MUESTRA EL DIV DE CARRERA ------------------------------------------------------------------------
$("#fechaInscripcion").on("change", function(e) {
    e.preventDefault();
    $('#sendFecha').val(this.value);
    $('#carrera').show();
  
  });

// 1º  -   CARRERA  ---------------------------------------------------------------------------------------------------------------

$("#selectCarrera").change(function(){

var selectCarrera = $("#selectCarrera").val();
$("#sendCarrera").val(selectCarrera);
      
// Pasar el valor ID de PHP a una variable Jquery
var idAlumno = "<?php echo $id; ?>" ;      

//alert(seleccionado);

var xmlhttp = new XMLHttpRequest();
xmlhttp.onreadystatechange = function() {
  if (this.readyState == 4 && this.status == 200) {
  
  const sample = this.responseText; //ACA GUARDO LA RESPUESTA EN LA VARIABLE SAMPLE  
  var substr = sample.substring(sample.indexOf('<aca>'));//ESTO ELIMINA TODO EL TEXTO ANTERIOR AL TAG aca
  document.getElementById("llenarAnios").innerHTML = substr; //ESTO IMPRIME EL RESULTADO EN HTML  

}
};
xmlhttp.open("GET","../xmlhttp/xmlhttp_anio.php?q="+selectCarrera,true);
xmlhttp.send();

});



// 2º - AÑOS --------------------------------------------------------------------------------------------------------------

function showAnio(str) {
      
      var selectAnio = $("#materiasAnios").val();
      var selectCarrera = $("#selectCarrera").val();
      var id = idal; 
      $("#sendAlumno").val(id);
     
      var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
        
        const sample = this.responseText; //ACA GUARDO LA RESPUESTA EN LA VARIABLE SAMPLE  
        var substr = sample.substring(sample.indexOf('<aca>'));//ESTO ELIMINA TODO EL TEXTO ANTERIOR AL TAG aca
        document.getElementById("llenarMaterias").innerHTML = substr; //ESTO IMPRIME EL RESULTADO EN HTML
        
        $("#llenarMaterias").hide();
        $('#tabuMat').show();
        $('#botonInscribir').show();
  
        var datos = document.getElementById("response").innerHTML;
        tablemat.setData(datos);
  
  
  
      }
    };
    xmlhttp.open("GET","../xmlhttp/xmlhttp_inscripcion_materia.php?anio="+selectAnio+"&carrera="+selectCarrera,true);
    xmlhttp.send();
  
    };