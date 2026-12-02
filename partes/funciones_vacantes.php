<?php
/*
 * Consultas que usan varias páginas: catálogos, validación y búsqueda de vacantes.
 * Se escriben una sola vez aquí para que vacantes.php y api.php den el mismo resultado.
 */

// Devuelve las filas de un catálogo (areas o modalidades) ordenadas por nombre.
function leer_catalogo(mysqli $conexion, string $tabla): array
{
    // El nombre de una tabla no se puede pasar con bind_param: se valida contra una lista fija.
    if (!in_array($tabla, ['areas', 'modalidades'], true)) {
        return [];
    }
    $resultado = $conexion->query("SELECT id, nombre FROM $tabla ORDER BY nombre");
    return $resultado->fetch_all(MYSQLI_ASSOC);
}

// true si el id existe en el catálogo indicado.
function existe_en_catalogo(array $catalogo, int $id): bool
{
    foreach ($catalogo as $fila) {
        if ((int) $fila['id'] === $id) {
            return true;
        }
    }
    return false;
}

// Valida los datos del formulario de vacante. Devuelve [datos limpios, lista de errores].
function validar_vacante(array $entrada, array $areas, array $modalidades): array
{
    $datos = [
        'titulo'       => trim($entrada['titulo'] ?? ''),
        'descripcion'  => trim($entrada['descripcion'] ?? ''),
        'area_id'      => (int) ($entrada['area_id'] ?? 0),
        'modalidad_id' => (int) ($entrada['modalidad_id'] ?? 0),
        'activa'       => isset($entrada['activa']) ? 1 : 0,
    ];
    $errores = [];

    $largo_titulo = mb_strlen($datos['titulo']);
    if ($largo_titulo < 5 || $largo_titulo > 150) {
        $errores[] = 'El título debe tener entre 5 y 150 caracteres.';
    }
    if (mb_strlen($datos['descripcion']) < 20) {
        $errores[] = 'Describe la vacante con al menos 20 caracteres.';
    }
    if (!existe_en_catalogo($areas, $datos['area_id'])) {
        $errores[] = 'Elige un área válida.';
    }
    if (!existe_en_catalogo($modalidades, $datos['modalidad_id'])) {
        $errores[] = 'Elige una modalidad válida.';
    }

    return [$datos, $errores];
}

// Cuántas vacantes activas hay en total (sirve para distinguir "sin datos" de "sin resultados").
function contar_vacantes_activas(mysqli $conexion): int
{
    $resultado = $conexion->query('SELECT COUNT(*) FROM vacantes WHERE activa = 1');
    return (int) $resultado->fetch_row()[0];
}

/*
 * Búsqueda de vacantes activas por texto + filtros opcionales de área y modalidad.
 * La consulta se arma por piezas: solo se agrega cada condición si el filtro trae valor.
 */
function buscar_vacantes(mysqli $conexion, string $texto, int $area_id, int $modalidad_id): array
{
    $sql = 'SELECT v.id, v.titulo, v.descripcion, v.creada_en,
                   a.nombre AS area, m.nombre AS modalidad,
                   u.nombre_empresa AS empresa
            FROM vacantes v
            JOIN areas a ON a.id = v.area_id
            JOIN modalidades m ON m.id = v.modalidad_id
            JOIN usuarios u ON u.id = v.empresa_id
            WHERE v.activa = 1';
    $tipos = '';
    $valores = [];

    if ($texto !== '') {
        // % y _ son comodines de LIKE: se escapan para buscarlos como texto normal.
        $patron = '%' . addcslashes($texto, '%_\\') . '%';
        $sql .= ' AND (v.titulo LIKE ? OR v.descripcion LIKE ? OR u.nombre_empresa LIKE ?)';
        $tipos .= 'sss';
        array_push($valores, $patron, $patron, $patron);
    }
    if ($area_id > 0) {
        $sql .= ' AND v.area_id = ?';
        $tipos .= 'i';
        $valores[] = $area_id;
    }
    if ($modalidad_id > 0) {
        $sql .= ' AND v.modalidad_id = ?';
        $tipos .= 'i';
        $valores[] = $modalidad_id;
    }
    $sql .= ' ORDER BY v.creada_en DESC LIMIT 50';

    $consulta = $conexion->prepare($sql);
    if ($tipos !== '') {
        $consulta->bind_param($tipos, ...$valores);
    }
    $consulta->execute();
    $filas = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
    $consulta->close();

    return $filas;
}
