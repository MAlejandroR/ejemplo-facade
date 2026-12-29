<?php

namespace Enrollment;
class AccountService
{
    /**
     * @param string $student
     * @return string Crear una cuenta en la app del centro (moodle, pe) al estudiante)
     */
    public function createCountApp (string $student):string{
        return "La cuenta de $student ha sido creada";
    }

}