
//Generate print icon
var printIcon = function(cell, formatterParams){ //plain text value
return "<i class='fa-solid fa-trash' style='color:red;'></i>";
};


//Define Table

var table = new Tabulator("#tabla_usuarios", {
ajaxURL:"../ajax/usuarios.php", //ajax URL
layout:"fitColumns",
pagination:"local",
paginationSize:6,
paginationSizeSelector:[6, 8, 10],
selectable:true,
selectableRangeMode:"click",
columns:[
   // {title:"ID", field:"id"},
   
    {title:"Username", field:"username", headerFilter:true, headerFilterPlaceholder:"Buscar por DNI...", formatter:"html"},
    {title:"Nombre", field:"nombre", formatter:"html", headerFilter:true, headerFilterPlaceholder:"Buscar por nombre..."},
    {title:"Email", field:"email", formatter:"html", width:300, headerFilter:true, headerFilterPlaceholder:"Buscar por e-mail..."},
    {title:"Tipo", field:"permission", formatter:"html", width:300, headerFilter:true, headerFilterPlaceholder:"Buscar tipo de usuario..."},
    
                                                                
    {title:"Acciones", formatter:printIcon, hozAlign:"center", width:"90",cellClick:function(e, cell){
                                                                var iduser = cell.getRow().getData().id;
                                                               
                                                                    Swal.fire({
                                                                      title: '¿Desea eliminar al usuario?',
                                                                      showDenyButton: false,
                                                                      showCancelButton: true,
                                                                      confirmButtonText: 'Aceptar',
                                                                      confirmButtonColor: '#F70909',
                                                                      denyButtonText: `No eliminar`,
                                                                      icon: 'error',
                                                                    }).then((result) => {
                                                                      /* Read more about isConfirmed, isDenied below */
                                                                      if (result.isConfirmed) {
                                                                        
                                                                        $.ajax({
                                                                          url:'../ajax/users.php',
                                                                          method:'POST',
                                                                          data:{user:iduser,control:'deleteUser'},
                                                                          success:function(data)
                                                                          {
                                                                              //alert(data);
                                                                              Swal.fire('Usuario Eliminado!', '', 'success')
                                                                              cell.getRow().delete();
                                                                              //location.reload();
                                                                          }
                                                                      });

                                                                      } else if (result.isDenied) {
                                                                        Swal.fire('No eliminado', '', 'info')
                                                                      }
                                                                    })
                                                                }

                                                                },
],
});

table.on("rowDblClick", function(e, row){
//e - the click event object
//row - row component
//set the dni to the hidden input
//$('#dni').val(row.getData().username);
var iduser = row.getData().username;
var permiso = row.getData().permiso;
$.ajax({
        url:'../ajax/users.php',
        method:'POST',
        data:{user:iduser,control:'verUser',permiso:permiso},
        success:function(data){
          //alert(data);
          $("#id").val(data);
          if (!isNaN(data)) {
            //con window.location se puede redireccionar a la ficha legajo enviando por get el valor del id del alumno, obtenido en el data
            if(permiso == 1){
            window.location.href = "../php/ficha_legajo.php?id="+data;
            }else if(permiso == 4){
              window.location.href = "../php/ficha_profesor.php?id="+data;
            }

          }else{
            //alert("El usuario no tiene generada una ficha");
            Swal.fire(
              'Atención',
              'El usuario no tiene generada una ficha',
              'error'
            )
          }
         }
});

});
