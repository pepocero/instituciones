<?php
//No hay que ponerle los require porque sino en el data del javascript trae todo el codigo html. De esta forma se obtiene el echo del php solamente
//$template_override = 'ajax'; //ESTO HACE USAR OTRO TEMPLATE PARA ESTA HOJA

require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
//require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


  	$control = Input::get('control');
    $permiso = Input::get('permiso');

    

    if($control == 'deleteUser'){
      $id = Input::get('user');
      $db->deleteById("users", $id);
      //Esto imprime lo que aparece en data del javascript
	    echo "Usuario eliminado correctamente";
    }

    if($control == 'verUser'){
      $id = Input::get('user');

      if($permiso == 1){
          $users = $db->query("SELECT id FROM aa_alumnos WHERE aa_alumnos.dni = ?", [$id])->results();
          
          if (!$users) {
            echo "Este alumno tiene generado un usuario pero no está dado de alta como alumno. \nPuede darlo de alta en la sección de Alta de Alumnos con el DNI y el e-mail que se le asignó al usuario.";
          }else{
            echo $users[0]->id;
          }
          
      }elseif($permiso == 4){
          $users = $db->query("SELECT id FROM aa_profesores WHERE aa_profesores.dni = ?", [$id])->results();
          
          if (!$users) {
            echo "Este profesor tiene generado un usuario pero no está dado de alta como profesor. \nPuede darlo de alta en la sección de Alta de Profesores con el DNI y el e-mail que se le asignó al usuario.";
          }else{
            echo $users[0]->id;
          }
      
    }
      
  }


?>

