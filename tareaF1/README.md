# Ejercicio F1

Solución sencilla en PHP para gestionar pilotos de F1, F2, F3, F4 y F Academy.
No necesita Composer ni paquetes externos.

## Requisitos

- PHP 8.0 o posterior.
- Conexión a Internet para consultar OpenF1.

## Ejecutar

Desde esta carpeta, abre una terminal y ejecuta:

```powershell
php index.php
```

El programa muestra un ejemplo de puntos y ascenso y, después, consulta OpenF1
para los dorsales 16 y 44 en la última sesión disponible.

Otros modos:

```powershell
php index.php --solo-ejemplo
php index.php --api
php tests/run.php
```

`--solo-ejemplo` no necesita Internet. `--api` solo hace las consultas externas.
Si OpenF1 no devuelve datos o no hay conexión, el programa muestra el error en
vez de inventar una respuesta.

## Qué hace cada parte

- `src/Monoplaza.php`: guarda los datos comunes, valida posiciones, suma puntos
  y define las operaciones que comparten las categorías.
- `src/FAcademy.php`, `src/F4.php`, `src/F3.php`, `src/F2.php` y `src/F1.php`:
  contienen los atributos propios, el número de pilotos y las tablas de puntos
  indicadas en el enunciado.
- `src/OpenF1Client.php`: realiza las llamadas HTTP y convierte la respuesta
  JSON en datos PHP.
- `index.php`: ejecuta ejemplos de uso y permite probar la API.
- `tests/run.php`: comprueba las reglas principales sin depender de Internet.

La cadena de ascensos implementada es F Academy → F4 → F3 → F2 → F1. Para
ascender hay que confirmar los puntos de superlicencia. En F2 ese requisito se
lee directamente del atributo `tienePuntosSuperlicencia`; las categorías
anteriores lo reciben como argumento de `subirCategoria()`. Para las nuevas
categorías que tienen un dato adicional obligatorio, también se pasa ese dato:

```php
$siguienteF3 = $pilotoF4->subirCategoria(true, 'Academia de ejemplo');
$siguienteF2 = $pilotoF3->subirCategoria(true);
$siguienteF1 = $pilotoF2->subirCategoria(null, 'Patrocinador de ejemplo');
```

La vuelta rápida suma un punto extra si el piloto termina entre los diez
primeros, excepto en F3 y F4, tal como indica el enunciado.
