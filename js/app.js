
document.addEventListener(
'DOMContentLoaded',
()=>{

    if(typeof iniciarCarrusel === 'function'){
        iniciarCarrusel();
    }

    if(typeof iniciarCarrito === 'function'){
        iniciarCarrito();
    }

    if(typeof iniciarBuscador === 'function'){
        iniciarBuscador();
    }

    if(typeof iniciarCitas === 'function'){
        iniciarCitas();
    }

    if(typeof iniciarParticulas === 'function'){
        iniciarParticulas();
    }

    console.log(
    'BarberCaps cargado correctamente'
    );

});
