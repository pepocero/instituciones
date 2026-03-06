<?php
$template_override = 'nocss'; //ESTO HACE USAR OTRO TEMPLATE PARA ESTA HOJA

require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
//require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$carrera = Input::get('sendcarrera');
$anio = Input::get('sendanio');
$materia = Input::get('sendmateria');
$instId = getInstitucionIdForRead();

$query = $db->query("   SELECT aa_cuatrimestres.id AS cuatid, aa_cuatrimestres.docente, aa_cuatrimestres.alumno, aa_alumnos.nombre, aa_alumnos.apellido, aa_alumnos.dni,
                        aa_cuatrimestres.cuat1, aa_cuatrimestres.cuat2, aa_cuatrimestres.recup,
                        acre.id AS acreid, acre.final AS acrefinal
                        FROM aa_cuatrimestres
                        JOIN aa_alumnos ON aa_cuatrimestres.alumno = aa_alumnos.id
                        LEFT JOIN aa_acreditacion acre ON acre.alumno = aa_cuatrimestres.alumno AND acre.materia = aa_cuatrimestres.materia AND acre.institucion_id = aa_cuatrimestres.institucion_id
                        WHERE aa_cuatrimestres.ano_lectivo = ? AND aa_cuatrimestres.materia = ? AND aa_cuatrimestres.carrera = ?
                        AND aa_cuatrimestres.institucion_id = ? AND aa_alumnos.institucion_id = ?
                        ORDER BY aa_alumnos.apellido ASC, aa_alumnos.nombre ASC", [$anio, $materia, $carrera, $instId, $instId]
                        )->results();

$jsonquery = json_encode($query);
//echo $jsonquery;
$lenght_query = count($query);
//echo $lenght_query;

$carname = '';
$nombreCarrera = $db->query("SELECT carrera FROM aa_carreras WHERE id = ? AND institucion_id = ?", [$carrera, $instId])->results();
foreach ($nombreCarrera as $data) {
  $carname = $data->carrera;
}

$matname = '';
$nombreMateria = $db->query("SELECT materia FROM aa_materias WHERE id = ? AND institucion_id = ?", [$materia, $instId])->results();
foreach ($nombreMateria as $data2) {
  $matname = $data2->materia;
}

// Docente: 1) Sustitución del ciclo, 2) docente en cuatrimestre (si > 1), 3) titular de aa_profesor_materia
$docenteNombre = '';
$sust = $db->query("SELECT CONCAT(p.apellido, ', ', p.nombre) AS nom FROM aa_sustitucion_profesor sp JOIN aa_profesores p ON sp.profesor_sustituto = p.id WHERE sp.materia = ? AND sp.carrera = ? AND sp.ano_lectivo = ? AND sp.fecha_hasta IS NULL AND sp.institucion_id = ? AND p.institucion_id = ? LIMIT 1", [$materia, $carrera, $anio, $instId, $instId])->results();
if (!empty($sust)) {
  $docenteNombre = $sust[0]->nom ?? '';
} else {
  foreach ($query as $r) {
    $docId = isset($r->docente) ? (int)($r->docente) : 0;
    if ($docId > 1) {
      $prof = $db->query("SELECT CONCAT(apellido, ', ', nombre) AS nom FROM aa_profesores WHERE id = ? AND institucion_id = ?", [$docId, $instId])->results();
      if (!empty($prof)) { $docenteNombre = $prof[0]->nom ?? ''; break; }
    }
  }
}
if ($docenteNombre === '') {
  $pm = $db->query("SELECT CONCAT(p.apellido, ', ', p.nombre) AS nom FROM aa_profesor_materia pm JOIN aa_profesores p ON pm.profesor = p.id WHERE pm.materia = ? AND pm.institucion_id = ? AND p.institucion_id = ? ORDER BY (pm.fecha_asignacion IS NULL) ASC, pm.fecha_asignacion DESC LIMIT 1", [$materia, $instId, $instId])->results();
  if (!empty($pm)) $docenteNombre = $pm[0]->nom ?? '';
}

?>

<style>
    @media print {
      @page {size: portrait;}
      #printButton {
    display: none;
  }
  #back {
    display: none;
  }
}

#tabla2 td {
    border: 1px solid black;
    border-collapse: collapse;
}
#tabla2 .nota-input, #tabla2 .nota-input-empty, #tabla2 .letra-input {
    border: none;
    background: transparent;
    width: 100%;
    font-size: 10px;
    padding: 2px;
}
#tabla2 .nota-input:focus, #tabla2 .nota-input-empty:focus {
    outline: 1px solid #0d6efd;
    background: #fff;
}
#tabla2 .letra-input[readonly] {
    cursor: default;
}
@media print {
    #tabla2 .nota-input, #tabla2 .nota-input-empty, #tabla2 .letra-input {
        border: none;
        background: transparent;
    }
}

#tabla2 th {
    border: 1px solid black;
    border-collapse: collapse;
}

body {
    font-size: 10px;
    font-family: arial;
}

</style>

<center>
<table border=0 style="width: 100%;">
    
        <td style="width: 30%;"><img src="../images/logo_black.png" class="float-left" style="height: 150px;"></td>
        
        <td style="vertical-align: top;"><center>PLANILLA DE CALIFICACIONES CUATRIMESTRALES <br/> - CICLO LECTIVO <?php echo htmlspecialchars($anio); ?> - </center> <br/>
        Carrera: <b> <?php echo htmlspecialchars($carname); ?> </b> <br/><br/>
        Asignatura: <b> <?php echo htmlspecialchars($matname); ?> </b>  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Ciclo lectivo: <b> <?php echo htmlspecialchars($anio); ?> </b> <br/><br/> 
        Docente: <b><?php echo $docenteNombre ? htmlspecialchars(html_entity_decode($docenteNombre, ENT_QUOTES | ENT_HTML5, 'UTF-8')) : '.....................................................'; ?></b>
        </td>

        
</table>
</center>




<?php if (empty($query)) { ?>
<p style="color:#856404; background:#fff3cd; padding:10px; border:1px solid #ffc107;"><strong>No hay alumnos inscriptos</strong> en esta materia para el ciclo lectivo <?php echo htmlspecialchars($anio); ?>. Verifique Carrera, Materia y Ciclo lectivo.</p>
<?php } ?>
<center>
<table border=1 cellspacing=0 cellpadding=2 id="tabla2">
    <tr>
        <th rowspan="2" style="width: 50px">Nº<br/>Orden</th>
        <th rowspan="2" style="width: 100px">DNI</th>
        <th rowspan="2" style="width: 150px">Apellido/s</th>
        <th rowspan="2" style="width: 150px">Nombres</th>
        <th colspan="2" style="width: 150px">1er Cuatrimestre</th>
        <th colspan="2" style="width: 150px">2do Cuatrimestre</th>
        <th colspan="2" style="width: 150px">Recuperatorio</th>
        <th colspan="2" style="width: 150px">Acreditacion (sin final)</th>
        
    </tr>
    <tr>        
        <th>Nº</th>
        <th>Letra</th>
        <th>Nº</th>
        <th>Letra</th>
        <th>Nº</th>
        <th>Letra</th>
        <th>Nº</th>
        <th>Letra</th>
    </tr>

   
        <?php
        $a = 1;
        foreach($query as $record){
            $cuatid = (int)$record->cuatid;
            $dni = isset($record->dni) ? htmlspecialchars((string)$record->dni) : '';
            $apellido = isset($record->apellido) ? htmlspecialchars($record->apellido) : '';
            $nombre = isset($record->nombre) ? htmlspecialchars($record->nombre) : '';
            $v1 = ($record->cuat1 !== null && $record->cuat1 != 0 && $record->cuat1 != '0.00') ? htmlspecialchars($record->cuat1) : '';
            $v2 = ($record->cuat2 !== null && $record->cuat2 != 0 && $record->cuat2 != '0.00') ? htmlspecialchars($record->cuat2) : '';
            $vRecup = ($record->recup !== null && $record->recup != 0 && $record->recup != '0.00') ? htmlspecialchars($record->recup) : '';
            $acreid = isset($record->acreid) && $record->acreid ? (int)$record->acreid : 0;
            $vAcre = (isset($record->acrefinal) && $record->acrefinal !== null && $record->acrefinal != 0 && $record->acrefinal != '0.00') ? htmlspecialchars($record->acrefinal) : '';
            echo "<tr data-cuatid=\"".$cuatid."\">";
            echo "<td>".$a."</td>";
            echo "<td>".$dni."</td>";
            echo "<td>".$apellido."</td>";
            echo "<td>".$nombre."</td>";
            echo "<td><input type=\"text\" class=\"nota-input\" data-col=\"cuat1\" data-cuatid=\"".$cuatid."\" value=\"".$v1."\" size=\"4\" /></td>";
            echo "<td><input type=\"text\" class=\"letra-input\" readonly size=\"12\" data-pair=\"prev\" /></td>";
            echo "<td><input type=\"text\" class=\"nota-input\" data-col=\"cuat2\" data-cuatid=\"".$cuatid."\" value=\"".$v2."\" size=\"4\" /></td>";
            echo "<td><input type=\"text\" class=\"letra-input\" readonly size=\"12\" data-pair=\"prev\" /></td>";
            echo "<td><input type=\"text\" class=\"nota-input\" data-col=\"recup\" data-cuatid=\"".$cuatid."\" value=\"".$vRecup."\" size=\"4\" /></td>";
            echo "<td><input type=\"text\" class=\"letra-input\" readonly size=\"12\" data-pair=\"prev\" /></td>";
            echo "<td><input type=\"text\" class=\"nota-input\" data-col=\"acre_final\" data-cuatid=\"".$cuatid."\" data-acreid=\"".$acreid."\" value=\"".$vAcre."\" size=\"4\" /></td>";
            echo "<td><input type=\"text\" class=\"letra-input\" readonly size=\"12\" data-pair=\"prev\" /></td>";
            echo "</tr>";
            $a++;
        }
            
            $b = $lenght_query + 1;

            for ($i=$b; $i <= 25; $i++) {
                echo "<tr>";
                echo "<td>".$i."</td>";
                echo "<td></td><td></td><td></td>";
                echo "<td><input type=\"text\" class=\"nota-input-empty\" size=\"4\" /></td>";
                echo "<td><input type=\"text\" class=\"letra-input\" readonly size=\"12\" data-pair=\"prev\" /></td>";
                echo "<td><input type=\"text\" class=\"nota-input-empty\" size=\"4\" /></td>";
                echo "<td><input type=\"text\" class=\"letra-input\" readonly size=\"12\" data-pair=\"prev\" /></td>";
                echo "<td><input type=\"text\" class=\"nota-input-empty\" size=\"4\" /></td>";
                echo "<td><input type=\"text\" class=\"letra-input\" readonly size=\"12\" data-pair=\"prev\" /></td>";
                echo "<td><input type=\"text\" class=\"nota-input-empty\" size=\"4\" /></td>";
                echo "<td><input type=\"text\" class=\"letra-input\" readonly size=\"12\" data-pair=\"prev\" /></td>";
                echo "</tr>";
            }



        
        ?>
    
</table>

<br/>

<!-- Tabla de abajo -->
<table border=1 cellspacing=0 cellpadding=2 id="tabla3">
    <tr>
        <th colspan="2">Primer cuatrimestre</th>
        <th colspan="2">Segundo cuatrimestre</th>
        <th colspan="2">Recuperatorio</th>
    </tr>

    <tr>
        <td>Aprobados</td>
        <td style="width: 100px"></td>
        <td>Aprobados</td>
        <td style="width: 100px"></td>
        <td>Aprobados</td>
        <td style="width: 100px"></td>
    </tr>

    <tr>
        <td>Desaprobados</td>
        <td style="width: 100px"></td>
        <td>Desaprobados</td>
        <td style="width: 100px"></td>
        <td>Desaprobados</td>
        <td style="width: 100px"></td>
    </tr>

    <tr>
        <td>Ausentes</td>
        <td style="width: 100px"></td>
        <td>Ausentes</td>
        <td style="width: 100px"></td>
        <td>Ausentes</td>
        <td style="width: 100px"></td>
    </tr>

    <tr>
        <td colspan="2" style="font-size:10px;">Fecha: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Docente:&nbsp;&nbsp;&nbsp;&nbsp;</td>
        
        <td colspan="2" style="font-size:10px;">Fecha: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Docente:&nbsp;&nbsp;&nbsp;&nbsp;</td>
    
        <td colspan="2" style="font-size:10px;">Fecha: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Docente:&nbsp;&nbsp;&nbsp;&nbsp;</td>
    </tr>
    

</table>
<p>
    PROMOCIÓN DIRECTA: PASADA AL LIBRO &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; FOLIO: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; FECHA:....../....../20.......
</p>

<table style="float: right;" border=0 cellspacing=0 cellpadding=2>
    <tr>
        <td>FIRMA DEL DOCENTE</td>
        <td style="width: 6cm; border-right: 1px solid; border-left: 1px solid; border-top: 1px solid; border-bottom: 1px solid; height: 1cm;"></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
    </tr>
</table>

<br/><br/><br/><br/><br/><br/>

<button id="back" onclick="window.location.href='../php/listado_cuatrimestre.php'" style="background-color: yellow; padding:5px; width: 100px;">VOLVER</button>
    
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;   
    <input type="button" value="IMPRIMIR" id="printButton" onclick="javascript:window.print()" style="background-color: blue; color: white; padding:5px; width: 100px;"/>

    <br/><br/><br/><br/><br/><br/>
</center>

<script>
(function(){
  var numPalabras = {0:'Cero',1:'Uno',2:'Dos',3:'Tres',4:'Cuatro',5:'Cinco',6:'Seis',7:'Siete',8:'Ocho',9:'Nueve',10:'Diez'};
  function numeroALetra(val) {
    if (!val || val.trim() === '') return '';
    var v = String(val).trim().replace(',','.');
    var n = parseFloat(v);
    if (isNaN(n) || n < 0 || n > 10) return '';
    var ent = Math.floor(n);
    var dec = Math.round((n - ent) * 10);
    var s = numPalabras[ent] || '';
    if (dec > 0) s += ' coma ' + (numPalabras[dec] || '');
    return s;
  }
  function actualizarLetra(notaInp) {
    if (!notaInp) return;
    var td = notaInp.closest('td');
    var nextTd = td && td.nextElementSibling;
    var letraInp = nextTd && nextTd.querySelector('.letra-input');
    if (letraInp) {
      letraInp.value = numeroALetra(notaInp.value);
    }
  }
  document.querySelectorAll('#tabla2 .nota-input, #tabla2 .nota-input-empty').forEach(function(inp){
    actualizarLetra(inp);
    inp.addEventListener('input', function(){ actualizarLetra(this); });
    inp.addEventListener('blur', function(){
      actualizarLetra(this);
      var col = this.getAttribute('data-col');
      var cuatid = this.getAttribute('data-cuatid') || '0';
      var acreid = this.getAttribute('data-acreid') || '0';
      if (!col) return;
      if (col !== 'acre_final' && cuatid === '0') return;
      if (col === 'acre_final' && cuatid === '0') return;
      var val = this.value.trim();
      if (val === '' && ['cuat1','cuat2','recup','acre_final'].indexOf(col) >= 0) val = '0';
      var fd = new FormData();
      fd.append('col', col);
      fd.append('value', val);
      var url = (col === 'acre_final') ? '../crud/update_acreditacion.php' : '../crud/update_cuatrimestre.php';
      if (col === 'acre_final') {
        fd.append('cuatid', cuatid);
        fd.append('acreid', acreid);
      } else {
        fd.append('id', cuatid);
      }
      fetch(url, {
        method: 'POST',
        body: fd,
        credentials: 'same-origin'
      }).then(function(r){ return r.text(); }).then(function(){}).catch(function(){});
    });
  });
})();
</script>

