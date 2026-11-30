<?php
session_start();
require 'php/conexion.php';
require 'php/funciones.php';
$seccion = $_GET['seccion'] ?? 'inicio';
if (!in_array($seccion, ['inicio', 'socios', 'servicios', 'testimonios', 'noticias', 'citas'])) $seccion = 'inicio';
require 'php/guardar.php';
cabecera();
if (isset($_SESSION['mensaje'])) {
    echo '<p class="mensaje">' . e($_SESSION['mensaje']) . '</p>';
    unset($_SESSION['mensaje']);
}
require 'php/' . $seccion . '.php';
pie();
