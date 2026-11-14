<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

include_once(__DIR__ . '/../backend/config/database/conexion_mysql_escuela.php');
include_once(__DIR__ . '/../backend/models/alumno_model.php');

$respuesta = ['cambio' => false];

try {
    $con = new ConexionBDEscuela();
    $conexion = $con->getConexion(); // objeto PDO

    if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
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
                "UPDATE Alumnos
                 SET Nombre = ?, Primer_Ap = ?, Segundo_Ap = ?,
                     Fecha_Nac = ?, Semestre = ?, Carrera = ?
                 WHERE Num_Control = ?"
            );
            $stmt->execute([
                $alumno->getNombre(),
                $alumno->getPrimerApellido(),
                $alumno->getSegundoApellido(),
                $alumno->getFechaNacimiento(),
                $alumno->getSemestre(),
                $alumno->getCarrera(),
                $alumno->getNumeroControl()
            ]);

           
            if ($stmt->rowCount() > 0) {
                $respuesta['cambio'] = true;
            } else {
                $existe = $conexion->prepare(
                    "SELECT COUNT(*) FROM Alumnos WHERE Num_Control = ?"
                );
                $existe->execute([$alumno->getNumeroControl()]);

                if ($existe->fetchColumn() > 0) {
                    $respuesta['cambio'] = true;
                    $respuesta['mensaje'] = 'Sin cambios: los datos ya eran iguales';
                } else {
                    $respuesta['error'] = 'No existe un alumno con ese número de control';
                }
            }
        }
    }
} catch (Throwable $e) {
    $respuesta['error'] = $e->getMessage();
}

echo json_encode($respuesta);