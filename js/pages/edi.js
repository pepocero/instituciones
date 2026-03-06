let idSelected = '';

function abrirModalEditarMateriaEDI(cell) {
    var rowData = cell.getRow().getData();
    idSelected = rowData.id;
    document.getElementById("cname").value = rowData.materia || '';
    document.getElementById("cname").placeholder = "Ingrese el nuevo nombre";
    $('#staticBackdrop').modal('show');
    setTimeout(function() { document.getElementById("cname").focus(); }, 300);
}

//define table
var table = new Tabulator("#tabuTable", {
    ajaxURL:"../ajax/edi.php",
    layout:"fitDataFill",

    columns:[
        {title:"Materia EDI", field:"materia", width:450, formatter:"html",
            contextMenu: [
                { label: "<span class='tabulator-menu-titulo'>Acciones</span>", disabled: true },
                { separator: true },
                { label: "<i class='fas fa-edit'></i> Editar Nombre de materia", action: function(e, cell) {
                    abrirModalEditarMateriaEDI(cell);
                }}
            ]
        },
        {title:"Carrera", field:"carrera", width:450},
        {title:"Año", field:"anio"},
    ],
});

table.on("rowClick", function(e, row){
    idSelected = row.getData().id;
});

// ---------------------------------------- BOTON GUARDAR NOMBRE NUEVO DE MATERIA DEL MODAL --------------------------------

document.getElementById("btnModal").addEventListener("click", function(){

       var sendData = document.getElementById("cname").value;

        var xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {  
              alert('Nombre Cambiado Correctamente!');
              $('#staticBackdrop').modal('hide');
              $(".modal-backdrop").remove();
              table.replaceData();
            }
            };
                            
            xmlhttp.open("GET","../xmlhttp/cambiar_EDI.php?data="+encodeURIComponent(sendData)+"&id="+idSelected,true);
            xmlhttp.send();

});

