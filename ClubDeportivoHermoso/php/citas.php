<h2>Calendario de citas</h2>
<?php
$mes = $_GET['mes'] ?? date('Y-m');
if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $mes)) $mes = date('Y-m');
$inicio = new DateTime($mes . '-01');
$fin = (clone $inicio)->modify('+1 month');
$anterior = (clone $inicio)->modify('-1 month')->format('Y-m');
$cuentas = consulta('SELECT Fecha,COUNT(*) AS total FROM citas WHERE Fecha>=? AND Fecha<? GROUP BY Fecha', [$inicio->format('Y-m-d'), $fin->format('Y-m-d')])->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<p>
    <a href="index.php?seccion=citas&mes=<?= $anterior ?>">Anterior</a> | <strong><?= e($mes) ?></strong> | <a href="index.php?seccion=citas&mes=<?= $fin->format('Y-m') ?>">Siguiente</a>
</p>
<form method="get">
    <input type="hidden" name="seccion" value="citas">
    <input type="month" name="mes" value="<?= e($mes) ?>">
    <button>Ir al mes</button>
</form>
<table class="calendario">
    <tr><?php
        foreach (['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'] as $d) echo '<th>' . $d . '</th>';
        ?></tr>
        <tr>
            <?php
            $pos = (int)$inicio->format('N') - 1;
            for ($i = 0; $i < $pos; $i++) echo '<td></td>';
            for ($dia = 1; $dia <= (int)$inicio->format('t'); $dia++) {
                if ($pos === 7) {
                    echo '</tr><tr>';
                    $pos = 0;
                }
                $fecha = $mes . '-' . str_pad($dia, 2, '0', STR_PAD_LEFT);
                $cantidad = $cuentas[$fecha] ?? 0;
                echo '<td class="' . ($cantidad ? 'ocupado':'') . '"><a href="index.php?seccion=citas&mes=' . $mes . '&dia=' . $fecha . '">' . $dia . '</a>' . ($cantidad ? '<small>' . $cantidad . ' cita(s)</small>':'') . '</td>';
                $pos++;
            }
            while ($pos++ < 7) echo '<td></td>';
            ?>
        </tr>
    </table>
    <h3>Buscar citas</h3><?php
    buscar('citas', ['s.Nombre' => 'Socio', 'v.Descripción' => 'Servicio', 'c.Fecha' => 'Fecha (AAAA-MM-DD)']);
    ?>
    <?php
    $sql = 'SELECT c.*,s.Nombre,s.`Teléfono`,v.`Descripción` FROM citas c JOIN socio s ON c.socio=s.Id JOIN servicio v ON c.servicio=v.Id';
    if (isset($_GET['dia'])) {
        $sql .= ' WHERE c.Fecha=?';
        $datos = [$_GET['dia']];
    }
    elseif (isset($_GET['q'])) {
        $por = $_GET['por'] ?? '';
        $columnas = ['s.Nombre' => 's.Nombre', 'v.Descripción' => 'v.`Descripción`', 'c.Fecha' => 'c.Fecha'];
        $col = $columnas[$por] ?? 's.Nombre';
        $sql .= " WHERE $col LIKE ?";
        $datos = ['%' . $_GET['q'] . '%'];
    }
    else {
        $sql .= ' WHERE c.Fecha>=? AND c.Fecha<?';
        $datos = [$inicio->format('Y-m-d'), $fin->format('Y-m-d')];
    }
    ?>
    <h3>Citas <?= e($_GET['dia'] ?? (isset($_GET['q']) ? 'encontradas':$mes)) ?></h3>
    <table>
        <tr>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Socio</th>
            <th>Teléfono</th>
            <th>Servicio</th>
            <th>Acción</th>
        </tr>
        <?php foreach (consulta($sql . ' ORDER BY c.Fecha,c.Hora', $datos) as $c): ?>
            <tr>
                <td><?= e($c['Fecha']) ?></td>
                <td><?= e($c['Hora']) ?></td>
                <td><?= e($c['Nombre']) ?></td>
                <td><?= e($c['Teléfono']) ?></td>
                <td><?= e($c['Descripción']) ?></td>
                <td>
                    <?php if ($c['Fecha'] > date('Y-m-d')): ?><form method="post" onsubmit="return confirm('¿Cancelar y borrar esta cita?')">
                    <?php
                    foreach (['socio', 'servicio', 'Fecha', 'Hora'] as $k) echo '<input type="hidden" name="' . $k . '" value="' . e($c[$k]) . '">';
                    ?>
                    <button name="cancelar" value="1">Cancelar y borrar</button>
                </form><?php
                else: ?>No cancelable<?php endif;
                ?></td>
            </tr>
            <?php
            endforeach;
            ?></table>
            <h3>Nueva cita</h3>
            <form method="post">
                <?php
                selector('socio', consulta('SELECT Id,Nombre FROM socio ORDER BY Nombre'), 'Id', 'Nombre');
                selector('servicio', consulta('SELECT Id,`Descripción` FROM servicio ORDER BY `Descripción`'), 'Id', 'Descripción');
                campo('Fecha', 'date', date('Y-m-d'));
                campo('Hora', 'time');
                ?>
                <button>Guardar</button>
            </form>
