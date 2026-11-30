<?php
// Todas las consultas pasan por esta función.
function consulta($sql, $datos = []) {
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($datos);
    return $stmt;
}
function e($texto) {
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}
function campo($nombre, $tipo = 'text', $valor = '', $obligatorio = true) {
    echo '<label>' . e($nombre) . '<input name="' . e($nombre) . '" type="' . e($tipo) . '" value="' . e($valor) . '" ' . ($obligatorio ? 'required':'') . '></label>';
}
function selector($nombre, $filas, $clave, $texto) {
    echo '<label>' . e($nombre) . '<select name="' . e($nombre) . '" required><option value="">Seleccionar</option>';
    foreach ($filas as $fila) echo '<option value="' . e($fila[$clave]) . '">' . e($fila[$texto]) . '</option>';
    echo '</select></label>';
}
function foto($campo, $anterior) {
    if (empty($_FILES[$campo]['name'])) return $anterior;
    $archivo = $_FILES[$campo];
    $tipos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $tipo = mime_content_type($archivo['tmp_name']);
    if ($archivo['error'] !== UPLOAD_ERR_OK || !isset($tipos[$tipo])) throw new Exception('Imagen no válida.');
    $ruta = 'imagenes/' . uniqid() . '.' . $tipos[$tipo];
    if (!move_uploaded_file($archivo['tmp_name'], $ruta)) throw new Exception('No se pudo guardar la imagen.');
    return $ruta;
}
function cabecera() {
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Club Deportivo Hermoso</title><link rel="stylesheet" href="css/estilo.css"></head><body><header><h1>Club Deportivo Hermoso</h1><nav>';
    foreach (['inicio', 'socios', 'servicios', 'testimonios', 'noticias', 'citas'] as $s) echo '<a href="index.php?seccion=' . $s . '">' . ucfirst($s) . '</a> ';
    echo '</nav></header><main>';
}
function pie() {
    echo '</main><footer>Club Deportivo Hermoso · Gestión del club</footer></body></html>';
}
function noticia($n, $completa = false) {
    echo '<article><img class="noticia" src="' . e($n['Imagen']) . '" alt="Imagen de noticia"><h3>' . e($n['Titulo']) . '</h3><small>' . e($n['Fecha publicación']) . '</small><p>' . nl2br(e($completa ? $n['Contenido']:mb_substr($n['Contenido'], 0, 150) . '…')) . '</p>';
    if (!$completa) echo '<a href="index.php?seccion=noticias&id=' . e($n['Id']) . '">Leer más</a>';
    echo '</article>';
}
function buscar($seccion, $opciones) {
    echo '<form method="get"><input type="hidden" name="seccion" value="' . e($seccion) . '"><select name="por">';
    foreach ($opciones as $k => $v) echo '<option value="' . e($k) . '" ' . (($_GET['por'] ?? '') === $k ? 'selected':'') . '>' . e($v) . '</option>';
    echo '</select><input name="q" value="' . e($_GET['q'] ?? '') . '" placeholder="Buscar"><button>Buscar</button> <a href="index.php?seccion=' . e($seccion) . '">Ver todos</a></form>';
}
