const horariosLunASab = [

'11:00','12:00','13:00',
'14:00','15:00','16:00',
'17:00','18:00','19:00',
'20:00','21:00'

];

const horariosDomingo = [

'12:00','13:00','14:00',
'15:00','16:00','17:00',
'18:00','19:00','20:00'

];

function formatearFecha(fecha){

    const año = fecha.getFullYear();

    const mes = String(
    fecha.getMonth()+1
    ).padStart(2,'0');

    const dia = String(
    fecha.getDate()
    ).padStart(2,'0');

    return `${año}-${mes}-${dia}`;

}

function iniciarCitas(){

    const inputFecha =
    document.getElementById('fecha');

    const selectHora =
    document.getElementById('hora');

    const formCita =
    document.getElementById('form-cita');

    if(!inputFecha || !selectHora || !formCita)
    return;

    function actualizarHoras(){

        const fechaSeleccionada =
        new Date(inputFecha.value);

        if(isNaN(fechaSeleccionada))
        return;

        const diaSemana =
        fechaSeleccionada.getDay();

        selectHora.innerHTML =
        '<option value="">Hora</option>';

        const horarios =
        diaSemana === 0
        ? horariosDomingo
        : horariosLunASab;

        horarios.forEach(hora=>{

            const opcion =
            document.createElement('option');

            opcion.value = hora;

            opcion.textContent = hora;

            selectHora.appendChild(opcion);

        });

    }

    inputFecha.value =
    formatearFecha(new Date());

    inputFecha.min =
    inputFecha.value;

    actualizarHoras();

    inputFecha.addEventListener(
        'change',
        actualizarHoras
    );

}

document.addEventListener(
    'DOMContentLoaded',
    iniciarCitas
);