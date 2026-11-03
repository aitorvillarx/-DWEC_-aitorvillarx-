<?php

declare(strict_types=1);

/** Categoría F Academy: la más pequeña de la escala de ascensos. */
class FAcademy extends Monoplaza
{
    private const NUMERO_PILOTOS = 18;

    public int $potenciaMaximaCV;

    public function __construct(
        string $nombrePiloto,
        string $nacionalidad,
        int $numeroMonoplaza,
        string $escuderia,
        int $potenciaMaximaCV,
        int $puntos = 0
    ) {
        parent::__construct($nombrePiloto, $nacionalidad, $numeroMonoplaza, $escuderia, $puntos);

        if ($potenciaMaximaCV < 1) {
            throw new InvalidArgumentException('La potencia máxima del motor debe ser mayor que cero.');
        }

        $this->potenciaMaximaCV = $potenciaMaximaCV;
    }

    public function getCategoria(): string
    {
        return 'FAcademy';
    }

    protected function getNumeroPilotos(): int
    {
        return self::NUMERO_PILOTOS;
    }

    protected function getTablaPuntos(): array
    {
        return [1 => 18, 2 => 15, 3 => 12, 4 => 10, 5 => 8, 6 => 6, 7 => 4, 8 => 2, 9 => 1];
    }

    protected function permitePuntoVueltaRapida(): bool
    {
        return true;
    }

    protected function crearSiguiente(
        ?bool $tienePuntosSuperlicencia,
        ?string $datoCategoria
    ): ?Monoplaza {
        return new F4(
            $this->nombrePiloto,
            $this->nacionalidad,
            $this->numeroMonoplaza,
            $this->escuderia,
            $this->exigirDatoCategoria($datoCategoria),
            $this->puntos
        );
    }
}
