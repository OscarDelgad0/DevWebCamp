<?php

namespace Controllers;

use MVC\Router;
use Classes\Paginacion;
use Model\Ponente;
use Intervention\Image\ImageManagerStatic as Image;

class PonentesController {


    public static function index(Router $router) {
        
             if(!is_admin()){
                 header('Location: /login');
             }
             
        $pa  =$_GET['page'];
        $pa = filter_var($pa, FILTER_VALIDATE_INT);

        if(!$pa || $pa < 1){
            header('Location: /admin/ponentes?page=1');
        }

        $pr = 5;
        $total = Ponente::total();
        $paginacion =  new Paginacion($pa, $pr, $total);

        if($paginacion->total_paginas() < $pa){
            header('Location: /admin/ponentes?page=1');
        }

        $ponentes = Ponente::paginar($pr, $paginacion->offset());

        $router->render('admin/ponentes/index', [
            'titulo' => 'Ponentes / Conferencistas',
            'ponentes'=> $ponentes,
            'paginacion' => $paginacion->paginacion()
        ]);

    }
    public static function crear(Router $router) {
        if(!is_admin()){
            header('Location: /login');
        }
        $alertas = [];
        $ponente = new Ponente;

        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            if($_FILES['imagen']['tmp_name']){
                $carpeta_imagenes = '../public/build/img/speakers';

                if(!is_dir($carpeta_imagenes)){
                    mkdir($carpeta_imagenes, 0777, true);
                }

                $imagen_png = Image::make($_FILES['imagen']['tmp_name'])->fit(800,800)->encode('png', 80);
                $imagen_webp = Image::make($_FILES['imagen']['tmp_name'])->fit(800,800)->encode('webp', 80);

                $nombre_imagen = md5(uniqid(rand(), true));

                $_POST['imagen'] = $nombre_imagen;
            }

            $_POST['redes'] = json_encode($_POST['redes'], JSON_UNESCAPED_SLASHES); 

            //leer imagen
            $ponente->sincronizar($_POST);
            // validar
            $alertas = $ponente->validar();

            //guardar el registro
            if(empty($alertas)){
                $imagen_png->save($carpeta_imagenes . '/' . $nombre_imagen . ".png");
                $imagen_webp->save($carpeta_imagenes . '/' . $nombre_imagen . ".webp");

                //Guardar en BD

                $resultado = $ponente->guardar();

                if($resultado){
                    header('Location: /admin/ponentes');
                }

            }

        }

        $router->render('admin/ponentes/crear', [
            'titulo' => 'Registrar ponentes',
            'alertas' => $alertas,
            'ponente' => $ponente,
            'redes' => json_decode($ponente->redes)
        ]);

    }

    public static function editar(Router $router) {
        if(!is_admin()){
            header('Location: /login');
        }
        $alertas = [];
        $id = $_GET['id'];
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if(!$id){
            header('Location: /admin/ponentes');
        }

        $ponente = Ponente::find($id);

        if(!$ponente) {
            header('Location: /admin/ponentes');
        }

        $ponente->imagen_actual = $ponente->imagen;

        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            if($_FILES['imagen']['tmp_name']){
                $carpeta_imagenes = '../public/build/img/speakers';

                if(!is_dir($carpeta_imagenes)){
                    mkdir($carpeta_imagenes, 0777, true);
                }

                $imagen_png = Image::make($_FILES['imagen']['tmp_name'])->fit(800,800)->encode('png', 80);
                $imagen_webp = Image::make($_FILES['imagen']['tmp_name'])->fit(800,800)->encode('webp', 80);

                $nombre_imagen = md5(uniqid(rand(), true));

                $_POST['imagen'] = $nombre_imagen;


                $imagePathPng = $carpeta_imagenes . '/' . $ponente->imagen_actual . ".png";
                
                if (file_exists($imagePathPng)) {
                    unlink($imagePathPng);
                }

                // Elimina la versión WebP
                $imagePathWebp = $carpeta_imagenes . '/' .  $ponente->imagen_actual . ".webp";
                if (file_exists($imagePathWebp)) {
                    unlink($imagePathWebp);
                    }

            }else {

                $_POST['imagen'] = $ponente->imagen_actual;
            }

            $_POST['redes'] = json_encode($_POST['redes'], JSON_UNESCAPED_SLASHES); 

            $ponente->sincronizar($_POST);

            $alertas = $ponente->validar();

            if(empty($alertas)){
                if(isset($nombre_imagen)){
                    $imagen_png->save($carpeta_imagenes . '/' . $nombre_imagen . ".png");
                    $imagen_webp->save($carpeta_imagenes . '/' . $nombre_imagen . ".webp");    
                }
                $resultado = $ponente->guardar();

                if($resultado){
                    header('Location: /admin/ponentes');
                }
            }
        }


        $router->render('admin/ponentes/editar', [
            'titulo' => 'Editar ponentes',
            'alertas' => $alertas,
            'ponente' => $ponente ?? null,
            'redes' => json_decode($ponente->redes)
        ]);
    }

    public static function eliminar() {
        if(!is_admin()){
            header('Location: /login');
        }
        
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $id = $_POST['id'];
            $ponente = Ponente::find($id);

            if(!isset($ponente)){
                header('Location: /admin/ponentes');
            }

            $img = $ponente->imagen;

            $resultado = $ponente->eliminar();

            $carpeta_imagenes = '../public/build/img/speakers';

            $imagePathPng =  $carpeta_imagenes . '/' . $img . ".png";
                
            if (file_exists($imagePathPng)) {
                unlink($imagePathPng);
            }
    
            // Elimina la versión WebP
            $imagePathWebp =  $carpeta_imagenes . '/' .  $img . ".webp";
            if (file_exists($imagePathWebp)) {
                unlink($imagePathWebp);
                }

            if($resultado){
                header('Location: /admin/ponentes');
            }
        }
    }


}