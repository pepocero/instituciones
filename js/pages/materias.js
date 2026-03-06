var placeholderAnio = '<select class="form-select" id="materiasAnios" disabled><option value="0" selected>Seleccione carrera primero</option></select>';

// 1º - CARRERA
$("#selectCarrera").change(function() {
  var selectCarrera = $("#selectCarrera").val();
  $("#condicion").prop("disabled", true).val("0");
  $("#condicion option:first").text("Seleccione materias y condición");
  $("#boton").prop("disabled", true);
  table.setData([]);
  if (selectCarrera === "0" || !selectCarrera) {
    $("#llenarAnios").html(placeholderAnio);
    return;
  }
  var xmlhttp = new XMLHttpRequest();
  xmlhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
      var sample = this.responseText;
      var idx = sample.indexOf('<aca>');
      var content = (idx !== -1) ? sample.substring(idx + 5) : placeholderAnio;
      $("#llenarAnios").html(content);
      var sel = document.getElementById("materiasAnios");
      if (sel) sel.disabled = false;
    }
  };
  xmlhttp.open("GET", "../xmlhttp/xmlhttp_anio.php?q=" + selectCarrera, true);
  xmlhttp.send();
});

// 2º - AÑO (delegación para select dinámico)
$(document).on("change", "#materiasAnios", function() {
  var c = $("#selectCarrera").val();
  var a = $("#materiasAnios").val();
  $("#condicion").prop("disabled", true).val("0");
  $("#boton").prop("disabled", true);
  if (a === "0" || !c || c === "0") {
    table.setData([]);
    return;
  }
  var xmlhttp = new XMLHttpRequest();
  xmlhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
      var sample = this.responseText;
      var idx = sample.indexOf('<aca>');
      var content = (idx !== -1) ? sample.substring(idx + 5) : '';
      $("#llenarMaterias").html(content);
      var respEl = document.getElementById("responseTabla");
      if (respEl) {
        try {
          var datos = JSON.parse(respEl.textContent || respEl.innerText || '[]');
          table.setData(datos);
          $("#condicion").prop("disabled", false);
          $("#condicion option:first").text("Cambiar condición materia seleccionada");
          $("#boton").prop("disabled", false);
        } catch (e) {
          table.setData([]);
        }
      } else {
        table.setData([]);
      }
    }
  };
  xmlhttp.open("GET", "../xmlhttp/xmlhttp_tabla_materias.php?c=" + c + "&a=" + a, true);
  xmlhttp.send();
});



// BOTON
  document.getElementById("boton").addEventListener("click", function(){

      var data = JSON.stringify(table.getSelectedData());
      var condicion = $("#condicion").val(); 

      if ($('#condicion').val() == 0) {

        alert('Seleccione una condicion!');

      }else{
          
          //alert(selectedData);

        //  XMLHTTP REQUEST
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
        
          alert('Datos guardados con éxito!');
          location.reload();       

        }
        };
        xmlhttp.open("GET","../xmlhttp/xmlhttp_condiciones_materias.php?cond="+condicion+"&data="+encodeURIComponent(data),true);
        xmlhttp.send();
      }

     
});

























// $(document).ready(function(){
//   $("#boton").click(function(){
    
//   	var selected = $('#table').find('[type="checkbox"]:checked').map(function(){
//     return $(this).closest('tr').find('td:nth-child(2)').text();
//   	}).get();

//     var accion = $("#condicion").val(); 

  
//  if (selected && selected.length > 0 && accion != 0) { //Con este if compruebo si el selected esta vacio, Si lo esta te dice que selecciones una fila.         

//         selected.forEach(myFunction);//FOREACH: por cada elemento dentro de selected realiza lo que esta dentro de myFunction

//         // Funcion que se ejecuta por cada elemento del foreach
//         function myFunction(item, index) {
//         var selectCondicion = $("#condicion").val();        
//         //XMLHTTP REQUEST
//         var xmlhttp = new XMLHttpRequest();
//         xmlhttp.onreadystatechange = function() {
//         if (this.readyState == 4 && this.status == 200) {
        
//         const sample = this.responseText; //ACA GUARDO LA RESPUESTA EN LA VARIABLE SAMPLE         

//       }
//     };
//     xmlhttp.open("GET","../xmlhttp/xmlhttp_condiciones_materias.php?cond="+selectCondicion+"&id="+item,true);
//     xmlhttp.send();

//     } //Esto cierra la funcion del foreach (myFunction) asi que el alerta lo pongo fuera y asi hace un solo alerta cuando termina

//       //alert('Datos Actualizados!!');
//       $(location).attr('href','http://www.pepocero.com/danzadhec/php/materias.php'); // Redirecciona a esta pagina


//     }else{

//         alert('Debe seleccionar una fila para modificar y un elemento del desplegable!!');

//     }
  
        

//   });//funcion click
// });//funcion document ready




//define table
var table = new Tabulator("#tabla", {
    data:[],
    layout:"fitColumns",
    selectable:true,
    placeholder:"Seleccione carrera y año para ver las materias",

    columns:[
        {formatter:"rowSelection", titleFormatter:"rowSelection", hozAlign:"center", width:60, headerSort:false, cellClick:function(e, cell){
        cell.getRow().toggleSelect();
      }},

        {title:"Materia", field:"materia", sorter:"string"},
        {title:"Condicion", field:"condicion"},
    ],

});


