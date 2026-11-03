<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

/** A diferencia de assert(), esta comprobación siempre está activa en PHP. */
function comprobar(bool $condicion, string $mensaje): void
{
    if (!$condicion) {
        throw new RuntimeException('Prueba fallida: ' . $mensaje);
    }
}

$f1 = new F1('Piloto F1', 'Española', 16, 'Equipo A', 'Marca A');
comprobar($f1->posicionValida(22), 'F1 acepta la última posición de su parrilla.');
comprobar(!$f1->posicionValida(23), 'F1 rechaza una posición fuera de su parrilla.');
comprobar($f1->otorgarPuntos(1, true) === 26, 'F1 suma el punto extra de vuelta rápida.');
comprobar($f1->puntos === 26, 'Los puntos de carrera se acumulan en el piloto.');
comprobar($f1->otorgarPuntos(11, true) === 0, 'F1 no suma vuelta rápida fuera del top diez.');

$f3 = new F3('Piloto F3', 'Española', 7, 'Equipo B', 'Academia B');
comprobar($f3->posicionValida(30), 'F3 acepta su última posición.');
comprobar(!$f3->posicionValida(31), 'F3 rechaza una posición fuera de su parrilla.');
comprobar($f3->otorgarPuntos(1, true) === 10, 'F3 no suma punto por vuelta rápida.');
$ascensoF2 = $f3->subirCategoria(true);
comprobar($ascensoF2 instanceof F2, 'F3 puede ascender a F2 si cumple el requisito.');
comprobar($ascensoF2->tienePuntosSuperlicencia, 'F2 conserva el estado de superlicencia.');
comprobar($f3->subirCategoria(false) === null, 'Un piloto sin puntos suficientes no asciende.');

$f2SinSuperlicencia = new F2('Piloto F2', 'Española', 44, 'Equipo C', false);
comprobar($f2SinSuperlicencia->posicionValida(24), 'F2 acepta su última posición.');
comprobar(!$f2SinSuperlicencia->posicionValida(25), 'F2 rechaza una posición fuera de su parrilla.');
comprobar($f2SinSuperlicencia->otorgarPuntos(10, true) === 1, 'F2 suma vuelta rápida dentro del top diez.');
comprobar($f2SinSuperlicencia->subirCategoria(null, 'Marca C') === null, 'F2 requiere superlicencia para ascender.');

$f2ConSuperlicencia = new F2('Piloto F2', 'Española', 44, 'Equipo C', true);
comprobar(
    $f2ConSuperlicencia->subirCategoria(null, 'Marca C') instanceof F1,
    'F2 con superlicencia puede ascender a F1.'
);

$f4 = new F4('Piloto F4', 'Española', 5, 'Equipo D', 'F4 España');
comprobar($f4->posicionValida(30), 'F4 acepta su última posición.');
comprobar(!$f4->posicionValida(31), 'F4 rechaza una posición fuera de su parrilla.');
comprobar($f4->otorgarPuntos(10, true) === 1, 'F4 no suma punto extra de vuelta rápida.');
comprobar($f4->subirCategoria(true, 'Academia D') instanceof F3, 'F4 asciende a F3.');

$academy = new FAcademy('Piloto Academy', 'Española', 3, 'Equipo E', 250);
comprobar($academy->posicionValida(18), 'FAcademy acepta su última posición.');
comprobar(!$academy->posicionValida(19), 'FAcademy rechaza una posición fuera de su parrilla.');
comprobar($academy->otorgarPuntos(10, true) === 1, 'FAcademy suma vuelta rápida dentro del top diez.');
comprobar($academy->subirCategoria(true, 'España') instanceof F4, 'FAcademy asciende a F4.');

$f1Terminal = new F1('Piloto F1', 'Española', 1, 'Equipo A', 'Marca A');
comprobar($f1Terminal->subirCategoria(true, 'Marca') === null, 'F1 no tiene categoría superior.');

try {
    $f1->otorgarPuntos(23);
    throw new RuntimeException('Prueba fallida: una posición inválida debería lanzar una excepción.');
} catch (InvalidArgumentException $error) {
    // El error esperado confirma que la validación también protege el método de puntuación.
}

echo "Todas las pruebas han pasado.\n";
