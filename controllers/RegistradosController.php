<?php

namespace Controllers;

use MVC\Router;
use Classes\Paginacion;
use Model\Ponente;
use Model\Paquete;
use Model\Usuario;
use Model\Registro;
use Intervention\Image\ImageManagerStatic as Image;


class RegistradosController {

    public static function index(Router $router) {
        
             if(!is_admin()){
               header('Location: /login');
            }

        $pa  =$_GET['page'];
        $pa = filter_var($pa, FILTER_VALIDATE_INT);

        if(!$pa || $pa < 1){
            header('Location: /admin/registrados?page=1');
        }

        $pr = 30;
        $total = Registro::total();
        $paginacion =  new Paginacion($pa, $pr, $total);

        if($paginacion->total_paginas() < $pa){
            header('Location: /admin/registrados?page=1');
        }

        $registros = Registro::paginar($pr, $paginacion->offset());

        foreach($registros as $registro){
            $registro->usuario = Usuario::find($registro->usuario_id);
            $registro->paquete = Paquete::find($registro->paquete_id);
        }

        $router->render('admin/registrados/index', [
            'titulo' => 'Usuarios',
            'registros' => $registros,
            'paginacion' => $paginacion->paginacion()
        ]);

    }
}