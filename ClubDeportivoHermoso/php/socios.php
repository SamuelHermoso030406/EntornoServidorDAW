<h2>Socios</h2>
<?php
buscar('socios', ['Nombre' => 'Nombre', 'Teléfono' => 'Teléfono']);
$por = ($_GET['por'] ?? '') === 'Teléfono' ? 'Teléfono':'Nombre';
$filas = consulta("SELECT Id,Nombre,Edad,usuario,`Teléfono`,Foto FROM socio WHERE `$por` LIKE ? ORDER BY Nombre", ['%' . ($_GET['q'] ?? '') . '%']);
?>
<table>
    <tr>
        <th>Foto</th>
        <th>Id</th>
        <th>Nombre</th>
        <th>Edad</th>
        <th>Usuario</th>
        <th>Teléfono</th>
        <th>Contraseña</th>
        <th>Acción</th>
    </tr>
    <?php foreach ($filas as $s): ?>
        <tr>
            <td>
                <img class="mini" src="<?= e($s['Foto']) ?>" alt="Foto">
            </td>
            <td><?= e($s['Id']) ?></td>
            <td><?= e($s['Nombre']) ?></td>
            <td><?= e($s['Edad']) ?></td>
            <td><?= e($s['usuario']) ?></td>
            <td><?= e($s['Teléfono']) ?></td>
            <td>Protegida</td>
            <td>
                <a href="index.php?seccion=socios&editar=<?= $s['Id'] ?>">Modificar</a>
            </td>
        </tr>
        <?php
        endforeach;
        ?></table>
        <?php
        $s = consulta('SELECT Id,Nombre,Edad,usuario,`Teléfono` FROM socio WHERE Id=?', [(int)($_GET['editar'] ?? 0)])->fetch();
        ?>
        <h3><?= $s ? 'Modificar socio':'Nuevo socio' ?></h3>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= e($s['Id'] ?? 0) ?>">
            <?php
            campo('Nombre', 'text', $s['Nombre'] ?? '');
            campo('Edad', 'number', $s['Edad'] ?? '');
            campo('usuario', 'text', $s['usuario'] ?? '');
            campo('password', 'password', '', !$s);
            campo('Teléfono', 'tel', $s['Teléfono'] ?? '');
            ?>
            <label>Foto<input type="file" name="Foto" accept="image/*">
            </label>
            <button>Guardar</button>
            <a href="index.php?seccion=socios">Cancelar</a>
        </form>
