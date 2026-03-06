<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

?>

<!-- MODAL EDITAR ALUMNO -------------------------------------------- -->
<div class="modal fade" id="myModal" aria-labelledby="myModalLabel" data-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="myModalLabel">EDITAR ALUMNO</h5>
        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body col-10">

      <div class="container d-flex justify-content-center">
        <!-- FORMULARIO   ---------------------------------------------------->
      <form method="POST" action="../crud/update_alumno.php">

<!-- el  le da un margen derecho de 1rem -->                    
          <div class="input-group">
            <span class="input-group-text">Apellido</span>
            <input type="text" id="apellido" class="form-control" name="apellido" placeholder="Apellido" value="<?php echo $getApellido; ?>">
            </div>

            <div class="input-group">
            <span class="input-group-text">Nombre</span>
            <input type="text" id="nombre" class="form-control" name="nombre" value="<?php echo $getNombre; ?>">
          </div>

          <div class="input-group">
            <span class="input-group-text">DNI</span>
            <input type="text" id="dni" class="form-control" name="dni" value="<?php echo $getDni; ?>">
            </div>

          <div class="input-group">
            <span class="input-group-text">Fecha Nacimiento</span>
            <input type="date" id="fecha_nac" class="form-control" name="fecha_nac" value="<?php echo $getFecha; ?>">
            </div>
          
            <div class="form-group" id="ciudadNac">
		       <!-- <label for="ciudad_nacimiento">Ciudad de Nacimiento</label> -->
		        <!-- <button id="ciudad_nacimiento" type="button" class="form-control btn btn-info" data-toggle="modal" data-target="#exampleModal">
  		            Ciudad de Nacimiento
		        </button> -->
                <span class="input-group-text">Ciudad de Nacimiento</span>
                <input type="text" class="form-control" id="input_nac" name="input_nac" value="<?php echo $c_nacimiento; ?>">
            </div>



            <div class="input-group">
            <span class="input-group-text">Telefono Contacto</span>
            <input type="text" id="telefono" class="form-control" name="telefono_contacto" value="<?php echo $getTelefono_contacto; ?>">
            </div>


            <div class="input-group">
            <span class="input-group-text">Vínculo</span>
            <input type="text" id="vinculo" class="form-control" name="vinculo" value="<?php echo $getVinculo; ?>">
            </div>


            <div class="input-group">
            <span class="input-group-text">Teléfono</span>
            <input type="text" id="telefono" class="form-control" name="telefono" value="<?php echo $getTelefono; ?>">
            </div>
        
            <div class="input-group"> 
            <span class="input-group-text">Direccion</span>
            <input type="text" id="direccion" class="form-control" name="direccion" value="<?php echo $getDireccion; ?>">
            </div>

            <div class="form-group" id="ciudadRes">
		        <!-- <button id="ciudad_residencia" type="button" class="form-control btn btn-info" data-toggle="modal" data-target="#exampleModal">
  		            Ciudad de Residencia
		        </button> -->
                <span class="input-group-text">Ciudad de Residencia</span>
                <input type="text" class="form-control" id="input_resid" name="input_resid" value="<?php echo $c_residencia; ?>">
            </div>


            <div class="input-group">
            <span class="input-group-text">C.P</span>
            <input type="text" id="cp" class="form-control" name="cp" value="<?php echo $getCP; ?>">
            </div>
            
            <div class="input-group">
            <span class="input-group-text">E-mail</span>
            <input type="text" id="email" class="form-control" name="email" value="<?php echo $getEmail; ?>">
            </div>

            <div class="input-group">
      <!-- SEXO -->
      <span class="input-group-text">Sexo</span>
            <select id="sexo" class="form-control" name="sexo">

              <?php
                    if ($getSexo == 'M') {
                      echo "<option value='M' selected>"; echo "Masculino"; echo "</option>";
                      echo "<option value='F'>"; echo "Femenino"; echo "</option>";
                      echo "<option value='O'>"; echo "Otro"; echo "</option>";

                      } elseif ($getSexo == 'F') {
                        echo "<option value='F' selected>"; echo "Femenino"; echo "</option>";
                        echo "<option value='M'>"; echo "Masculino"; echo "</option>";
                        echo "<option value='O'>"; echo "Otro"; echo "</option>";

                    } elseif ($getSexo == 'O') {
                      echo "<option value='O' selected>"; echo "Otro"; echo "</option>";
                      echo "<option value='M'>"; echo "Masculino"; echo "</option>";
                      echo "<option value='F'>"; echo "Femenino"; echo "</option>";
                    }   

              ?>    
            </select>
            </div>

            <div class="input-group">
      <!-- REGULAR -->
      <span class="input-group-text">Regular</span>
            <select id="regular" class="form-control" name="regular">

              <?php
                    if ($getRegular == '1') {
                      echo "<option value='1' selected>"; echo "Regular"; echo "</option>";
                      echo "<option value='0'>"; echo "No Regular"; echo "</option>";

                      } else {
                        echo "<option value='0' selected>"; echo "No Regular"; echo "</option>";
                        echo "<option value='1'>"; echo "Regular"; echo "</option>";

                    }    

              ?>    
            </select>
            </div>

            <?php if (!empty($datos_extras)): ?>
            <div class="input-group w-100 mt-2">
              <span class="input-group-text bg-light font-weight-bold">Datos Extras</span>
            </div>
            <?php foreach ($datos_extras as $campo_extra): ?>
            <div class="input-group">
              <span class="input-group-text"><?php echo htmlspecialchars($campo_extra->campo); ?></span>
              <input type="text" class="form-control" name="extra_<?php echo (int)$campo_extra->id; ?>" value="<?php echo htmlspecialchars($map_extras[$campo_extra->id] ?? ''); ?>">
            </div>
            <?php endforeach; ?>
            <?php endif; ?>

            <input type="hidden" id="idA" name="idA" value="<?php echo $getID; ?>"> <!-- OCULTO VALOR ID -->

            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" required>
              <label class="form-check-label" for="flexCheckDefault">
              Todos los datos son correctos!
              </label>
            </div>
        
        <div class="container" style="height: 2vh;"></div><!-- Espacio Vertical -->

        
        <div class="container d-flex justify-content-center">
          <button type="submit" class="btn btn-danger btn-block fw-bold btn-sm col-md-6 mx-auto">Actualizar Datos</button>
        </div>
        

      </form>  <!-- FIN FORMULARIO -->
      
    </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        
      </div>
    </div>
  </div>
</div> <!-- FIN DE MODAL -->


<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>
