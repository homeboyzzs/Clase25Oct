<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    
    private $productos = [
        [
            'nombre' => 'Phantom X TKL', 
            'switch' => 'Óptico Lineal', 
            'precio' => '$149.99',
            'descripcion' => 'Diseño compacto Tenkeyless. La velocidad redefinida.',
            'imagen' => 'phantom.jpg'
        ],
        [
            'nombre' => 'Black Widow Pro', 
            'switch' => 'Mecánico Táctil', 
            'precio' => '$199.99',
            'descripcion' => 'Teclado de tamaño completo con dial multimedia y reposamuñecas acolchado.',
            'imagen' => 'blackwidow.jpg'
        ],
        [
            'nombre' => 'Mini Click 60%', 
            'switch' => 'Mecánico Clicky', 
            'precio' => '$99.99',
            'descripcion' => 'Ultra portátil y minimalista. Perfecto para viajes y escritorios limpios.',
            'imagen' => 'mini.webp'
        ],
    ];

    
    public function home()
    {
        return view('home');
    }

    public function productos()
    {
        
        return view('productos', [
            'teclados' => $this->productos
        ]);
    }

   
    public function contacto()
    {
        return view('contacto');
    }
}