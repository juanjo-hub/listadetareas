<?php
require_once __DIR__ . '/src/Tarea.php';
require_once __DIR__ . '/src/TareaUrgente.php';
require_once __DIR__ . '/src/Almacen.php';
require_once __DIR__ . '/src/AlmacenJson.php';

$almacen = new AlmacenJson(__DIR__ . '/tareas.json');
$tareas = $almacen->cargar();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de tareas</title>
</head>
<body>
    <h1>Lista de tareas</h1>

    <ul>
        <?php foreach ($tareas as $tarea): ?>
            <li><?= htmlspecialchars($tarea->getEtiqueta()) ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
