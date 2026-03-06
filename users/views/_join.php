<?php
/*
This is a user-facing page
UserSpice 5
An Open Source PHP User Management System
by the UserSpice Team at http://UserSpice.com

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 3 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with this program.  If not, see <http://www.gnu.org/licenses/>.

Special thanks to John Bovey for the password strenth feature.
*/
?>
<style>
.gray_out_icon{
  -webkit-filter: grayscale(100%); /* Safari 6.0 - 9.0 */
  filter: grayscale(100%);
}
.gray_out_text{
  opacity: .5;
}
</style>

<div class="container col d-flex justify-content-center">
  <div class="alert alert-warning" role="alert">
    <ul>
      <li>Para que los alumnos tengan acceso al sitio y puedan consultar sus notas, cursadas y demás; es necesario crear un usuario. Este usuario podrá acceder a la web por medio de su DNI y una contraseña.</li>
      <li>Para poder crear un usuario es necesario conpletar este formulario, con el DNI y el e-mail del alumno.</li>
      <li>El alumno recibirá por correo electronico una contraseña generada de forma aleatoria, que le permitirá ingresar al sistema.</li>
    </ul>    
  </div>
</div>

<div style="height: 4vh;"></div><!-- Espacio Vertical -->

 <div class="container col d-flex justify-content-center"> <!-- Este div es para centrar TODO -->

<div class="row bg-info col-sm-4 rounded" style="padding: 10px;">
  <div class="col">
    <?php
    if (!$form_valid && Input::exists()){?>
      <?php if(!$validation->errors()=='') { display_errors($validation->errors()); } ?>
    <?php }
    includeHook($hooks,'body');
    ?>

    <form class="form-signup" action="" method="<?=$form_method;?>" id="payment-form">

      <h2 class="form-signin-heading"> Registro </h2>

      <div class="form-group">
        <label id="username-label">DNI*</label>
        <span id="usernameCheck" class="small"></span>

        <input type="number" class="form-control" id="username" name="username" placeholder="DNI" onkeydown="noPuntoComa( event )"
        value="<?php if (!$form_valid && !empty($_POST)){ echo $username;} ?>"
        required autofocus autocomplete="username" 
        min = "1"
        max = "99999999" 
        oninput="maxLengthCheck(this)" >
      </div>

      <div class="form-group">
        <label for="fname" id="fname-label">Nombre*</label>

        <input type="text" class="form-control" id="fname" name="fname" placeholder="Nombre" value="<?php if (!$form_valid && !empty($_POST)){ echo $fname;} ?>"
        required autofocus autocomplete="first-name">
      </div>

      <div class="form-group">
        <label for="lname" id="lname-label">Apellido*</label>

        <input type="text" class="form-control" id="lname" name="lname" placeholder="Apellido" value="<?php if (!$form_valid && !empty($_POST)){ echo $lname;} ?>"
        required autocomplete="family-name">
      </div>

      <div class="form-group">
        <label for="email" id="email-label"><?=lang("GEN_EMAIL");?>*</label>

        <input  class="form-control" type="text" name="email" id="email" placeholder="<?=lang("GEN_EMAIL");?>" value="<?php if (!$form_valid && !empty($_POST)){ echo $email;} ?>"
        required autocomplete="email">
      </div>

  <div class="form-group">
    <button class="btn btn-primary" id="btn_pass_aleatoria">Crear Usuario </button>
  </div>

<div class="form-group">
  <input type="text" id="pass_aleatoria" hidden name="pass_aleatoria">
</div>

      <div class="form-group" id="ocultar">
        <?php
        $character_range = lang("GEN_MIN")." ".$settings->min_pw . " ". lang("GEN_AND") ." ". $settings->max_pw . " " .lang("GEN_MAX")." ".lang("GEN_CHAR");
        $character_statement = '<span id="character_range" class="gray_out_text">' . $character_range . ' </span>';

        if ($settings->req_cap == 1){
          $num_caps = '1'; //Password must have at least 1 capital
          if($num_caps != 1){
            $num_caps_s = 's';
          }
          $num_caps_statement = '<span id="caps" class="gray_out_text">'.lang("JOIN_HAVE") . $num_caps . lang("JOIN_CAP") .'</span>';
        }

        if ($settings->req_num == 1){
          $num_numbers = '1'; //Password must have at least 1 number
          if($num_numbers != 1){
            $num_numbers_s = 's';
          }

          $num_numbers_statement = '<span id="number" class="gray_out_text">'.lang("JOIN_HAVE") . $num_numbers . " " . lang("GEN_NUMBER") .'</span>';
        }
        $password_match_statement = '<span id="password_match" class="gray_out_text">'.lang("JOIN_TWICE").'</span>';
        ?>

        <div style="display: inline-block">
          <label for="password" id="password-label"><?=lang("GEN_PASS");?>* (<?=lang("GEN_MIN");?> <?=$settings->min_pw?> <?=lang("GEN_AND");?> <?=lang("GEN_MAX");?> <?=$settings->max_pw?> <?=lang("GEN_CHAR");?>)</label>

          <input  class="form-control" type="password" name="password" id="password" placeholder="<?=lang("GEN_PASS");?>"
          required autocomplete="new-password" aria-describedby="passwordhelp" readonly>

          <label for="confirm" id="confirm-label"><?=lang("PW_CONF");?>*</label>

          <input  type="password" id="confirm" name="confirm" class="form-control" placeholder="<?=lang("PW_CONF");?>"
          required autocomplete="new-password" readonly>
        </div>

        <div style="display: inline-block; padding-left: 20px" class="text-muted">
          <strong>Contraseña Aleatoria</strong><br>
              La contraseña es aleatoria
              y se envía luego por correo al alumno.
          

          <br>

          <?php
          if ($settings->req_cap == 1){ ?>
            <span id="num_caps_icon" class="fa fa-thumbs-o-up gray_out_icon" style="color: green"></span>&nbsp;&nbsp;<?php echo $num_caps_statement;?>
            <br>
          <?php }

          if ($settings->req_num == 1){ ?>
            <span id="num_numbers_icon" class="fa fa-thumbs-o-up gray_out_icon" style="color: green"></span>&nbsp;&nbsp;<?php echo $num_numbers_statement;?>
            <br>
          <?php } ?>

          <span id="password_match_icon" class="fa fa-thumbs-o-up gray_out_icon" style="color: green"></span>&nbsp;&nbsp;

          <br><br>

          <a class="nounderline" id="password_view_control"><span class="fa fa-eye"></span> <?=lang("PW_SHOWS");?></a>
        </div>
      </div>

      <?php
      includeHook($hooks,'form');
      include($abs_us_root.$us_url_root.'usersc/scripts/additional_join_form_fields.php');
      ?>

      <input type="hidden" value="<?=Token::generate();?>" name="csrf">

      <div class="form-group">
        <!-- <button class="submit btn btn-primary " type="submit" id="next_button"><i class="fa fa-plus-square"></i> <?=lang("SIGNUP_TEXT");?></button> -->

        
      </div>

    </form>
    <br>
  </div>
</div>

</div> <!--Fin del primer div para centrar TODO -->


<script type="text/javascript">

// AL CARGAR LA PAGINA ESTO OCULTA TODO EL DIV DESPUES DEL BOTON CREAR USUARIO 
$( document ).ready(function() {
    $('#ocultar').hide();
});

//EVITA PONER PUNTO EN EL INPUT DEL DNI
function noPuntoComa( event ) {  
  var e = event || window.event;
  var key = e.keyCode || e.which;

  if ( key === 110 || key === 190 || key === 188 ) {       
     e.preventDefault();     
  }
}

// LIMITA EL NUMERO MAXIMO DE CARACTERES. CADA 9 PUESTO EN EL MAX DEL INPUT ES UN CARACTER QUE SE PUEDE INGRESAR 
function maxLengthCheck(object) {
    if (object.value.length > object.max.length)
      object.value = object.value.slice(0, object.max.length)
  }


//BOTON GENERAR PASSWORD
document.getElementById("btn_pass_aleatoria").addEventListener("click", function(){
    
// Usa Math.random para generar una cdena aleatoria. Con el Slice le asignas el largo de la cadena resultante.
var pass_aleatoria = Math.random().toString(36).slice(-9);
//console.log(pass_aleatoria);
document.getElementById("password").value = pass_aleatoria;
document.getElementById("confirm").value = pass_aleatoria;
document.getElementById("pass_aleatoria").value = pass_aleatoria;

});
</script>
