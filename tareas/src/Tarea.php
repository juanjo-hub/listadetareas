<?php
class Tarea
{
    protected int $id;
    protected string $texto;
    protected bool $hecha;

    public function __construct(int $id, string $texto, bool $hecha = false)
    {
        $this->id = $id;
        $this->texto = $texto;
        $this->hecha = $hecha;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTexto(): string
    {
        return $this->texto;
    }

    public function estaHecha(): bool
    {
        return $this->hecha;
    }

    public function marcarHecha(): void
    {
        $this->hecha = true;
    }

    public function getEtiqueta(): string
    {
        return $this->texto;
    }

    public function getTipo(): string
    {
        return 'normal';
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'texto' => $this->texto,
            'hecha' => $this->hecha,
            'tipo' => $this->getTipo(),
        ];
    }
}