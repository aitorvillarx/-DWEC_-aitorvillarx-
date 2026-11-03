<?php

declare(strict_types=1);

/** Fórmula 2: el atributo indica si el piloto ya puede optar a F1. */
class F2 extends Monoplaza
{
    private const NUMERO_PILOTOS = 24;

    public bool $tienePuntosSuperlicencia;

    public function __construct(
        string $nombrePiloto,
        string $nacionalidad,
        int $numeroMonoplaza,
        string $escuderia,
        bool $tienePuntosSuperlicencia,
        int $puntos = 0
    ) {
        parent::__construct($nombrePiloto, $nacionalidad, $numeroMonoplaza, $escuderia, $puntos);
        $this->tienePuntosSuperlicencia = $tienePuntosSuperlicencia;
    }

    public function getCategoria(): string
    {
        return 'F2';
    }

    protected function getNumeroPilotos(): int
    {
        return self::NUMERO_PILOTOS;
    }

    protected function getTablaPuntos(): array
    {
        return [1 => 10, 2 => 8, 3 => 7, 4 => 6, 5 => 5, 6 => 4, 7 => 3, 8 => 2, 9 => 1];
    }

    protected function permitePuntoVueltaRapida(): bool
    {
        return true;
    }

    /** En F2 se usa el dato guardado en el piloto, no uno distinto pasado por error. */
    protected function puedeSubir(?bool $tienePuntosSuperlicencia): bool
    {
        return $this->tienePuntosSuperlicencia;
    }

    protected function crearSiguiente(
        ?bool $tienePuntosSuperlicencia,
        ?string $datoCategoria
    ): ?Monoplaza {
        return new F1(
            $this->nombrePiloto,
            $this->nacionalidad,
            $this->numeroMonoplaza,
            $this->escuderia,
            $this->exigirDatoCategoria($datoCategoria),
            $this->puntos
        );
    }
}
