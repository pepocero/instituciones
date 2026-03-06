<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if(isset($user) && $user->isLoggedIn()){
}

?>



<div id="page-wrapper" style="margin-top: 10%;">
	<div class="container d-flex justify-content-center">
		<div class="jumbotron bg-gradient-primary text-white col-md-6">
			<h1 align="center" style="font-size: 3vw;">BIENVENIDO</h1>
			<br>
			<p align="center">
				<?php
				//Si esta logueado y tiene permisos 2 y 3 (admin y manager) lo manda a inicio.php

				if($user->isLoggedIn() && hasPerm([2,3]) ){?>
					<a class="btn btn-warning col-md-4" href="php/inicio.php" role="button">INGRESAR</a>

				<?php 
				//Si esta logueado y tiene permiso 1 (user) lo manda a profile/index.php

				}elseif($user->isLoggedIn() && hasPerm([1])){?>
					<a class="btn btn-warning col-md-4" href="profile/index.php" role="button">INGRESAR</a>
					
					<!-- <a class="btn btn-info" href="users/join.php" role="button">Registrarse &raquo;</a> -->

				<?php
				//Si está logueado y tiene permiso 4, de profesor, lo manda al profile del profesor
				}elseif($user->isLoggedIn() && hasPerm([4])){?>

					<a class="btn btn-warning col-md-4" href="profile/profesor/index.php" role="button">INGRESAR</a>
				
				<?php 
				//Si no esta logueado lo manda a users/login para ingresar con usuario y contraseña
				
				}else {?>
					<a class="btn btn-warning col-md-6" href="users/login.php" role="button">Ingresar &raquo;</a>
				<?php } ?>
			</p>
			<br>
			
			
		</div>
<?php  languageSwitcher();?> 
	</div>
</div>


<!-- Place any per-page javascript here -->


<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>
