

// SCRIPTS PARA CAMBIAR LA FOTO DE PERFIL DEL PROFESOR --------------------------------------------------------------------------------------
// Compatible con Bootstrap 5 (Modal nativo, sin jQuery)


$(document).ready(function(){

    var modalEl = document.getElementById('modal');
    var image = document.getElementById('sample_image');
    var cropper = null;

    if (!modalEl || !image) return;

    var modal = new bootstrap.Modal(modalEl);

    $('#upload_image').change(function(event){
      var files = event.target.files;

      if(!files || files.length === 0) return;

      var reader = new FileReader();
      reader.onload = function(event){
        image.src = reader.result;
        image.onload = function(){
          modal.show();
        };
        image.onerror = function(){
          alert('Error al cargar la imagen.');
        };
      };
      reader.readAsDataURL(files[0]);
    });

    modalEl.addEventListener('shown.bs.modal', function() {
      if (cropper) {
        cropper.destroy();
        cropper = null;
      }
      var CropperClass = window.Cropper || (typeof Cropper !== 'undefined' ? Cropper : null);
      if (!CropperClass) {
        console.error('Cropper.js no cargado. Verifica que el script se cargue antes de photo_prof.js.');
        return;
      }
      cropper = new CropperClass(image, {
        aspectRatio: 1,
        viewMode: 3,
        preview: '.preview'
      });
    });

    modalEl.addEventListener('hidden.bs.modal', function(){
      if (cropper) {
        cropper.destroy();
        cropper = null;
      }
    });

    $('#crop').click(function(){
      if (!cropper) return;
      var canvas = cropper.getCroppedCanvas({
        width: 200,
        height: 200
      });

      canvas.toBlob(function(blob){
        var reader2 = new FileReader();
        reader2.readAsDataURL(blob);
        reader2.onloadend = function(){
          var base64data = reader2.result;
          var idProf = document.getElementById('id_prof').value;

          $.ajax({
            url: '../xmlhttp/cambiar_foto_profesor.php',
            method: 'POST',
            data: { image: base64data, id: idProf },
            success: function(data){
              modal.hide();
              $('#uploaded_image').attr('src', data.trim() + '?ts=' + new Date().getTime());
              window.location.reload();
            }
          });
        };
      });
    });

});
