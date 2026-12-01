<?php
require_once __DIR__ . '/src/Tarea.php';
require_once __DIR__ . '/src/TareaUrgente.php';
require_once __DIR__ . '/src/Almacen.php';
require_once __DIR__ . '/src/AlmacenJson.php';

$tarea1 = new Tarea(1, 'Comprar pan');
$tarea1->marcarHecha();

$tarea2 = new TareaUrgente(2, 'Pagar la luz');

$almacen = new AlmacenJson(__DIR__ . '/tareas.json');
$almacen->guardar([$tarea1, $tarea2]);

$tareas = $almacen->cargar();

foreach ($tareas as $tarea) {
    $estado = $tarea->estaHecha() ? 'hecha' : 'pendiente';
    echo $tarea->getId() . ' - ' . $tarea->getEtiqueta() . ' (' . $estado . ")\n";
}
