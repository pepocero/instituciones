<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$time = time();

$porsexo = $db->query("SELECT aa_alumnos.sexo, COUNT(aa_alumnos.id) as cantidad
                    FROM aa_alumnos
                    WHERE aa_alumnos.sexo IN ('M','F','O')
                    GROUP BY aa_alumnos.sexo")->results();

$jsonSexo = json_encode($porsexo);

$pormaterias = $db->query("SELECT aa_materias.materia, aa_carreras.carrera, COUNT(*) AS alumnos
                            FROM aa_cuatrimestres, aa_materias, aa_carreras
                            WHERE aa_cuatrimestres.materia = aa_materias.id AND aa_materias.carrera = aa_carreras.id
                            GROUP BY aa_cuatrimestres.materia
                            ORDER BY aa_materias.materia ASC, aa_carreras.carrera ASC")->results();

$jsonPorMaterias = json_encode($pormaterias);

$materiaSexo = $db->query("SELECT aa_materias.materia, aa_carreras.carrera, if(
    aa_alumnos.sexo= 'M', 
    'Masculino', 
    if(aa_alumnos.sexo = 'F', 'Femenino', 'Otro')
  ) as sexo, COUNT(aa_materias.materia) AS alumnos
  FROM aa_cuatrimestres, aa_materias, aa_carreras, aa_alumnos
  WHERE aa_cuatrimestres.materia = aa_materias.id AND aa_materias.carrera = aa_carreras.id AND aa_cuatrimestres.alumno = aa_alumnos.id
  GROUP BY aa_cuatrimestres.materia, aa_alumnos.sexo
  ORDER BY aa_materias.materia ASC, aa_carreras.carrera ASC")->results();

$jsonMateriaSexo = json_encode($materiaSexo);


$aprobadosxmateria = $db->query("SELECT aa_materias.id, aa_materias.materia, aa_carreras.carrera, COUNT(*) AS aprobados
FROM aa_materias, aa_carreras, aa_acreditacion, aa_alumnos
WHERE aa_acreditacion.materia = aa_materias.id AND aa_materias.carrera = aa_carreras.id AND aa_acreditacion.alumno = aa_alumnos.id AND aa_acreditacion.final > 3
GROUP BY aa_materias.materia, aa_carreras.carrera
ORDER BY aa_materias.materia ASC, aa_carreras.carrera ASC")->results();

$jsonAprobados = json_encode($aprobadosxmateria);



?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');
</style>


<div class="pricing-header px-3 py-3 pt-md-5 pb-md-4 mx-auto text-center">
    <p class="titulo2">ESTADISTICAS</p>
  </div>


<div class="container col d-flex justify-content-center">
  <span class="fw-bolder fs-1"> Cantidad de Alumnos por Sexo</span>
</div>
<div class="container col d-flex justify-content-center">  
    <div id="porsexo"></div>
</div>




<div style="height: 7rem;"></div> <!-- Espacio vertical -->

<div class="container col d-flex justify-content-center">
  <span class="fw-bolder fs-1"> Cantidad de Alumnos por Materia</span>
</div>
<div class="container altoTabla col d-flex justify-content-center">  
    <div id="pormateria"></div>
</div>

<div style="height: 7rem;"></div> <!-- Espacio vertical -->

<div class="container col d-flex justify-content-center">
  <span class="fw-bolder fs-1"> Cantidad de Alumnos por Materia y por Sexo</span>
</div>
<div class="container altoTabla col d-flex justify-content-center">  
    <div id="pormateriasexo"></div>
</div>


<div style="height: 7rem;"></div> <!-- Espacio vertical -->

<div class="container col d-flex justify-content-center">
  <span class="fw-bolder fs-1"> Cantidad de Alumnos Aprobados por Materia</span>
</div>
<div class="container altoTabla col d-flex justify-content-center">  
    <div id="aprobadosxmateria"></div>
</div>





<div style="height: 25rem;"></div> <!-- Espacio vertical -->

<link rel="stylesheet" href="<?=$us_url_root?>css/tabulator/celeste.css">
<!--FOOTER-->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>


<script type="text/javascript">


var json_sexo = <?php echo $jsonSexo; ?>;
var json_materias = <?php echo $jsonPorMaterias; ?>;
var porMateriasSexo = <?php echo $jsonMateriaSexo; ?>;
var aprobadosxmateria = <?php echo $jsonAprobados; ?>;


</script>

<script src="../js/pages/estadisticas.js?time=<?php echo $time;?>"></script>