<?php
/**
 * Generador de CAPTCHA - Comparte sesión con el sitio
 */

// Usar la MISMA configuración de sesión que el sitio
session_name('DVLLSSOFT_SESION');
session_start();

// Generar código
$codigo = '';
$caracteres = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
for ($i = 0; $i < 4; $i++) {
    $codigo .= $caracteres[random_int(0, strlen($caracteres) - 1)];
}

// Guardar en sesión
$_SESSION['captcha_codigo'] = $codigo;

// Crear imagen
$ancho = 280;
$alto = 90;
$imagen = imagecreate($ancho, $alto);

// Colores
$fondo = imagecolorallocate($imagen, 240, 242, 245);
$azul = imagecolorallocate($imagen, 37, 99, 235);
$rojo = imagecolorallocate($imagen, 220, 38, 38);
$verde = imagecolorallocate($imagen, 5, 150, 105);
$negro = imagecolorallocate($imagen, 20, 40, 60);
$gris = imagecolorallocate($imagen, 200, 200, 210);

// Líneas de ruido
for ($i = 0; $i < 4; $i++) {
    imageline($imagen, rand(0, $ancho), rand(0, $alto), rand(0, $ancho), rand(0, $alto), $gris);
}

// Dibujar letras pixeladas
$colores = [$azul, $rojo, $verde, $negro];
$letras_pixel = [
    'A' => ['  ##  ',' #  # ',' #  # ',' #### ',' #  # ',' #  # ',' #  # ','      '],
    'B' => [' ###  ',' #  # ',' #  # ',' ###  ',' #  # ',' #  # ',' ###  ','      '],
    'C' => ['  ### ',' #  # ',' #    ',' #    ',' #    ',' #  # ','  ### ','      '],
    'D' => [' ###  ',' #  # ',' #  # ',' #  # ',' #  # ',' #  # ',' ###  ','      '],
    'E' => [' #### ',' #    ',' #    ',' ###  ',' #    ',' #    ',' #### ','      '],
    'F' => [' #### ',' #    ',' #    ',' ###  ',' #    ',' #    ',' #    ','      '],
    'G' => ['  ### ',' #  # ',' #    ',' # ## ',' #  # ',' #  # ','  ### ','      '],
    'H' => [' #  # ',' #  # ',' #  # ',' #### ',' #  # ',' #  # ',' #  # ','      '],
    'J' => ['    # ','    # ','    # ','    # ',' #  # ',' #  # ','  ##  ','      '],
    'K' => [' #  # ',' # #  ',' ##   ',' ##   ',' # #  ',' #  # ',' #  # ','      '],
    'M' => [' #   # ',' ## ## ',' # # # ',' # # # ',' #   # ',' #   # ',' #   # ','      '],
    'N' => [' #  # ',' ## # ',' # ## ',' #  # ',' #  # ',' #  # ',' #  # ','      '],
    'P' => [' ###  ',' #  # ',' #  # ',' ###  ',' #    ',' #    ',' #    ','      '],
    'Q' => ['  ##  ',' #  # ',' #  # ',' #  # ',' #  # ','  ### ','    # ','      '],
    'R' => [' ###  ',' #  # ',' #  # ',' ###  ',' # #  ',' #  # ',' #  # ','      '],
    'S' => ['  ### ',' #  # ',' #    ','  ##  ','    # ',' #  # ',' ###  ','      '],
    'T' => [' #### ','   #  ','   #  ','   #  ','   #  ','   #  ','   #  ','      '],
    'U' => [' #  # ',' #  # ',' #  # ',' #  # ',' #  # ',' #  # ','  ##  ','      '],
    'V' => [' #  # ',' #  # ',' #  # ',' #  # ','  # #  ','  # #  ','   #   ','      '],
    'W' => [' #   # ',' #   # ',' #   # ',' # # # ',' # # # ',' ## ## ',' #   # ','      '],
    'X' => [' #  # ',' #  # ','  ##  ','  ##  ','  ##  ',' #  # ',' #  # ','      '],
    'Y' => [' #  # ',' #  # ','  ##  ','   #  ','   #  ','   #  ','   #  ','      '],
    'Z' => [' #### ','    # ','   #  ','  #   ',' #    ',' #    ',' #### ','      '],
    '2' => [' ###  ',' #  # ','    # ','   #  ','  #   ',' #    ',' #### ','      '],
    '3' => [' ###  ',' #  # ','    # ','  ##  ','    # ',' #  # ',' ###  ','      '],
    '4' => ['   #  ','  ##  ',' # #  ',' # #  ',' #### ','   #  ','   #  ','      '],
    '5' => [' #### ',' #    ',' ###  ','    # ','    # ',' #  # ','  ##  ','      '],
    '6' => ['  ##  ',' #    ',' ###  ',' #  # ',' #  # ',' #  # ','  ##  ','      '],
    '7' => [' #### ','    # ','   #  ','  #   ','  #   ',' #    ',' #    ','      '],
    '8' => ['  ##  ',' #  # ',' #  # ','  ##  ',' #  # ',' #  # ','  ##  ','      '],
    '9' => ['  ##  ',' #  # ',' #  # ','  ### ','    # ','    # ','  ##  ','      '],
];

foreach (str_split($codigo) as $i => $letra) {
    $color = $colores[$i % count($colores)];
    $patron = $letras_pixel[$letra] ?? $letras_pixel['A'];
    $tamano = 5;
    $x_offset = 20 + ($i * 65);
    $y_offset = 15;
    
    for ($fila = 0; $fila < 8; $fila++) {
        for ($col = 0; $col < 6; $col++) {
            if (isset($patron[$fila][$col]) && $patron[$fila][$col] === '#') {
                $x1 = $x_offset + ($col * $tamano);
                $y1 = $y_offset + ($fila * $tamano);
                $x2 = $x1 + $tamano - 1;
                $y2 = $y1 + $tamano - 1;
                imagefilledrectangle($imagen, $x1, $y1, $x2, $y2, $color);
            }
        }
    }
}

imagerectangle($imagen, 0, 0, $ancho - 1, $alto - 1, $azul);

header('Content-Type: image/png');
header('Cache-Control: no-cache, no-store, must-revalidate');
imagepng($imagen);
imagedestroy($imagen);
?>