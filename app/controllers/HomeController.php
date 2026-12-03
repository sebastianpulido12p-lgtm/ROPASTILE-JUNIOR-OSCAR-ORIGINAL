<?php

require_once __DIR__ . '/../models/Producto.php';

class HomeController
{
    public function index()
    {
        $productoModel = new Producto();
        $productos = $productoModel->getAll();

        $pintas = [
            'gimnasio' => [
                'actividad' => 'Gimnasio',
                'titulo' => 'Pinta para el gimnasio',
                'foto' => 'pintas/gimnasio.png',
                'prendas' => [
                    ['camiseta|remera|polo', 'camiseta-negra.webp'],
                    ['short|pantaloneta|bermuda', 'pantaloneta-negra.png'],
                    ['tenis|zapatilla|calzado', 'tenis-blancos.png'],
                ],
            ],
            'running' => [
                'actividad' => 'Running',
                'titulo' => 'Pinta para salir a correr',
                'foto' => 'pintas/running.png',
                'prendas' => [
                    ['camiseta|remera|polo', 'camiseta-blanca.webp'],
                    ['short|pantaloneta|bermuda', 'pantaloneta-azul.webp'],
                    ['tenis|zapatilla|calzado', 'tenis-blancos-verde-neon.png'],
                ],
            ],
            'uso-diario' => [
                'actividad' => 'Uso diario',
                'titulo' => 'Pinta deportiva para el día a día',
                'foto' => 'pintas/uso-diario.png',
                'prendas' => [
                    ['sudadera|buso|buzo|hoodie|chaqueta', 'buso-negro-verde.webp'],
                    ['tenis|zapatilla|calzado', 'tenis-negros.png'],
                    ['malet[ií]n|mochila|morral', 'maletin-negro-verde.webp'],
                ],
            ],
        ];

        $actividad = filter_input(INPUT_GET, 'actividad');
        if (!$actividad || !array_key_exists($actividad, $pintas)) {
            $actividad = 'gimnasio';
        }

        $pinta = $pintas[$actividad];
        $prendas = [];
        $idSeleccionado = filter_input(INPUT_GET, 'prenda', FILTER_VALIDATE_INT);
        $prendaSeleccionada = null;

        foreach ($pinta['prendas'] as [$patron, $foto]) {
            foreach ($productos as $producto) {
                if (!preg_match('/' . $patron . '/iu', $producto['nombre'])) {
                    continue;
                }

                $prendas[] = ['producto' => $producto, 'foto' => $foto];
                if ((int) $producto['idProducto'] === $idSeleccionado) {
                    $prendaSeleccionada = $producto;
                }
                break;
            }
        }

        require __DIR__ . '/../views/home.php';
    }
}
