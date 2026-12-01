<?php
interface Almacen
{
    public function cargar(): array;

    public function guardar(array $tareas): void;
}
