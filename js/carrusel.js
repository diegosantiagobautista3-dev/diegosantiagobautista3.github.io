
// =====================================================
// CARRUSEL PREMIUM SINCRONIZADO
// =====================================================

document.addEventListener(
'DOMContentLoaded',
() => {

    iniciarCarrusel(
        '.gorras-carousel',
        '.prev-gorras',
        '.next-gorras',
        '.gorras'
    );

    iniciarCarrusel(
        '.mochilas-carousel',
        '.prev-mochilas',
        '.next-mochilas',
        '.mochilas'
    );

});

// =====================================================
// FUNCIÓN GENERAL
// =====================================================

function iniciarCarrusel(
    carouselSelector,
    prevBtnSelector,
    nextBtnSelector,
    sectionSelector
){

    const carousel =
    document.querySelector(
        carouselSelector
    );

    if(!carousel) return;

    const items =
    carousel.querySelectorAll(
        '.producto-carousel'
    );

    const prevBtn =
    document.querySelector(
        prevBtnSelector
    );

    const nextBtn =
    document.querySelector(
        nextBtnSelector
    );

    const section =
    document.querySelector(
        sectionSelector
    );

    const nombreElemento =
    section.querySelector(
        '.nombre-prod-global'
    );

    const precioElemento =
    section.querySelector(
        '.precio-prod-global'
    );

    let current = 0;

    // =================================================
    // ACTUALIZAR CARRUSEL
    // =================================================

    function actualizarCarrusel(){

        items.forEach(
            item => {

                item.classList.remove(
                    'activo'
                );

            }
        );

        items[current]
        .classList.add(
            'activo'
        );

        // =============================================
        // ACTUALIZAR INFO
        // =============================================

        const imagen =
        items[current]
        .querySelector('img');

        const nombre =
        imagen.dataset.nombre;

        const precio =
        imagen.dataset.precio;

        nombreElemento.textContent =
        nombre;

        precioElemento.textContent =
        precio;

    }

    // =================================================
    // BOTÓN SIGUIENTE
    // =================================================

    nextBtn.addEventListener(
        'click',
        () => {

            current++;

            if(current >= items.length){

                current = 0;

            }

            actualizarCarrusel();

        }
    );

    // =================================================
    // BOTÓN ANTERIOR
    // =================================================

    prevBtn.addEventListener(
        'click',
        () => {

            current--;

            if(current < 0){

                current =
                items.length - 1;

            }

            actualizarCarrusel();

        }
    );

    // =================================================
    // AUTO PLAY
    // =================================================

    setInterval(
        () => {

            current++;

            if(current >= items.length){

                current = 0;

            }

            actualizarCarrusel();

        },
        5000
    );

    // =================================================
    // INICIALIZAR
    // =================================================

    actualizarCarrusel();

}
