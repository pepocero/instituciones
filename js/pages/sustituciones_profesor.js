(function() {
  var tabla;
  var filtroTitularTimeout;
  var filtroSustitutoTimeout;

  function showFeedbackModal(ok, msg) {
    var modalEl = document.getElementById('modalFeedback');
    if (!modalEl) return;
    var iconEl = document.getElementById('modalFeedbackIcon');
    var titleEl = document.getElementById('modalFeedbackTitleText');
    var bodyEl = document.getElementById('modalFeedbackBody');
    if (iconEl) {
      iconEl.className = 'fas me-2';
      iconEl.style.fontSize = '1.5rem';
      if (ok) {
        iconEl.classList.add('fa-check-circle', 'text-success');
        titleEl.textContent = 'Éxito';
      } else {
        iconEl.classList.add('fa-exclamation-circle', 'text-danger');
        titleEl.textContent = 'Aviso';
      }
    }
    if (bodyEl) bodyEl.textContent = msg;
    var modal = typeof bootstrap !== 'undefined' && bootstrap.Modal ? bootstrap.Modal.getOrCreateInstance(modalEl) : null;
    if (modal) modal.show(); else alert(msg);
  }

  function ddmmaaaaToIso(val) {
    if (!val || !val.trim()) return '';
    val = val.trim().replace(/\s/g, '');
    var m = val.match(/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/) || val.match(/^(\d{4})[\/\-](\d{1,2})[\/\-](\d{1,2})$/);
    if (m) {
      var d, mes, anio;
      if (val.match(/^\d{4}/)) { anio = m[1]; mes = m[2].padStart(2, '0'); d = m[3].padStart(2, '0'); }
      else { d = m[1].padStart(2, '0'); mes = m[2].padStart(2, '0'); anio = m[3]; }
      if (mes >= 1 && mes <= 12 && d >= 1 && d <= 31) return anio + '-' + mes + '-' + d;
    }
    return val;
  }
  function isoToDdmmaaaa(val) {
    if (!val || !val.trim()) return '';
    var m = String(val).trim().match(/^(\d{4})-(\d{2})-(\d{2})/);
    return m ? m[3] + '/' + m[2] + '/' + m[1] : val;
  }
  function sinAcentos(str) {
    if (str == null || str === '') return '';
    return String(str).normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
  }
  function filtroSinAcentos(headerValue, rowValue) {
    if (!headerValue || !String(headerValue).trim()) return true;
    var buscar = sinAcentos(headerValue).trim();
    var celda = sinAcentos(rowValue);
    return celda.indexOf(buscar) !== -1;
  }

  function cargarProfesores(filtro, selectId, noRestore) {
    var url = '../xmlhttp/xmlhttp_profesores_filtro.php?q=' + encodeURIComponent(filtro || '');
    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function() {
      if (xhr.readyState === 4 && xhr.status === 200) {
        var profesores = [];
        try { profesores = JSON.parse(xhr.responseText); } catch (e) { return; }
        var sel = document.getElementById(selectId);
        var valorActual = noRestore ? null : sel.value;
        sel.innerHTML = '<option value="0" selected>Seleccionar</option>';
        profesores.forEach(function(p) {
          var opt = document.createElement('option');
          opt.value = p.id;
          opt.textContent = (p.dni ? p.dni + ' - ' : '') + p.nameProfesor;
          sel.appendChild(opt);
        });
        if (valorActual && profesores.some(function(p) { return String(p.id) === String(valorActual); })) {
          sel.value = valorActual;
        }
      }
    };
    xhr.open('GET', url, true);
    xhr.send();
  }

  function cargarAnios() {
    var carrera = document.getElementById('sustCarrera').value;
    var sel = document.getElementById('sustAnio');
    sel.innerHTML = '<option value="0">—</option>';
    sel.disabled = true;
    document.getElementById('sustMateria').innerHTML = '<option value="0">—</option>';
    document.getElementById('sustMateria').disabled = true;
    if (!carrera || carrera === '0') return;

    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function() {
      if (xhr.readyState === 4 && xhr.status === 200) {
        var i = xhr.responseText.indexOf('<aca>');
        var html = i >= 0 ? xhr.responseText.substring(i) : xhr.responseText;
        html = html.replace(/onchange="[^"]*"/gi, '');
        var temp = document.createElement('div');
        temp.innerHTML = html;
        var selAnio = temp.querySelector('#materiasAnios');
        if (selAnio) {
          sel.innerHTML = selAnio.innerHTML;
          sel.id = 'sustAnio';
          sel.name = 'sustAnio';
          sel.disabled = false;
          sel.onchange = cargarMaterias;
        }
      }
    };
    xhr.open('GET', '../xmlhttp/xmlhttp_anio.php?q=' + encodeURIComponent(carrera), true);
    xhr.send();
  }

  function cargarMaterias() {
    var carrera = document.getElementById('sustCarrera').value;
    var anio = document.getElementById('sustAnio').value;
    var sel = document.getElementById('sustMateria');
    sel.innerHTML = '<option value="0">—</option>';
    sel.disabled = true;
    if (!carrera || carrera === '0' || !anio || anio === '0' || anio === 'Año') return;

    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function() {
      if (xhr.readyState === 4 && xhr.status === 200) {
        var materias = [];
        var substr = xhr.responseText;
        var idx = substr.indexOf('<aca>');
        if (idx >= 0) substr = substr.substring(idx);
        var temp = document.createElement('div');
        temp.innerHTML = substr;
        var responseEl = temp.querySelector('#response');
        if (responseEl) {
          var jsonStr = responseEl.innerText || responseEl.textContent || '';
          try { materias = jsonStr ? JSON.parse(jsonStr) : []; } catch (e) {}
        }
        materias.forEach(function(m) {
          var opt = document.createElement('option');
          opt.value = m.id;
          opt.textContent = m.materia;
          sel.appendChild(opt);
        });
        sel.disabled = false;
      }
    };
    xhr.open('GET', '../xmlhttp/xmlhttp_inscripcion_materia.php?anio=' + encodeURIComponent(anio) + '&carrera=' + encodeURIComponent(carrera), true);
    xhr.send();
  }

  document.getElementById('sustCarrera').addEventListener('change', cargarAnios);

  document.getElementById('filtroTitular').addEventListener('input', function() {
    var f = this.value.trim();
    clearTimeout(filtroTitularTimeout);
    filtroTitularTimeout = setTimeout(function() { cargarProfesores(f, 'sustTitular'); }, 250);
  });
  document.getElementById('filtroSustituto').addEventListener('input', function() {
    var f = this.value.trim();
    clearTimeout(filtroSustitutoTimeout);
    filtroSustitutoTimeout = setTimeout(function() { cargarProfesores(f, 'sustSustituto'); }, 250);
  });
  cargarProfesores('', 'sustTitular');
  cargarProfesores('', 'sustSustituto');

  var fpDesde, fpHasta;
  if (typeof flatpickr !== 'undefined') {
    var fpOpts = { allowInput: true, dateFormat: 'd/m/Y' };
    if (flatpickr.l10ns && flatpickr.l10ns.es) fpOpts.locale = 'es';
    fpDesde = flatpickr('#sustFechaDesde', fpOpts);
    fpHasta = flatpickr('#sustFechaHasta', fpOpts);
    var btnCalDesde = document.getElementById('btnCalDesde');
    var btnCalHasta = document.getElementById('btnCalHasta');
    if (btnCalDesde) btnCalDesde.addEventListener('click', function() { fpDesde.open(); });
    if (btnCalHasta) btnCalHasta.addEventListener('click', function() { fpHasta.open(); });
  }

  document.getElementById('btnLimpiarSust').addEventListener('click', function() {
    document.getElementById('sustCarrera').value = '0';
    document.getElementById('sustAnio').innerHTML = '<option value="0" selected>—</option>';
    document.getElementById('sustAnio').disabled = true;
    document.getElementById('sustMateria').innerHTML = '<option value="0" selected>—</option>';
    document.getElementById('sustMateria').disabled = true;
    document.getElementById('sustDivision').value = '';
    document.getElementById('sustAnoLectivo').value = '';
    document.getElementById('filtroTitular').value = '';
    document.getElementById('filtroSustituto').value = '';
    document.getElementById('sustTitular').innerHTML = '<option value="0" selected>Seleccionar</option>';
    document.getElementById('sustSustituto').innerHTML = '<option value="0" selected>Seleccionar</option>';
    cargarProfesores('', 'sustTitular', true);
    cargarProfesores('', 'sustSustituto', true);
    document.getElementById('sustObservaciones').value = '';
    if (fpDesde) fpDesde.clear();
    if (fpHasta) fpHasta.clear();
  });

  document.getElementById('btnGuardarSust').addEventListener('click', function() {
    var materia = document.getElementById('sustMateria').value;
    var carrera = document.getElementById('sustCarrera').value;
    var profesor_titular = document.getElementById('sustTitular').value;
    var profesor_sustituto = document.getElementById('sustSustituto').value;
    var fecha_desde = ddmmaaaaToIso(document.getElementById('sustFechaDesde').value);
    var fecha_hasta = ddmmaaaaToIso(document.getElementById('sustFechaHasta').value);
    var division = document.getElementById('sustDivision').value;
    var ano_lectivo = document.getElementById('sustAnoLectivo').value.trim();
    var observaciones = document.getElementById('sustObservaciones').value.trim();

    if (!materia || materia === '0' || !carrera || carrera === '0' || !profesor_titular || profesor_titular === '0' || !profesor_sustituto || profesor_sustituto === '0' || !fecha_desde) {
      showFeedbackModal(false, 'Complete: Carrera, Año, Materia, Profesor titular, Profesor sustituto y Fecha desde.');
      return;
    }
    if (!/^\d{4}-\d{2}-\d{2}$/.test(fecha_desde)) {
      showFeedbackModal(false, 'Fecha desde inválida. Use formato dd/mm/aaaa.');
      return;
    }
    if (profesor_titular === profesor_sustituto) {
      showFeedbackModal(false, 'El titular y el sustituto no pueden ser la misma persona.');
      return;
    }

    var fd = new FormData();
    fd.append('control', 'guardar');
    fd.append('materia', materia);
    fd.append('carrera', carrera);
    fd.append('profesor_titular', profesor_titular);
    fd.append('profesor_sustituto', profesor_sustituto);
    fd.append('fecha_desde', fecha_desde);
    fd.append('fecha_hasta', fecha_hasta || '');
    fd.append('division', division || '');
    fd.append('ano_lectivo', ano_lectivo || '');
    fd.append('observaciones', observaciones || '');

    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function() {
      if (xhr.readyState === 4) {
        try {
          var r = JSON.parse(xhr.responseText);
          showFeedbackModal(r.ok, r.msg);
          if (r.ok) {
            fetch('../ajax/sustituciones_profesor.php?control=listar&_=' + Date.now())
              .then(function(res) { return res.json(); })
              .then(function(data) { tabla.setData(data); })
              .catch(function() { tabla.replaceData(); });
          }
        } catch (e) { showFeedbackModal(false, 'Error al guardar.'); }
      }
    };
    xhr.open('POST', '../ajax/sustituciones_profesor.php');
    xhr.send(fd);
  });

  tabla = new Tabulator("#tablaSustituciones", {
    ajaxURL: "../ajax/sustituciones_profesor.php",
    ajaxParams: { control: "listar" },
    ajaxConfig: "GET",
    layout: "fitColumns",
    pagination: "local",
    paginationSize: 15,
    headerFilterLiveFilter: true,
    columns: [
      { title: "Materia", field: "materia_nombre", headerFilter: "input", headerFilterPlaceholder: "Filtrar...", headerFilterFunc: filtroSinAcentos },
      { title: "Carrera", field: "carrera_nombre", headerFilter: "input", headerFilterPlaceholder: "Filtrar...", headerFilterFunc: filtroSinAcentos },
      { title: "Div.", field: "division", width: 55, headerFilter: "input", headerFilterPlaceholder: "...", headerFilterFunc: filtroSinAcentos },
      { title: "Año lect.", field: "ano_lectivo", width: 80, headerFilter: "input", headerFilterPlaceholder: "...", headerFilterFunc: filtroSinAcentos },
      { title: "Titular", field: "titular_nombre", headerFilter: "input", headerFilterPlaceholder: "Filtrar...", headerFilterFunc: filtroSinAcentos, contextMenu: [
        { label: "<span class='tabulator-menu-titulo'>Acciones</span>", disabled: true },
        { separator: true },
        { label: "<i class='fas fa-user'></i> Ver ficha del profesor titular", action: function(e, cell) {
          var id = cell.getRow().getData().profesor_titular;
          if (id) window.location.href = "ficha_profesor.php?id=" + id;
        }}
      ]},
      { title: "Sustituto", field: "sustituto_nombre", headerFilter: "input", headerFilterPlaceholder: "Filtrar...", headerFilterFunc: filtroSinAcentos, contextMenu: [
        { label: "<span class='tabulator-menu-titulo'>Acciones</span>", disabled: true },
        { separator: true },
        { label: "<i class='fas fa-user'></i> Ver ficha del profesor sustituto", action: function(e, cell) {
          var id = cell.getRow().getData().profesor_sustituto;
          if (id) window.location.href = "ficha_profesor.php?id=" + id;
        }}
      ]},
      { title: "Desde", field: "fecha_desde", width: 105, headerFilter: "input", headerFilterPlaceholder: "...", headerFilterFunc: filtroSinAcentos, formatter: function(c) {
        var v = c.getValue();
        return v ? isoToDdmmaaaa(v) : (v === null || v === undefined ? '' : v);
      }},
      { title: "Hasta", field: "fecha_hasta", width: 105, headerFilter: "input", headerFilterPlaceholder: "...", headerFilterFunc: filtroSinAcentos, formatter: function(c) {
        var v = c.getValue();
        return v ? isoToDdmmaaaa(v) : (v === null || v === undefined ? '' : v);
      }},
      { title: "Vigente", field: "vigente", width: 75, headerFilter: "list", headerFilterParams: { values: {"": "Todas", "1": "Sí", "0": "No"} }, formatter: function(c) { return c.getValue() ? 'Sí' : 'No'; } },
      { title: "Obs.", field: "observaciones", width: 120, headerFilter: "input", headerFilterPlaceholder: "Filtrar...", headerFilterFunc: filtroSinAcentos, contextMenu: [
        { label: "<span class='tabulator-menu-titulo'>Acciones</span>", disabled: true },
        { separator: true },
        { label: "<i class='fas fa-edit'></i> Editar observaciones", action: function(e, cell) {
          var row = cell.getRow().getData();
          if (!row) return;
          document.getElementById('editarObsId').value = row.id;
          document.getElementById('editarObsTexto').value = row.observaciones || '';
          var modalEl = document.getElementById('modalEditarObs');
          if (modalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
          }
        }}
      ]},
      { title: "", width: 100, formatter: function(cell) {
        var row = cell.getRow().getData();
        if (row.vigente == 1 && !row.fecha_hasta) {
          return "<button class='btn btn-sm btn-warning finalizar-sust' data-id='" + row.id + "'>Finalizar</button>";
        }
        return "";
      }, cellClick: function(e, cell) {
        var btn = e.target;
        if (btn.classList.contains('finalizar-sust')) {
          var id = btn.getAttribute('data-id');
          var hoy = new Date();
          var hoyDdmmaaaa = hoy.getDate().toString().padStart(2, '0') + '/' + (hoy.getMonth() + 1).toString().padStart(2, '0') + '/' + hoy.getFullYear();
          var f = prompt('Ingrese fecha de fin (dd/mm/aaaa):', hoyDdmmaaaa);
          if (f) {
            var fIso = ddmmaaaaToIso(f);
            if (!fIso) { alert('Fecha inválida. Use formato dd/mm/aaaa'); return; }
            var fd = new FormData();
            fd.append('control', 'finalizar');
            fd.append('id', id);
            fd.append('fecha_hasta', fIso);
            var xhr = new XMLHttpRequest();
            xhr.onreadystatechange = function() {
              if (xhr.readyState === 4) { try { var r = JSON.parse(xhr.responseText); alert(r.msg); if (r.ok) tabla.replaceData(); } catch(e){} }
            };
            xhr.open('POST', '../ajax/sustituciones_profesor.php?control=finalizar');
            xhr.send(fd);
          }
        }
      }}
    ]
  });

  document.getElementById('btnGuardarObs').addEventListener('click', function() {
    var id = document.getElementById('editarObsId').value;
    var texto = document.getElementById('editarObsTexto').value.trim();
    if (!id) return;
    var fd = new FormData();
    fd.append('control', 'editar_obs');
    fd.append('id', id);
    fd.append('observaciones', texto);
    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function() {
      if (xhr.readyState === 4) {
        try {
          var r = JSON.parse(xhr.responseText);
          showFeedbackModal(r.ok, r.msg);
          var modalEl = document.getElementById('modalEditarObs');
          var m = modalEl && bootstrap.Modal ? bootstrap.Modal.getInstance(modalEl) : null;
          if (m) m.hide();
          if (r.ok) {
            fetch('../ajax/sustituciones_profesor.php?control=listar&_=' + Date.now())
              .then(function(res) { return res.json(); })
              .then(function(data) { tabla.setData(data); })
              .catch(function() { tabla.replaceData(); });
          }
        } catch (e) { showFeedbackModal(false, 'Error al actualizar.'); }
      }
    };
    xhr.open('POST', '../ajax/sustituciones_profesor.php');
    xhr.send(fd);
  });
})();
