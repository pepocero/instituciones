(function() {
  var filtroTimeout;
  var tablemat;

  // Mostrar SweetAlert para mensajes de asignación (éxito, duplicados o errores)
  (function mostrarMensajesAsignacion() {
    function mostrarSwal(opts) {
      if (typeof Swal !== 'undefined') {
        Swal.fire(opts);
      } else {
        alert(opts.title + (opts.text || '') + (opts.html ? ': ' + opts.html.replace(/<[^>]*>/g, ' ').substring(0, 100) : ''));
      }
    }

    // Error de inserción
    var err = window.MSG_ASIGNAR_ERROR;
    if (err && typeof err === 'string' && err.length > 0) {
      mostrarSwal({ icon: 'error', title: 'Error al asignar', text: err, confirmButtonText: 'Entendido' });
      window.MSG_ASIGNAR_ERROR = '';
      return;
    }

    // Éxito
    var ok = window.MSG_ASIGNAR_OK;
    if (ok && ok > 0) {
      mostrarSwal({ icon: 'success', title: 'Asignación correcta', text: 'Se asignaron ' + ok + ' materia(s) al profesor.', confirmButtonText: 'Entendido' });
      window.MSG_ASIGNAR_OK = 0;
      return;
    }

    // Materias duplicadas
    var data = window.MSG_ASIGNAR_DUPLICADOS;
    if (!data || !data.duplicados || !data.duplicados.length) return;

    function esc(s) {
      if (typeof s !== 'string') return '';
      return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }
    var lineas = data.duplicados.map(function(d) {
      return esc(d.nombre) + ' (ya asignada en ' + esc(d.fecha) + ')';
    });
    var html = '<p>El profesor ya tiene asignada la siguiente(s) materia(s) en ese período:</p><ul class="text-start">' +
      lineas.map(function(l) { return '<li>' + l + '</li>'; }).join('') + '</ul>';
    if (data.insertados > 0) {
      html += '<p class="mb-0 mt-2"><strong>Se asignaron correctamente ' + data.insertados + ' materia(s) adicional(es).</strong></p>';
    }

    var titulo = data.insertados > 0 ? 'Asignación parcial' : 'No se asignó ninguna materia';
    var icono = data.insertados > 0 ? 'warning' : 'error';

    mostrarSwal({ icon: icono, title: titulo, html: html, confirmButtonText: 'Entendido' });
    window.MSG_ASIGNAR_DUPLICADOS = null;
  })();

  // Cargar profesores en el select (filtro opcional, omitirRestaurarUrl=true para no restaurar desde URL)
  function cargarProfesores(filtro, omitirRestaurarUrl) {
    var url = '../xmlhttp/xmlhttp_profesores_filtro.php?q=' + encodeURIComponent(filtro || '');
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState === 4 && this.status === 200) {
        var profesores = [];
        try {
          profesores = JSON.parse(this.responseText);
        } catch (e) { return; }

        var select = document.getElementById('selectProfesor');
        select.innerHTML = '<option value="0" selected>Seleccionar un profesor</option>';

        profesores.forEach(function(p) {
          var opt = document.createElement('option');
          opt.value = p.id;
          opt.textContent = (p.dni ? p.dni + ' - ' : '') + p.nameProfesor;
          select.appendChild(opt);
        });

        if (!omitirRestaurarUrl) {
          var idUrl = document.getElementById('idProfesorUrl').value;
          if (idUrl && idUrl !== '0') {
            var existe = profesores.some(function(p) { return String(p.id) === String(idUrl); });
            if (existe) {
              select.value = idUrl;
              document.getElementById('sendProfesor').value = idUrl;
            }
          }
        } else {
          document.getElementById('sendProfesor').value = '';
        }

        actualizarEstadoBoton();
      }
    };
    xmlhttp.open('GET', url, true);
    xmlhttp.send();
  }

  // Filtro por apellido o DNI
  document.getElementById('filtroProfesor').addEventListener('input', function() {
    var filtro = this.value.trim();
    clearTimeout(filtroTimeout);
    filtroTimeout = setTimeout(function() {
      cargarProfesores(filtro);
    }, 250);
  });

  // Cargar profesores al inicio
  cargarProfesores('');

  // Cambio de profesor
  document.getElementById('selectProfesor').addEventListener('change', function() {
    var val = this.value;
    document.getElementById('sendProfesor').value = val;
    actualizarEstadoBoton();
  });

  var carreraActual = '';

  document.getElementById('selectCarrera').addEventListener('change', function() {
    carreraActual = this.value;
    var llenarAnios = document.getElementById('llenarAnios');
    var selAnio = document.getElementById('materiasAnios');
    if (selAnio) selAnio.value = '0';
    if (tablemat) tablemat.setData([]);

    if (carreraActual === '0' || carreraActual === '') {
      llenarAnios.innerHTML = '<label for="materiasAnios" class="form-label">Año</label><select class="form-select" id="materiasAnios" name="materiasAnios" disabled><option value="0" selected>—</option></select>';
      return;
    }

    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState === 4 && this.status === 200) {
        var sample = this.responseText;
        var substr = sample.substring(sample.indexOf('<aca>'));
        substr = substr.replace(/\s*onchange\s*=\s*["'][^"']*["']/gi, '');
        llenarAnios.innerHTML = substr;
      }
    };
    xmlhttp.open('GET', '../xmlhttp/xmlhttp_anio.php?q=' + encodeURIComponent(carreraActual), true);
    xmlhttp.send();
  });

  document.getElementById('llenarAnios').addEventListener('change', function(ev) {
    if (ev.target && ev.target.id === 'materiasAnios') {
      var anio = ev.target.value;
      if (anio && anio !== '0' && anio !== 'Año' && carreraActual) {
        cargarMaterias(anio, carreraActual);
      } else if (tablemat) {
        tablemat.setData([]);
      }
    }
  });

  function cargarMaterias(anio, carrera) {
    if (!anio || anio === '0' || anio === 'Año' || !carrera || carrera === '0') {
      if (tablemat) tablemat.setData([]);
      return;
    }

    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState === 4 && this.status === 200) {
        var sample = this.responseText;
        var substr = sample.substring(sample.indexOf('<aca>'));
        var llenarMaterias = document.getElementById('llenarMaterias');
        llenarMaterias.innerHTML = substr;

        var responseEl = document.getElementById('response');
        var datos = [];
        if (responseEl) {
          var jsonStr = responseEl.innerText || responseEl.textContent || '';
          try {
            datos = jsonStr ? JSON.parse(jsonStr) : [];
          } catch (e) {}
        }

        if (tablemat) tablemat.setData(datos);
        actualizarEstadoBoton();
      }
    };
    xmlhttp.open('GET', '../xmlhttp/xmlhttp_inscripcion_materia.php?anio=' + encodeURIComponent(anio) + '&carrera=' + encodeURIComponent(carrera), true);
    xmlhttp.send();
  }

  // Tabla de materias (siempre visible)
  tablemat = new Tabulator("#tabuMat", {
    selectableRows: true,
    layout: "fitDataFill",
    minHeight: 120,
    columns: [
      { formatter: "rowSelection", titleFormatter: "rowSelection", hozAlign: "center", headerSort: false, cellClick: function(e, cell) { cell.getRow().toggleSelect(); } },
      { title: "Materia", field: "materia" }
    ]
  });

  tablemat.on("rowSelected", function(row) {
    row.getElement().style.backgroundColor = "#A6A6DF";
    actualizarEstadoBoton();
  });

  tablemat.on("rowDeselected", function(row) {
    row.getElement().style.backgroundColor = "#FFFFFF";
    actualizarEstadoBoton();
  });

  function actualizarEstadoBoton() {
    var sendProfesor = document.getElementById('sendProfesor').value;
    var tieneMaterias = tablemat && tablemat.getSelectedData().length > 0;
    var fechaAsign = document.getElementById('fechaAsignacion');
    var tieneFecha = fechaAsign && fechaAsign.value && fechaAsign.value.trim() !== '';
    document.getElementById('botonEnviar').disabled = !(sendProfesor && sendProfesor !== '0' && tieneMaterias && tieneFecha);

    var btnVisitar = document.getElementById('btnVisitarPerfil');
    if (btnVisitar) {
      if (sendProfesor && sendProfesor !== '0') {
        btnVisitar.href = 'ficha_profesor.php?id=' + encodeURIComponent(sendProfesor);
        btnVisitar.style.display = '';
      } else {
        btnVisitar.href = '#';
        btnVisitar.style.display = 'none';
      }
    }
  }

  document.getElementById('fechaAsignacion').addEventListener('change', actualizarEstadoBoton);
  document.getElementById('fechaAsignacion').addEventListener('input', actualizarEstadoBoton);

  document.getElementById('botonEnviar').addEventListener('click', function() {
    var selectedData = JSON.stringify(tablemat.getSelectedData());
    document.getElementById('sendMateria').value = selectedData;

    if (selectedData === '[]') {
      alert('Seleccione al menos una materia.');
      return;
    }
    var fechaInput = document.getElementById('fechaAsignacion');
    if (!fechaInput || !fechaInput.value || fechaInput.value.trim() === '') {
      alert('Indique la fecha de asignación (mes y año).');
      return;
    }
    document.getElementById('sendFechaAsignacion').value = fechaInput.value;
    document.getElementById('enviar').submit();
  });

  document.getElementById('btnLimpiarDatos').addEventListener('click', function() {
    document.getElementById('filtroProfesor').value = '';
    var selProf = document.getElementById('selectProfesor');
    if (selProf) selProf.value = '0';
    document.getElementById('selectCarrera').value = '0';
    carreraActual = '';
    var llenarAnios = document.getElementById('llenarAnios');
    llenarAnios.innerHTML = '<label for="materiasAnios" class="form-label">Año</label><select class="form-select" id="materiasAnios" name="materiasAnios" disabled><option value="0" selected>—</option></select>';
    if (tablemat) tablemat.setData([]);
    document.getElementById('sendProfesor').value = '';
    document.getElementById('sendMateria').value = '';
    var fa = document.getElementById('fechaAsignacion');
    if (fa) fa.value = '';
    cargarProfesores('', true);
  });
})();
