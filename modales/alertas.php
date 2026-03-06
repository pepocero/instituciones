
<!-- Modal -->
<div class="modal fade" id="myModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="myModalLabel">Atención</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="mensaje"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" id="close">Cerrar</button>
        <!-- <button type="button" class="btn btn-primary">Understood</button> -->
      </div>
    </div>
  </div>
</div>


<script>

    function alerta(mensaje) {
        $('#mensaje').html(mensaje);
        $('#myModal').modal('show');
    }
    
    //clic button
    document.getElementById("close").addEventListener("click", function(){
        document.getElementById("mensaje").innerHTML = "";
        $('#myModal').modal('toggle');
    });


</script>


