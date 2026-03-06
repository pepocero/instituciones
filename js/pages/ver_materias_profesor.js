(function() {
  var tableProf;
  var carreraActual = '';
  var anioActual = '';

  function cargarAnios(carrera) {
    var llenarAnios = document.getElementById('llenarAnios');
    var selectMateria = document.getElementById('selectMateria');
    var selectCiclo = document.getElementById('selectCicloLectivo');
    if (tableProf) tableProf.setData([]);

    selectMateria.innerHTML = '<option value="0" selected>—</option>';
    selectMateria.disabled = true;
    if (selectCiclo) {
      selectCiclo.innerHTML = '<option value="" selected>Todos</option>';
      selectCiclo.disabled = true;
    }

    if (!carrera || carrera === '0') {
      llenarAnios.innerHTML = '<select class="form-select" id="materiasAnios" disabled><option value="0" selected>—</option></select>';
      return;
    }

    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function() {
      if (xhr.readyState === 4 && xhr.status === 200) {
        var idx = xhr.responseText.indexOf('<aca>');
        var content = idx !== -1 ? xhr.responseText.substring(idx + 5) : '<select class="form-select" id="materiasAnios" disabled><option value="0" selected>—</option></select>';
        llenarAnios.innerHTML = content;
        var sel = document.getElementById('materiasAnios');
        if (sel) {
          sel.disabled = false;
          sel.onchange = function() {
            var carreraVal = document.getElementById('selectCarrera').value;
            cargarMaterias(carreraVal, this.value);
          };
        }
      }
    };
    xhr.open('GET', '../xmlhttp/xmlhttp_anio.php?q=' + encodeURIComponent(carrera), true);
    xhr.send();
  }

  function cargarMaterias(carrera, anio) {
    var selectMateria = document.getElementById('selectMateria');
    var selectCiclo = document.getElementById('selectCicloLectivo');
    if (tableProf) tableProf.setData([]);

    selectMateria.innerHTML = '<option value="0" selected>—</option>';
    selectMateria.disabled = true;
    if (selectCiclo) {
      selectCiclo.innerHTML = '<option value="" selected>Todos</option>';
      selectCiclo.disabled = true;
    }

    if (!carrera || carrera === '0' || !anio || anio === '0') return;

    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function() {
      if (xhr.readyState === 4 && xhr.status === 200) {
        var datos = [];
        try { datos = JSON.parse(xhr.responseText) || []; } catch (e) {}
        selectMateria.innerHTML = '<option value="0" selected>Seleccionar materia</option>';
        datos.forEach(function(m) {
          var opt = document.createElement('option');
          opt.value = m.id;
          opt.textContent = m.materia;
          selectMateria.appendChild(opt);
        });
        selectMateria.disabled = false;
      }
    };
    xhr.open('GET', '../ajax/lista_materias_carrera_anio.php?carrera=' + encodeURIComponent(carrera) + '&anio=' + encodeURIComponent(anio), true);
    xhr.send();
  }

  function cargarCiclosLectivos(idMateria) {
    var selectCiclo = document.getElementById('selectCicloLectivo');
    if (!selectCiclo || !idMateria || idMateria === '0') return;

    selectCiclo.innerHTML = '<option value="" selected>Todos</option>';
    selectCiclo.disabled = true;

    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function() {
      if (xhr.readyState === 4 && xhr.status === 200) {
        var datos = [];
        try { datos = JSON.parse(xhr.responseText) || []; } catch (e) {}
        datos.forEach(function(c) {
          var opt = document.createElement('option');
          opt.value = c.ano_lectivo;
          opt.textContent = c.ano_lectivo;
          selectCiclo.appendChild(opt);
        });
        selectCiclo.disabled = false;
        cargarProfesores(idMateria);
      }
    };
    xhr.open('GET', '../ajax/ciclos_lectivos_materia.php?materia=' + encodeURIComponent(idMateria), true);
    xhr.send();
  }

  function cargarProfesores(idMateria, anoLectivo) {
    if (tableProf) tableProf.setData([]);
    if (!idMateria || idMateria === '0') return;

    var url = '../ajax/ver_profesores_por_materia.php?id=' + encodeURIComponent(idMateria);
    if (anoLectivo) {
      url += '&ano_lectivo=' + encodeURIComponent(anoLectivo);
    }

    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function() {
      if (xhr.readyState === 4 && xhr.status === 200) {
        var text = xhr.responseText.trim();
        var datos = [];
        try {
          var first = text.indexOf('[');
          if (first !== -1) text = text.substring(first);
          datos = JSON.parse(text) || [];
        } catch (e) {}
        tableProf.setData(datos);
      }
    };
    xhr.open('GET', url, true);
    xhr.send();
  }

  document.getElementById('selectCarrera').addEventListener('change', function() {
    carreraActual = this.value;
    anioActual = '';
    cargarAnios(carreraActual);
  });

  document.getElementById('selectMateria').addEventListener('change', function() {
    var idMat = this.value;
    cargarCiclosLectivos(idMat);
  });

  document.getElementById('selectCicloLectivo').addEventListener('change', function() {
    var idMat = document.getElementById('selectMateria').value;
    var ciclo = this.value;
    cargarProfesores(idMat, ciclo);
  });

  tableProf = new Tabulator('#tablaProfesores', {
    data: [],
    placeholder: 'Seleccione una materia para ver los profesores asignados',
    layout: 'fitColumns',
    minHeight: 120,
    pagination: 'local',
    paginationSize: 10,
    rowFormatter: function(row) {
      var data = row.getData();
      var rol = (data.rol || '').toLowerCase();
      if (rol === 'titular') {
        row.getElement().classList.add('fila-titular');
      } else if (rol === 'sustituto') {
        row.getElement().classList.add('fila-sustituto');
      }
    },
    columns: [
      {
        title: 'Tipo',
        field: 'rol',
        width: 110,
        formatter: function(cell) {
          var r = cell.getValue();
          var isTitular = (r || '').toLowerCase() === 'titular';
          var cls = isTitular ? 'badge-titular' : 'badge-sustituto';
          var icon = isTitular ? 'fa-user-tie' : 'fa-user-clock';
          var label = isTitular ? 'Titular' : 'Suplente';
          return '<span class="badge ' + cls + '"><i class="fas ' + icon + ' me-1"></i>' + label + '</span>';
        }
      },
      {
        title: 'Profesor',
        field: 'profesor',
        minWidth: 180,
        headerFilter: 'input',
        headerFilterPlaceholder: 'Filtrar...',
        contextMenu: function(e, cell) {
          e.preventDefault();
          var idProf = cell.getRow().getData().id_profesor;
          if (idProf != null && idProf !== '' && !isNaN(Number(idProf))) {
            return [
              { label: "<i class='fas fa-user'></i> Ver legajo de Profesor", action: function() {
                window.open('ficha_profesor.php?id=' + idProf, '_blank');
              } }
            ];
          }
          return [{ label: "Sin profesor asociado", disabled: true }];
        }
      },
      {
        title: 'Reemplazó a',
        field: 'titular_reemplazado',
        minWidth: 160,
        headerFilter: 'input',
        formatter: function(cell) {
          var v = cell.getValue();
          return v ? '<span class="text-secondary">' + v + '</span>' : '<span class="text-muted">—</span>';
        },
        contextMenu: function(e, cell) {
          e.preventDefault();
          var idTitular = cell.getRow().getData().id_titular_reemplazado;
          if (idTitular != null && idTitular !== '' && !isNaN(Number(idTitular))) {
            return [
              { label: "<span class='tabulator-menu-titulo'>Acciones</span>", disabled: true },
              { separator: true },
              { label: "<i class='fas fa-user'></i> Ver legajo del titular", action: function() {
                window.open('ficha_profesor.php?id=' + idTitular, '_blank');
              } }
            ];
          }
          return [{ label: "Sin titular asociado", disabled: true }];
        }
      },
      {
        title: 'Período',
        field: 'periodo',
        width: 200,
        formatter: function(cell) {
          var v = cell.getValue();
          return v ? '<span class="text-nowrap">' + v + '</span>' : '—';
        }
      }
    ]
  });
})();
