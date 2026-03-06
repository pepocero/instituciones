var legajo = new Tabulator("#tablaExtras", {
    //reactiveData:true, //enable reactive data
    ajaxURL: "../ajax/datosextras.php",     
    layout:"fitData",
    columns:[
        {title:"Dato Extra", field:"campo", formatter:"html", width:200},
    ]
});