<?php

class Curso
{
    public $NombreCurso;
    public $Horas;
    public $Alumnos = [];

    public function AgregarAlumno($Alumno)
    {
        $this->Alumnos[] = $Alumno;
    }

    public function MostrarCurso()
    {
        echo "<h2>Curso: " . $this->NombreCurso . "</h2>";
        echo "<p>Horas: " . $this->Horas . "</p>";

        echo "<h3>Alumnos</h3>";

        foreach ($this->Alumnos as $Alumno)
        {
            echo $Alumno->Nombre . " ";
            echo $Alumno->Apellido . " - ";
            echo $Alumno->Documento . "<br>";
        }
    }
}