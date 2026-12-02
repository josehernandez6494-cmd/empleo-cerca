<?php
/*
 * Carpeta de los CV: FUERA de la carpeta pública del sitio.
 * Si estuviera dentro, cualquiera podría descargar un CV adivinando su URL.
 * En DomCloud el sitio vive en ~/public_html, así que los CV quedan en ~/empleocerca_cv.
 * Los CV solo se entregan a través de cv.php, que revisa los permisos.
 */
define('CARPETA_CV', dirname(__DIR__, 2) . '/empleocerca_cv');
define('CV_TAMANO_MAXIMO', 2 * 1024 * 1024); // 2 MB

/*
 * Valida y guarda el PDF subido. Devuelve [nombre_archivo_guardado, error].
 * Si todo sale bien, error es null.
 */
function guardar_cv(array $archivo): array
{
    if (($archivo['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return [null, 'Adjunta tu CV en PDF.'];
    }
    if ($archivo['error'] === UPLOAD_ERR_INI_SIZE || $archivo['error'] === UPLOAD_ERR_FORM_SIZE) {
        return [null, 'El CV pesa más de 2 MB.'];
    }
    if ($archivo['error'] !== UPLOAD_ERR_OK) {
        return [null, 'No se pudo subir el archivo. Inténtalo de nuevo.'];
    }
    if ($archivo['size'] > CV_TAMANO_MAXIMO) {
        return [null, 'El CV pesa más de 2 MB.'];
    }

    // El tipo se revisa por el CONTENIDO del archivo, no por su nombre ni por lo que dice el navegador.
    $tipo_real = (new finfo(FILEINFO_MIME_TYPE))->file($archivo['tmp_name']);
    $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
    if ($tipo_real !== 'application/pdf' || $extension !== 'pdf') {
        return [null, 'El CV debe ser un archivo PDF.'];
    }

    if (!is_dir(CARPETA_CV) && !mkdir(CARPETA_CV, 0700, true)) {
        return [null, 'No se pudo preparar la carpeta de CV.'];
    }

    // Nombre aleatorio: el nombre original nunca se usa como ruta.
    $nombre_guardado = bin2hex(random_bytes(16)) . '.pdf';
    if (!move_uploaded_file($archivo['tmp_name'], CARPETA_CV . '/' . $nombre_guardado)) {
        return [null, 'No se pudo guardar el CV.'];
    }

    return [$nombre_guardado, null];
}
