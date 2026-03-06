var idSelected = '';




// EDITOR
var dataEditor = function(cell, onRendered, success, cancel, editorParams){
    //cell - the cell component for the editable cell
    //onRendered - function to call when the editor has been rendered
    //success - function to call to pass the successfuly updated value to Tabulator
    //cancel - function to call to abort the edit and return to a normal cell
    //editorParams - params object passed into the editorParams column definition property

    //create and style editor
    var editor = document.createElement("input");

    editor.setAttribute("type", "text");

    //create and style input
    editor.style.padding = "3px";
    editor.style.width = "100%";
    editor.style.boxSizing = "border-box";

    //Set value of editor to the current value of the cell
    editor.value = cell.getValue();

    //set focus on the select box when the editor is selected (timeout allows for editor to be added to DOM)
    onRendered(function(){
        editor.focus();
        editor.style.css = "100%";
    });

    //when the value has been set, trigger the cell to update
    function successFunc(){
        success(editor.value);

        var sendData = editor.value;

        var xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {  

            }
            };
                            
            xmlhttp.open("GET","../xmlhttp/xmlhttp_condiciones_notas.php?data="+sendData+"&id="+idSelected,true);
            xmlhttp.send(); 

    }

    editor.addEventListener("change", successFunc);
    editor.addEventListener("blur", successFunc);

    //return the editor element
    return editor;
};





	//define table
var table = new Tabulator("#tabulatorCond", {
    ajaxURL:"../ajax/condiciones_notas.php", //ajax URL
    columns:[
        //{title:"id", field:"id"},
        {title:"Condicion", field:"condicion", width:"200"},
        {title:"Se aprueba con:", field:"nota", editor:"input", editor:dataEditor},
    ],   

});


table.on("rowClick", function(e, row){
    //e - the click event object
    //row - row component
    idSelected = row.getData().id;
});
