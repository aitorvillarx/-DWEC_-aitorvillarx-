<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

/**
 * Muestra un ejemplo corto para probar las clases sin introducir datos por teclado.
 */
function mostrarEjemplo(): void
{
    $piloto = new F1('Aitor Ejemplo', 'Española', 16, 'Escudería Ejemplo', 'Patrocinador Ejemplo');

    // Acabar primero y hacer la vuelta rápida añade 25 + 1 puntos en F1.
    $puntosCarrera = $piloto->otorgarPuntos(1, true);

    echo "Ejemplo de puntuación:\n";
    echo $piloto->nombrePiloto . ' suma ' . $puntosCarrera . ' puntos en carrera.';
    echo ' Total acumulado: ' . $piloto->puntos . "\n\n";

    $pilotoF3 = new F3('Piloto de Prueba', 'Española', 7, 'Escudería Ejemplo', 'Academia Ejemplo', 30);

    // El primer argumento confirma que tiene puntos suficientes para ascender.
    $pilotoF2 = $pilotoF3->subirCategoria(true);

    echo "Ejemplo de ascenso:\n";
    echo $pilotoF3->getCategoria() . ' asciende a ' . $pilotoF2->getCategoria() . ".\n\n";
}

/**
 * Consulta y muestra los datos devueltos por OpenF1 para los dorsales requeridos.
 */
function mostrarDatosOpenF1(): void
{
    echo "Consulta a OpenF1 (última sesión disponible):\n";
    $cliente = new OpenF1Client();
    $pilotos = $cliente->obtenerPilotosSolicitados();

    foreach ($pilotos as $dorsal => $datos) {
        $nombre = $datos['full_name'] ?? $datos['name_acronym'] ?? 'Nombre no disponible';
        $equipo = $datos['team_name'] ?? 'Equipo no disponible';

        echo '- Dorsal ' . $dorsal . ': ' . $nombre . ' (' . $equipo . ")\n";
    }
}

$modo = $argv[1] ?? '';

if ($modo === '--api') {
    // Este modo solo llama a la API, útil para probar la conexión por separado.
    mostrarDatosOpenF1();
} else {
    mostrarEjemplo();

    if ($modo !== '--solo-ejemplo') {
        try {
            mostrarDatosOpenF1();
        } catch (Exception $error) {
            // La parte local sigue siendo útil aunque no haya conexión a Internet.
            fwrite(STDERR, 'Error al consultar OpenF1: ' . $error->getMessage() . "\n");
            exit(1);
        }
    }
}
