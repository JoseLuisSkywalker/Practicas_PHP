<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

include_once(__DIR__ . '/../backend/config/database/conexion_mysql_escuela.php');
include_once(__DIR__ . '/../backend/models/alumno_model.php');

$respuesta = ['baja' => false];

try {
    $con = new ConexionBDEscuela();
    $conexion = $con->getConexion(); // debe devolver un objeto PDO

    if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
        
        $nc = $_GET['nc'] ?? null;

        if ($nc === null) {
            $datos = json_decode(file_get_contents('php://input'), true);
            $nc = $datos['nc'] ?? null;
        }

        if ($nc === null) {
            $respuesta['error'] = 'Falta el número de control (nc)';
        } else {
            // Modelo de datos: para una baja solo se necesita la llave
            $alumno = new Alumno($nc, null, null, null, null, null, null);

            // PDO
            $stmt = $conexion->prepare(
                "DELETE FROM Alumnos WHERE Num_Control = ?"
            );
            $stmt->execute([$alumno->getNumeroControl()]);

            $respuesta['baja'] = $stmt->rowCount() > 0;

            if (!$respuesta['baja']) {
                $respuesta['error'] = 'No existe un alumno con ese número de control';
            }
        }
    }
} catch (Throwable $e) {
    $respuesta['error'] = $e->getMessage();
}

echo json_encode($respuesta);