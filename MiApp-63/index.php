<?php
session_start();
require_once 'controlador/UsuarioControlador.php';

$accion= $_GET['accion'] ?? 'inicio';

$usuarioCtrl = new UsuarioControlador();


switch ($accion) {
    case 'login':
        include 'vista/login.php';
        break;

    case 'procesarLogin':
        $usuarioCtrl->procesarLogin($_POST['Usuario'], $_POST['Clave']);
        break;

    case 'menu':
        include 'vista/menu.php';
        break;

    case 'registrarAlumno':
        include 'vista/alumno/registrar.php';
        break;  

    case 'consultarAlumnos':
        include 'vista/alumno/consultar.php';
        break;
    
      
    default:
        include 'vista/inicio.php';  
        break;

}

?>
