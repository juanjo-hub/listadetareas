<?php
require_once __DIR__ . '/src/Tarea.php';
require_once __DIR__ . '/src/TareaUrgente.php';
require_once __DIR__ . '/src/TareaConFecha.php';
require_once __DIR__ . '/src/Almacen.php';
require_once __DIR__ . '/src/AlmacenJson.php';
require_once __DIR__ . '/src/AlmacenCsv.php';

$almacen = new AlmacenCsv(__DIR__ . '/tareas.csv');
$tareas = $almacen->cargar();
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'nueva') {
        $texto = trim($_POST['texto'] ?? '');

        if ($texto === '') {
            $mensaje = 'Escribe el texto de la tarea.';
        } else {
            $maxId = 0;
            foreach ($tareas as $tarea) {
                if ($tarea->getId() > $maxId) {
                    $maxId = $tarea->getId();
                }
            }
            $nuevoId = $maxId + 1;

            $fecha = trim($_POST['fecha'] ?? '');

            if (isset($_POST['urgente'])) {
                $tareas[] = new TareaUrgente($nuevoId, $texto);
            } elseif ($fecha !== '') {
                $tareas[] = new TareaConFecha($nuevoId, $texto, $fecha);
            } else {
                $tareas[] = new Tarea($nuevoId, $texto);
            }

            $almacen->guardar($tareas);
        }
    } elseif ($accion === 'completar') {
        $id = (int) ($_POST['id'] ?? 0);

        foreach ($tareas as $tarea) {
            if ($tarea->getId() === $id) {
                $tarea->marcarHecha();
            }
        }

        $almacen->guardar($tareas);
    } elseif ($accion === 'borrar') {
        $id = (int) ($_POST['id'] ?? 0);

        $restantes = [];
        foreach ($tareas as $tarea) {
            if ($tarea->getId() !== $id) {
                $restantes[] = $tarea;
            }
        }
        $tareas = $restantes;

        $almacen->guardar($tareas);
    }
}

$pendientes = 0;
$hechas = 0;
foreach ($tareas as $tarea) {
    if ($tarea->estaHecha()) {
        $hechas++;
    } else {
        $pendientes++;
    }
}

$filtro = $_GET['filtro'] ?? 'todas';
if ($filtro !== 'pendientes' && $filtro !== 'hechas') {
    $filtro = 'todas';
}

$visibles = [];
foreach ($tareas as $tarea) {
    if ($filtro === 'pendientes' && $tarea->estaHecha()) {
        continue;
    }
    if ($filtro === 'hechas' && !$tarea->estaHecha()) {
        continue;
    }
    $visibles[] = $tarea;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de tareas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Lista de tareas</h1>

    <?php if ($mensaje !== ''): ?>
        <p><?= htmlspecialchars($mensaje) ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="accion" value="nueva">
        <input type="text" name="texto" placeholder="Nueva tarea">
        <input type="date" name="fecha">
        <label>
            <input type="checkbox" name="urgente"> Urgente
        </label>
        <button type="submit">Añadir</button>
    </form>

    <div class="filtros">
        <a href="?filtro=todas" class="<?= $filtro === 'todas' ? 'activo' : '' ?>">Todas (<?= count($tareas) ?>)</a>
        <a href="?filtro=pendientes" class="<?= $filtro === 'pendientes' ? 'activo' : '' ?>">Pendientes (<?= $pendientes ?>)</a>
        <a href="?filtro=hechas" class="<?= $filtro === 'hechas' ? 'activo' : '' ?>">Hechas (<?= $hechas ?>)</a>
    </div>

    <ul>
        <?php foreach ($visibles as $tarea): ?>
            <?php
            $clases = '';
            if ($tarea->estaHecha()) {
                $clases .= ' hecha';
            }
            if ($tarea->getTipo() === 'urgente') {
                $clases .= ' urgente';
            }
            ?>
            <li class="<?= trim($clases) ?>">
                <span class="etiqueta"><?= htmlspecialchars($tarea->getEtiqueta()) ?></span>

                <?php if (!$tarea->estaHecha()): ?>
                    <form method="post">
                        <input type="hidden" name="accion" value="completar">
                        <input type="hidden" name="id" value="<?= $tarea->getId() ?>">
                        <button type="submit" class="boton-hecha">Hecha</button>
                    </form>
                <?php endif; ?>

                <form method="post">
                    <input type="hidden" name="accion" value="borrar">
                    <input type="hidden" name="id" value="<?= $tarea->getId() ?>">
                    <button type="submit" class="boton-borrar">Borrar</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>