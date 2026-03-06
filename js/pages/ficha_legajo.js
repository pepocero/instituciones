//FUNCION PARA EL DESPLEGABLE DE CARRERAS EN LA SECCION DE CERTIFICADO ANALITICO
function showMateria(str){
    $('#carrera').val(str);
    document.getElementById("enviar").submit();
  }

  //BOTON ELIMINAR ALUMNO
var btnDelete = !!document.getElementById("btnDelete"); //Aca compruebo si existe el boton de borrar alumno
if (btnDelete) {
    document.getElementById("btnDelete").addEventListener("click", function(){

      var pass="4724";

const inputValue = "";

(async () => {  
    const { value: text } = await Swal.fire({
    title: 'Ingresa la contraseña para eliminar al alumno',
    input: 'text',
    inputValue: inputValue,
    showCancelButton: true,
    inputValidator: (value) => {
      if (!value) {
        return 'Debes ingresar tu contraseña!'
      }
    }
  })
  
  if (text == pass) {
    $.ajax({
      url:'../xmlhttp/xmlhttp_borrar_alumno.php',
      method:'POST',
      data:{id:id},
      success:function(data)
      {
        Swal.fire({
          title: 'Alumno eliminado correctamente',
          showDenyButton: false,
          showCancelButton: false,
          confirmButtonText: 'Aceptar',
          denyButtonText: `Don't save`,
          icon: 'success',
        }).then((result) => {
          /* Read more about isConfirmed, isDenied below */
          if (result.isConfirmed) {
            window.location.replace('../php/buscar_alumno.php');
          } 
        })

      }
  });
  }
  
  if (text != pass) {
    Swal.fire({
      icon: 'error',
      title: 'Atención!',
      text: 'Contraseña Incorrecta',
      
    })
  }
  
  })()
});
}
  

