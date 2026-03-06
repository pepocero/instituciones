/**
 * Importar alumnos desde Excel - Mapeo de columnas
 * Usa SheetJS (xlsx) para parsear el archivo en el navegador.
 */
(function() {
  'use strict';

  /* Solo apellido, nombre y dni son obligatorios. El resto puede quedar "No asignar" y se guardará null. */
  var FORM_FIELDS = [
    { name: 'apellido', label: 'Apellido', required: true },
    { name: 'nombre', label: 'Nombre', required: true },
    { name: 'dni', label: 'DNI', required: true },
    { name: 'sexo', label: 'Sexo', required: false },
    { name: 'fecha_nac', label: 'Fecha de nacimiento', required: false },
    { name: 'input_nac', label: 'Ciudad de nacimiento', required: false },
    { name: 'telefono', label: 'Teléfono', required: false },
    { name: 'telefono_contacto', label: 'Teléfono de contacto', required: false },
    { name: 'vinculo', label: 'Vínculo (contacto)', required: false },
    { name: 'email', label: 'E-mail', required: false },
    { name: 'direccion', label: 'Dirección', required: false },
    { name: 'input_resid', label: 'Ciudad de residencia', required: false },
    { name: 'cp', label: 'Código postal', required: false }
  ];

  var parsedData = null; // { headers: [], rows: [] }
  var container = null;
  var mappingRows = null;
  var fileInput = null;
  var btnImportar = null;
  var resultSpan = null;
  var overlayEl = null;
  var overlayMsg = null;
  var progressBar = null;
  var progressPct = null;

  var ajaxBase = (typeof window.AJAX_BASE !== 'undefined' && window.AJAX_BASE) ? window.AJAX_BASE : '../ajax/';

  function init() {
    container = document.getElementById('importMappingContainer');
    mappingRows = document.getElementById('importMappingRows');
    fileInput = document.getElementById('fileExcel');
    btnImportar = document.getElementById('btnImportarExcel');
    resultSpan = document.getElementById('importResult');
    overlayEl = document.getElementById('importExcelOverlay');
    overlayMsg = document.getElementById('importExcelOverlayMsg');
    progressBar = document.getElementById('importExcelProgress');
    progressPct = document.getElementById('importExcelProgressPct');

    if (!fileInput || !container || !mappingRows || !btnImportar || !resultSpan) return;

    fileInput.addEventListener('change', onFileSelect);
    btnImportar.addEventListener('click', onImportar);
    initInscripcionParams();
  }

  function initInscripcionParams() {
    var chk = document.getElementById('chkInscribirMaterias');
    var paramsEl = document.getElementById('importInscripcionParams');
    var selCarrera = document.getElementById('importCarrera');
    var selAnio = document.getElementById('importAnio');

    if (!chk || !paramsEl || !selCarrera || !selAnio) return;

    chk.addEventListener('change', function() {
      paramsEl.style.display = this.checked ? 'block' : 'none';
      if (!this.checked) {
        selAnio.disabled = true;
        selAnio.innerHTML = '<option value="0" selected>Seleccione carrera primero</option>';
        document.getElementById('importMateriasContainer').style.display = 'none';
      }
    });

    selCarrera.addEventListener('change', function() {
      var cid = this.value;
      selAnio.disabled = true;
      selAnio.innerHTML = '<option value="0" selected>Cargando...</option>';
      document.getElementById('importMateriasContainer').style.display = 'none';

      if (!cid || cid === '0') {
        selAnio.innerHTML = '<option value="0" selected>Seleccione carrera primero</option>';
        return;
      }
      loadAnios(cid, function(anios) {
        selAnio.innerHTML = '<option value="0" selected>Seleccione año</option>';
        anios.forEach(function(a) {
          var opt = document.createElement('option');
          opt.value = a.anio;
          opt.textContent = a.anio;
          selAnio.appendChild(opt);
        });
        selAnio.disabled = false;
      });
    });

    selAnio.addEventListener('change', function() {
      var aid = this.value;
      var cid = selCarrera.value;
      var mContainer = document.getElementById('importMateriasContainer');
      var mCheckboxes = document.getElementById('importMateriasCheckboxes');
      var chkTodas = document.getElementById('chkSeleccionarTodasMaterias');

      if (!aid || aid === '0' || !cid || cid === '0') {
        mContainer.style.display = 'none';
        if (chkTodas) chkTodas.checked = false;
        return;
      }
      loadMaterias(cid, aid, function(materias) {
        mCheckboxes.innerHTML = '';
        materias.forEach(function(m) {
          var wrap = document.createElement('label');
          wrap.className = 'form-check';
          wrap.innerHTML = '<input type="checkbox" class="form-check-input import-mat-check" value="' + escapeHtml(String(m.id)) + '"> ' + escapeHtml(m.materia || '');
          mCheckboxes.appendChild(wrap);
        });
        mContainer.style.display = materias.length ? 'block' : 'none';
        if (chkTodas) {
          chkTodas.checked = false;
          chkTodas.onclick = function() {
            var checks = mCheckboxes.querySelectorAll('.import-mat-check');
            checks.forEach(function(c) { c.checked = chkTodas.checked; });
          };
        }
      });
    });
  }

  function loadAnios(carreraId, callback) {
    var url = ajaxBase + 'anios_carrera.php?carreraId=' + encodeURIComponent(carreraId);
    fetch(url)
      .then(function(r) { return r.json(); })
      .then(function(data) {
        if (Array.isArray(data) && data.length > 0) {
          callback(data);
        } else {
          var aniosBase = [1, 2, 3, 4, 5, 6];
          callback(aniosBase.map(function(a) { return { anio: a }; }));
        }
      })
      .catch(function() {
        var aniosBase = [1, 2, 3, 4, 5, 6];
        callback(aniosBase.map(function(a) { return { anio: a }; }));
      });
  }

  function loadMaterias(carreraId, anio, callback) {
    var url = ajaxBase + 'lista_materias_carrera_anio.php?carrera=' + encodeURIComponent(carreraId) + '&anio=' + encodeURIComponent(anio);
    fetch(url)
      .then(function(r) { return r.json(); })
      .then(callback)
      .catch(function() { callback([]); });
  }

  function getInscripcionPayload() {
    var chk = document.getElementById('chkInscribirMaterias');
    if (!chk || !chk.checked) return null;

    var carrera = document.getElementById('importCarrera');
    var anio = document.getElementById('importAnio');
    var fecha = document.getElementById('importFechaInscripcion');
    var checks = document.querySelectorAll('.import-mat-check:checked');

    if (!carrera || carrera.value === '0' || !anio || anio.value === '0') return null;
    if (!checks || checks.length === 0) return null;

    var materias = [];
    for (var i = 0; i < checks.length; i++) {
      var v = parseInt(checks[i].value, 10);
      if (v > 0) materias.push(v);
    }
    if (materias.length === 0) return null;

    return {
      inscribirMaterias: true,
      fechaInscripcion: (fecha && fecha.value) ? fecha.value : new Date().toISOString().slice(0, 10),
      carrera: parseInt(carrera.value, 10),
      anio: anio.value,
      materias: materias
    };
  }

  function showOverlay(msg, pct) {
    if (overlayEl) overlayEl.style.display = 'block';
    if (overlayMsg) overlayMsg.textContent = msg;
    updateProgress(pct);
  }

  function updateProgress(pct) {
    if (progressBar) progressBar.style.width = (pct || 0) + '%';
    if (progressPct) progressPct.textContent = (pct || 0) + '%';
  }

  function hideOverlay() {
    if (overlayEl) overlayEl.style.display = 'none';
  }

  function resetImportForm() {
    parsedData = null;
    if (container) container.style.display = 'none';
    if (mappingRows) mappingRows.innerHTML = '';
    if (resultSpan) { resultSpan.textContent = ''; resultSpan.className = ''; }
    if (fileInput) fileInput.value = '';
    hideOverlay();

    var chkInsc = document.getElementById('chkInscribirMaterias');
    var paramsInsc = document.getElementById('importInscripcionParams');
    var selCarrera = document.getElementById('importCarrera');
    var selAnio = document.getElementById('importAnio');
    var mContainer = document.getElementById('importMateriasContainer');
    var mCheckboxes = document.getElementById('importMateriasCheckboxes');
    var chkTodas = document.getElementById('chkSeleccionarTodasMaterias');

    if (chkInsc) chkInsc.checked = false;
    if (paramsInsc) paramsInsc.style.display = 'none';
    if (selCarrera) selCarrera.value = '0';
    if (selAnio) { selAnio.disabled = true; selAnio.innerHTML = '<option value="0" selected>Seleccione carrera primero</option>'; }
    if (mContainer) mContainer.style.display = 'none';
    if (mCheckboxes) mCheckboxes.innerHTML = '';
    if (chkTodas) { chkTodas.checked = false; chkTodas.onclick = null; }
    var fechaInsc = document.getElementById('importFechaInscripcion');
    if (fechaInsc) fechaInsc.value = new Date().toISOString().slice(0, 10);
  }

  function onFileSelect(e) {
    var file = e.target.files[0];
    resultSpan.textContent = '';
    parsedData = null;
    container.style.display = 'none';
    mappingRows.innerHTML = '';
    hideOverlay();

    if (!file) return;

    var ext = (file.name || '').toLowerCase();
    if (ext.indexOf('.xlsx') === -1 && ext.indexOf('.xls') === -1) {
      resultSpan.textContent = 'Seleccione un archivo Excel (.xlsx o .xls).';
      resultSpan.className = 'text-danger';
      return;
    }

    showOverlay('Leyendo archivo...', 0);
    var reader = new FileReader();
    reader.onprogress = function(ev) {
      if (ev.lengthComputable && ev.total > 0) {
        var pct = Math.round((ev.loaded / ev.total) * 50);
        updateProgress(pct);
      }
    };
    reader.onload = function(ev) {
      try {
        showOverlay('Mapeando columnas...', 55);
        updateProgress(55);
        var wb = XLSX.read(ev.target.result, { type: 'array', cellDates: true });
        updateProgress(75);
        var firstSheet = wb.SheetNames[0];
        var ws = wb.Sheets[firstSheet];
        var data = XLSX.utils.sheet_to_json(ws, { header: 1, defval: '' });
        updateProgress(90);
        if (!data || data.length === 0) {
          hideOverlay();
          resultSpan.textContent = 'El archivo no tiene datos.';
          resultSpan.className = 'text-danger';
          return;
        }
        var headers = data[0].map(function(h) { return String(h || '').trim() || '(sin nombre)'; });
        var rows = [];
        for (var i = 1; i < data.length; i++) {
          var row = [];
          for (var j = 0; j < headers.length; j++) {
            var val = data[i][j];
            if (val == null) val = '';
            if (typeof val === 'object' && val.toISOString) val = val.toISOString().slice(0, 10);
            row.push(String(val).trim());
          }
          rows.push(row);
        }
        parsedData = { headers: headers, rows: rows };
        updateProgress(100);
        renderMapping();
        hideOverlay();
        container.style.display = 'block';
      } catch (err) {
        hideOverlay();
        resultSpan.textContent = 'Error al leer el archivo: ' + (err.message || 'desconocido');
        resultSpan.className = 'text-danger';
      }
    };
    reader.onerror = function() {
      hideOverlay();
      resultSpan.textContent = 'Error al leer el archivo.';
      resultSpan.className = 'text-danger';
    };
    reader.readAsArrayBuffer(file);
  }

  function renderMapping() {
    if (!parsedData) return;
    mappingRows.innerHTML = '';
    var headers = parsedData.headers;
    var optNone = '<option value="">-- No asignar --</option>';

    FORM_FIELDS.forEach(function(f) {
      var wrap = document.createElement('div');
      wrap.className = 'col-md-6 col-lg-4';
      wrap.innerHTML =
        '<label class="form-label small">' + escapeHtml(f.label) + (f.required ? ' <span class="text-danger">*</span>' : '') + '</label>' +
        '<select class="form-select form-select-sm map-select" data-field="' + escapeHtml(f.name) + '">' +
        optNone +
        headers.map(function(h, idx) {
          return '<option value="' + idx + '">' + escapeHtml(h || '(columna ' + (idx + 1) + ')') + '</option>';
        }).join('') +
        '</select>';
      mappingRows.appendChild(wrap);
    });
  }

  function getMapping() {
    var mapping = {};
    var selects = container.querySelectorAll('.map-select');
    for (var i = 0; i < selects.length; i++) {
      var s = selects[i];
      var field = s.getAttribute('data-field');
      var colIdx = s.value;
      mapping[field] = colIdx === '' ? -1 : parseInt(colIdx, 10);
    }
    return mapping;
  }

  var DEF_TEXTO = 'No asignado';
  var DEF_FECHA = '1970-01-01';

  function buildRowsForImport(mapping) {
    if (!parsedData || !parsedData.rows.length) return [];
    var rows = [];
    parsedData.rows.forEach(function(row) {
      var obj = {};
      var apellido = '', nombre = '', dni = '';
      FORM_FIELDS.forEach(function(f) {
        var colIdx = mapping[f.name];
        var val = (colIdx >= 0 && colIdx < row.length) ? String(row[colIdx] || '').trim() : '';
        if (f.name === 'apellido') apellido = val;
        if (f.name === 'nombre') nombre = val;
        if (f.name === 'dni') dni = val;
        /* Campos obligatorios: null si vacío para que la fila se omita. Opcionales sin mapear: valor por defecto */
        if (f.required) {
          obj[f.name] = (val === '') ? null : val;
        } else {
          if (val === '') {
            obj[f.name] = (f.name === 'fecha_nac') ? DEF_FECHA : DEF_TEXTO;
          } else {
            obj[f.name] = val;
          }
        }
      });
      if (!apellido || !nombre || !dni) return; /* Solo omitir si faltan datos mínimos */
      obj.regular = '1';
      rows.push(obj);
    });
    return rows;
  }

  function onImportar() {
    if (!parsedData || !parsedData.rows.length) {
      resultSpan.textContent = 'No hay datos para importar.';
      resultSpan.className = 'text-warning';
      return;
    }
    var mapping = getMapping();
    var apellidoCol = mapping.apellido;
    var nombreCol = mapping.nombre;
    var dniCol = mapping.dni;
    if (apellidoCol < 0 || nombreCol < 0 || dniCol < 0) {
      resultSpan.textContent = 'Debe asignar al menos Apellido, Nombre y DNI.';
      resultSpan.className = 'text-danger';
      return;
    }
    var rows = buildRowsForImport(mapping);
    if (rows.length === 0) {
      resultSpan.textContent = 'No hay filas válidas (verifique que Apellido, Nombre y DNI tienen datos).';
      resultSpan.className = 'text-warning';
      return;
    }

    var chkInscribir = document.getElementById('chkInscribirMaterias');
    var inscripcionPayload = (chkInscribir && chkInscribir.checked) ? getInscripcionPayload() : null;
    if (chkInscribir && chkInscribir.checked && !inscripcionPayload) {
      resultSpan.textContent = 'Debe seleccionar carrera, año y al menos una materia para la inscripción automática.';
      resultSpan.className = 'text-danger';
      return;
    }

    btnImportar.disabled = true;
    resultSpan.textContent = 'Importando...';
    resultSpan.className = 'text-muted';

    var ajaxUrl = (typeof window.IMPORT_ALUMNOS_AJAX_URL !== 'undefined' && window.IMPORT_ALUMNOS_AJAX_URL)
      ? window.IMPORT_ALUMNOS_AJAX_URL
      : new URL('../ajax/importar_alumnos_excel.php', window.location.href).href;
    var payload = { alumnos: rows };
    if (inscripcionPayload) {
      payload.inscribirMaterias = inscripcionPayload.inscribirMaterias;
      payload.fechaInscripcion = inscripcionPayload.fechaInscripcion;
      payload.carrera = inscripcionPayload.carrera;
      payload.anio = inscripcionPayload.anio;
      payload.materias = inscripcionPayload.materias;
    }

    fetch(ajaxUrl, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    })
      .then(function(res) {
        return res.text().then(function(text) {
          if (!res.ok) {
            throw new Error('HTTP ' + res.status + (text ? ': ' + text.slice(0, 100) : ''));
          }
          if (typeof text !== 'string' || text.trim().length === 0) {
            throw new Error('Respuesta vacía del servidor.');
          }
          if (text.trim().charAt(0) !== '{' && text.trim().charAt(0) !== '[') {
            throw new Error('La respuesta del servidor no es JSON. Compruebe que la ruta es correcta y que tiene permisos.');
          }
          try {
            return JSON.parse(text);
          } catch (parseErr) {
            throw new Error('Respuesta inválida del servidor: ' + (parseErr.message || 'no se pudo parsear JSON'));
          }
        });
      })
      .then(function(data) {
        btnImportar.disabled = false;
        if (data.ok) {
          var msg = 'Importados: ' + (data.importados || 0) + '. Duplicados omitidos: ' + (data.duplicados || 0) + '. Errores: ' + (data.errores || 0) + '.';
          if (data.inscripcionesRealizadas !== undefined) {
            msg += ' Inscripciones a materias: ' + data.inscripcionesRealizadas + '.';
          }
          var detalleHtml = '';
          if (data.detalleErrores && data.detalleErrores.length) {
            detalleHtml += '<div class="mt-2 text-start"><strong class="text-danger">Errores:</strong><ul class="mb-0 small">' + data.detalleErrores.map(escapeHtml).map(function(s){ return '<li>' + s + '</li>'; }).join('') + '</ul></div>';
          }
          if (data.detalleDuplicados && data.detalleDuplicados.length) {
            detalleHtml += '<div class="mt-2 text-start"><strong class="text-warning">Duplicados:</strong><ul class="mb-0 small">' + data.detalleDuplicados.map(escapeHtml).map(function(s){ return '<li>' + s + '</li>'; }).join('') + '</ul></div>';
          }
          var iconType = (data.errores > 0) ? 'error' : ((data.duplicados > 0) ? 'warning' : 'success');
          if (typeof Swal !== 'undefined') {
            Swal.fire({
              icon: iconType,
              title: 'Importación completada',
              html: '<p class="mb-0">' + escapeHtml(msg) + '</p>' + detalleHtml,
              confirmButtonText: 'Aceptar'
            }).then(function() {
              resetImportForm();
            });
          } else {
            resultSpan.innerHTML = msg + detalleHtml;
            resultSpan.className = (data.errores > 0 || data.duplicados > 0) ? 'text-warning' : 'text-success';
            resetImportForm();
          }
        } else {
          resultSpan.textContent = data.msg || 'Error al importar.';
          resultSpan.className = 'text-danger';
        }
      })
      .catch(function(err) {
        btnImportar.disabled = false;
        resultSpan.textContent = 'Error: ' + (err.message || 'Error de conexión.');
        resultSpan.className = 'text-danger';
      });
  }

  function escapeHtml(s) {
    if (!s) return '';
    var d = document.createElement('div');
    d.textContent = s;
    return d.innerHTML;
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
