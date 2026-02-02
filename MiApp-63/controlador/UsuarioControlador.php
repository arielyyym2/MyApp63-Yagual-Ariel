<?php
require_once __DIR__ . '/../dao/UsuarioDao.php';

class UsuarioControlador{
    public function procesarLogin($usuario, $clave){
        $userDao = new usuarioDao();

        $userObj = $userDao->autenticar($usuario, $clave);

        if($userObj){
            session_start();
            $_SESSION['Usuario'] = $userObj->Usuario;
            header("Location: index.php?accion=menu");
        }else{
            header("Location: index.php?accion=login&error=1");
        }
        exit;
    }

    
}
?>