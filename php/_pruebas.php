<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$events = $db->query("SELECT * FROM aa_calendar ")->results();

// RECORRE EL ARRAY DE EVENTOS
foreach($events as $a){
  //FORMATEAR LA FECHA EN FORMATO ISO8601
  $startFormatted = date("Y-m-d\TH:i:s", strtotime($a->start));
  $endFormatted = date("Y-m-d\TH:i:s", strtotime($a->end));
    // Guardar los datos en el array
    $datos[] = array(
        "id" => $a->id,
        "title" => $a->title,
        "start" => $startFormatted,
        "end" => $endFormatted,
        "allDay" => $a->allDay,
        "color" => $a->color,
        "description" => $a->description
    );
}

//echo json_encode($datos, JSON_UNESCAPED_UNICODE);


?>
<style>
.fc-icon {
    display: inline-block;
    height: 6em !important;
}
.fc-icon-right-single-arrow:after {
    font-size: 150% !important;    
}
.fc-icon-left-single-arrow:after {
    font-size: 150% !important;
}
</style>


<!-- FULLCALENDAR CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.css" integrity="sha512-KXkS7cFeWpYwcoXxyfOumLyRGXMp7BTMTjwrgjMg0+hls4thG2JGzRgQtRfnAuKTn2KWTDZX4UdPg+xTs8k80Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<link href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.css" rel="stylesheet"/>

<!-- FULLCALENDAR -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.js" integrity="sha512-o0rWIsZigOfRAgBxl4puyd0t6YKzeAw9em/29Ag7lhCQfaaua/mDwnpE2PVzwqJ08N7/wqrgdjc2E0mwdSY2Tg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<!-- LOCALE FULLCALENDAR -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/locale-all.min.js" integrity="sha512-L0BJbEKoy0y4//RCPsfL3t/5Q/Ej5GJo8sx1sDr56XdI7UQMkpnXGYZ/CCmPTF+5YEJID78mRgdqRCo1GrdVKw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.full.min.js"></script>


<br>
<br>
<div class="container">
  <h1>Mesas de Exámenes</h1>
  <div class="alert alert-warning">
    <i class="glyphicon glyphicon-exclamation-sign"></i> Maqueta de prueba para almacenar fechas de examenes....
  </div>
  <div class="container">
    <div id='calendarFull'></div>
  </div>
  
</div>

<div class="modal fade" id="event-modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">  
  <div class="modal-dialog">
    <div class="modal-content">
    <div class="modal-header">
        <h4 class="modal-title">Agregar Examen</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <div class="form-group">
            <label>Datos del Examen</label>
            <input type="text" name="title" id="title" class="form-control" />
          </div>
          <div class="form-group">
            <label>Hora comienzo</label>
            <input type="text" name="evtStart" id="evtStart" class="form-control col-xs-3" />
          </div>
          <div class="form-group">
            <label>Hora finalizacion</label>
            <input type="text" name="evtEnd" id="evtEnd" class="form-control col-xs-3" />
          </div>
          <div class="form-group">
            <label for="exampleColorInput" class="form-label">Elige el color</label>
            <input type="color" class="form-control form-control-color" id="exampleColorInput" name="color" value="#563d7c" title="Elige el color">
          </div>
          <div class="form-group">
            <label>Descripcion</label>
            <textarea name="description" id="description" class="form-control"></textarea>        
          </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-danger" id="save_data">Guardar datos</button>
      </div>      
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
</div>
<!-- /.modal -->

<div style="height: 10em;"></div>


<script>
  
let events= <?php echo json_encode($datos, JSON_UNESCAPED_UNICODE); ?>;

$(function () {
                $('#evtStart').datetimepicker({
                  showSecond: true,
                  dateFormat: 'dd/mm/yy',
                  timeFormat: 'hh:mm:ss',
                });

                $('#evtEnd').datetimepicker({
                  showSecond: true,
                  dateFormat: 'dd/mm/yy',
                  timeFormat: 'hh:mm:ss',
                });

            });

$('#calendarFull').fullCalendar({
    header: {
        left: 'prev,next today',
        center: 'title',
        right: 'month,agendaWeek,agendaDay'
    },
    defaultView: 'month',
    locale : 'es',
    editable: true,
    events: events,
    select: function( start, end, jsEvent, view ) {
        // set values in inputs
        $('#event-modal').find('input[name=evtStart]').val(
            start.format('YYYY-MM-DD HH:mm:ss')
        );
        $('#event-modal').find('input[name=evtEnd]').val(
            end.format('YYYY-MM-DD HH:mm:ss')
        );
        
        // show modal dialog
        $('#event-modal').modal('show');

        //add event listener to button submit
        document.getElementById("save_data").addEventListener("click", function(){   
            var title = $("#title").val(); 
            var start = $("#evtStart").val();  
            var end = $("#evtEnd").val(); 
            var color = $("#exampleColorInput").val();
            var description = $("#description").val();
            //format date with moment
            start = moment(start, "YYYY/MM/DD HH:mm").format("YYYY-MM-DDTHH:mm:ss");
            end = moment(end, "YYYY/MM/DD HH:mm").format("YYYY-MM-DDTHH:mm:ss");

            if(title == "" || start == "" || end == "" || color == ""){
              alert("Todos los campos son obligatorios");
              return false;
            }else{

              $.ajax({
                url:'_pruebas2.php',
                method:'POST',
                data:{title:title, evtStart:start, evtEnd:end, color:color, description:description, control:"guardarEvento"},
                success:function(data){
                  $("#event-modal").modal('hide');                  
                  location.reload();                 
                  
                }
              });

          }

            

        });
        
       
    },
    //AL HACER CLIC EN UN EVENTO EN PARTICULAR
    eventClick: function(event, jsEvent, view) {
        // set values in inputs
        $('#event-modal').find('input[name=title]').val(
            event.title
        );
        $('#event-modal').find('input[name=evtStart]').val(
            event.start.format('YYYY-MM-DD HH:mm:ss')
        );
        $('#event-modal').find('input[name=evtEnd]').val(
            event.end.format('YYYY-MM-DD HH:mm:ss')
        );
        $('#event-modal').find('input[name=color]').val(
            event.color
        );
        $('#event-modal').find('textarea[name=description]').val(
            event.description
        );
        
        // show modal dialog
        $('#event-modal').modal('show');

        //ESTO SIRVA PARA EDITAR LOS DATOS
        document.getElementById("save_data").addEventListener("click", function(){   
            var title = $("#title").val(); 
            var start = $("#evtStart").val();  
            var end = $("#evtEnd").val(); 
            var color = $("#exampleColorInput").val();
            var description = $("#description").val();
            //format date with moment
            start = moment(start, "YYYY/MM/DD HH:mm").format("YYYY-MM-DDTHH:mm:ss");
            end = moment(end, "YYYY/MM/DD HH:mm").format("YYYY-MM-DDTHH:mm:ss");
            var id = event.id;

            if(title == "" || start == "" || end == "" || color == ""){
              alert("Todos los campos son obligatorios");
              return false;
            }else{

              $.ajax({
                url:'_pruebas2.php',
                method:'POST',
                data:{title:title, evtStart:start, evtEnd:end, color:color, description:description, control:"editarEvento", id:id},
                success:function(data){
                  $("#event-modal").modal('hide');                  
                  location.reload(); 
                }
              });

          }

            

        });
        
    },
    selectHelper: true,
    selectable: true,
    snapDuration: '00:10:00'
});


    </script>
 
    