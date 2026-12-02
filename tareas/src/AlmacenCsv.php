<?php
class AlmacenCsv implements Almacen
{
    private string $archivo;

    public function __construct(string $archivo)
    {
        $this->archivo = $archivo;
    }

    public function guardar(array $tareas): void
    {
        $f = fopen($this->archivo, 'w');

        foreach ($tareas as $tarea) {
            $datos = $tarea->toArray();
            $fila = [
                $datos['id'],
                $datos['texto'],
                $datos['hecha'] ? 1 : 0,
                $datos['tipo'],
                $datos['fechaLimite'] ?? '',
            ];
            fputcsv($f, $fila, ',', '"', '');
        }

        fclose($f);
    }

    public function cargar(): array
    {
        if (!file_exists($this->archivo)) {
            return [];
        }

        $tareas = [];
        $f = fopen($this->archivo, 'r');

        while (($fila = fgetcsv($f, null, ',', '"', '')) !== false) {
            if (count($fila) < 5) {
                continue;
            }

            $id = (int) $fila[0];
            $texto = $fila[1];
            $hecha = $fila[2] === '1';
            $tipo = $fila[3];
            $fechaLimite = $fila[4];

            if ($tipo === 'urgente') {
                $tareas[] = new TareaUrgente($id, $texto, $hecha);
            } elseif ($tipo === 'fecha') {
                $tareas[] = new TareaConFecha($id, $texto, $fechaLimite, $hecha);
            } else {
                $tareas[] = new Tarea($id, $texto, $hecha);
            }
        }

        fclose($f);

        return $tareas;
    }
}
