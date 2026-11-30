<h2>Servicios</h2>
<?php
buscar('servicios', ['nombre' => 'Nombre']);
?>
<table>
    <tr>
        <th>Id</th>
        <th>Descripción (nombre)</th>
        <th>Duración (min)</th>
        <th>Precio (€)</th>
        <th>Acción</th>
    </tr>
    <?php foreach (consulta('SELECT * FROM servicio WHERE `Descripción` LIKE ? ORDER BY `Descripción`', ['%' . ($_GET['q'] ?? '') . '%']) as $s): ?>
        <tr>
            <td><?= e($s['Id']) ?></td>
            <td><?= e($s['Descripción']) ?></td>
            <td><?= e($s['Duración']) ?></td>
            <td><?= e($s['Precio']) ?></td>
            <td>
                <a href="index.php?seccion=servicios&editar=<?= $s['Id'] ?>">Modificar</a>
            </td>
        </tr>
        <?php
        endforeach;
        ?></table>
        <?php
        $s = consulta('SELECT * FROM servicio WHERE Id=?', [(int)($_GET['editar'] ?? 0)])->fetch();
        ?>
        <h3><?= $s ? 'Modificar servicio':'Nuevo servicio' ?></h3>
        <form method="post">
            <input type="hidden" name="id" value="<?= e($s['Id'] ?? 0) ?>">
            <?php
            campo('Descripción', 'text', $s['Descripción'] ?? '');
            campo('Duración', 'number', $s['Duración'] ?? '');
            ?>
            <label>Precio<input type="number" step="0.01" min="0" name="Precio" required value="<?= e($s['Precio'] ?? '') ?>">
            </label>
            <button>Guardar</button>
            <a href="index.php?seccion=servicios">Cancelar</a>
        </form>
