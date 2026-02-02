<?php 
require_once 'bd/Conexion.php';
require_once 'modelo/Alumno.php';

class AlumnoDao{
    public function obtenerTodos(){
        $conexion = new Conexion();
        $pdo = $conexion->conectar();

        $stmt = $pdo->prepare("SELECT * FROM Alumno");
        $stmt->execute();

        $alumnos = [];
        while($fila = $stmt->fetch(PDO::FETCH_ASSOC)){
            $alumno = new Alumno();
            $alumno->Id = $fila['Id'];
            $alumno->Cedula = $fila['Cedula'];
            $alumno->Nombre = $fila['Nombre'];
            $alumno->Apellido = $fila['Apellido'];
            $alumno->Correo = $fila['Correo'];
            $alumno->Telefono = $fila['Telefono'];
            $alumno->FechaNacimiento = $fila['FechaNacimiento'];
            $alumnos[] = (array)$alumno;
            
        }

        return $alumnos;
    }
}

?>