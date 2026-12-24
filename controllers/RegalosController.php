<?php 

namespace Controllers;

use MVC\Router;

class RegalosController {
    public static function index(Router $router){
        only_admin();

        $router->render('admin/regalos/index', [
            'titulo' => 'Regalos'
        ]);
    }
}