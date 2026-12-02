<?php
class AlmacenJson implements Almacen
{
    private string $archivo;

    public function __construct(string $archivo)
    {
        $this->archivo = $archivo;
    }

    public function guardar(array $tareas): void
    {
        $datos = [];
        foreach ($tareas as $tarea) {
            $datos[] = $tarea->toArray();
        }

        $json = json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        file_put_contents($this->archivo, $json);
    }

    public function cargar(): array
    {
        if (!file_exists($this->archivo)) {
            return [];
        }

        $texto = file_get_contents($this->archivo);
        $datos = json_decode($texto, true);

        if (!is_array($datos)) {
            return [];
        }

        $tareas = [];
        foreach ($datos as $fila) {
            if ($fila['tipo'] === 'urgente') {
                $tareas[] = new TareaUrgente($fila['id'], $fila['texto'], $fila['hecha']);
            } elseif ($fila['tipo'] === 'fecha') {
                $tareas[] = new TareaConFecha($fila['id'], $fila['texto'], $fila['fechaLimite'], $fila['hecha']);
            } else {
                $tareas[] = new Tarea($fila['id'], $fila['texto'], $fila['hecha']);
            }
        }

        return $tareas;
    }
}
