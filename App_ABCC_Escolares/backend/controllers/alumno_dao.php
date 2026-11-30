<?php

    // Importar conexión PDO
    require_once __DIR__ . '/../config/database/conexion_mysql_escuela.php';


    class AlumnoDAO {

        private $conexion;

        public function __construct() {

            $con = new ConexionBDEscuela();

            $this->conexion = $con->getConexion();

        }


        //============ METODOS ABCC (CRUD) =================


        //------------ALTAS--------------

        public function agregarAlumno($nc, $nombre, $primerAp, $segundoAp, $fechaNac, $semestre, $carrera) {

            $sql = "INSERT INTO Alumnos
                    (Num_Control, Nombre, Primer_Ap, Segundo_Ap, Fecha_Nac, Semestre, Carrera)
                    VALUES
                    (:nc, :nombre, :primerAp, :segundoAp, :fechaNac, :semestre, :carrera)";

            $stmt = $this->conexion->prepare($sql);

            $stmt->bindParam(':nc', $nc);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':primerAp', $primerAp);
            $stmt->bindParam(':segundoAp', $segundoAp);
            $stmt->bindParam(':fechaNac', $fechaNac);
            $stmt->bindParam(':semestre', $semestre);
            $stmt->bindParam(':carrera', $carrera);

            $res = $stmt->execute();

            return $res;

        }


        //-------------BAJAS--------------

        public function eliminarAlumno($nc) {

            $sql = "DELETE FROM Alumnos WHERE Num_Control = :nc";

            $stmt = $this->conexion->prepare($sql);

            $stmt->bindParam(':nc', $nc);

            $res = $stmt->execute();

            return $res;

        }


        //------------ CAMBIOS -------------

        public function editarAlumno($nc, $nombre, $primerAp, $segundoAp,
                                    $fechaNac, $semestre, $carrera) {

            $sql = "UPDATE Alumnos
                    SET Nombre = :nombre,
                        Primer_Ap = :primerAp,
                        Segundo_Ap = :segundoAp,
                        Fecha_Nac = :fechaNac,
                        Semestre = :semestre,
                        Carrera = :carrera
                    WHERE Num_Control = :nc";

            $stmt = $this->conexion->prepare($sql);

            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':primerAp', $primerAp);
            $stmt->bindParam(':segundoAp', $segundoAp);
            $stmt->bindParam(':fechaNac', $fechaNac);
            $stmt->bindParam(':semestre', $semestre);
            $stmt->bindParam(':carrera', $carrera);
            $stmt->bindParam(':nc', $nc);

            $res = $stmt->execute();

            return $res;

        }


        //--------------CONSULTAS--------------

        public function mostrarAlumnos($filtro) {

            $sql = "SELECT Num_Control, Nombre, Primer_Ap, segundo_ap
                    FROM Alumnos";

            $stmt = $this->conexion->prepare($sql);

            $stmt->execute();

            $res = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $res;

        }


        //------------ CONSULTAR ALUMNO-------------------

        public function consultarAlumno($nc) {

            $sql = "SELECT * FROM Alumnos WHERE Num_Control = :nc";

            $stmt = $this->conexion->prepare($sql);

            $stmt->bindParam(':nc', $nc);

            $stmt->execute();

            return $stmt;

        }


        //------------ BUSCAR ALUMNOS -------------------

        public function buscarAlumnos($filtro) {

            $sql = "SELECT Num_Control, Nombre, Primer_Ap, segundo_ap
                    FROM Alumnos
                    WHERE Num_Control LIKE :filtro1
                        OR Nombre LIKE :filtro2
                        OR Primer_Ap LIKE :filtro3
                        OR segundo_ap LIKE :filtro4";

            $stmt = $this->conexion->prepare($sql);

            $like = "%" . $filtro . "%";

            $stmt->bindParam(':filtro1', $like);
            $stmt->bindParam(':filtro2', $like);
            $stmt->bindParam(':filtro3', $like);
            $stmt->bindParam(':filtro4', $like);

            $stmt->execute();

            $res = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $res;

        }

    }

?>