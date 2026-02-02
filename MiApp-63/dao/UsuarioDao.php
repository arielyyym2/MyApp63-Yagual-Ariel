<?php
require_once 'bd/Conexion.php';
require_once 'modelo/Usuario.php';

class UsuarioDao{
    public function autenticar($usuario, $clave){
        $conexion = new Conexion();
        $pdo = $conexion->conectar();

        $stmt = $pdo->prepare(
        "SELECT * FROM Usuario WHERE Usuario = :usuario AND Clave = :clave"
        );

        $stmt->execute([
            'usuario' => $usuario,
            'clave' => $clave
        ]);

        $fila = $stmt->fetch(PDO::FETCH_ASSOC);

        if($fila){
            $user = new Usuario();
            $user->Id = $fila['Id'];
            $user->Usuario = $fila['Usuario'];
            return $user;
        }

        return null;

    
    }
}
?>