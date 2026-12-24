<?php 

namespace Controllers;

use Classes\PayPal;
use Model\Dia;
use Model\Hora;
use MVC\Router;
use Model\Evento;
use Model\Regalo;
use Model\Paquete;
use Model\Ponente;
use Model\Usuario;
use Model\Registro;
use Model\Categoria;
use Model\EventosRegistros;

class RegistroController {
    public static function crear(Router $router){
        if(!is_auth()) {
            header('Location: /');
            return;
        }

        // Verificar si el usuario ya está registrado
        $registro = Registro::where('usuario_id', $_SESSION['id']);
        if(isset($registro) && ($registro->paquete_id === '3' || $registro->paquete_id === '2')) {
            header('Location: /boleto?id=' . urlencode($registro->token));
            return;
        };

        if(isset($registro) && $registro->paquete_id === "1"){
            header('Location: /finalizar-registro/conferencias');
            return;
        }

        $router->render('registro/crear',[
            'titulo' => 'Finalizar Registro'
        ]);
    }

    public static function gratis(){
        if($_SERVER['REQUEST_METHOD'] === "POST"){
            if(!is_auth()) {
                header('Location: /login');
                return;
            }

            // Verificar si el usuario ya está registrado
            $existeRegistro = Registro::where('usuario_id', $_SESSION['id']);
            if($existeRegistro) {
                header('Location: /boleto?id=' . urlencode($existeRegistro->token));
                return;
            };

            $token = bin2hex(random_bytes(4));
            
            // Crear Registro
            $datos = [
                'paquete_id' => 3,
                'token' => $token,
                'usuario_id' => $_SESSION['id']
            ];

            $registro = new Registro($datos);
            $resultado = $registro->guardar();
            
            if($resultado) {
                header('Location: /boleto?id=' . urlencode($registro->token));
                return;
            }
        }
    }

    public static function pagar(){
        if($_SERVER['REQUEST_METHOD'] === "POST"){
            if(!is_auth()) {
                header('Location: /login');
                return;
            }

            try {
                // El navegador solo envía el número de orden: qué se pagó y cuánto lo dice PayPal
                $pago = PayPal::verificarOrden($_POST['orden_id'] ?? '');

                if(!$pago) {
                    http_response_code(402);
                    echo json_encode(['resultado' => false]);
                    return;
                }

                // Crear el Registro. La base no admite dos registros
                // con el mismo pago ni dos pases para el mismo usuario
                $registro = new Registro([
                    'paquete_id' => $pago['paquete_id'],
                    'pago_id' => $pago['pago_id'],
                    'token' => bin2hex(random_bytes(4)),
                    'usuario_id' => $_SESSION['id']
                ]);
                $resultado = $registro->guardar();
                $resultado['host'] = $_ENV['HOST']; 
                echo json_encode($resultado);
            } catch (\Throwable $th) {
                error_log($th->getMessage());
                http_response_code(500);
                echo json_encode(['resultado' => false]);
            }
        }
    }

    public static function boleto(Router $router){
        // Validar la URL
        $id = $_GET['id'] ?? '';
        if(strlen($id) !== 8){
            header('Location: /');
            return;
        }

        // Buscarlo en la BD
        $registro = Registro::where('token', $id);
        if(!$registro){
            header('Location: /');
            return;
        }

        // Llenar las tablas de referencia
        $object = $registro->getStdClass(); // Crea el objeto modelo
        $object->usuario = Usuario::find($registro->usuario_id);
        $object->paquete = Paquete::find($registro->paquete_id);
        
        $router->render('registro/boleto',[
            'titulo' => 'Asistencia a DevWebCamp',
            'registro' => $object
        ]);
    }

    public static function conferencias(Router $router){
        
        if(!is_auth()) {
            header('Location: /login');
            return;
        }
        
        // Validar que el usuario tenga el plan presencial
        $usuario_id =  $_SESSION['id'];
        $registro = Registro::where('usuario_id', $usuario_id);

        // Si obtuvo el Pase Virtual
        if(isset($registro) && $registro->paquete_id === "2"){
            header('Location: /boleto?id=' . urlencode($registro->token));
            return;
        }

        // Si obtuvo el pase gratis
        if(!$registro || $registro->paquete_id !== "1"){
            header('Location: /');
            return;
        }

        $registroCompletado = EventosRegistros::where('registro_id', $registro->id);

        // Redireccionar a boleto virtual en caso de haber finalizado su registro
        if($registroCompletado){
            header('Location: /boleto?id=' . urlencode($registro->token));
            return;
        }
        

        $eventos = Evento::ordenar('hora_id', 'ASC');

        $eventos_formateados = [];
        foreach ($eventos as $evento) {
            $dia_nombre = Dia::find($evento->dia_id)->nombre;
            $categoria_nombre = Categoria::find($evento->categoria_id)->nombre;

            // Agrega las propiedades de categoría, día, hora y ponente al evento
            $evento->categoria = Categoria::find($evento->categoria_id);
            $evento->dia = Dia::find($evento->dia_id);
            $evento->hora = Hora::find($evento->hora_id);
            $evento->ponente = Ponente::find($evento->ponente_id);
            
            // Agrega el evento al array correspondiente en $eventos_formateados
            if (!isset($eventos_formateados[$categoria_nombre])) {
                $eventos_formateados[$categoria_nombre] = [];
            }
            
            if (!isset($eventos_formateados[$categoria_nombre][$dia_nombre])) {
                $eventos_formateados[$categoria_nombre][$dia_nombre] = [];
            }
            
            $eventos_formateados[$categoria_nombre][$dia_nombre][] = $evento;
        }
        
        $regalos = Regalo::all('ASC');

        // Manejando el registro mediante $_POST
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            if(!is_auth()) {
                header('Location: /login');
                return;
            }

            // De 1 a 5 eventos, sin repetir
            $ids = array_unique(explode(',', $_POST['eventos_id'] ?? ''));
            $regalo_id = filter_var($_POST['regalo_id'] ?? '', FILTER_VALIDATE_INT);

            if(count($ids) > 5 || !$regalo_id || !Regalo::find($regalo_id)) {
                echo json_encode(['resultado' => false]);
                return;
            }

            try {
                // Si un evento se quedó sin lugar, no se guarda ninguno
                Registro::transaccion(function() use ($ids, $regalo_id, $registro) {
                    foreach($ids as $evento_id){
                        $evento_id = filter_var($evento_id, FILTER_VALIDATE_INT);
                        $evento = $evento_id ? Evento::find($evento_id) : null;

                        if(!$evento || !$evento->reservarLugar()) {
                            throw new \RuntimeException('Evento sin lugares disponibles');
                        }

                        // Almacenar el registro
                        $registro_usuario = new EventosRegistros([
                            'evento_id' => $evento->id,
                            'registro_id' => $registro->id
                        ]);
                        $registro_usuario->guardar();
                    }

                    // Almacenar el regalo
                    $registro->regalo_id = $regalo_id;
                    $registro->guardar();
                });

                echo json_encode([
                    'resultado' => true,
                    'token' => $registro->token
                ]);
            } catch (\Throwable $th) {
                echo json_encode(['resultado' => false]);
            }

            return;
        }

        $router->render('registro/conferencias',[
            'titulo' => 'Elige Workshops y Conferencias',
            'eventos' => $eventos_formateados,
            'regalos' => $regalos
        ]);
    }
}