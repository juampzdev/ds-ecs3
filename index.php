<?php

require_once 'modelo/direccion.php';
require_once 'modelo/alumno.php';
require_once 'modelo/facultad.php';
require_once 'modelo/carrera.php';



$d = new Direccion();
$d->Calle = 'pellegrini';
$d->Numero = '333';
$d->Ciudad = 'rosario';


$f = new Facultad();
$f->Nombre = 'ISEI';
$f->Direccion = $d;


$c = new Carrera();
$c->Nombre = 'analisis de sistemas';
$c->Duracion = '3 años';
$c->Facultad = $f;


$a = new Alumno();
$a->Nombre = 'juan';
$a->Apellido = 'fernandez';
$a->Carrera = $c;

$a->MostrarAlumno();
