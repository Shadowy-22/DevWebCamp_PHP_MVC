<?php
namespace Model;

use stdClass;

class ActiveRecord {

    // Base DE DATOS
    protected static $db;
    protected static $tabla = '';
    protected static $columnasDB = [];

    // Alertas y Mensajes
    protected static $alertas = [];
    
    // Definir la conexión a la BD - includes/database.php
    public static function setDB($database) {
        self::$db = $database;
    }

    // Setear un tipo de Alerta
    public static function setAlerta($tipo, $mensaje) {
        static::$alertas[$tipo][] = $mensaje;
    }

    // Obtener las alertas
    public static function getAlertas() {
        return static::$alertas;
    }

    // Validación que se hereda en modelos
    public function validar() {
        static::$alertas = [];
        return static::$alertas;
    }

    // Ejecuta una consulta. Los valores van separados del SQL (en lugar de cada ?),
    // así un dato escrito por el usuario nunca se interpreta como parte de la consulta
    protected static function ejecutar($query, $valores = []) {
        return self::$db->execute_query($query, $valores);
    }

    // Consulta SQL para crear un objeto en Memoria (Active Record)
    public static function consultarSQL($query, $valores = []) {
        // Consultar la base de datos
        $resultado = self::ejecutar($query, $valores);

        // Iterar los resultados
        $array = [];
        while($registro = $resultado->fetch_assoc()) {
            $array[] = static::crearObjeto($registro);
        }

        // liberar la memoria
        $resultado->free();

        // retornar los resultados
        return $array;
    }

    // Crea el objeto en memoria que es igual al de la BD
    protected static function crearObjeto($registro) {
        $objeto = new static;

        foreach($registro as $key => $value ) {
            if(property_exists( $objeto, $key  )) {
                // Los números se guardan como texto, igual que al leerlos de un formulario
                $objeto->$key = is_null($value) ? null : (string) $value;
            }
        }
        return $objeto;
    }

    // Identificar y unir los atributos de la BD
    public function atributos() {
        $atributos = [];
        foreach(static::$columnasDB as $columna) {
            if($columna === 'id') continue;
            $atributos[$columna] = $this->$columna;
        }
        return $atributos;
    }

    // Sincroniza BD con Objetos en memoria
    public function sincronizar($args=[]) { 
        foreach($args as $key => $value) {
          if(property_exists($this, $key) && !is_null($value)) {
            $this->$key = $value;
          }
        }
    }

    // Registros - CRUD
    public function guardar() {
        $resultado = '';
        if(!is_null($this->id)) {
            // actualizar
            $resultado = $this->actualizar();
        } else {
            // Creando un nuevo registro
            $resultado = $this->crear();
        }
        return $resultado;
    }

    // Obtener todos los Registros
    public static function all($orden = 'DESC') {
        $query = "SELECT * FROM " . static::$tabla . " ORDER BY id $orden";
        $resultado = self::consultarSQL($query);
        return $resultado;
    }

    // Busca un registro por su id
    public static function find($id) {
        $query = "SELECT * FROM " . static::$tabla  ." WHERE id = ?";
        $resultado = self::consultarSQL($query, [$id]);
        return array_shift( $resultado ) ;
    }

    // Obtener Registros con cierta cantidad
    public static function get($limite) {
        $query = "SELECT * FROM " . static::$tabla . " ORDER BY id DESC LIMIT ?";
        $resultado = self::consultarSQL($query, [$limite]);
        return $resultado;
    }

    // Paginar los Registros
    public static function paginar($por_pagina, $offset){
        $query = "SELECT * FROM " . static::$tabla . " ORDER BY id DESC LIMIT ? OFFSET ?";
        $resultado = self::consultarSQL($query, [$por_pagina, $offset]);
        return $resultado;
    }

    // Busqueda Where con Columna 
    public static function where($columna, $valor) {
        $query = "SELECT * FROM " . static::$tabla . " WHERE $columna = ?";
        $resultado = self::consultarSQL($query, [$valor]);
        return array_shift( $resultado ) ;
    }

    // Retornar los registros por un orden
    public static function ordenar($columna, $orden){
        $query = "SELECT * FROM " . static::$tabla . " ORDER BY $columna $orden";
        $resultado = self::consultarSQL($query);
        return $resultado;
    }

    // Retornar por orden y con un límite
    public static function ordenarLimite($columna, $orden, $limite){
        $query = "SELECT * FROM " . static::$tabla . " ORDER BY $columna $orden LIMIT ?";
        $resultado = self::consultarSQL($query, [$limite]);
        return $resultado;
    }

    // Arma las condiciones de un WHERE: ['dia_id' => 1, 'hora_id' => 2] pasa a "dia_id = ? AND hora_id = ?"
    protected static function condiciones($array) {
        return join(' AND ', array_map(fn($columna) => "$columna = ?", array_keys($array)));
    }

    // Busqueda Where con Múltiples opciones
    public static function whereArray($array = []) {
        $query = "SELECT * FROM " . static::$tabla . " WHERE " . self::condiciones($array);
        return self::consultarSQL($query, array_values($array));
    }

    // Traer un total de registros
    public static function total($columna = '', $valor = '') {
        return self::totalArray($columna ? [$columna => $valor] : []);
    }

    // Total de Registro con un Array Where
    public static function totalArray($array = []) {
        $query = "SELECT COUNT(*) FROM " . static::$tabla;

        if($array) {
            $query .= " WHERE " . self::condiciones($array);
        }

        return self::ejecutar($query, array_values($array))->fetch_column();
    }

    // Ejecuta varios cambios juntos: si uno falla, se deshacen todos
    public static function transaccion(callable $cambios) {
        self::$db->begin_transaction();

        try {
            $resultado = $cambios();
            self::$db->commit();
            return $resultado;
        } catch (\Throwable $error) {
            self::$db->rollback();
            throw $error;
        }
    }

    // crea un nuevo registro
    public function crear() {
        $atributos = $this->atributos();

        // Un ? por cada columna
        $columnas = join(', ', array_keys($atributos));
        $marcadores = join(', ', array_fill(0, count($atributos), '?'));
        $query = "INSERT INTO " . static::$tabla . " ($columnas) VALUES ($marcadores)";

        // Resultado de la consulta
        $resultado = self::ejecutar($query, array_values($atributos));
        return [
           'resultado' =>  $resultado,
           'id' => self::$db->insert_id
        ];
    }

    // Actualizar el registro
    public function actualizar() {
        $atributos = $this->atributos();

        // Iterar para ir agregando cada campo de la BD
        $campos = [];
        foreach(array_keys($atributos) as $columna) {
            $campos[] = "$columna = ?";
        }

        $query = "UPDATE " . static::$tabla . " SET " . join(', ', $campos) . " WHERE id = ? LIMIT 1";

        // Actualizar BD
        return self::ejecutar($query, [...array_values($atributos), $this->id]);
    }

    // Eliminar un Registro por su ID
    public function eliminar() {
        $query = "DELETE FROM " . static::$tabla . " WHERE id = ? LIMIT 1";
        return self::ejecutar($query, [$this->id]);
    }

    /** 
     * Devuelve un objeto estándar con las propiedades de 
     * este objeto. 
     * Al ser un objeto estándar se le pueden añadir 
     * nuevas propiedades dinamicamente sin problema 
    */
    public function getStdClass(): stdClass {
        $object = new stdClass;
     
        foreach (static::$columnasDB as $column) {
            if(property_exists($this, $column)){
                $object->$column = $this->$column;
            }
        }
        return $object;
    }
}