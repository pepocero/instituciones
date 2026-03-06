var placeholderAnio = '<select class="form-select" id="materiasAnios" disabled><option value="0" selected>Seleccione carrera primero</option></select>';
var placeholderMateria = '<label for="materias" class="form-label">Materia</label><select class="form-select" id="materias" disabled><option value="0" selected>Seleccione año primero</option></select>';

// 1º - CARRERA
function showCarrera() {
  var selectCarrera = $("#selectCarrera").val();
  document.getElementById("sendcarrera").value = selectCarrera;
  $("#llenarMaterias").html(placeholderMateria);
  $("#aniocursada").prop("disabled", true).val("0");
  $("#aniocursada option:first").text("Seleccione materia primero");
  $("#print-table").prop("disabled", true);
  $("#btnAgregarNotas").prop("disabled", true);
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
  $("#aniocursada").prop("disabled", true).val("0");
  $("#print-table").prop("disabled", true);
  $("#btnAgregarNotas").prop("disabled", true);
  if (selectAnio === "0" || !selectCarrera || selectCarrera === "0") {
    $("#llenarMaterias").html(placeholderMateria);
    return;
  }
  var xmlhttp = new XMLHttpRequest();
  xmlhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
      var sample = this.responseText;
      var idx = sample.indexOf('<aca>');
      var content = (idx !== -1) ? sample.substring(idx + 5) : placeholderMateria;
      $("#llenarMaterias").html(content);
      var sel = document.getElementById("materias");
      if (sel) sel.disabled = false;
    }
  };
  xmlhttp.open("GET", "../xmlhttp/xmlhttp_materias.php?anio=" + selectAnio + "&carrera=" + selectCarrera, true);
  xmlhttp.send();
});

// 3º - MATERIA (habilita Ciclo lectivo)
function showMateria(str) {
  document.getElementById("sendmateria").value = str || "0";
  var valido = str && str !== "0" && str !== "Seleccione una materia";
  if (valido) {
    $("#aniocursada").prop("disabled", false);
    $("#aniocursada option:first").text("Ciclo lectivo");
  } else {
    $("#aniocursada").prop("disabled", true).val("0");
    $("#aniocursada option:first").text("Seleccione materia primero");
    $("#print-table").prop("disabled", true);
    $("#btnAgregarNotas").prop("disabled", true);
  }
}

// 4º - CICLO LECTIVO (año cursada = ano_lectivo en aa_cuatrimestres)
function aniocursada(str) {
  document.getElementById("sendanio").value = str || "0";
  var valido = str && str !== "0";
  $("#print-table").prop("disabled", !valido);
  $("#btnAgregarNotas").prop("disabled", !valido);
}
         





//Boton Imprimir
document.getElementById("print-table").addEventListener("click", function(){
  var form = document.getElementById("form");
  form.submit();
});

// Resetear filtros
document.getElementById("btnResetFiltros").addEventListener("click", function(){
  $("#selectCarrera").val("0");
  $("#sendcarrera").val("0");
  $("#sendmateria").val("0");
  $("#sendanio").val("0");
  $("#llenarAnios").html(placeholderAnio);
  $("#llenarMaterias").html(placeholderMateria);
  $("#aniocursada").prop("disabled", true).val("0");
  $("#aniocursada option:first").text("Seleccione materia primero");
  $("#print-table").prop("disabled", true);
  $("#btnAgregarNotas").prop("disabled", true);
  $("#tablaAcreditacionContainer").hide();
  if (tableAcreditacionListado) { try { tableAcreditacionListado.setData([]); } catch(e) {} }
  showCarrera();
});

// Editor de fecha para la tabla Acreditación
var dateEditorListadoAcre = function(cell, onRendered, success, cancel) {
  var cellValue = cell.getValue();
  var input = document.createElement("input");
  input.setAttribute("type", "date");
  input.style.padding = "4px";
  input.style.width = "100%";
  input.style.boxSizing = "border-box";
  input.value = cellValue || '';
  onRendered(function() { input.focus(); input.style.height = "100%"; });
  function onChange() {
    if (input.value !== cellValue) success(input.value);
    else cancel();
  }
  input.addEventListener("blur", cancel);
  input.addEventListener("keydown", function(e) {
    if (e.key === 'Enter') onChange();
    if (e.key === 'Escape') cancel();
  });
  return input;
};

// Tabla Acreditación (Agregar Notas)
var tableAcreditacionListado = null;

function crearTablaAcreditacionListado(dataInicial) {
  var colDefs = [
    { title: "Alumno", field: "alumno", minWidth: 150 },
    { title: "Ciclo", field: "ano_lectivo", minWidth: 70 },
    { title: "Carrera", field: "carrera", minWidth: 120 },
    { title: "Materia", field: "materia", minWidth: 150 },
    { title: "Año", field: "anio", minWidth: 55 },
    { title: "Profesor", field: "profesor", minWidth: 150 },
    { title: "Fecha", field: "fecha", minWidth: 100, editor: dateEditorListadoAcre, formatter: "datetime", formatterParams: { inputFormat: "yyyy-MM-dd", outputFormat: "dd/MM/yyyy", invalidPlaceholder: "(no establecida)" }},
    { title: "Nota", field: "final", minWidth: 60, editor: "input" },
    { title: "Libro", field: "libro", minWidth: 70, editor: "input" },
    { title: "Folio", field: "folio", minWidth: 70, editor: "input" },
    { title: "Institución", field: "institucion", minWidth: 100, editor: "input" },
    { title: "Condición", field: "condicion", minWidth: 110 }
  ];
  var t = new Tabulator("#tabla_acreditacion_listado", {
    data: dataInicial || [],
    height: 340,
    layout: "fitDataFill",
    resizableColumns: true,
    pagination: "local",
    paginationSize: 15,
    paginationSizeSelector: [15, 30, 50, true],
    placeholder: "Sin datos",
    columns: colDefs
  });
  t.on("cellEdited", function(cell) {
    var col = cell.getColumn().getField();
    if (["fecha", "final", "libro", "folio", "institucion"].indexOf(col) === -1) return;
    var cellValue = cell.getValue();
    var id = cell.getData().id;
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState === 4 && this.status === 200) {
        cell.getElement().style.color = '#ffffff';
        cell.getElement().style.backgroundColor = '#EE1010';
      }
    };
    xmlhttp.open("GET", "../crud/update_acreditacion.php?id=" + id + "&col=" + encodeURIComponent(col) + "&value=" + encodeURIComponent(cellValue || ''), true);
    xmlhttp.send();
  });
  return t;
}

document.getElementById("btnAgregarNotas").addEventListener("click", function() {
  var carrera = $("#selectCarrera").val();
  var materia = $("#materias").val();
  var ciclo = $("#aniocursada").val();
  if (!carrera || carrera === "0" || !materia || materia === "0" || materia === "Seleccione una materia" || !ciclo || ciclo === "0") {
    if (typeof Swal !== 'undefined') Swal.fire({ icon: 'warning', title: 'Atención', text: 'Seleccione carrera, materia y ciclo lectivo.' });
    else alert('Seleccione carrera, materia y ciclo lectivo.');
    return;
  }
  document.getElementById("tablaAcreditacionContainer").style.display = "block";
  var url = "../ajax/listado_acreditacion.php?carrera=" + encodeURIComponent(carrera) + "&materia=" + encodeURIComponent(materia) + "&ciclo=" + encodeURIComponent(ciclo);
  fetch(url).then(function(r) { return r.json(); }).then(function(data) {
    var datos = data || [];
    if (tableAcreditacionListado) {
      tableAcreditacionListado.setData(datos);
    } else {
      tableAcreditacionListado = crearTablaAcreditacionListado(datos);
    }
  }).catch(function() {
    if (tableAcreditacionListado) {
      tableAcreditacionListado.setData([]);
    } else {
      tableAcreditacionListado = crearTablaAcreditacionListado([]);
    }
    if (typeof Swal !== 'undefined') Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudieron cargar los datos.' });
    else alert('No se pudieron cargar los datos.');
  });
});