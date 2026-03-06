var placeholderAnio = '<select class="form-select" id="materiasAnios" disabled><option value="0" selected>Seleccione carrera primero</option></select>';

let selectCarrera = "";

// 1º - CARRERA
function showCarrera() {
  selectCarrera = $("#selectCarrera").val();
  document.getElementById("idCarrera").value = selectCarrera;
  tablemat.setData([]);
  $("#orden_materias").prop("disabled", true);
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
}

// 2º - AÑO (delegación para select dinámico)
$(document).on("change", "#materiasAnios", function() {
  var selectAnio = $("#materiasAnios").val();
  var selectCarrera = $("#selectCarrera").val();
  tablemat.setData([]);
  if (selectAnio === "0" || !selectCarrera || selectCarrera === "0") {
    $("#orden_materias").prop("disabled", true);
    return;
  }
  var xmlhttp = new XMLHttpRequest();
  xmlhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
      var sample = this.responseText;
      var idx = sample.indexOf('<aca>');
      var content = (idx !== -1) ? sample.substring(idx + 5) : '';
      $("#llenarMaterias").html(content);
      var respEl = document.getElementById("response");
      if (respEl) {
        try {
          var datos = JSON.parse(respEl.textContent || respEl.innerText || '[]');
          tablemat.setData(datos);
          $("#orden_materias").prop("disabled", false);
          var rows = tablemat.getRows();
          order = rows.map(function(row, index) { return { index: index, id: row.getData().id }; });
          orderJSON = JSON.stringify(order);
          document.getElementById("order").value = orderJSON;
        } catch (e) {
          tablemat.setData([]);
        }
      } else {
        tablemat.setData([]);
      }
    }
  };
  xmlhttp.open("GET", "../xmlhttp/xmlhttp_inscripcion_materia.php?anio=" + selectAnio + "&carrera=" + selectCarrera, true);
  xmlhttp.send();
});



//TABLA MATERIAS  ---------------------------------------------------------------------------------------------
var tablemat = new Tabulator("#tabuMat", {
  data:[],
  placeholder:"Seleccione carrera y año para ver las materias",
  height:"100%",
  pagination:"local",
  paginationSize:15,
  paginationSizeSelector:[15, 25, 50, 100],
  // selectable:true,
  layout:"fitColumns",
  movableRows: true, //enable user movable rows 
  //autoColumns:true,
  columns:[
    {rowHandle:true, formatter:"handle", headerSort:false, frozen:true, width:30, minWidth:30},
   // {title:"id", field:"id"},       
    {title:"Materia", field:"materia"},        
  ],

});



// Crear un arreglo vacío para almacenar el orden de las filas
let order = [];
//Crear un Json vacio
let orderJSON = "";

// Escuchar el evento "rowMoved" para capturar el orden de las filas
tablemat.on("rowMoved", function(rows) {
  // Obtener todas las filas en el orden actual
  var allRows = tablemat.getRows();
  // Crear un arreglo vacío para almacenar los objetos de fila
  var rowObjects = [];
  // Recorrer las filas y agregar el contenido al arreglo de objetos de fila
  allRows.forEach(function(row, index) {
      var rowObject = {
          index: index,
          id: row.getData().id
      };
      rowObjects.push(rowObject);
  });
  // Agregar el arreglo de objetos de fila al arreglo de orden
      order = rowObjects;
  // Convertir el arreglo "order" en un objeto JSON
      orderJSON = JSON.stringify(order);
  //poner valor de orderJson en el input orden
  document.getElementById("order").value = orderJSON;

  // Imprimir el resultado del arreglo en la consola
  //console.log(order);
});





  // Obtener el botón "Guardar orden"
var saveButton = document.getElementById("orden_materias");

// Agregar un controlador de eventos "click" al botón
saveButton.addEventListener("click", function() {
  //ShowAlert2 confirm
  Swal.fire({
    title: '¿Estás seguro?',
    text: "Se guardará el orden de las materias seleccionadas",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
  }).then((result) => {
    if (result.isConfirmed) {
      //document.getElementById("form").submit();  
    $.ajax({
    url:'../ajax/orden_materias.php',
    method:'POST',
    data:{idCarrera:selectCarrera, order:orderJSON},
    success:function(data)
    {
       //alert(data);
       Swal.fire(
        '¡Orden Guardado!',
        'El orden de las materias se guardó correctamente',
        'success'
      ).then((result) => {          
          //reload page
          location.reload();          
      })
    
    }
});

    }
  })


});
