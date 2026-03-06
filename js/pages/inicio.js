
//ICONO BORRAR ------------------------------------------------------------------------------------------------------------------
var showIcon = function(cell, formatterParams, onRendered){ //plain text value
    return "<i class='fa-solid fa-trash'></i>";
  };

// TABLA ---------------------------------------------------
var table = new Tabulator("#example-table", {
  ajaxURL:"../ajax/articulos.php", //ajax URL
  layout:"fitDataStretch",
  selectable:true,
  selectableRangeMode:"click",
  columns:[
      {title:"Artículo", field:"titulo", formatter:"html"}, 

      {title:"Eliminar", formatter:showIcon, width:90, hozAlign:"center", cellClick:function(e, cell){
                                                      //alert("Row data for: " + cell.getRow().getData().id);

                                                    if (confirm("Estas seguro de eliminar este artículo??")) {


                                                      var id = cell.getRow().getData().id;

                                                      var xmlhttp = new XMLHttpRequest();
                                                      xmlhttp.onreadystatechange = function() {
                                                      if (this.readyState == 4 && this.status == 200) {
                                                        cell.getRow().delete();
                                                        alert('Artículo Eliminado!');
                                                    }
                                                  };
                                                  xmlhttp.open("GET","../xmlhttp/eliminar_articulo.php?id="+id,true);
                                                  xmlhttp.send();

                                                  }
                                                }
  },
  ],
  // rowFormatter:function(row){
  //     var element = row.getElement(),
  //     data = row.getData(),
  //     width = element.offsetWidth,
  //     rowTable, cellContents;

      
  //     //clear current row data
  //     while(element.firstChild) element.removeChild(element.firstChild);

  //     //define a table layout structure and set width of row
  //     rowTable = document.createElement("table")
  //     rowTable.style.width = (width - 18) + "px";

  //     rowTabletr = document.createElement("tr");

  //     //add image on left of row
  //     // cellContents = "<td><img src='/danzadhec/images/etb.jpg' width=100></td>";
  //     cellContents = "";
  //     //add row data on right hand side
      
  //     // cellContents += "<td><div><h5>" + data.titulo + "</h5></div>" + "<div><strong>Fecha:</strong> " + data.fecha + "</div>"

  //     cellContents += "<td><div>" + data.titulo + "  (" + moment(data.fecha_nac).format('DD/MM/YYYY') + ") " + "</div>" 

  //     rowTabletr.innerHTML = cellContents;

  //     rowTable.appendChild(rowTabletr);

  //     //append newly formatted contents to the row
  //     element.append(rowTable);
  // },

 



});


table.on("rowDblClick", function(e, row){
  //e - the click event object
  //row - row component
  var selected = row.getData().id;  
      var xmlhttp = new XMLHttpRequest();
      xmlhttp.onreadystatechange = function() {
          if (this.readyState == 4 && this.status == 200) {

        var myModal = new bootstrap.Modal(document.getElementById('myModal'), {
keyboard: false
})
        myModal.show();
          const sample = this.responseText; //ACA GUARDO LA RESPUESTA EN LA VARIABLE SAMPLE  
          var substr = sample.substring(sample.indexOf('<aca>'));//ESTO ELIMINA TODO EL TEXTO ANTERIOR AL TAG aca
          document.getElementById("txtHint").innerHTML = substr; //ESTO IMPRIME EL RESULTADO EN HTML
    }
  };
  xmlhttp.open("GET","ver_articulo.php?id="+selected,true);
  xmlhttp.send();
});


// document.getElementById("botonCerrar").addEventListener("click", function(){

// document.getElementById('ocultar').style.display = 'none';


// });

//PREVIENE SELECCION DE TEXTO AL HACER DOBLE CLIC
document.addEventListener('mousedown', function (event) {
if (event.detail > 1) {
  event.preventDefault();
  // of course, you still do not know what you prevent here...
  // You could also check event.ctrlKey/event.shiftKey/event.altKey
  // to not prevent something useful.
}
}, false);


