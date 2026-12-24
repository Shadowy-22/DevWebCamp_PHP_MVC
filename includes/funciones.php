<?php

function debug($variable) : string {
    echo "<pre>";
    var_dump($variable);
    echo "</pre>";
    exit;
}
function s($html) : string {
    $s = htmlspecialchars($html ?? '');
    return $s;
}

function pagina_actual($path) : bool {
    return str_contains($_SERVER['PATH_INFO'] ?? '/', $path) ? true : false;
}

// Redirecciona y corta la ejecución: sin el exit, la página protegida se enviaría igual
function redirigir(string $url) : never {
    header("Location: $url");
    exit;
}

// Inicia la sesión con una cookie que JavaScript no puede leer
// y que el navegador no envía en formularios de otros sitios
function iniciar_sesion() : void {
    if(session_status() === PHP_SESSION_NONE){
        session_start([
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax',
            'cookie_secure' => !empty($_SERVER['HTTPS']),
            'use_strict_mode' => true
        ]);
    }
}

function is_auth() : bool {
    iniciar_sesion();
    return isset($_SESSION['nombre']) && !empty($_SESSION);
}

function is_admin() : bool {
    iniciar_sesion();
    return isset($_SESSION['admin']) && !empty($_SESSION['admin']);
}

function only_admin() {
    if(!is_admin()){
        redirigir('/login');
    }
}

function aos_animacion() : void {
    $efectos = ['fade-up', 'fade-down', 'fade-left', 'fade-right', 'flip-left', 'flip-right', 'zoom-in', 'zoom-in-up', 'zoom-in-down', 'zoom-out'];

    $efecto = array_rand($efectos, 1);
    echo ' data-aos="' . $efectos[$efecto] . '" ';
}

// Comprueba el contenido del archivo, no solo su extensión
function es_imagen(array $archivo) : bool {
    $temporal = $archivo['tmp_name'] ?? '';
    return $temporal !== '' && in_array(mime_content_type($temporal), ['image/jpeg', 'image/png', 'image/webp']);
}
