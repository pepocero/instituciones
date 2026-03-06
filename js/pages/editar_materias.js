
// Todos los campos visibles desde el inicio; Año se activa al seleccionar carrera



// 1º  -   CARRERA -----------------------------------------------------------------------------------------------------------------

$("#selectCarrera").change(function(){
  var selectCarrera = $("#selectCarrera").val();
  var placeholder = '<select class="form-select" id="materiasAnios" disabled><option value="0" selected>Seleccione carrera primero</option></select>';
  if (selectCarrera === "0" || !selectCarrera) {
    $("#llenarAnios").html(placeholder);
    return;
  }
  var xmlhttp = new XMLHttpRequest();
  xmlhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
      var sample = this.responseText;
      var idx = sample.indexOf('<aca>');
      var content = (idx !== -1) ? sample.substring(idx + 5) : placeholder;
      $("#llenarAnios").html(content);
    }
  };
  xmlhttp.open("GET", "../xmlhttp/xmlhttp_anio.php?q=" + selectCarrera, true);
  xmlhttp.send();
});







//ESTO PREVIENE LA SELECCION DEL TEXTO AL HACER DOBLE CLIC
document.addEventListener('mousedown', function (event) {
        if (event.detail > 1) {
          event.preventDefault();
          // of course, you still do not know what you prevent here...
          // You could also check event.ctrlKey/event.shiftKey/event.altKey
          // to not prevent something useful.
        }
      }, false);








//-----------------------------------------------ICONO BORRAR -------------------------------------------------------------------
    var showIcon = function(cell, formatterParams, onRendered){ //plain text value
      return "<i class='fas fa-trash' style='color:red'></i>";
    };



//----------------------------------------------- FILTRAR ---------------------------------------------------------

var valueEl = document.getElementById("filter-value");

function sinAcentos(str) {
  if (str == null || str === '') return '';
  return String(str).normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
}

var columnasFiltrables = ["materia", "carrera", "anio", "condicion"];

function filtroPersonalizado(data) {
  var filterField = document.getElementById("filter-field").value;
  var searchVal = valueEl.value.trim();
  if (!searchVal) return true;
  var buscar = sinAcentos(searchVal);
  var columnas = (filterField === "0" || !filterField) ? columnasFiltrables : [filterField];
  for (var i = 0; i < columnas.length; i++) {
    var rowVal = data[columnas[i]];
    if (rowVal != null && rowVal !== undefined) {
      var celda = sinAcentos(String(rowVal));
      if (celda.indexOf(buscar) !== -1) return true;
    }
  }
  return false;
}

function updateFilter(){
  var filterVal = document.getElementById("filter-field").value;

  if(filterVal == "function" ){
    valueEl.disabled = true;
  } else {
    valueEl.disabled = false;
  }

  if (valueEl.value.trim()) {
    table.setFilter(filtroPersonalizado);
  } else {
    table.clearFilter();
  }
}



document.getElementById("filter-value").addEventListener("keyup", updateFilter);

//BOTON LIMPIAR
document.getElementById("clear").addEventListener("click", function(){

  valueEl.value = "";
  document.getElementById("filter-field").value = 0;

  table.clearFilter();
});


// Modal para editar nombre de materia (tingle)
function abrirModalEditarMateria(rowData) {
    var modalEditar = new tingle.modal({
        footer: true,
        closeMethods: ['overlay', 'button', 'escape'],
        cssClass: ['modal-editar-materia']
    });
    var inputId = 'nuevoNombreMateria_' + rowData.id + '_' + Date.now();
    var materiaEscapada = (rowData.materia || '').replace(/"/g, '&quot;').replace(/</g, '&lt;');
    var inputHtml = '<div class="mb-3"><label for="' + inputId + '" class="form-label">Nuevo nombre de la materia</label><input type="text" class="form-control" id="' + inputId + '" value="' + materiaEscapada + '" maxlength="100" autocomplete="off"></div>';
    modalEditar.setContent('<h4>Editar nombre de materia</h4>' + inputHtml);
    modalEditar.addFooterBtn('Cancelar', 'tingle-btn tingle-btn--default', function() { modalEditar.close(); });
    modalEditar.addFooterBtn('Continuar', 'tingle-btn tingle-btn--primary', function() {
        var nuevoNombre = document.getElementById(inputId).value.trim();
        if (!nuevoNombre) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({ icon: 'warning', title: 'Atención', text: 'Ingrese un nombre.' });
            } else { alert('Ingrese un nombre.'); }
            return;
        }
        modalEditar.close();
        abrirModalConfirmarMateria(rowData.id, rowData.materia, nuevoNombre);
    });
    modalEditar.open();
    setTimeout(function() { document.getElementById(inputId).focus(); }, 100);
}

function abrirModalConfirmarMateria(id, nombreAntiguo, nombreNuevo) {
    var modalConfirmar = new tingle.modal({
        footer: true,
        closeMethods: ['overlay', 'button', 'escape'],
        cssClass: ['modal-confirmar-materia']
    });
    modalConfirmar.setContent('<h4>¿Confirmar cambio?</h4><p class="mb-0">¿Está seguro de querer cambiar el nombre de esta materia?</p><p class="mt-2"><strong>Nombre actual:</strong> ' + (nombreAntiguo || '').replace(/</g, '&lt;') + '</p><p><strong>Nuevo nombre:</strong> ' + (nombreNuevo || '').replace(/</g, '&lt;') + '</p>');
    modalConfirmar.addFooterBtn('Cancelar', 'tingle-btn tingle-btn--default', function() { modalConfirmar.close(); });
    modalConfirmar.addFooterBtn('Sí, cambiar', 'tingle-btn tingle-btn--danger', function() {
        modalConfirmar.close();
        var xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    table.replaceData();
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'success', title: 'Éxito', text: 'Nombre cambiado correctamente.' });
                    } else { alert('Nombre cambiado correctamente.'); }
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Error al actualizar.' });
                    } else { alert('Error al actualizar.'); }
                }
            }
        };
        xhr.open('POST', '../xmlhttp/editar_materia.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.send('data=' + encodeURIComponent(nombreNuevo) + '&id=' + encodeURIComponent(id));
    });
    modalConfirmar.open();
}

//------------------------------------------------- TABLA MATERIAS  ----------------------------------------------------------------
var table = new Tabulator("#tablaMaterias", {
    ajaxURL:"../ajax/editar_materias.php", //ajax URL
    //autoColumns:true,
    layout:"fitColumns",
    pagination:"local",
    paginationSize:10,
    paginationSizeSelector:[10, 20, 30, true],
    selectable:true,
    selectableRangeMode:"click",

    columns:[
    	//{title:"id", field:"id"},
        {title:"Materia", field:"materia", formatter:"html", contextMenu: [
            { label: "<span class='tabulator-menu-titulo'>Acciones</span>", disabled: true },
            { separator: true },
            { label: "<i class='fas fa-edit'></i> Editar Nombre de materia", action: function(e, cell) {
                var row = cell.getRow();
                var rowData = row.getData();
                var nombreMateria = cell.getValue();
                abrirModalEditarMateria({ id: rowData.id, materia: nombreMateria });
            }}
        ]},

        {title:"Carrera", field:"carrera", formatter:"html"},
        {title:"Año", field:"anio", width:90},
        {title:"Condicion", field:"condicion", formatter:"html"},
        {formatter:showIcon, width:90, hozAlign:"center", cellClick:function(e, cell){
                                                        //alert("Row data for: " + cell.getRow().getData().id);

                                                      if (confirm("Estas seguro de eliminar??")) {
 

                                                        var rowid = cell.getRow().getData().id;

                                                        var xmlhttp = new XMLHttpRequest();
                                                        xmlhttp.onreadystatechange = function() {
                                                        if (this.readyState == 4 && this.status == 200) {
                                                          cell.getRow().delete();
                                                      }
                                                    };
                                                    xmlhttp.open("GET","../xmlhttp/borrar_materia.php?rowid="+rowid,true);
                                                    xmlhttp.send();

                                                    }
                                                  }
    },
    ],
});




//------------------------------------------------- BOTON GUARDAR -----------------------------------------------------------------------
document.getElementById("btnGuardar").addEventListener("click", function(){
  var car = $("#selectCarrera").val();
  var anio = $("#materiasAnios").val();
  var name = $("#newmat").val().trim();

  if (!car || car === "0") {
    alert("Seleccione una carrera.");
    $("#selectCarrera").focus();
    return;
  }
  if (!anio || anio === "0") {
    alert("Seleccione un año.");
    $("#materiasAnios").focus();
    return;
  }
  if (name === "") {
    alert("Ingrese el nombre de la materia.");
    $("#newmat").focus();
    return;
  }

  if (!confirm("¿Está seguro de guardar esta materia?")) return;

  var xmlhttp = new XMLHttpRequest();
  xmlhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
      alert('Datos guardados correctamente.');
      table.replaceData();
      $("#selectCarrera").val('0');
      $("#llenarAnios").html('<select class="form-select" id="materiasAnios" disabled><option value="0" selected>Seleccione carrera primero</option></select>');
      document.getElementById("newmat").value = "";
    }
  };
  xmlhttp.open("GET", "../xmlhttp/guardar_nueva_materia.php?car=" + car + "&anio=" + anio + "&name=" + encodeURIComponent(name), true);
  xmlhttp.send();
});

//------------------------------------------------- BOTON LIMPIAR -----------------------------------------------------------------------
document.getElementById("btnLimpiarMateria").addEventListener("click", function(){
  $("#selectCarrera").val('0');
  $("#llenarAnios").html('<select class="form-select" id="materiasAnios" disabled><option value="0" selected>Seleccione carrera primero</option></select>');
  document.getElementById("newmat").value = "";
});