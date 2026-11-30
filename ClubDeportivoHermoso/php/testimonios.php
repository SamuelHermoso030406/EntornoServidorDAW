<h2>Testimonios</h2>
<?php foreach (consulta('SELECT t.*,s.Nombre FROM testimonio t JOIN socio s ON t.Autor=s.Id ORDER BY t.fecha DESC,t.Id DESC') as $t): ?>
    <article>
        <h3><?= e($t['Nombre']) ?></h3>
        <small>Testimonio <?= e($t['Id']) ?> · Socio <?= e($t['Autor']) ?> · <?= e($t['fecha']) ?></small>
        <p><?= e($t['Contenido']) ?></p>
    </article>
    <?php
    endforeach;
    ?>
    <h3>Nuevo testimonio</h3>
    <form method="post">
        <?php
        selector('Autor', consulta('SELECT Id,Nombre FROM socio ORDER BY Nombre'), 'Id', 'Nombre');
        campo('fecha', 'date', date('Y-m-d'));
        ?>
        <label>Contenido<textarea name="Contenido" required>
        </textarea>
    </label>
    <button>Guardar</button>
</form>
