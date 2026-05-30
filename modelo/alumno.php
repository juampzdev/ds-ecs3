<?php

class Alumno
{
    public $Nombre;
    public $Apellido;
    public $Carrera;




    public function MostrarAlumno()
    {
        echo 'Datos del alumno: ';
        echo 'Nombre: ' . $this->Nombre;
        echo 'Apellido: ' . $this->Apellido;

        echo 'Datos de la carrera: ';
        echo 'Nombre: ' . $this->Carrera->Nombre;
        echo 'Duracion: ' . $this->Carrera->Duracion;

        echo 'Datos de la facultad:';
        echo 'Nombre: ' . $this->Carrera->Facultad->Nombre;

        echo 'Datos de la direccion: ';
        echo 'Calle: ' . $this->Carrera->Facultad->Direccion->Calle;
        echo 'Numero: ' . $this->Carrera->Facultad->Direccion->Numero;
        echo 'Ciudad: ' . $this->Carrera->Facultad->Direccion->Ciudad;
    }
}
