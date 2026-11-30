<h2>Noticias</h2>
<?php if (isset($_GET['id'])): ?>
    <?php
    $n = consulta('SELECT * FROM noticia WHERE Id=?', [(int)$_GET['id']])->fetch();
    if ($n) noticia($n, true);
    else echo 'Noticia no encontrada.';
    ?>
    <a href="index.php?seccion=noticias">Volver</a>
    <?php else:
    $total = (int)consulta('SELECT COUNT(*) FROM noticia')->fetchColumn();
    $paginas = max(1, (int)ceil($total / 4));
    $pagina = max(1, min($paginas, (int)($_GET['pagina'] ?? 1)));
    // LIMIT y OFFSET deben enlazarse como enteros.
    $stmt = $pdo->prepare('SELECT * FROM noticia ORDER BY `Fecha publicación` DESC,Id DESC LIMIT 4 OFFSET ?');
    $stmt->bindValue(1, ($pagina - 1) * 4, PDO::PARAM_INT);
    $stmt->execute();
    foreach ($stmt as $n) noticia($n);
    for ($i = 1; $i <= $paginas; $i++) echo $i === $pagina ? ' <strong>' . $i . '</strong> ':' <a href="index.php?seccion=noticias&pagina=' . $i . '">' . $i . '</a> ';
    ?>
    <h3>Nueva noticia</h3>
    <form method="post" enctype="multipart/form-data">
        <?php
        campo('Titulo');
        campo('Fecha publicación', 'date', date('Y-m-d'));
        ?>
        <label>Contenido<textarea name="Contenido" required>
        </textarea>
    </label>
    <label>Imagen<input type="file" name="Imagen" accept="image/*">
    </label>
    <button>Guardar</button>
</form>
<?php
endif;
?>