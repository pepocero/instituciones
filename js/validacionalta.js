
// EVITA QUE INGRESES UN PUNTO O UNA COMA EN EL INPUT
function noPuntoComa(event) {
  
    var e = event || window.event;
    var key = e.keyCode || e.which;

    if ( key === 110 || key === 190 || key === 188 ) {     
        
       e.preventDefault();     
    }

}



//LIMITE  DE CARACTERES EN EL INPUT
  function limitKeypress(event, value, maxLength) {
    if (value != undefined && value.toString().length >= maxLength) {
        event.preventDefault();
    }
}


