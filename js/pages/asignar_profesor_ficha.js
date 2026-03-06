/**
 * Asignar materias al profesor desde la ficha (sin selector de profesor).
 * Usa la misma lógica que asignar_profesor_materia.js pero el ID del profesor ya se conoce.
 */
$(document).ready(function() {
    $('#botonEnviarAsignar').hide();
    $('#tabuMatAsignar').hide();
    $('#llenarMateriasAsignar').hide();
});

var tablematAsignar = new Tabulator("#tabuMatAsignar", {
    selectableRows: true,
    layout: "fitDataFill",
    columns: [
        { formatter: "rowSelection", titleFormatter: "rowSelection", hozAlign: "center", headerSort: false, cellClick: function(e, cell) {
            cell.getRow().toggleSelect();
        }},
        { title: "Materia", field: "materia" },
    ],
});

tablematAsignar.on("rowSelected", function(row) {
    row.getElement().style.backgroundColor = "#A6A6DF";
});

tablematAsignar.on("rowDeselected", function(row) {
    row.getElement().style.backgroundColor = "#FFFFFF";
});

// 1º - CARRERA
$("#selectCarreraAsignar").change(function() {
    var selectCarrera = $(this).val();

    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
        if (this.readyState === 4 && this.status === 200) {
            var sample = this.responseText;
            var substr = sample.substring(sample.indexOf('<aca>'));
            substr = substr.replace(/\s*onchange\s*=\s*["'][^"']*["']/gi, '');
            document.getElementById("llenarAniosAsignar").innerHTML = substr;

            // Vincular el cambio de año (el select se inyecta dinámicamente)
            $('#llenarAniosAsignar').off('change', 'select').on('change', 'select', function() {
                var selectAnio = $('#llenarAniosAsignar select').val();
                if (!selectAnio || selectAnio === 'Año') return;

                var xmlhttp2 = new XMLHttpRequest();
                xmlhttp2.onreadystatechange = function() {
                    if (this.readyState === 4 && this.status === 200) {
                        var sample2 = this.responseText;
                        var substr2 = sample2.substring(sample2.indexOf('<aca>'));
                        document.getElementById("llenarMateriasAsignar").innerHTML = substr2;
                        // No mostrar llenarMateriasAsignar: solo se usa para extraer el JSON, evita mostrar el JSON al usuario
                        $('#llenarMateriasAsignar').hide();

                        var responseEl = document.getElementById("llenarMateriasAsignar").querySelector("#response");
                        if (responseEl) {
                            var datos = responseEl.innerText || responseEl.textContent;
                            try {
                                var arr = typeof datos === 'string' ? JSON.parse(datos) : datos;
                                tablematAsignar.setData(arr);
                            } catch (e) {
                                console.error('Error parsing materias:', e);
                            }
                        }
                        $('#tabuMatAsignar').show();
                        $('#rowFechaAsignarFicha').show();
                        $('#botonEnviarAsignar').show();
                    }
                };
                xmlhttp2.open("GET", "../xmlhttp/xmlhttp_inscripcion_materia.php?anio=" + selectAnio + "&carrera=" + selectCarrera, true);
                xmlhttp2.send();
            });
        }
    };
    xmlhttp.open("GET", "../xmlhttp/xmlhttp_anio.php?q=" + selectCarrera, true);
    xmlhttp.send();
});

// BOTON ASIGNAR
$("#botonEnviarAsignar").on("click", function() {
    var selectedData = JSON.stringify(tablematAsignar.getSelectedData());
    $("#sendMateriaAsignar").val(selectedData);

    if (selectedData === "[]") {
        alert("Selecciona al menos una materia!");
        return;
    }
    var fechaInput = document.getElementById("fechaAsignacionFicha");
    if (!fechaInput || !fechaInput.value || fechaInput.value.trim() === "") {
        alert("Indique la fecha de asignación (mes y año).");
        return;
    }
    document.getElementById("sendFechaAsignacionFicha").value = fechaInput.value;
    document.getElementById("enviarAsignar").submit();
});
