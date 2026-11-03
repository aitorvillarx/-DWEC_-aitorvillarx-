<?php

declare(strict_types=1);

/**
 * Datos y reglas que comparten todos los monoplazas.
 *
 * Las clases de cada categoría completan los datos que cambian entre ellas:
 * número de pilotos, tabla de puntos y reglas para subir de categoría.
 */
abstract class Monoplaza
{
    public string $nombrePiloto;
    public string $nacionalidad;
    public int $numeroMonoplaza;
    public string $escuderia;
    public int $puntos;

    public function __construct(
        string $nombrePiloto,
        string $nacionalidad,
        int $numeroMonoplaza,
        string $escuderia,
        int $puntos = 0
    ) {
        if (trim($nombrePiloto) === '' || trim($nacionalidad) === '' || trim($escuderia) === '') {
            throw new InvalidArgumentException('El piloto, la nacionalidad y la escudería no pueden estar vacíos.');
        }

        if ($numeroMonoplaza < 1) {
            throw new InvalidArgumentException('El número del monoplaza debe ser mayor que cero.');
        }

        if ($puntos < 0) {
            throw new InvalidArgumentException('Los puntos acumulados no pueden ser negativos.');
        }

        $this->nombrePiloto = $nombrePiloto;
        $this->nacionalidad = $nacionalidad;
        $this->numeroMonoplaza = $numeroMonoplaza;
        $this->escuderia = $escuderia;
        $this->puntos = $puntos;
    }

    abstract public function getCategoria(): string;

    /** Número de participantes de esta categoría; sirve para validar posiciones. */
    abstract protected function getNumeroPilotos(): int;

    /** La clave es la posición de llegada y el valor son los puntos obtenidos. */
    abstract protected function getTablaPuntos(): array;

    /** F3 y F4 no dan el punto extra por vuelta rápida. */
    abstract protected function permitePuntoVueltaRapida(): bool;

    /**
     * Crea una instancia de la categoría inmediatamente superior.
     * El dato adicional permite completar el atributo propio de esa categoría.
     */
    abstract protected function crearSiguiente(
        ?bool $tienePuntosSuperlicencia,
        ?string $datoCategoria
    ): ?Monoplaza;

    /**
     * En general la persona que llama indica si puede ascender.
     * F2 reemplaza esta regla y consulta el atributo de superlicencia del piloto.
     */
    protected function puedeSubir(?bool $tienePuntosSuperlicencia): bool
    {
        return $tienePuntosSuperlicencia ?? false;
    }

    /**
     * Comprueba que la posición esté dentro del número de participantes.
     * Por ejemplo, la posición 23 no es válida en F1, donde compiten 22 pilotos.
     */
    public function posicionValida(int $posicion): bool
    {
        return $posicion >= 1 && $posicion <= $this->getNumeroPilotos();
    }

    /**
     * Suma los puntos de una carrera y devuelve cuántos se han conseguido.
     * La vuelta rápida solo suma un punto cuando se acaba entre los diez
     * primeros y la categoría permite ese punto extra.
     */
    public function otorgarPuntos(int $posicion, bool $vueltaRapida = false): int
    {
        if (!$this->posicionValida($posicion)) {
            throw new InvalidArgumentException(
                'La posición no es válida para la categoría ' . $this->getCategoria() . '.'
            );
        }

        $puntosCarrera = $this->getTablaPuntos()[$posicion] ?? 0;

        if ($vueltaRapida && $posicion <= 10 && $this->permitePuntoVueltaRapida()) {
            $puntosCarrera++;
        }

        $this->puntos += $puntosCarrera;

        return $puntosCarrera;
    }

    /**
     * Intenta ascender una categoría.
     * Devuelve null si no hay categoría superior o no se cumplen los requisitos.
     */
    public function subirCategoria(
        ?bool $tienePuntosSuperlicencia = null,
        ?string $datoCategoria = null
    ): ?Monoplaza {
        if (!$this->puedeSubir($tienePuntosSuperlicencia)) {
            return null;
        }

        return $this->crearSiguiente($tienePuntosSuperlicencia, $datoCategoria);
    }

    /** Evita crear una categoría nueva con su dato obligatorio vacío. */
    protected function exigirDatoCategoria(?string $datoCategoria): string
    {
        if ($datoCategoria === null || trim($datoCategoria) === '') {
            throw new InvalidArgumentException(
                'Indica el dato propio de la nueva categoría (país, academia o patrocinador).'
            );
        }

        return $datoCategoria;
    }
}
