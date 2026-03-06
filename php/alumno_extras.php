<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


if(isset($_POST)) {
    $id = htmlspecialchars(Input::get('id'));
    }

//echo $id."<br>";

echo "<a href='../php/ficha_legajo.php?id=$id' class='btn btn-warning'><<< Volver al legajo del alumno </a>";

$campos_extras = $db->query("SELECT * FROM aa_campos_extras")->results();

$getAlumnoData = $db->query("SELECT nombre, apellido FROM aa_alumnos WHERE id = ?",[$id])->results();
$Nombre = $getAlumnoData[0]->nombre.", ".$getAlumnoData[0]->apellido;

echo "<div style='height: 7vh;'></div>";
echo "<div class='container col d-flex justify-content-center'>";
echo "<p style='sans-serif; font-size: 1.4vw;'>".$Nombre.": Datos adicionales </p>";
echo "</div>";

foreach($campos_extras as $campo){   
    
    echo"<div class='container col-md-4 text-center'>";
    echo "<form action='../crud/add_extras.php' method='post'>";
    echo "<div class='input-group mb-3'>";
    
    
    echo "<input type='text' name='id_alumno' value='".$id."' hidden>";
    echo "<span class='input-group-text'>".$campo->campo."</span>";
    $contenido = $db->query("SELECT * FROM aa_extras_alumnos WHERE alumno = ? AND campo = ?", [$id, $campo->id])->results();
    if($contenido){
        echo "<input type='text' name='control' value='update' hidden>";
        echo "<input class='form-control' type='text' id='contenido' name='contenido' value='".$contenido[0]->contenido."'>";
        echo "<input type='text' name='idextras' value='".$contenido[0]->id."' hidden>";
    
    
    }else{
        echo "<input type='text' name='control' value='add' hidden>";
        echo "<input type='text' name='campo' value='".$campo->id."' hidden>";
        echo "<input class='form-control' type='text' id='contenido' name='contenido'>";
    }
    echo "<button type='submit' class='btn btn-primary'>Actualizar</button>";
    echo "<p style='width: 2vh;'> </p>";
    //echo "<button type='submit' name='boton' value='delete' class='btn btn-danger'>Borrar</button>";
    echo "</div>";
    echo "</form>";
    echo "</div>";
   
}


//echo json_encode($columnas);



        
?>


<div style="height: 10vh;"></div><!-- Espacio Vertical -->

