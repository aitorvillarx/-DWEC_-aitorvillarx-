<?php

declare(strict_types=1);

/** Fórmula 3: además de los datos comunes, guarda el nombre de la academia. */
class F3 extends Monoplaza
{
    private const NUMERO_PILOTOS = 30;

    public string $academia;

    public function __construct(
        string $nombrePiloto,
        string $nacionalidad,
        int $numeroMonoplaza,
        string $escuderia,
        string $academia,
        int $puntos = 0
    ) {
        parent::__construct($nombrePiloto, $nacionalidad, $numeroMonoplaza, $escuderia, $puntos);

        if (trim($academia) === '') {
            throw new InvalidArgumentException('El nombre de la academia no puede estar vacío.');
        }

        $this->academia = $academia;
    }

    public function getCategoria(): string
    {
        return 'F3';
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
        return false;
    }

    protected function crearSiguiente(
        ?bool $tienePuntosSuperlicencia,
        ?string $datoCategoria
    ): ?Monoplaza {
        return new F2(
            $this->nombrePiloto,
            $this->nacionalidad,
            $this->numeroMonoplaza,
            $this->escuderia,
            $tienePuntosSuperlicencia ?? false,
            $this->puntos
        );
    }
}
