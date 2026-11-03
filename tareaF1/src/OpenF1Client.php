<?php

declare(strict_types=1);

/** Cliente pequeño para consultar la API pública de OpenF1 sin instalar paquetes. */
class OpenF1Client
{
    private const API_URL = 'https://api.openf1.org/v1/drivers';

    /**
     * Recupera los datos actuales de los dorsales que pide el ejercicio.
     * "latest" hace que OpenF1 use la sesión más reciente disponible.
     */
    public function obtenerPilotosSolicitados(): array
    {
        return [
            16 => $this->obtenerPiloto(16),
            44 => $this->obtenerPiloto(44),
        ];
    }

    private function obtenerPiloto(int $numero): array
    {
        $url = self::API_URL . '?' . http_build_query([
            'session_key' => 'latest',
            'driver_number' => $numero,
        ]);

        // El timeout evita que el programa se quede esperando indefinidamente.
        $contexto = stream_context_create([
            'http' => [
                'timeout' => 10,
                'ignore_errors' => true,
                'header' => "Accept: application/json\r\n",
            ],
        ]);

        // Se suprime el warning de PHP para poder mostrar un error claro al usuario.
        $respuesta = @file_get_contents($url, false, $contexto);

        if ($respuesta === false) {
            throw new RuntimeException('No se pudo conectar con OpenF1. Comprueba tu conexión a Internet.');
        }

        $datos = json_decode($respuesta, true, 512, JSON_THROW_ON_ERROR);

        if (!is_array($datos) || count($datos) === 0 || !isset($datos[0]) || !is_array($datos[0])) {
            throw new RuntimeException(
                'OpenF1 no devolvió datos para el dorsal ' . $numero . ' en la última sesión disponible.'
            );
        }

        return $datos[0];
    }
}
