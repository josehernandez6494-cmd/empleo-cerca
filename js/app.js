/*
 * Búsqueda de vacantes sin recargar la página.
 * Lee el formulario #buscador, llama a api.php con fetch y pinta las tarjetas.
 * Todo el texto se coloca con textContent (nunca innerHTML) para evitar XSS.
 */
const buscador = document.getElementById('buscador');

if (buscador) {
    const resultados = document.getElementById('resultados');
    const estado = document.getElementById('estado-busqueda');
    let espera = null;

    function crearEtiqueta(texto, clase) {
        const span = document.createElement('span');
        span.className = 'etiqueta' + (clase ? ' ' + clase : '');
        span.textContent = texto;
        return span;
    }

    function crearTarjeta(vacante) {
        const tarjeta = document.createElement('article');
        tarjeta.className = 'tarjeta vacante';

        const titulo = document.createElement('h2');
        titulo.className = 'vacante__titulo';
        titulo.textContent = vacante.titulo;

        const empresa = document.createElement('p');
        empresa.className = 'vacante__empresa';
        empresa.textContent = vacante.empresa;

        const datos = document.createElement('p');
        datos.className = 'vacante__datos';
        datos.append(crearEtiqueta(vacante.area), ' ', crearEtiqueta(vacante.modalidad));
        if (vacante.postulado) {
            datos.append(' ', crearEtiqueta('Ya te postulaste', 'etiqueta--aceptada'));
        }

        const enlace = document.createElement('a');
        enlace.className = 'boton boton--secundario';
        enlace.href = 'vacante.php?id=' + encodeURIComponent(vacante.id);
        enlace.textContent = 'Ver detalle';

        tarjeta.append(titulo, empresa, datos, enlace);
        return tarjeta;
    }

    async function buscar() {
        const parametros = new URLSearchParams(new FormData(buscador));
        estado.textContent = 'Buscando…';

        try {
            const respuesta = await fetch('api.php?' + parametros.toString());

            if (respuesta.status === 401) {
                estado.textContent = 'Tu sesión terminó. Vuelve a iniciar sesión.';
                window.location.href = 'login.php';
                return;
            }
            if (!respuesta.ok) {
                estado.textContent = 'No se pudo buscar (error ' + respuesta.status + '). Inténtalo de nuevo.';
                return;
            }

            const datos = await respuesta.json();
            resultados.replaceChildren(...datos.vacantes.map(crearTarjeta));

            if (datos.total_activas === 0) {
                estado.textContent = 'Todavía no hay vacantes publicadas. Vuelve pronto.';
            } else if (datos.vacantes.length === 0) {
                estado.textContent = 'Sin resultados para tu búsqueda. Prueba con otras palabras o quita algún filtro.';
            } else {
                estado.textContent = datos.vacantes.length + ' vacante(s) encontrada(s).';
            }

            // La URL refleja la búsqueda: se puede recargar o compartir.
            history.replaceState(null, '', 'vacantes.php?' + parametros.toString());
        } catch (error) {
            estado.textContent = 'Sin conexión con el servidor. Revisa tu internet.';
        }
    }

    // Enviar el formulario ya no recarga la página.
    buscador.addEventListener('submit', function (evento) {
        evento.preventDefault();
        buscar();
    });

    // Los filtros buscan en cuanto cambian.
    buscador.querySelectorAll('select').forEach(function (select) {
        select.addEventListener('change', buscar);
    });

    // El texto busca 400 ms después de que la persona deja de escribir.
    document.getElementById('q').addEventListener('input', function () {
        clearTimeout(espera);
        espera = setTimeout(buscar, 400);
    });
}
