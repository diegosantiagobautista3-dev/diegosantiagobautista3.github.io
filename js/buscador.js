
function iniciarBuscador(){

    const buscador =
    document.getElementById(
        'buscadorProductos'
    );

    if(!buscador) return;

    buscador.addEventListener(
        'input',
        ()=>{

            const texto =
            buscador.value.toLowerCase();

            const productos =
            document.querySelectorAll(
                '.producto-card'
            );

            productos.forEach(producto=>{

                const nombre =
                producto.dataset.nombre
                .toLowerCase();

                producto.style.display =
                nombre.includes(texto)
                ? 'block'
                : 'none';

            });

        }
    );

}
