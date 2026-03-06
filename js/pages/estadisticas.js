

var tablePorMateria = new Tabulator("#porsexo", {
    data:json_sexo, //set initial table data
    layout:"fitColumns",
    selectable:true,
    selectableRangeMode:"click",
    movableColumns:false,
    columns:[
        {title:"Sexo", field:"sexo", formatter:"html",headerFilter:true, formatter:function(cell, formatterParams, onRendered){
            //cell - the cell component
            //formatterParams - parameters set for the column
            //onRendered - function to call when the formatter has been rendered
            var celda = cell.getValue();
            if(celda == "M"){
                return "Masculino";
            }else if(celda == "F"){
                return "Femenino";
            }else{ return "Otro"; }
        },
        },
        {title:"Cantidad", field:"cantidad", formatter:"html"},
        
    ],
});



var tablePorMateria = new Tabulator("#pormateria", {
    data:json_materias, //set initial table data
    layout:"fitColumns",
    selectable:true,
    selectableRangeMode:"click",
    pagination:"local",
    paginationSize:7,
    paginationSizeSelector:[10, 25, 50, true],
    movableColumns:false,
    columns:[
        {title:"Materia", field:"materia", formatter:"html",headerFilter:true},
        {title:"Carrera", field:"carrera", formatter:"html",headerFilter:true},
        {title:"Cantidad de Alumnos", field:"alumnos"},
        
    ],
});




var tablePorMateria = new Tabulator("#pormateriasexo", {
    data:porMateriasSexo, //set initial table data
    layout:"fitColumns",
    selectable:true,
    selectableRangeMode:"click",
    pagination:"local",
    paginationSize:7,
    paginationSizeSelector:[10, 25, 50, true],
    movableColumns:false,
    columns:[
        {title:"Materia", field:"materia", formatter:"html",headerFilter:true},
        {title:"Carrera", field:"carrera", formatter:"html",headerFilter:true},
        {title:"Sexo", field:"sexo", formatter:"html",headerFilter:true},
        {title:"Cantidad de Alumnos", field:"alumnos"},
        
    ],
});


var tablePorMateria = new Tabulator("#aprobadosxmateria", {
    data:aprobadosxmateria, //set initial table data
    layout:"fitColumns",
    selectable:true,
    selectableRangeMode:"click",
    pagination:"local",
    paginationSize:7,
    paginationSizeSelector:[10, 25, 50, true],
    movableColumns:false,
    columns:[
        {title:"Materia", field:"materia", formatter:"html",headerFilter:true},
        {title:"Carrera", field:"carrera", formatter:"html",headerFilter:true},
        {title:"Cantidad de Alumnos", field:"aprobados"},
        
    ],
});

