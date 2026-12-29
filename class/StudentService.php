<?php

namespace Enrollment;
class StudentService
{
    /**
     * Registra un usuario antes de la matrícula
     *
     * @param string $name Nombre del alumno
     * @return string Msj informando de lo realizado
     */
    public function register(string $name):string{
        return "$name ha sido registrado en nuestras bases de datos";
    }

}