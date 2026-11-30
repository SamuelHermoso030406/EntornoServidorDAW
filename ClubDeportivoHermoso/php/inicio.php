<h2>Últimas noticias</h2>
<?php
foreach (consulta('SELECT * FROM noticia WHERE `Fecha publicación`<=? ORDER BY `Fecha publicación` DESC, Id DESC LIMIT 3', [date('Y-m-d')]) as $n) noticia($n);
$t = consulta('SELECT t.Id,t.Contenido,s.Nombre FROM testimonio t JOIN socio s ON s.Id=t.Autor WHERE t.Id<>? ORDER BY RAND() LIMIT 1', [$_SESSION['testimonio'] ?? 0])->fetch();
if (!$t) $t = consulta('SELECT t.Id,t.Contenido,s.Nombre FROM testimonio t JOIN socio s ON s.Id=t.Autor LIMIT 1')->fetch();
?>
<h2>Testimonio de un socio</h2>
<?php
if ($t): $_SESSION['testimonio'] = $t['Id'];
?>
<p><?= e($t['Contenido']) ?> — <?= e($t['Nombre']) ?></p>
<?php
endif;
?>
<h2>Contacto</h2>
<form>
    <label>Nombre<input>
    </label>
    <label>Correo<input type="email">
    </label>
    <label>Mensaje<textarea>
    </textarea>
</label>
<button type="button">Enviar (demostración)</button>
</form>
