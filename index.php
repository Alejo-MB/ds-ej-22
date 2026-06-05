<?php

require_once 'modelo/alumno.php';
require_once 'modelo/curso.php';

$Curso = new Curso();

$Curso->NombreCurso = "Programacion PHP";
$Curso->Horas = 40;

$Alumno1 = new Alumno("Juan", "Perez", "46786338");
$Alumno2 = new Alumno("Maria", "Gomez", "463859269");
$Alumno3 = new Alumno("Lucas", "Fernandez", "46299885");

$Curso->AgregarAlumno($Alumno1);
$Curso->AgregarAlumno($Alumno2);
$Curso->AgregarAlumno($Alumno3);

$Curso->MostrarCurso();