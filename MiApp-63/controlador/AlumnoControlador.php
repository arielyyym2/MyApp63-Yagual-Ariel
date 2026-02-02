<?php
require_once __DIR__ . '/../dao/AlumnoDao.php';
class AlumnoControlador{
    public static function obtenerTodos(){
        $alumnoDao = new AlumnoDao();
        return $alumnoDao->obtenerTodos();
    }
}

?>