<?php

declare(strict_types=1);

/** Fórmula 4: cada campeonato nacional puede tener su propio país. */
class F4 extends Monoplaza
{
    private const NUMERO_PILOTOS = 30;

    public string $pais;

    public function __construct(
        string $nombrePiloto,
        string $nacionalidad,
        int $numeroMonoplaza,
        string $escuderia,
        string $pais,
        int $puntos = 0
    ) {
        parent::__construct($nombrePiloto, $nacionalidad, $numeroMonoplaza, $escuderia, $puntos);

        if (trim($pais) === '') {
            throw new InvalidArgumentException('El país de la categoría F4 no puede estar vacío.');
        }

        $this->pais = $pais;
    }

    public function getCategoria(): string
    {
        return 'F4';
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
        return false;
    }

    protected function crearSiguiente(
        ?bool $tienePuntosSuperlicencia,
        ?string $datoCategoria
    ): ?Monoplaza {
        return new F3(
            $this->nombrePiloto,
            $this->nacionalidad,
            $this->numeroMonoplaza,
            $this->escuderia,
            $this->exigirDatoCategoria($datoCategoria),
            $this->puntos
        );
    }
}
