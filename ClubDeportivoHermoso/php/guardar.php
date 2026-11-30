<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $id = (int)($_POST['id'] ?? 0);
        switch ($seccion) {
            case 'socios':
            $actual = $id ? consulta('SELECT Foto,password FROM socio WHERE Id=?', [$id])->fetch() : null;
            $imagen = foto('Foto', $actual['Foto'] ?? 'imagenes/socio.svg');
            $clave = $_POST['password'] !== '' ? password_hash($_POST['password'], PASSWORD_DEFAULT) : ($actual['password'] ?? '');
            if (!$clave) throw new Exception('Introduce una contraseña.');
            $datos = [$_POST['Nombre'], $_POST['Edad'], $_POST['usuario'], $clave, $_POST['Teléfono'], $imagen];
            if ($id) consulta('UPDATE socio SET Nombre=?,Edad=?,usuario=?,password=?,`Teléfono`=?,Foto=? WHERE Id=?', [...$datos, $id]);
            else consulta('INSERT INTO socio (Nombre,Edad,usuario,password,`Teléfono`,Foto) VALUES (?,?,?,?,?,?)', $datos);
            break;
            case 'servicios':
            $datos = [$_POST['Descripción'], $_POST['Duración'], $_POST['Precio']];
            if ($id) consulta('UPDATE servicio SET `Descripción`=?,`Duración`=?,Precio=? WHERE Id=?', [...$datos, $id]);
            else consulta('INSERT INTO servicio (`Descripción`,`Duración`,Precio) VALUES (?,?,?)', $datos);
            break;
            case 'testimonios':
            consulta('INSERT INTO testimonio (Autor,Contenido,fecha) VALUES (?,?,?)', [$_POST['Autor'], $_POST['Contenido'], $_POST['fecha']]);
            break;
            case 'noticias':
            consulta('INSERT INTO noticia (Titulo,Contenido,Imagen,`Fecha publicación`) VALUES (?,?,?,?)', [$_POST['Titulo'], $_POST['Contenido'], foto('Imagen', 'imagenes/noticia.svg'), $_POST['Fecha_publicación']]);
            break;
            case 'citas':
            if (isset($_POST['cancelar'])) {
                // Solo se permite cancelar y borrar desde el día anterior.
                $n = consulta('DELETE FROM citas WHERE socio=? AND servicio=? AND Fecha=? AND Hora=? AND Fecha>?', [$_POST['socio'], $_POST['servicio'], $_POST['Fecha'], $_POST['Hora'], date('Y-m-d')])->rowCount();
                if (!$n) throw new Exception('Solo se pueden cancelar citas futuras.');
            }
            else {
                if ($_POST['Fecha'] < date('Y-m-d') || ($_POST['Fecha'] === date('Y-m-d') && $_POST['Hora'] < date('H:i'))) throw new Exception('No se permiten citas pasadas.');
                if (consulta('SELECT socio FROM citas WHERE socio=? AND Fecha=? AND Hora=?', [$_POST['socio'], $_POST['Fecha'], $_POST['Hora']])->fetch()) throw new Exception('El socio ya tiene una cita a esa hora.');
                consulta('INSERT INTO citas (socio,servicio,Fecha,Hora) VALUES (?,?,?,?)', [$_POST['socio'], $_POST['servicio'], $_POST['Fecha'], $_POST['Hora']]);
            }
            break;
        }
        $_SESSION['mensaje'] = 'Operación realizada correctamente.';
    }
    catch (PDOException $ex) {
        $_SESSION['mensaje'] = 'No se pudo guardar: comprueba los datos y que no estén duplicados.';
    }
    catch (Exception $ex) {
        $_SESSION['mensaje'] = $ex->getMessage();
    }
    header('Location: index.php?seccion=' . $seccion);
    exit;
}
