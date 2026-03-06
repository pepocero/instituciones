
let id = document.getElementById("id").value;

$(document).ready(function() {
    document.getElementById("botonFoba").disabled = true;
    // Fecha y ciclo por defecto: fecha actual = año actual
    var fechaDef = document.getElementById("fechaInscripcion").value;
    if (fechaDef) {
        $('#sendFecha').val(fechaDef);
        document.getElementById("selectCarrera").disabled = false;
    }
});

// FECHA: habilita Carrera ------------------------------------------------------------------------
$("#fechaInscripcion").on("change", function(e) {
    e.preventDefault();
    $('#sendFecha').val(this.value);
    document.getElementById("selectCarrera").disabled = false;
    document.getElementById("selectCarrera").value = "0";
    // Reset año
    var placeholder = '<select class="form-select" disabled><option value="0">Seleccione carrera primero</option></select>';
    $("#llenarAnios").html(placeholder);
    tablemat.setData([]);
    document.getElementById("botonInscribir").disabled = true;
});

// CARRERA: carga años y asocia onchange -----------------------------------------------------------------
$("#selectCarrera").change(function() {
    var selectCarrera = $("#selectCarrera").val();
    $("#sendCarrera").val(selectCarrera);

    if (selectCarrera === "0" || !selectCarrera) {
        $("#llenarAnios").html('<select class="form-select" disabled><option value="0">Seleccione carrera primero</option></select>');
        tablemat.setData([]);
        document.getElementById("botonInscribir").disabled = true;
        return;
    }

    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            var sample = this.responseText;
            var idx = sample.indexOf('<aca>');
            var content = (idx !== -1) ? sample.substring(idx + 5) : '';
            document.getElementById("llenarAnios").innerHTML = content;

            var selAnio = document.getElementById("materiasAnios");
            if (selAnio) {
                selAnio.onchange = function() { showAnio(); };
            }
            tablemat.setData([]);
            document.getElementById("botonInscribir").disabled = true;
        }
    };
    xmlhttp.open("GET", "../xmlhttp/xmlhttp_anio.php?q=" + selectCarrera, true);
    xmlhttp.send();
});

// AÑO: carga materias ------------------------------------------------------------------------------
function showAnio() {
    var selectAnio = $("#materiasAnios").val();
    var selectCarrera = $("#selectCarrera").val();
    $("#sendAlumno").val(id);

    if (!selectAnio || selectAnio === "0") {
        tablemat.setData([]);
        document.getElementById("botonInscribir").disabled = true;
        return;
    }

    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            var sample = this.responseText;
            var idx = sample.indexOf('<aca>');
            var substr = (idx !== -1) ? sample.substring(idx + 5) : '';
            document.getElementById("llenarMaterias").innerHTML = substr;

            var respEl = document.getElementById("response");
            var datos = [];
            if (respEl) {
                var jsonStr = respEl.textContent || respEl.innerText || respEl.innerHTML || '';
                try { datos = jsonStr ? JSON.parse(jsonStr) : []; } catch (e) {}
            }
            tablemat.setData(datos);
            document.getElementById("response").style.display = 'none';
            document.getElementById("botonInscribir").disabled = false;
        }
    };
    xmlhttp.open("GET", "../xmlhttp/xmlhttp_inscripcion_materia.php?anio=" + selectAnio + "&carrera=" + selectCarrera, true);
    xmlhttp.send();
}

// TABLA MATERIAS ---------------------------------------------------------------------------------
var tablemat = new Tabulator("#tabuMat", {
    data: [],
    layout: "fitDataStretch",
    minHeight: 200,
    placeholder: "Seleccione fecha, carrera y año para cargar materias",
    selectable: true,
    selectableRollingSelection: true,
    columns: [
        { formatter: "rowSelection", titleFormatter: "rowSelection", hozAlign: "center", headerSort: false, cellClick: function(e, cell) {
            cell.getRow().toggleSelect();
        }},
        { title: "Materia", field: "materia" },
    ],
});

tablemat.on("rowSelected", function(row) {
    row.getElement().style.backgroundColor = "#c4b5fd";
});
tablemat.on("rowDeselected", function(row) {
    row.getElement().style.backgroundColor = "#ffffff";
});
tablemat.on("rowClick", function(e, row) {
    document.getElementById("botonInscribir").disabled = false;
});

// BOTON INSCRIBIR
document.getElementById("botonInscribir").addEventListener("click", function() {
    var selectedData = JSON.stringify(tablemat.getSelectedData());
    document.getElementById("sendMateria").value = selectedData;

    if (selectedData === "[]") {
        if (typeof Swal !== 'undefined') {
            Swal.fire({ icon: 'warning', title: 'Atención', text: 'Seleccione al menos una materia.' });
        } else {
            alert("Seleccione al menos una materia!");
        }
    } else {
        document.getElementById("enviar").submit();
    }
});

// EDITOR observaciones preinscripción
var dataEditor = function(cell, onRendered, success, cancel, editorParams) {
    var editor = document.createElement("input");
    var idpre = cell.getRow().getData().id;
    editor.setAttribute("type", "text");
    editor.style.padding = "3px";
    editor.style.width = "100%";
    editor.style.boxSizing = "border-box";
    editor.value = cell.getValue();
    onRendered(function() {
        editor.focus();
    });
    function successFunc() {
        success(editor.value);
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {}
        };
        xmlhttp.open("GET", "../xmlhttp/preinscripcion_observaciones.php?data=" + encodeURIComponent(editor.value) + "&idpre=" + idpre, true);
        xmlhttp.send();
    }
    editor.addEventListener("change", successFunc);
    editor.addEventListener("blur", successFunc);
    return editor;
};

var printIcon = function(cell, formatterParams) {
    return "<i class='fa fa-check'></i>";
};

// TABLA PREINSCRIPCION ---------------------------------------------------------------------------
var tablepre = new Tabulator("#tabupre", {
    ajaxURL: "../ajax/inscripcion_materias.php?id=" + id,
    selectable: true,
    selectable: 1,
    selectableRollingSelection: true,
    layout: "fitColumns",
    pagination: "local",
    paginationSize: 10,
    paginationSizeSelector: [10, 20, 50],
    placeholder: "No hay solicitudes de preinscripción",
    columns: [
        { title: "Fecha de solicitud", field: "fecha", formatter: function(cell, formatterParams) {
            var celda = cell.getValue();
            var data = luxon.DateTime.fromFormat(celda, "yyyy-MM-dd").toFormat("dd/MM/yyyy");
            return data;
        }},
        { title: "Materia", field: "materia" },
        { title: "Carrera", field: "carrera" },
        { title: "Observaciones", field: "observaciones", editor: dataEditor, formatter: "html" },
        { title: "Validar Inscripción", formatter: printIcon, width: 150, hozAlign: "center", cellClick: function(e, cell) {
            var fecha = luxon.DateTime.now().toFormat('yyyy-MM-dd');
            var idmateria = cell.getRow().getData().idmateria;
            var idcarrera = cell.getRow().getData().idcarrera;
            var idpre = cell.getRow().getData().id;
            var mat = cell.getRow().getData().materia;

            var miObjeto = { id: idmateria, materia: mat };
            var arregloCadena = "[" + JSON.stringify(miObjeto) + "]";

            $("#sendFecha").val(fecha);
            $("#sendCarrera").val(idcarrera);
            $("#sendAlumno").val(id);
            $("#sendMateria").val(arregloCadena);
            $("#sendIdPre").val(idpre);

            Swal.fire({
                title: 'ATENCIÓN',
                html: 'Confirmar la inscripción del alumno a la materia: <br><b>' + mat + '</b><br>¿Estás seguro?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Aceptar',
                cancelButtonText: 'Cancelar',
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById("enviar").submit();
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    Swal.fire('Cancelado', 'Tu acción ha sido cancelada.', 'error');
                }
            });
        }},
    ],
});

// CHECKBOX FOBA
$('#checkbox').on('change', function() {
    if ($(this).is(':checked')) {
        $("#sendCond").val(8);
        document.getElementById("botonFoba").disabled = false;
    } else {
        $("#sendCond").val(0);
        document.getElementById("botonFoba").disabled = true;
    }
});

// BOTON FOBA
document.getElementById("botonFoba").addEventListener("click", function() {
    var dat = [
        {"id":"21","materia":"Actuación I"},{"id":"22","materia":"Trabajo Corporal I"},{"id":"23","materia":"Trabajo Vocal I"},
        {"id":"24","materia":"Maquillaje"},{"id":"25","materia":"Análisis de la Dramaturgia Escénica y Literaria I"},{"id":"26","materia":"Práctica Docente I"},
        {"id":"27","materia":"Historia Social General"},{"id":"28","materia":"Psicología de la Educación I"},{"id":"29","materia":"Fundamentos de la Educación"}
    ];
    var selectedData = JSON.stringify(dat);
    var today = new Date();
    var date = today.getFullYear() + '-' + String(today.getMonth() + 1).padStart(2, '0') + '-' + String(today.getDate()).padStart(2, '0');

    document.getElementById("sendMateria").value = selectedData;
    document.getElementById("sendAlumno").value = id;
    document.getElementById("sendCarrera").value = 7;
    document.getElementById("sendFecha").value = date;

    if (confirm("¿Está seguro de inscribir al alumno al Profesorado de Teatro? Esto ignora la comprobación de correlativas.")) {
        document.getElementById("enviar").submit();
    }
});
