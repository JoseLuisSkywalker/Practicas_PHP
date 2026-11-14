<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

include_once(__DIR__ . '/../backend/config/database/conexion_mysql_escuela.php');
include_once(__DIR__ . '/../backend/models/alumno_model.php');

$respuesta = ['consulta' => 'error', 'alumnos' => []];

try {
    $con = new ConexionBDEscuela();
    $conexion = $con->getConexion(); // objeto PDO

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {

        // PDO
        $stmt = $conexion->prepare(
            "SELECT Num_Control, Nombre, Primer_Ap, Segundo_Ap,
                    Fecha_Nac, Semestre, Carrera
             FROM Alumnos"
        );
        $stmt->execute();

        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {


            $alumno = new Alumno(
                $fila['Num_Control'],
                $fila['Nombre'],
                $fila['Primer_Ap'],
                $fila['Segundo_Ap'],
                $fila['Fecha_Nac'],
                $fila['Semestre'],
                $fila['Carrera']
            );

            
            $respuesta['alumnos'][] = [
                'nc' => $alumno->getNumeroControl(),
                'n'  => $alumno->getNombre(),
                'pa' => $alumno->getPrimerApellido(),
                'sa' => $alumno->getSegundoApellido(),
                'fn' => $alumno->getFechaNacimiento(),
                's'  => $alumno->getSemestre(),
                'c'  => $alumno->getCarrera()
            ];
        }

        $respuesta['consulta'] = count($respuesta['alumnos']) > 0
            ? 'exito'
            : 'No hay registros';
    }
} catch (Throwable $e) {
    $respuesta['error'] = $e->getMessage();
}

echo json_encode($respuesta);