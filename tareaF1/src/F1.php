<?php

declare(strict_types=1);

/** Fórmula 1: es la categoría superior de este ejercicio. */
class F1 extends Monoplaza
{
    private const NUMERO_PILOTOS = 22;

    public string $patrocinadorPrincipal;

    public function __construct(
        string $nombrePiloto,
        string $nacionalidad,
        int $numeroMonoplaza,
        string $escuderia,
        string $patrocinadorPrincipal,
        int $puntos = 0
    ) {
        parent::__construct($nombrePiloto, $nacionalidad, $numeroMonoplaza, $escuderia, $puntos);

        if (trim($patrocinadorPrincipal) === '') {
            throw new InvalidArgumentException('El patrocinador principal no puede estar vacío.');
        }

        $this->patrocinadorPrincipal = $patrocinadorPrincipal;
    }

    public function getCategoria(): string
    {
        return 'F1';
    }

    protected function getNumeroPilotos(): int
    {
        return self::NUMERO_PILOTOS;
    }

    protected function getTablaPuntos(): array
    {
        return [1 => 25, 2 => 18, 3 => 15, 4 => 12, 5 => 10, 6 => 8, 7 => 6, 8 => 4, 9 => 2, 10 => 1];
    }

    protected function permitePuntoVueltaRapida(): bool
    {
        return true;
    }

    /** No existe otra categoría por encima de F1 en el ejercicio. */
    protected function crearSiguiente(
        ?bool $tienePuntosSuperlicencia,
        ?string $datoCategoria
    ): ?Monoplaza {
        return null;
    }
}
