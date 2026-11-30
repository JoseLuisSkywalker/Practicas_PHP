<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

include_once(__DIR__ . '/../backend/config/database/conexion_mysql_escuela.php');
include_once(__DIR__ . '/../backend/models/alumno_model.php');

$respuesta = ['alta' => false];

try {
    $con = new ConexionBDEscuela();
    $conexion = $con->getConexion(); // debe devolver un objeto PDO

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $datos = json_decode(file_get_contents('php://input'), true);

        if (!$datos) {
            $respuesta['error'] = 'No hay cadena JSON';
        } else {
            // Modelo de datos
            $alumno = new Alumno(
                $datos['nc'], $datos['n'], $datos['pa'],
                $datos['sa'], $datos['fn'], $datos['s'], $datos['c']
            );

            // PDO
            $stmt = $conexion->prepare(
                "INSERT INTO Alumnos VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            $respuesta['alta'] = $stmt->execute([
                $alumno->getNumeroControl(),
                $alumno->getNombre(),
                $alumno->getPrimerApellido(),
                $alumno->getSegundoApellido(),
                $alumno->getFechaNacimiento(),
                $alumno->getSemestre(),
                $alumno->getCarrera()
            ]); 
        }
    }
} catch (Throwable $e) {
    $respuesta['error'] = $e->getMessage();
}

echo json_encode($respuesta);