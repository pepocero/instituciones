<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

header('Content-Type: text/html; charset=utf-8');

//$alumno = $db->query("SELECT * FROM aa_alumnos ORDER BY apellido ASC")->results();
$alumno = $db->query("SELECT aa_alumnos.nombre, aa_alumnos.apellido, aa_alumnos.dni, aa_materias.materia, aa_carreras.carrera, aa_materias.anio
					  FROM aa_alumnos, aa_cuatrimestres, aa_carreras, aa_materias 
					  WHERE aa_cuatrimestres.alumno = aa_alumnos.id AND aa_cuatrimestres.materia = aa_materias.id AND aa_cuatrimestres.carrera = aa_carreras.id 
                      ORDER BY aa_alumnos.apellido ASC
					  ")->results();

$jsonAlumnos = json_encode($alumno);
//echo $jsonAlumnos;



?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');
</style>


<div class="container col d-flex justify-content-center">
  <p style="font-family: 'Anton', sans-serif; font-size: 3vw; color: #2A628E;"> Ver todos los alumnos de todas las carreras y materias</p>
</div>


<div style="height: 7rem;"></div> <!-- Espacio vertical -->

<div id="tabulatorAlumnos"></div>
<br>



<div style="height: 15rem;"></div><!-- ESPACIO VERTICAL -->

















<!-- ---------------------------------------------------------------------------------------------------------------------------------- --><!-- ---------------------------------------------------------------------------------------------------------------------------------- -->
<!-- ---------------------------------------------------------------------------------------------------------------------------------- -->
<!--                                                        S C R I P T S                                                               -->
<!-- ---------------------------------------------------------------------------------------------------------------------------------- --> 



<!--FOOTER-->
<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>

<script type="text/javascript">


var tabledata = <?php echo $jsonAlumnos; ?>


//TABUALTO ALUMNOS
var table = new Tabulator("#tabulatorAlumnos", {
    data:tabledata,
    layout:"fitColumns",
    pagination:"local",
    paginationSize:10,
    paginationSizeSelector:[10, 20, 30, true],
    //autoColumns:true,

    columns:[
        {title:"Name", field:"nombre", sorter:"string", headerFilter:true, headerFilterPlaceholder:"Buscar por nombre...", formatter:"html"},
        {title:"Apellido", field:"apellido", headerFilter:true, headerFilterPlaceholder:"Buscar por apellido...", formatter:"html"},
        {title:"Dni", field:"dni", headerFilter:true, headerFilterPlaceholder:"Buscar por dni..."},
        {title:"Materia", field:"materia", sorter:"string", headerFilter:true, headerFilterPlaceholder:"Buscar por materia...", formatter:"html"},
        {title:"Año", field:"anio", width:"60"},
        {title:"Carrera", field:"carrera", headerFilter:true, headerFilterPlaceholder:"Buscar por carrera...", formatter:"html"},

    ],
});



</script>