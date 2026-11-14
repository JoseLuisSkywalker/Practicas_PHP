<?php

class Alumno {

    private $numero_control;
    private $nombre;
    private $primer_apellido;
    private $segundo_apellido;
    private $fecha_nacimiento;
    private $semestre;
    private $carrera;

    public function __construct($numero_control, $nombre, $primer_apellido, $segundo_apellido, $fecha_nacimiento, $semestre, $carrera) {
        $this->numero_control = $numero_control;
        $this->nombre = $nombre;
        $this->primer_apellido = $primer_apellido;
        $this->segundo_apellido = $segundo_apellido;
        $this->fecha_nacimiento = $fecha_nacimiento;
        $this->semestre = $semestre;
        $this->carrera = $carrera;
    }

    public function getNumeroControl() { return $this->numero_control; }
    public function getNombre() { return $this->nombre; }
    public function getPrimerApellido() { return $this->primer_apellido; }
    public function getSegundoApellido() { return $this->segundo_apellido; }
    public function getFechaNacimiento() { return $this->fecha_nacimiento; }
    public function getSemestre() { return $this->semestre; }
    public function getCarrera() { return $this->carrera; }
}
?>