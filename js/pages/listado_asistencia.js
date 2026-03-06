var placeholderAnio = '<select class="form-select" id="materiasAnios" disabled><option value="0" selected>Seleccione carrera primero</option></select>';
var placeholderMateria = '<label for="materias" class="form-label">Materia</label><select class="form-select" id="materias" disabled><option value="0" selected>Seleccione año primero</option></select>';

// 1º - CARRERA
$("#selectCarrera").on("change", function() {
  var selectCarrera = $("#selectCarrera").val();
  document.getElementById("sendcarrera").value = selectCarrera;
  $("#llenarMaterias").html(placeholderMateria);
  $("#selectdivision").prop("disabled", true).val("0");
  $("#aniocursada").prop("disabled", true).val("0");
  $("#print-table").prop("disabled", true);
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
  var selectAnio = $("#materiasAnios").val();
  var selectCarrera = $("#selectCarrera").val();
  $("#selectdivision").prop("disabled", true).val("0");
  $("#aniocursada").prop("disabled", true).val("0");
  $("#print-table").prop("disabled", true);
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

// 3º - MATERIA (llamado por onchange del select inyectado por xmlhttp_materias)
function showMateria(str) {
  document.getElementById("sendmateria").value = str || "0";
  var valido = str && str !== "0" && str !== "Seleccione una materia";
  if (valido) {
    $("#selectdivision").prop("disabled", false);
    $("#selectdivision option:first").text("División");
  } else {
    $("#selectdivision").prop("disabled", true).val("0");
    $("#selectdivision option:first").text("Seleccione materia primero");
    $("#aniocursada").prop("disabled", true).val("0");
    $("#print-table").prop("disabled", true);
  }
}

// 4º - DIVISIÓN
function showDivision(str) {
  document.getElementById("sendivision").value = str || "0";
  if (str && str !== "0") {
    $("#aniocursada").prop("disabled", false);
    $("#aniocursada option:first").text("Año de cursada");
  } else {
    $("#aniocursada").prop("disabled", true).val("0");
    $("#print-table").prop("disabled", true);
  }
}
$("#selectdivision").on("change", function() { showDivision($(this).val()); });

// 5º - AÑO CURSADA
function aniocursada(str) {
  document.getElementById("sendfecha").value = str || "0";
  $("#print-table").prop("disabled", !(str && str !== "0"));
}
$("#aniocursada").on("change", function() { aniocursada($(this).val()); });






//print button
document.getElementById("print-table").addEventListener("click", function(){
    document.getElementById("form").submit();
});

//ESTO SE FIJA SI HACES CLIC EN EL BOTON VOLVER DEL NAVEGADOR ENTONCES RECARGA LA PAGINA
window.addEventListener( "pageshow", function ( event ) {
  var perfEntries = performance.getEntriesByType("navigation");

if (perfEntries[0].type === "back_forward") {
    location.reload(true);
}
});
