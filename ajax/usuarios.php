<?php
//Al usar este template en el data del javascript no trae todo el codigo html
//$template_override = 'ajax'; //ESTO HACE USAR OTRO TEMPLATE PARA ESTA HOJA

require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
//require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}


//Esto obtiene todos los usuarios que no son ni admin ni manager ni diego ni el user mio
//Se utiliza el CASE para mostrar el tipo de usuario en vez del id
$users = $db->query("SELECT users.id, users.email, users.username, CONCAT_WS(' ', fname, lname) AS nombre, user_permission_matches.permission_id AS permiso, 
CASE user_permission_matches.permission_id
  WHEN 1 THEN 'Alumno'
  WHEN 4 THEN 'Profesor'
  ELSE 'Otro'  -- Puedes manejar otros casos aquí si es necesario
END AS permission
FROM users, user_permission_matches
WHERE users.id != 1 AND users.id != 3 AND users.id != 4 AND users.id != 5 AND user_permission_matches.user_id = users.id
")->results();

echo json_encode($users, JSON_UNESCAPED_UNICODE);

?>