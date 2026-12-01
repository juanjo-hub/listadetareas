<?php
class TareaUrgente extends Tarea
{
    public function getEtiqueta(): string
    {
        return '[URGENTE] ' . $this->texto;
    }

    public function getTipo(): string
    {
        return 'urgente';
    }
}
